<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Translation;

/**
 * Reference implementation of the translation layer (docs/umami/translation-layer-design.md).
 *
 * Shape: {entity} (shared) + {entity}_locale (pointers, workflow, lock) + {entity}_revision
 * (one locale's text; frozen once published) + multi-value child tables + the shared field_state table.
 * Non-revisioned entities keep their text on the locale row and use revision_id = 0.
 *
 * Reads and the coverage grid issue a fixed number of statements, however many
 * locales an entity has; an edit in one locale writes nothing in any other locale.
 */
final class TranslatableStore
{

    public function __construct(
        private readonly Sql $sql,
        private readonly EntityDefinition $def,
        private readonly Canonicalizer $canon,
        private readonly ?SlugRegistry $slugs = null,
        private readonly ?TranslationMemory $memory = null,
    ) {
    }

    // ------------------------------------------------------------------ writes

    /**
     * @param array<string, int|string|null> $shared columns of the {entity} row. `id` is optional:
     *        for entities with a shared identity table it is allocated there (or reserved, when given).
     */
    public function create(array $shared): int
    {
        if (null !== $this->def->identityTable) {
            $given = isset($shared['id']) ? (int) $shared['id'] : null;
            $allocated = $this->sql->insert('INSERT INTO ' . $this->sql->t($this->def->identityTable) . ' (' . (null === $given ? '' : 'id, ')
                . 'type, created_at) VALUES (' . (null === $given ? '' : $given . ', ') . $this->sql->q($this->def->entity) . ', '
                . (int) ($shared['created_at'] ?? time()) . ')');
            $shared['id'] = $given ?? $allocated;
        }
        $columns = implode(', ', array_keys($shared));
        $values = implode(', ', array_map(fn ($v): string => is_int($v) ? (string) $v : $this->sql->q($v), $shared));

        $id = $this->sql->insert('INSERT INTO ' . $this->sql->t($this->def->baseTable()) . " ({$columns}) VALUES ({$values})");

        return null !== $this->def->identityTable ? (int) $shared['id'] : $id;
    }

    public function lockVersion(int $id, string $locale): int
    {
        return (int) ($this->localeRow($id, LocaleChain::canonical($locale))['lock_version'] ?? 0);
    }

    /**
     * Save the working copy of one locale. Each field is
     * ['value' => string|list<string>|null, 'origin' => human|mt|tm|import, 'source_locale' => ?string];
     * a plain string means a human edit. A `source_locale` marks a (re)translation: only then
     * is `source_hash` written, so ordinary saves never clear stale marks.
     *
     * @param array<string, string|array{value: string|list<string>|null, origin?: string, source_locale?: ?string}> $input
     * @return int the new lock version
     */
    public function saveDraft(int $id, string $locale, array $input, int $lockVersion, int $actor, int $now): int
    {
        $locale = LocaleChain::canonical($locale);

        return $this->sql->transaction(function () use ($id, $locale, $input, $lockVersion, $actor, $now): int {
            $row = $this->ensureLocaleRow($id, $locale);
            $this->bumpLock((int) $row['id'], $lockVersion);
            $revision = 0;
            if ($this->def->revisioned) {
                $revision = (int) ($row['draft_revision_id'] ?? 0);
                if (0 === $revision) {
                    $revision = $this->branchDraft($row, $actor, $now);
                }
            }
            $existing = $this->statesFor($id, $locale, $revision);
            $sourceCache = [];
            $scalarUpdates = [];

            foreach ($input as $field => $spec) {
                if (!in_array($field, $this->def->allFields(), true)) {
                    throw new TranslationException(TranslationException::INVALID, "Unknown field {$field}.");
                }
                $spec = is_array($spec) && array_key_exists('value', $spec) ? $spec : ['value' => $spec];
                $origin = (string) ($spec['origin'] ?? 'human');
                $sourceLocale = isset($spec['source_locale']) ? LocaleChain::canonical((string) $spec['source_locale']) : null;
                if (null !== $sourceLocale && !isset($sourceCache[$sourceLocale])) {
                    $sourceCache[$sourceLocale] = $this->sourceStates($id, $sourceLocale);
                }
                $values = $this->valuesOf($field, $spec['value']);

                if (isset($this->def->multiValue[$field])) {
                    $this->replaceLines($field, (int) $row['id'], $revision, $values);
                } else {
                    $scalarUpdates[$field] = $values[0] ?? null;
                }
                $known = $existing[$field] ?? [];
                foreach ($values as $delta => $value) {
                    $this->writeState($id, $locale, $revision, $field, $delta, $value, $origin, $sourceLocale,
                        null === $sourceLocale ? null : ($sourceCache[$sourceLocale] ?? null), $known[$delta] ?? null, $actor, $now);
                }
                $this->sql->exec('DELETE FROM ' . $this->sql->shared('field_state') . ' WHERE ' . $this->stateKey($id, $locale, $revision)
                    . ' AND field = ' . $this->sql->q($field) . ' AND delta >= ' . count($values));
            }

            if ([] !== $scalarUpdates) {
                $set = implode(', ', array_map(fn (string $f, ?string $v): string => "{$f} = " . $this->sql->q($v), array_keys($scalarUpdates), $scalarUpdates));
                $target = $this->def->revisioned
                    ? $this->sql->t($this->def->revisionTable()) . " SET {$set} WHERE id = {$revision}"
                    : $this->sql->t($this->def->localeTable()) . " SET {$set} WHERE id = " . (int) $row['id'];
                $this->sql->exec('UPDATE ' . $target);
            }
            if ($this->def->revisioned && 'review' !== $row['workflow_state']) {
                $this->sql->exec('UPDATE ' . $this->sql->t($this->def->localeTable()) . " SET workflow_state = 'draft' WHERE id = " . (int) $row['id']);
            }

            return $lockVersion + 1;
        });
    }

