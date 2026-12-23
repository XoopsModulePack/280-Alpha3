<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Application;

use XoopsModules\Umami\{
    I18n\LocaleResolver,
    Infrastructure\ContentRepository,
    Presentation\Url,
    Translation\EntityDefinition,
    Translation\LocaleChain,
    Translation\SlugRegistry,
    Translation\Sql
};

/**
 * Authoring on the translation layer: one locale per save, with its own lock and workflow.
 *
 * A save writes the draft (and the shared, untranslated fields) in one transaction; publishing
 * runs after it in its own, so a publish refused by the machine-translation gate keeps the draft.
 */
final class ContentEditor
{
    public const TYPES = ['recipe', 'article', 'page'];
    private const STATUS_ORDER = ['mt-unreviewed', 'stale', 'missing', 'orphaned', 'untranslated', 'empty', 'fresh', 'source'];

    private readonly Sql $sql;
    private readonly ContentRepository $repository;
    private readonly SlugRegistry $slugs;

    /** @param Sql|null $sql injected by tests to run on an isolated schema */
    public function __construct(\XoopsMySQLDatabase $db, ?Sql $sql = null, private readonly bool $notify = true)
    {
        $this->sql = $sql ?? Sql::forSite($db, \XoopsModules\Umami\Helper::SHARED_TABLES);
        $this->repository = new ContentRepository($db, $this->sql);
        $this->slugs = new SlugRegistry($this->sql);
    }

    public function repository(): ContentRepository
    {
        return $this->repository;
    }

    public function typeOf(int $id): ?string
    {
        $row = $id > 0 ? $this->sql->one('SELECT type FROM ' . $this->sql->t('umami_item') . " WHERE id = {$id}") : null;

        return null === $row || !in_array($row['type'], self::TYPES, true) ? null : (string) $row['type'];
    }

    /**
     * Everything the edit form shows for one locale of one item.
     *
     * @return array<string, mixed>
     */
    public function form(int $id, string $type, string $locale): array
    {
        $locale = LocaleChain::canonical($locale);
        $store = $this->repository->store($type);
        $base = $id > 0 ? $this->sql->one('SELECT * FROM ' . $this->sql->t("umami_{$type}") . " WHERE id = {$id}") : null;
        $rows = [];
        foreach ($id > 0 ? $this->sql->rows('SELECT * FROM ' . $this->sql->t("umami_{$type}_locale") . " WHERE {$type}_id = {$id}") : [] as $row) {
            $rows[(string) $row['locale']] = $row;
        }
        $source = $id > 0 ? $store->sourceLocale($id) : null;
        $text = ($id > 0 ? ($store->findWorking([$id], [$locale])[$id]['fields'] ?? []) : []) + array_fill_keys([EntityDefinition::class, $type]()->allFields(), null);
        $sourceText = null !== $source && $source !== $locale ? ($store->findWorking([$id], [$source])[$id]['fields'] ?? []) : [];
        $coverage = [];
        foreach ($id > 0 ? $store->coverage($id) : [] as $loc => $fields) {
            foreach ($fields as $field => $deltas) {
                $coverage[$loc][$field] = ['status' => $this->worst($deltas), 'deltas' => $deltas];
            }
        }
        $slug = $id > 0 ? $this->sql->one('SELECT slug FROM ' . $this->sql->shared('slug') . " WHERE module = 'umami' AND entity_type = "
            . $this->sql->q($type) . " AND entity_id = {$id} AND locale = " . $this->sql->q($locale) . ' AND is_canonical = 1') : null;
        $terms = $id > 0 ? array_map('intval', array_column($this->sql->rows('SELECT term_id FROM ' . $this->sql->t('umami_term_items')
            . ' WHERE item_type = ' . $this->sql->q($type) . " AND item_id = {$id}"), 'term_id')) : [];
        $locales = [];
        foreach (LocaleResolver::options() as $option) {
            $tag = LocaleChain::canonical($option['locale']);
            $locales[] = $option + ['tag' => $tag, 'state' => (string) ($rows[$tag]['workflow_state'] ?? 'new'),
                'has_draft' => null !== ($rows[$tag]['draft_revision_id'] ?? null), 'is_source' => $tag === $source];
        }

        return [
            'id' => $id,
            'type' => $type,
            'locale' => $locale,
            'source_locale' => $source,
            'base' => ($base ?? []) + ['author_name' => '', 'promoted' => 0, 'featured' => 0, 'image_id' => null,
                'prep_time' => 0, 'cook_time' => 0, 'servings' => 0, 'difficulty' => 'easy'],
            'state' => (string) ($rows[$locale]['workflow_state'] ?? 'new'),
            'has_draft' => null !== ($rows[$locale]['draft_revision_id'] ?? null),
            'has_published' => null !== ($rows[$locale]['published_revision_id'] ?? null),
            'lock_version' => (int) ($rows[$locale]['lock_version'] ?? 0),
            'text' => $text,
            'source_text' => $sourceText,
            'slug' => (string) ($slug['slug'] ?? ''),
            'term_ids' => $terms,
            'locales' => $locales,
            'fields' => [EntityDefinition::class, $type]()->allFields(),
            'coverage' => $coverage,
        ];
    }

    /**
     * Save one locale's draft and the shared fields; publish it too when asked.
     *
     * @param array{title?: string, summary?: string, body?: string, instructions?: string, ingredients?: list<string>, slug?: string} $text
     * @param array{author_name?: string, promoted?: int, featured?: int, image_id?: int, prep_time?: int, cook_time?: int,
     *              servings?: int, difficulty?: string, term_ids?: list<int>} $shared
     * @return array{id: int, lock_version: int}
     */
    public function save(int $id, string $type, string $locale, array $text, array $shared, int $lockVersion, int $actor, bool $publish, ?int $now = null): array
    {
        if (!in_array($type, self::TYPES, true)) {
            throw new \InvalidArgumentException('Invalid Umami content type.');
        }
        if ($id > 0 && $this->typeOf($id) !== $type) {
            throw new \RuntimeException('The content no longer exists or has another type.');
        }
        $locale = $this->contentLocale($locale);
        $now ??= time();
        $values = ['title' => mb_substr(trim((string) ($text['title'] ?? '')), 0, 255), 'summary' => trim(strip_tags((string) ($text['summary'] ?? '')))];
        if ('' === $values['title']) {
            throw new \InvalidArgumentException('A title is required.');
        }
        if ('recipe' === $type) {
            $values['instructions'] = (string) ($text['instructions'] ?? '');
            $values['ingredients'] = array_values(array_filter(array_map(static fn ($l): string => trim(strip_tags((string) $l)), (array) ($text['ingredients'] ?? [])),
                static fn (string $l): bool => '' !== $l));
        } else {
            $values['body'] = (string) ($text['body'] ?? '');
        }
        $slug = self::slugify((string) ($text['slug'] ?? ''));
        $isNew = 0 === $id;

        // ponytail: shared (untranslated) columns are last-writer-wins; only the locale text is locked. Add a base-row lock_version if two editors fight over them.
        [$id, $lockVersion] = $this->sql->transaction(function () use ($id, $type, $locale, $values, $shared, $lockVersion, $actor, $now, $slug): array {
            $columns = $this->sharedColumns($type, $shared);
            $store = $this->repository->store($type);
            if (0 === $id) {
                $id = $store->create($columns + ['owner_id' => max(1, $actor), 'created_at' => $now, 'updated_at' => $now]);
            } else {
                $this->sql->exec('UPDATE ' . $this->sql->t("umami_{$type}") . ' SET ' . implode(', ', array_map(fn (string $c, mixed $v): string => "{$c} = "
                    . (null === $v ? 'NULL' : (is_int($v) ? (string) $v : $this->sql->q((string) $v))), array_keys($columns), $columns)) . ", updated_at = {$now} WHERE id = {$id}");
            }
            if (array_key_exists('term_ids', $shared)) {
                $this->replaceTerms($type, $id, (array) $shared['term_ids'], $now);
            }
            $lockVersion = $store->saveEdits($id, $locale, $values, $lockVersion, $actor, $now);
            if ('' !== $slug) {
                $this->slugs->publish('umami', $type, $id, $locale, $slug, $now);
            }

            return [$id, $lockVersion];
        });
        if ($publish) {
            $lockVersion = $this->publish($id, $locale, $lockVersion, $actor, $now, $isNew);
        }

        return ['id' => $id, 'lock_version' => $lockVersion];
    }