    /** Publish the draft of one locale; refused while unreviewed machine text lacks a valid override. */
    public function publish(int $id, string $locale, int $lockVersion, int $actor, int $now, ?string $slug = null): int
    {
        $locale = LocaleChain::canonical($locale);

        return $this->sql->transaction(function () use ($id, $locale, $lockVersion, $actor, $now, $slug): int {
            $row = $this->requireLocaleRow($id, $locale);
            $draft = (int) ($row['draft_revision_id'] ?? 0);
            if (0 === $draft) {
                throw new TranslationException(TranslationException::INVALID, "No draft to publish for {$locale}.");
            }
            $this->bumpLock((int) $row['id'], $lockVersion);
            $blocked = $this->blockedFields($id, $locale, $draft);
            if ([] !== $blocked) {
                throw new TranslationException(TranslationException::PUBLISH_BLOCKED, 'Unreviewed machine translation: ' . implode(', ', $blocked), $blocked);
            }
            $this->sql->exec('UPDATE ' . $this->sql->t($this->def->localeTable())
                . " SET published_revision_id = {$draft}, draft_revision_id = NULL, workflow_state = 'published',"
                . " published_at = {$now}, publish_at = NULL WHERE id = " . (int) $row['id']);
            $this->log($id, $locale, $draft, (string) $row['workflow_state'], 'published', $actor, $now);
            if (null !== $slug && null !== $this->slugs) {
                $this->slugs->publish($this->def->module, $this->def->entity, $id, $locale, $slug, $now);
            }

            return $lockVersion + 1;
        });
    }

    /** Throw the working draft away: its revision, its lines and its field state. */
    public function discardDraft(int $id, string $locale, int $lockVersion, int $actor, int $now): int
    {
        $locale = LocaleChain::canonical($locale);

        return $this->sql->transaction(function () use ($id, $locale, $lockVersion, $actor, $now): int {
            $row = $this->requireLocaleRow($id, $locale);
            $draft = (int) ($row['draft_revision_id'] ?? 0);
            $this->bumpLock((int) $row['id'], $lockVersion);
            if (0 !== $draft) {
                $this->sql->exec('DELETE FROM ' . $this->sql->t($this->def->revisionTable()) . " WHERE id = {$draft}");
                foreach ($this->def->multiValue as $child) {
                    $this->sql->exec('DELETE FROM ' . $this->sql->t($child) . " WHERE revision_id = {$draft}");
                }
                $this->sql->exec('DELETE FROM ' . $this->sql->shared('field_state') . ' WHERE ' . $this->stateKey($id, $locale, $draft));
            }
            $state = null !== $row['published_revision_id'] ? 'published' : 'new';
            $this->sql->exec('UPDATE ' . $this->sql->t($this->def->localeTable())
                . " SET draft_revision_id = NULL, workflow_state = '{$state}' WHERE id = " . (int) $row['id']);
            $this->log($id, $locale, $draft, (string) $row['workflow_state'], $state, $actor, $now);

            return $lockVersion + 1;
        });
    }

    /** Take a locale off the site: the published pointer is cleared in the same transaction as the log. */
    public function archive(int $id, string $locale, int $lockVersion, int $actor, int $now): int
    {
        $locale = LocaleChain::canonical($locale);

        return $this->sql->transaction(function () use ($id, $locale, $lockVersion, $actor, $now): int {
            $row = $this->requireLocaleRow($id, $locale);
            $this->bumpLock((int) $row['id'], $lockVersion);
            $this->sql->exec('UPDATE ' . $this->sql->t($this->def->localeTable())
                . " SET published_revision_id = NULL, workflow_state = 'archived' WHERE id = " . (int) $row['id']);
            $this->log($id, $locale, (int) ($row['published_revision_id'] ?? 0), (string) $row['workflow_state'], 'archived', $actor, $now);

            return $lockVersion + 1;
        });
    }