    /** @return int the new lock version */
    public function publish(int $id, string $locale, int $lockVersion, int $actor, ?int $now = null, bool $isNew = false): int
    {
        $type = $this->typeOf($id) ?? throw new \RuntimeException('The content no longer exists.');
        $locale = $this->contentLocale($locale);
        $now ??= time();
        $hasSlug = null !== $this->sql->one('SELECT id FROM ' . $this->sql->shared('slug') . " WHERE module = 'umami' AND entity_type = "
            . $this->sql->q($type) . " AND entity_id = {$id} AND locale = " . $this->sql->q($locale) . ' AND is_canonical = 1');
        $slug = null;
        if (!$hasSlug) {
            $title = (string) ($this->repository->store($type)->findWorking([$id], [$locale])[$id]['fields']['title'] ?? '');
            $slug = self::slugify($title) ?: "{$type}-{$id}";
            if (null !== ($taken = $this->slugs->resolve($slug, $locale, 'umami', $type)) && $taken['entity_id'] !== $id) {
                $slug .= "-{$id}";
            }
        }
        $lockVersion = $this->repository->store($type)->publish($id, $locale, $lockVersion, $actor, $now, $slug);
        $this->afterPublish($id, $type, $locale, $isNew);

        return $lockVersion;
    }

    /**
     * archive | restore | discard on one locale.
     *
     * @return int the new lock version
     */
    public function transition(int $id, string $locale, string $op, int $lockVersion, int $actor, ?int $now = null): int
    {
        $type = $this->typeOf($id) ?? throw new \RuntimeException('The content no longer exists.');
        $store = $this->repository->store($type);
        $locale = $this->contentLocale($locale);
        $now ??= time();

        return match ($op) {
            'archive' => $store->archive($id, $locale, $lockVersion, $actor, $now),
            'restore' => $store->restore($id, $locale, $lockVersion, $actor, $now),
            'discard' => $store->discardDraft($id, $locale, $lockVersion, $actor, $now),
            default => throw new \InvalidArgumentException('Unknown workflow action.'),
        };
    }

    /**
     * Removes an item in every locale: revisions, ingredients, term links, slugs, field states and
     * workflow history. Promos that pointed at it lose their target. Comments and notifications
     * are core tables and stay with the caller.
     */
    public function delete(int $id): void
    {
        $type = $this->typeOf($id) ?? throw new \RuntimeException('The content no longer exists.');
        $this->sql->transaction(function () use ($id, $type): void {
            $t = $this->sql->t(...);
            $q = $this->sql->q($type);
            $revisions = 'SELECT id FROM ' . $t("umami_{$type}_revision") . ' WHERE locale_id IN (SELECT id FROM ' . $t("umami_{$type}_locale") . " WHERE {$type}_id = {$id})";
            if ('recipe' === $type) {
                $this->sql->exec('DELETE FROM ' . $t('umami_recipe_ingredient') . " WHERE revision_id IN ({$revisions})");
            }
            $this->sql->exec('DELETE FROM ' . $t("umami_{$type}_revision") . ' WHERE locale_id IN (SELECT id FROM ' . $t("umami_{$type}_locale") . " WHERE {$type}_id = {$id})");
            $this->sql->exec('DELETE FROM ' . $t("umami_{$type}_locale") . " WHERE {$type}_id = {$id}");
            $this->sql->exec('DELETE FROM ' . $t("umami_{$type}") . " WHERE id = {$id}");
            $this->sql->exec('DELETE FROM ' . $t('umami_item') . " WHERE id = {$id}");
            $this->sql->exec('DELETE FROM ' . $t('umami_term_items') . " WHERE item_type = {$q} AND item_id = {$id}");
            $this->sql->exec('DELETE FROM ' . $this->sql->shared('slug') . " WHERE module = 'umami' AND entity_type = {$q} AND entity_id = {$id}");
            foreach (['field_state', 'workflow_log'] as $service) {
                $this->sql->exec('DELETE FROM ' . $this->sql->shared($service) . " WHERE module = 'umami' AND entity = {$q} AND entity_id = {$id}");
            }
            $this->sql->exec('UPDATE ' . $t('umami_block') . " SET target_type = '', target_id = NULL WHERE target_type = {$q} AND target_id = {$id}");
        });
    }

    /**
     * Coverage-grid actions on one field of one locale: review | override (every unreviewed
     * machine line of the field) or confirm (a stale field is still accurate).
     */
    public function fieldAction(int $id, string $locale, string $field, string $action, int $lockVersion, int $actor, ?int $now = null): void
    {
        $type = $this->typeOf($id) ?? throw new \RuntimeException('The content no longer exists.');
        $store = $this->repository->store($type);
        $locale = $this->contentLocale($locale);
        $now ??= time();
        if ('confirm' === $action) {
            $store->confirm($id, $locale, $field, $lockVersion, $actor, $now);

            return;
        }
        if (!in_array($action, ['review', 'override'], true)) {
            throw new \InvalidArgumentException('Unknown field action.');
        }
        foreach ($store->coverage($id)[$locale][$field] ?? [] as $delta => $status) {
            if ('mt-unreviewed' === $status) {
                'review' === $action ? $store->review($id, $locale, $field, $delta, $actor, $now) : $store->override($id, $locale, $field, $delta, $actor, $now);
            }
        }
    }