    /**
     * Bring an archived locale back as a draft of the text it had when archived (the archive log
     * row names that revision). It stays unpublished until publish().
     */
    public function restore(int $id, string $locale, int $lockVersion, int $actor, int $now): int
    {
        $locale = LocaleChain::canonical($locale);

        return $this->sql->transaction(function () use ($id, $locale, $lockVersion, $actor, $now): int {
            $row = $this->requireLocaleRow($id, $locale);
            if ('archived' !== $row['workflow_state']) {
                throw new TranslationException(TranslationException::INVALID, "{$locale} is not archived.");
            }
            $this->bumpLock((int) $row['id'], $lockVersion);
            $archived = $this->sql->one('SELECT revision_id FROM ' . $this->sql->shared('workflow_log') . ' WHERE module = '
                . $this->sql->q($this->def->module) . ' AND entity = ' . $this->sql->q($this->def->entity) . " AND entity_id = {$id} AND locale = "
                . $this->sql->q($locale) . " AND to_state = 'archived' ORDER BY id DESC LIMIT 1");
            $row['published_revision_id'] = (int) ($archived['revision_id'] ?? 0) ?: null;
            $row['draft_revision_id'] = null;
            $draft = $this->branchDraft($row, $actor, $now);
            $this->sql->exec('UPDATE ' . $this->sql->t($this->def->localeTable()) . " SET workflow_state = 'draft' WHERE id = " . (int) $row['id']);
            $this->log($id, $locale, $draft, 'archived', 'draft', $actor, $now);

            return $lockVersion + 1;
        });
    }

    /** Mark one working-copy value reviewed; reviewed translations feed translation memory. */
    public function review(int $id, string $locale, string $field, int $delta, int $actor, int $now): void
    {
        $locale = LocaleChain::canonical($locale);
        $revision = $this->workingRevision($id, $locale);
        $this->sql->exec('UPDATE ' . $this->sql->shared('field_state') . " SET reviewed_by = {$actor}, reviewed_at = {$now} WHERE "
            . $this->stateKey($id, $locale, $revision) . ' AND field = ' . $this->sql->q($field) . " AND delta = {$delta}");
        $state = $this->statesFor($id, $locale, $revision)[$field][$delta] ?? null;
        if (null === $this->memory || null === $state || null === $state['source_locale']) {
            return;
        }
        $sourceLocale = (string) $state['source_locale'];
        $source = $this->valueAt($id, $sourceLocale, $this->sourceRevision($id, $sourceLocale), $field, $delta);
        $target = $this->valueAt($id, $locale, $revision, $field, $delta);
        if (null !== $source && null !== $target) {
            $this->memory->remember($sourceLocale, $locale, $this->def->module . '.' . $field, $source, $target, (string) $state['origin'], $actor, $now);
        }
    }

    /** An editor accepts unreviewed machine text as-is. Valid only while the source is unchanged. */
    public function override(int $id, string $locale, string $field, int $delta, int $actor, int $now): void
    {
        $locale = LocaleChain::canonical($locale);
        $revision = $this->workingRevision($id, $locale);
        $state = $this->statesFor($id, $locale, $revision)[$field][$delta] ?? null;
        if (null === $state || null === $state['source_locale']) {
            throw new TranslationException(TranslationException::INVALID, "Nothing to override on {$field}#{$delta}.");
        }
        $current = $this->sourceStates($id, (string) $state['source_locale'])['states'][$field][$delta]['value_hash'] ?? null;
        $this->sql->exec('UPDATE ' . $this->sql->shared('field_state') . " SET override_by = {$actor}, override_at = {$now}, override_hash = "
            . $this->sql->q($current) . ' WHERE ' . $this->stateKey($id, $locale, $revision)
            . ' AND field = ' . $this->sql->q($field) . " AND delta = {$delta}");
    }

    /**
     * Editor save: writes only the fields whose canonical value changed. In a locale other than
     * the entity's source, changed fields are recorded as translations of the source, so an
     * untouched field keeps its stale mark and a typo fix elsewhere does not clear it.
     *
     * @param array<string, string|list<string>> $values
     * @return int the new lock version
     */
    public function saveEdits(int $id, string $locale, array $values, int $lockVersion, int $actor, int $now): int
    {
        $locale = LocaleChain::canonical($locale);
        $source = $this->sourceLocale($id);
        $current = $this->findWorking([$id], [$locale])[$id]['fields'] ?? [];
        $input = [];
        foreach ($values as $field => $value) {
            $html = $this->def->isHtml($field);
            $canon = fn (mixed $v): mixed => is_array($v) ? array_map(fn ($x): string => $this->canon->value((string) $x, $html), array_values($v))
                : (null === $v ? null : $this->canon->value((string) $v, $html));
            if ($canon($value) === $canon($current[$field] ?? null)) {
                continue;
            }
            $input[$field] = null !== $source && $source !== $locale ? ['value' => $value, 'source_locale' => $source] : $value;
        }

        return $this->saveDraft($id, $locale, $input, $lockVersion, $actor, $now);
    }

    /** "Still accurate": re-record the current text of a stale field as a translation of the current source. */
    public function confirm(int $id, string $locale, string $field, int $lockVersion, int $actor, int $now): int
    {
        $locale = LocaleChain::canonical($locale);
        $source = $this->sourceLocale($id);
        if (null === $source || $source === $locale) {
            throw new TranslationException(TranslationException::INVALID, "{$locale} is the source of {$this->def->entity} {$id}.");
        }
        $value = $this->findWorking([$id], [$locale])[$id]['fields'][$field] ?? null;

        return $this->saveDraft($id, $locale, [$field => ['value' => $value, 'source_locale' => $source]], $lockVersion, $actor, $now);
    }

    /** The locale the entity was written in: the one whose text is not a translation of another. */
    public function sourceLocale(int $id): ?string
    {
        $row = $this->sql->one('SELECT locale FROM ' . $this->sql->shared('field_state') . ' WHERE module = ' . $this->sql->q($this->def->module)
            . ' AND entity = ' . $this->sql->q($this->def->entity) . " AND entity_id = {$id} AND source_locale IS NULL LIMIT 1");

        return null === $row ? null : (string) $row['locale'];
    }

    // ------------------------------------------------------------------ reads

    /**
     * Public read: published text only, field-by-field along the chain. Unreviewed machine
     * text without a valid override counts as missing. `''` is intentional and does not fall back.
     *
     * @param list<int>    $ids
     * @param list<string> $chain e.g. LocaleChain::for('es-419')
     * @return array<int, array{fields: array<string, string|list<string>|null>, from: array<string, ?string>}>
     */
    public function findPublished(array $ids, array $chain): array
    {
        return $this->read($ids, $chain, false);
    }

    /**
     * Preview read for editors: each locale's working copy (draft, else published), machine
     * text included. Never use it to fill public pages.
     *
     * @param list<int>    $ids
     * @param list<string> $chain
     * @return array<int, array{fields: array<string, string|list<string>|null>, from: array<string, ?string>}>
     */
    public function findWorking(array $ids, array $chain): array
    {
        return $this->read($ids, $chain, true);
    }

    /**
     * @param list<int>    $ids
     * @param list<string> $chain
     * @return array<int, array{fields: array<string, string|list<string>|null>, from: array<string, ?string>}>
     */
    private function read(array $ids, array $chain, bool $working): array
    {
        $chain = array_map([LocaleChain::class, 'canonical'], $chain);
        $owner = $this->def->ownerColumn();
        $l = $this->sql->t($this->def->localeTable());
        if ($this->def->revisioned) {
            $pointer = $working ? 'COALESCE(l.draft_revision_id, l.published_revision_id)' : 'l.published_revision_id';
            $rows = $this->sql->rows("SELECT l.{$owner} AS eid, l.locale, {$pointer} AS rev, r.* FROM {$l} l JOIN "
                . $this->sql->t($this->def->revisionTable()) . " r ON r.id = {$pointer} WHERE l.{$owner} IN "
                . $this->sql->inInt($ids) . ' AND l.locale IN ' . $this->sql->in($chain));
        } else {
            $rows = $this->sql->rows("SELECT l.{$owner} AS eid, l.locale, 0 AS rev, l.id AS lid, l.* FROM {$l} l WHERE l.{$owner} IN "
                . $this->sql->inInt($ids) . ' AND l.locale IN ' . $this->sql->in($chain));
        }
        $revisions = array_values(array_unique(array_map(static fn (array $r): int => (int) $r['rev'], $rows)));
        $hidden = [];
        foreach ($working ? [] : $this->unreviewedMachineText($ids, $revisions) as $h) {
            $hidden[(int) $h['entity_id']][(string) $h['locale']][(string) $h['field']][(int) $h['delta']] = true;
        }
        $lines = $this->linesFor($this->def->revisioned ? $revisions : array_map(static fn (array $r): int => (int) $r['lid'], $rows));

        $byEntity = [];
        foreach ($rows as $r) {
            $byEntity[(int) $r['eid']][(string) $r['locale']] = $r;
        }
        $out = [];
        foreach ($ids as $id) {
            $fields = [];
            $from = [];
            foreach ($this->def->allFields() as $field) {
                $fields[$field] = null;
                $from[$field] = null;
                $multi = isset($this->def->multiValue[$field]);
                $valueIn = fn (string $loc): mixed => null === ($r = $byEntity[$id][$loc] ?? null) ? null
                    : ($multi ? ($lines[$field][$this->def->revisioned ? (int) $r['rev'] : (int) $r['lid']] ?? null) : $r[$field]);
                foreach ($chain as $i => $loc) {
                    $value = $valueIn($loc);
                    if (null === $value || (!$multi && isset($hidden[$id][$loc][$field]))) {
                        continue;
                    }
                    // Hidden machine text is per line: only that line falls back along the chain.
                    foreach ($multi ? array_keys($hidden[$id][$loc][$field] ?? []) : [] as $delta) {
                        $value[$delta] = null;
                        foreach (array_slice($chain, $i + 1) as $next) {
                            if (!isset($hidden[$id][$next][$field][$delta]) && null !== ($line = $valueIn($next)[$delta] ?? null)) {
                                $value[$delta] = $line;
                                break;
                            }
                        }
                    }
                    $fields[$field] = $multi ? array_values(array_filter($value, static fn (?string $l): bool => null !== $l)) : $value;
                    $from[$field] = $loc;
                    break;
                }
            }
            $out[$id] = ['fields' => $fields, 'from' => $from];
        }

        return $out;
    }