    /** A configured content locale, in BCP 47 form; anything else is refused. */
    public function contentLocale(string $locale): string
    {
        $tag = LocaleChain::canonical($locale);
        foreach (LocaleResolver::configured() as $configured) {
            if (LocaleChain::canonical($configured) === $tag) {
                return $tag;
            }
        }
        throw new \InvalidArgumentException("{$locale} is not a content locale of this site.");
    }

    public static function slugify(string $text): string
    {
        return mb_substr(trim(mb_strtolower(preg_replace('/[^\pL\pN]+/u', '-', trim($text)) ?? ''), '-'), 0, 191);
    }

    /** @param array<int, string> $deltas delta => status */
    private function worst(array $deltas): string
    {
        $rank = array_flip(self::STATUS_ORDER);
        usort($deltas, static fn (string $a, string $b): int => ($rank[$a] ?? 99) <=> ($rank[$b] ?? 99));

        return (string) ($deltas[0] ?? 'empty');
    }

    /**
     * @param array<string, mixed> $shared
     * @return array<string, int|string|null>
     */
    private function sharedColumns(string $type, array $shared): array
    {
        $image = (int) ($shared['image_id'] ?? 0);
        $columns = ['author_name' => mb_substr(trim((string) ($shared['author_name'] ?? '')), 0, 255),
            'promoted' => (int) !empty($shared['promoted']), 'featured' => (int) !empty($shared['featured']), 'image_id' => $image > 0 ? $image : null];
        if ('recipe' === $type) {
            $difficulty = (string) ($shared['difficulty'] ?? 'easy');
            $columns += ['prep_time' => max(0, min(1440, (int) ($shared['prep_time'] ?? 0))), 'cook_time' => max(0, min(1440, (int) ($shared['cook_time'] ?? 0))),
                'servings' => max(0, min(999, (int) ($shared['servings'] ?? 0))), 'difficulty' => in_array($difficulty, ['easy', 'medium', 'hard'], true) ? $difficulty : 'easy'];
        }

        return $columns;
    }

    /** @param list<int> $termIds */
    private function replaceTerms(string $type, int $id, array $termIds, int $now): void
    {
        $termIds = array_values(array_unique(array_filter(array_map('intval', $termIds), static fn (int $t): bool => $t > 0)));
        $items = $this->sql->t('umami_term_items');
        $this->sql->exec("DELETE FROM {$items} WHERE item_type = " . $this->sql->q($type) . " AND item_id = {$id}");
        if ([] !== $termIds) {
            $this->sql->exec("INSERT INTO {$items} (term_id, item_type, item_id, created_at) SELECT term_id, " . $this->sql->q($type) . ", {$id}, {$now} FROM "
                . $this->sql->t('umami_terms') . ' WHERE term_id IN ' . $this->sql->inInt($termIds));
        }
        $this->sql->exec('UPDATE ' . $this->sql->t('umami_terms') . " t SET count = (SELECT COUNT(*) FROM {$items} i WHERE i.term_id = t.term_id)");
    }

    private function afterPublish(int $id, string $type, string $locale, bool $isNew): void
    {
        if (!$this->notify) {
            return;
        }
        try {
            $module = $GLOBALS['xoopsModule'] ?? null;
            if (!$module instanceof \XoopsModule || 'umami' !== $module->getVar('dirname')) {
                return;
            }
            if (function_exists('xoops_template_clear_module_cache')) {
                xoops_template_clear_module_cache((int) $module->getVar('mid'));
            }
            $item = $this->repository->findPublished($id, $locale);
            $tags = ['ITEM_NAME' => (string) ($item['title'] ?? ''), 'ITEM_URL' => Url::content(['id' => $id, 'type' => $type])];
            /** @var \XoopsNotificationHandler $notifications */
            $notifications = xoops_getHandler('notification');
            $isNew ? $notifications->triggerEvent('global', 0, 'new_content', $tags) : $notifications->triggerEvent('content', $id, 'content_updated', $tags);
        } catch (\Throwable $exception) {
            if (isset($GLOBALS['xoopsLogger']) && is_object($GLOBALS['xoopsLogger'])) {
                $GLOBALS['xoopsLogger']->addExtra('Umami post-publish integration', $exception->getMessage());
            }
        }
    }
}