    /**
     * Admin coverage grid: locale => field => delta => status, in two statements for any
     * number of locales. Status: source | fresh | stale | missing | orphaned | mt-unreviewed |
     * untranslated (another locale has this field, this one doesn't) | empty (no locale has it).
     *
     * @return array<string, array<string, array<int, string>>>
     */
    public function coverage(int $id): array
    {
        $locales = $this->sql->rows('SELECT * FROM ' . $this->sql->t($this->def->localeTable()) . ' WHERE ' . $this->def->ownerColumn() . " = {$id}");
        $revisions = [0];
        foreach ($locales as $l) {
            $revisions[] = (int) ($l['draft_revision_id'] ?? 0);
            $revisions[] = (int) ($l['published_revision_id'] ?? 0);
        }
        $states = [];
        $present = [];
        foreach ($this->sql->rows('SELECT * FROM ' . $this->sql->shared('field_state') . ' WHERE module = ' . $this->sql->q($this->def->module)
            . ' AND entity = ' . $this->sql->q($this->def->entity) . " AND entity_id = {$id} AND revision_id IN "
            . $this->sql->inInt(array_values(array_unique($revisions)))) as $s) {
            $states[(string) $s['locale']][(int) $s['revision_id']][(string) $s['field']][(int) $s['delta']] = $s;
            $present[(string) $s['field']] = true;
        }
        $working = [];
        $source = [];
        foreach ($locales as $l) {
            $loc = (string) $l['locale'];
            $draft = (int) ($l['draft_revision_id'] ?? 0);
            $published = (int) ($l['published_revision_id'] ?? 0);
            $working[$loc] = $this->def->revisioned ? ($draft ?: $published) : 0;
            $source[$loc] = $this->def->revisioned ? ($published ?: $draft) : 0;
        }

        $grid = [];
        foreach ($working as $loc => $rev) {
            foreach ($this->def->allFields() as $field) {
                $target = $states[$loc][$rev][$field] ?? [];
                if ([] === $target) {
                    $grid[$loc][$field] = [0 => isset($present[$field]) ? 'untranslated' : 'empty'];
                    continue;
                }
                $srcLocale = current($target)['source_locale'];
                if (null === $srcLocale) {
                    $grid[$loc][$field] = array_map(static fn (): string => 'source', $target);
                    continue;
                }
                $src = $states[$srcLocale][$source[$srcLocale] ?? -1][$field] ?? [];
                foreach (array_unique([...array_keys($src), ...array_keys($target)]) as $delta) {
                    $t = $target[$delta] ?? null;
                    $s = $src[$delta] ?? null;
                    $grid[$loc][$field][$delta] = match (true) {
                        null === $t => 'missing',
                        null === $s => 'orphaned',
                        $t['source_hash'] !== $s['value_hash'] => 'stale',
                        'mt' === $t['origin'] && null === $t['reviewed_by'] && $t['override_hash'] !== $s['value_hash'] => 'mt-unreviewed',
                        default => 'fresh',
                    };
                }
                ksort($grid[$loc][$field]);
            }
        }

        return $grid;
    }

    // ------------------------------------------------------------------ internals

    /** @return array<string, mixed>|null */
    private function localeRow(int $id, string $locale): ?array
    {
        return $this->sql->one('SELECT * FROM ' . $this->sql->t($this->def->localeTable()) . ' WHERE '
            . $this->def->ownerColumn() . " = {$id} AND locale = " . $this->sql->q($locale));
    }

    /** @return array<string, mixed> */
    private function requireLocaleRow(int $id, string $locale): array
    {
        return $this->localeRow($id, $locale)
            ?? throw new TranslationException(TranslationException::NOT_FOUND, "No {$locale} translation for {$this->def->entity} {$id}.");
    }

    /** @return array<string, mixed> */
    private function ensureLocaleRow(int $id, string $locale): array
    {
        $row = $this->localeRow($id, $locale);
        if (null === $row) {
            $this->sql->exec('INSERT IGNORE INTO ' . $this->sql->t($this->def->localeTable()) . ' (' . $this->def->ownerColumn()
                . ", locale) VALUES ({$id}, " . $this->sql->q($locale) . ')');
            $row = $this->localeRow($id, $locale);
        }

        return $row ?? throw new \RuntimeException('Locale row could not be created.');
    }

    /** The only lock that holds: one conditional UPDATE, zero affected rows = someone else saved first. */
    private function bumpLock(int $localeRowId, int $expected): void
    {
        if (0 === $this->sql->exec('UPDATE ' . $this->sql->t($this->def->localeTable())
            . " SET lock_version = lock_version + 1 WHERE id = {$localeRowId} AND lock_version = {$expected}")) {
            throw new TranslationException(TranslationException::STALE_EDIT, 'This translation was changed by someone else; reload it.');
        }
    }

    /** Copy-on-write: the published revision, its lines and its field state become the new draft. */
    private function branchDraft(array $row, int $actor, int $now): int
    {
        $r = $this->sql->t($this->def->revisionTable());
        $published = (int) ($row['published_revision_id'] ?? 0);
        $meta = in_array('meta_title', $this->revisionColumns(), true) ? ', meta_title, meta_description' : '';
        $fields = implode(', ', $this->def->fields) . $meta;
        if (0 === $published) {
            $draft = $this->sql->insert("INSERT INTO {$r} (locale_id, author_id, created_at) VALUES (" . (int) $row['id'] . ", {$actor}, {$now})");
        } else {
            $draft = $this->sql->insert("INSERT INTO {$r} (locale_id, {$fields}, author_id, created_at) SELECT locale_id, {$fields}, {$actor}, {$now} FROM {$r} WHERE id = {$published}");
            foreach ($this->def->multiValue as $child) {
                $c = $this->sql->t($child);
                $this->sql->exec("INSERT INTO {$c} (revision_id, delta, value) SELECT {$draft}, delta, value FROM {$c} WHERE revision_id = {$published}");
            }
            $s = $this->sql->shared('field_state');
            $cols = 'module, entity, entity_id, locale, field, delta, value_hash, source_locale, source_revision_id, source_hash, origin, reviewed_by, reviewed_at, override_by, override_at, override_hash';
            $this->sql->exec("INSERT INTO {$s} (revision_id, {$cols}) SELECT {$draft}, {$cols} FROM {$s} WHERE module = "
                . $this->sql->q($this->def->module) . ' AND entity = ' . $this->sql->q($this->def->entity) . " AND revision_id = {$published}");
        }
        $this->sql->exec('UPDATE ' . $this->sql->t($this->def->localeTable()) . " SET draft_revision_id = {$draft} WHERE id = " . (int) $row['id']);

        return $draft;
    }

    /** @return list<string> */
    private function revisionColumns(): array
    {
        static $cache = [];
        $table = $this->def->revisionTable();

        return $cache[$table] ??= array_map(static fn (array $c): string => (string) $c['Field'],
            $this->sql->rows('SHOW COLUMNS FROM ' . $this->sql->t($table)));
    }

    /** @return list<?string> canonical values, one per delta */
    private function valuesOf(string $field, mixed $value): array
    {
        if (null === $value) {
            return [];
        }
        $list = isset($this->def->multiValue[$field]) ? array_values((array) $value) : [$value];

        return array_map(fn ($v): string => $this->canon->value((string) $v, $this->def->isHtml($field)), $list);
    }

    /** @param list<?string> $values */
    private function replaceLines(string $field, int $localeRowId, int $revision, array $values): void
    {
        $c = $this->sql->t($this->def->multiValue[$field]);
        $key = $this->def->revisioned ? 'revision_id' : 'locale_id';
        $owner = $this->def->revisioned ? $revision : $localeRowId;
        $this->sql->exec("DELETE FROM {$c} WHERE {$key} = {$owner}");
        if ([] !== $values) {
            $tuples = array_map(fn (int $d, ?string $v): string => "({$owner}, {$d}, " . $this->sql->q($v) . ')', array_keys($values), $values);
            $this->sql->exec("INSERT INTO {$c} ({$key}, delta, value) VALUES " . implode(', ', $tuples));
        }
    }

    /**
     * @param array{revision: int, states: array<string, array<int, array<string, mixed>>>}|null $source
     * @param array<string, mixed>|null $known
     */
    private function writeState(int $id, string $locale, int $revision, string $field, int $delta, ?string $value, string $origin,
        ?string $sourceLocale, ?array $source, ?array $known, int $actor, int $now): void
    {
        if (null === $value) {
            return;
        }
        $hash = $this->canon->hash($value);
        $translated = null !== $sourceLocale;
        if (!$translated && null !== $known && $known['value_hash'] === $hash) {
            return; // unchanged value: provenance and stale marks stay as they are
        }
        if (!$translated && null !== $known && 'mt' === $known['origin'] && 'human' === $origin) {
            $origin = 'human'; // hand edit of machine text is post-editing: it counts as review
        }
        $reviewed = 'mt' === $origin ? 'NULL' : (string) $actor;
        $reviewedAt = 'mt' === $origin ? 'NULL' : (string) $now;
        $srcHash = $translated ? ($source['states'][$field][$delta]['value_hash'] ?? null) : null;
        $update = $translated
            ? 'source_locale = VALUES(source_locale), source_revision_id = VALUES(source_revision_id), source_hash = VALUES(source_hash), '
              . 'override_by = NULL, override_at = NULL, override_hash = NULL, '
            : '';
        $this->sql->exec('INSERT INTO ' . $this->sql->shared('field_state')
            . ' (module, entity, entity_id, locale, field, delta, revision_id, value_hash, source_locale, source_revision_id, source_hash, origin, reviewed_by, reviewed_at) VALUES ('
            . $this->sql->q($this->def->module) . ', ' . $this->sql->q($this->def->entity) . ", {$id}, " . $this->sql->q($locale) . ', '
            . $this->sql->q($field) . ", {$delta}, {$revision}, " . $this->sql->q($hash) . ', ' . $this->sql->q($sourceLocale) . ', '
            . $this->sql->n($translated ? ($source['revision'] ?? null) : null) . ', ' . $this->sql->q($srcHash) . ', '
            . $this->sql->q($origin) . ", {$reviewed}, {$reviewedAt}) ON DUPLICATE KEY UPDATE value_hash = VALUES(value_hash), {$update}"
            . 'origin = VALUES(origin), reviewed_by = VALUES(reviewed_by), reviewed_at = VALUES(reviewed_at)');
    }

    /** @return array<string, array<int, array<string, mixed>>> field => delta => state row */
    private function statesFor(int $id, string $locale, int $revision): array
    {
        $out = [];
        foreach ($this->sql->rows('SELECT * FROM ' . $this->sql->shared('field_state') . ' WHERE ' . $this->stateKey($id, $locale, $revision)) as $s) {
            $out[(string) $s['field']][(int) $s['delta']] = $s;
        }

        return $out;
    }

    /** Source side of a comparison: the source locale's published revision, else its draft. */
    private function sourceRevision(int $id, string $sourceLocale): int
    {
        if (!$this->def->revisioned) {
            return 0;
        }
        $row = $this->localeRow($id, $sourceLocale);

        return (int) ($row['published_revision_id'] ?? 0) ?: (int) ($row['draft_revision_id'] ?? 0);
    }

    /** @return array{revision: int, states: array<string, array<int, array<string, mixed>>>} */
    private function sourceStates(int $id, string $sourceLocale): array
    {
        $revision = $this->sourceRevision($id, $sourceLocale);

        return ['revision' => $revision, 'states' => $this->statesFor($id, $sourceLocale, $revision)];
    }

    private function workingRevision(int $id, string $locale): int
    {
        if (!$this->def->revisioned) {
            return 0;
        }
        $row = $this->requireLocaleRow($id, $locale);

        return (int) ($row['draft_revision_id'] ?? 0) ?: (int) ($row['published_revision_id'] ?? 0);
    }

    /** @return list<string> fields of the draft still blocked by unreviewed machine text */
    private function blockedFields(int $id, string $locale, int $draft): array
    {
        $blocked = [];
        foreach ($this->statesFor($id, $locale, $draft) as $field => $deltas) {
            foreach ($deltas as $delta => $s) {
                if ('mt' !== $s['origin'] || null !== $s['reviewed_by']) {
                    continue;
                }
                $current = null === $s['source_locale'] ? null
                    : ($this->sourceStates($id, (string) $s['source_locale'])['states'][$field][$delta]['value_hash'] ?? null);
                if (null === $s['override_hash'] || $s['override_hash'] !== $current) {
                    $blocked[] = "{$field}#{$delta}";
                }
            }
        }

        return $blocked;
    }

    /**
     * Unreviewed machine text in the given revisions whose override (if any) no longer matches
     * the current source. One statement for any number of entities and locales.
     *
     * @param list<int> $ids
     * @param list<int> $revisions
     * @return list<array<string, mixed>>
     */
    private function unreviewedMachineText(array $ids, array $revisions): array
    {
        $s = $this->sql->shared('field_state');
        $l = $this->sql->t($this->def->localeTable());
        $owner = $this->def->ownerColumn();
        $scope = 't.module = ' . $this->sql->q($this->def->module) . ' AND t.entity = ' . $this->sql->q($this->def->entity);
        $sourceRevision = $this->def->revisioned ? 'COALESCE(sl.published_revision_id, sl.draft_revision_id, 0)' : '0';

        return $this->sql->rows("SELECT t.entity_id, t.locale, t.field, t.delta FROM {$s} t"
            . " LEFT JOIN {$l} sl ON sl.{$owner} = t.entity_id AND sl.locale = t.source_locale"
            . " LEFT JOIN {$s} src ON src.module = t.module AND src.entity = t.entity AND src.entity_id = t.entity_id"
            . " AND src.locale = t.source_locale AND src.revision_id = {$sourceRevision} AND src.field = t.field AND src.delta = t.delta"
            . " WHERE {$scope} AND t.entity_id IN " . $this->sql->inInt($ids) . ' AND t.revision_id IN ' . $this->sql->inInt($revisions)
            . " AND t.origin = 'mt' AND t.reviewed_by IS NULL AND (t.override_hash IS NULL OR NOT (t.override_hash <=> src.value_hash))");
    }

    /**
     * @param list<int> $owners revision ids (revisioned) or locale row ids
     * @return array<string, array<int, list<string>>> field => owner => lines
     */
    private function linesFor(array $owners): array
    {
        $out = [];
        $key = $this->def->revisioned ? 'revision_id' : 'locale_id';
        foreach ($this->def->multiValue as $field => $child) {
            foreach ($this->sql->rows("SELECT {$key} AS owner, value FROM " . $this->sql->t($child) . " WHERE {$key} IN "
                . $this->sql->inInt($owners) . ' ORDER BY delta') as $r) {
                $out[$field][(int) $r['owner']][] = (string) $r['value'];
            }
        }

        return $out;
    }

    private function valueAt(int $id, string $locale, int $revision, string $field, int $delta): ?string
    {
        if (isset($this->def->multiValue[$field])) {
            $row = $this->sql->one('SELECT value FROM ' . $this->sql->t($this->def->multiValue[$field])
                . ($this->def->revisioned ? " WHERE revision_id = {$revision}" : ' WHERE locale_id = ' . (int) ($this->localeRow($id, $locale)['id'] ?? 0))
                . " AND delta = {$delta}");

            return null === $row ? null : (string) $row['value'];
        }
        $row = $this->def->revisioned
            ? $this->sql->one("SELECT {$field} FROM " . $this->sql->t($this->def->revisionTable()) . " WHERE id = {$revision}")
            : $this->localeRow($id, $locale);

        return null === ($row[$field] ?? null) ? null : (string) $row[$field];
    }

    private function stateKey(int $id, string $locale, int $revision): string
    {
        return 'module = ' . $this->sql->q($this->def->module) . ' AND entity = ' . $this->sql->q($this->def->entity)
            . " AND entity_id = {$id} AND locale = " . $this->sql->q($locale) . " AND revision_id = {$revision}";
    }

    private function log(int $id, string $locale, int $revision, string $from, string $to, int $actor, int $now): void
    {
        $this->sql->exec('INSERT INTO ' . $this->sql->shared('workflow_log')
            . ' (module, entity, entity_id, locale, revision_id, from_state, to_state, actor_id, created_at) VALUES ('
            . $this->sql->q($this->def->module) . ', ' . $this->sql->q($this->def->entity) . ", {$id}, " . $this->sql->q($locale)
            . ", {$revision}, " . $this->sql->q($from) . ', ' . $this->sql->q($to) . ", {$actor}, {$now})");
    }
}
