<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Application;

use XoopsModules\Umami\{
    I18n\LocaleResolver,
    Infrastructure\ContentRepository,
    Media\ImageVariantGenerator,
    Presentation\Url,
    Translation\LocaleChain,
    Translation\SlugRegistry,
    Translation\Sql
};

/**
 * Administration of Umami's media, taxonomy terms and promo blocks on the translation layer.
 *
 * These entities are not revisioned: a save is live at once. Every locale has its own lock,
 * and only fields whose value changed are written, so an omitted or untouched field keeps
 * its text and its staleness mark.
 */
final class AdminDataService
{
    /** entity => [base table, primary key, locale table, locale foreign key] */
    private const TABLES = [
        'media' => ['umami_media', 'id', 'umami_media_locale', 'media_id'],
        'term' => ['umami_terms', 'term_id', 'umami_term_locale', 'term_id'],
        'block' => ['umami_block', 'id', 'umami_block_locale', 'block_id'],
    ];

    private const TEXT = [
        'media' => ['title', 'alt'],
        'term' => ['name'],
        'block' => ['title', 'summary', 'link_label', 'copyright'],
    ];

    private readonly Sql $sql;
    private readonly ContentRepository $repository;

    /** @param Sql|null $sql injected by tests to run on an isolated schema */
    public function __construct(\XoopsMySQLDatabase $db, ?Sql $sql = null)
    {
        $this->sql = $sql ?? Sql::forSite($db, \XoopsModules\Umami\Helper::SHARED_TABLES);
        $this->repository = new ContentRepository($db, $this->sql);
    }

    /** @return list<array{locale: string, label: string, direction: string, tag: string}> configured locales with their BCP 47 tag */
    public static function locales(): array
    {
        return array_map(static fn (array $o): array => $o + ['tag' => LocaleChain::canonical($o['locale'])], LocaleResolver::options());
    }

    // ------------------------------------------------------------------ media

    /** @return list<array<string, mixed>> every image, or one page of them when $limit > 0 */
    public function media(int $limit = 0, int $offset = 0): array
    {
        $rows = $this->sql->rows('SELECT * FROM ' . $this->sql->t('umami_media') . ' ORDER BY id' . self::page($limit, $offset));

        return $this->withTitles('media', $rows, 'id', 'title', static fn (array $r): array => ['image_url' => Url::asset((string) $r['file_name'])]);
    }

    /** Number of media, term or block rows, for paging. */
    public function count(string $entity): int
    {
        return (int) ($this->sql->one('SELECT COUNT(*) AS n FROM ' . $this->sql->t(self::TABLES[$entity][0]))['n'] ?? 0);
    }

    /**
     * Removes an image and its translations; content and promos that used it lose the image.
     * ponytail: the uploaded file and its variants stay on disk; sweep uploads/umami if space matters.
     */
    public function deleteMedia(int $id): void
    {
        $this->mediaItem($id) ?? throw new \RuntimeException('The image no longer exists.');
        $this->purge('media', $id, array_map(fn (string $t): string => 'UPDATE ' . $this->sql->t($t) . " SET image_id = NULL WHERE image_id = {$id}",
            ['umami_recipe', 'umami_article', 'umami_page', 'umami_block']));
    }

    /** @return array<string, mixed>|null */
    public function mediaItem(int $id): ?array
    {
        $row = $this->sql->one('SELECT * FROM ' . $this->sql->t('umami_media') . " WHERE id = {$id}");

        return null === $row ? null : $this->withTranslations('media', $id, $row);
    }

    /**
     * @param array<string, mixed>      $fields author_name, {title|alt}_{tag}, lock_{tag}
     * @param array<string, mixed>|null $upload
     */
    public function saveMedia(int $id, array $fields, ?array $upload, int $actor): int
    {
        $existing = $id > 0 ? ($this->mediaItem($id) ?? throw new \RuntimeException('The image no longer exists.')) : null;
        $file = null;
        if (is_array($upload) && UPLOAD_ERR_NO_FILE !== (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE)) {
            $file = $this->storeUpload($upload);
        }
        if (null === $existing && null === $file) {
            throw new \InvalidArgumentException('Select an image file.');
        }
        $text = $this->submitted('media', $fields, static fn (string $f, string $v): string => 'alt' === $f ? mb_substr(trim(strip_tags($v)), 0, 500) : mb_substr(trim($v), 0, 255));
        if (null === $existing && [] === array_filter($text, static fn (array $t): bool => '' !== ($t['alt'] ?? ''))) {
            throw new \InvalidArgumentException('At least one localized alternative text is required.');
        }
        $shared = ['author_name' => mb_substr(trim((string) ($fields['author_name'] ?? '')), 0, 255)];
        if (null !== $file) {
            [$shared['file_name'], $shared['mime_type'], $shared['width'], $shared['height']] = $file;
        }

        return $this->sql->transaction(function () use ($id, $shared, $text, $fields, $actor): int {
            $store = $this->repository->store('media');
            if (0 === $id) {
                $id = $store->create($shared + ['created_at' => time()]);
            } else {
                $this->update('umami_media', 'id', $id, $shared);
            }
            $this->saveText('media', $id, $text, $fields, $actor);

            return $id;
        });
    }

    // ------------------------------------------------------------------ taxonomy

    /** @return list<array<string, mixed>> every term, or one page of them when $limit > 0 */
    public function terms(int $limit = 0, int $offset = 0): array
    {
        $rows = $this->sql->rows('SELECT t.term_id AS id, x.name AS vocabulary, t.weight FROM ' . $this->sql->t('umami_terms') . ' t JOIN '
            . $this->sql->t('umami_taxonomies') . ' x ON x.taxonomy_id = t.taxonomy_id ORDER BY x.name, t.weight, t.term_id' . self::page($limit, $offset));

        return $this->withTitles('term', $rows, 'id', 'name');
    }

    /** @return array<string, mixed>|null */
    public function term(int $id): ?array
    {
        $row = $this->sql->one('SELECT t.term_id AS id, x.name AS vocabulary, t.weight FROM ' . $this->sql->t('umami_terms') . ' t JOIN '
            . $this->sql->t('umami_taxonomies') . " x ON x.taxonomy_id = t.taxonomy_id WHERE t.term_id = {$id}");
        if (null === $row) {
            return null;
        }
        $row = $this->withTranslations('term', $id, $row);
        foreach ($this->sql->rows('SELECT locale, slug FROM ' . $this->sql->shared('slug') . " WHERE module = 'umami' AND entity_type = 'term'"
            . " AND entity_id = {$id} AND is_canonical = 1") as $s) {
            $row['translations'][(string) $s['locale']]['slug'] = (string) $s['slug'];
        }

        return $row;
    }

    /** @param array<string, mixed> $fields vocabulary, weight, {name|slug}_{tag}, lock_{tag} */
    public function saveTerm(int $id, array $fields, int $actor): int
    {
        $existing = $id > 0 ? ($this->term($id) ?? throw new \RuntimeException('The term no longer exists.')) : null;
        $vocabulary = (string) ($fields['vocabulary'] ?? 'tags');
        if (!in_array($vocabulary, ['recipe_category', 'tags'], true)) {
            throw new \InvalidArgumentException('Invalid vocabulary.');
        }
        $text = $this->submitted('term', $fields, static fn (string $f, string $v): string => mb_substr(trim(strip_tags($v)), 0, 255));
        if (null === $existing && [] === array_filter($text, static fn (array $t): bool => '' !== ($t['name'] ?? ''))) {
            throw new \InvalidArgumentException('At least one translated term name is required.');
        }

        return $this->sql->transaction(function () use ($id, $existing, $vocabulary, $text, $fields, $actor): int {
            $taxonomy = (int) ($this->sql->one('SELECT taxonomy_id FROM ' . $this->sql->t('umami_taxonomies') . ' WHERE name = ' . $this->sql->q($vocabulary)
                . " AND module = 'umami'")['taxonomy_id'] ?? 0) ?: $this->sql->insert('INSERT INTO ' . $this->sql->t('umami_taxonomies')
                . ' (name, label, module, hierarchical, created_at) VALUES (' . $this->sql->q($vocabulary) . ', '
                . $this->sql->q(ucwords(str_replace('_', ' ', $vocabulary))) . ", 'umami', 0, " . time() . ')');
            $shared = ['taxonomy_id' => $taxonomy, 'weight' => (int) ($fields['weight'] ?? 0)];
            if (0 === $id) {
                $id = $this->repository->store('term')->create($shared);
            } else {
                $this->update('umami_terms', 'term_id', $id, $shared);
            }
            $this->saveText('term', $id, $text, $fields, $actor);
            $slugs = new SlugRegistry($this->sql);
            foreach (self::locales() as $locale) {
                $tag = $locale['tag'];
                $current = (string) ($existing['translations'][$tag]['slug'] ?? '');
                $slug = ContentEditor::slugify(array_key_exists('slug_' . $tag, $fields) ? (string) $fields['slug_' . $tag] : $current);
                if ('' === $slug && '' !== ($text[$tag]['name'] ?? '')) {
                    $slug = ContentEditor::slugify($text[$tag]['name']);
                }
                if ('' !== $slug && $slug !== $current) {
                    $slugs->publish('umami', 'term', $id, $tag, $slug, time());
                }
            }

            return $id;
        });
    }

    // ------------------------------------------------------------------ promos

    /** @return list<array<string, mixed>> every promo, or one page of them when $limit > 0 */
    public function promos(int $limit = 0, int $offset = 0): array
    {
        $rows = $this->sql->rows('SELECT * FROM ' . $this->sql->t('umami_block') . ' ORDER BY block_key' . self::page($limit, $offset));

        return $this->withTitles('block', $rows, 'id', 'title');
    }

    /** @return array<string, mixed>|null */
    public function promo(int $id): ?array
    {
        $row = $this->sql->one('SELECT * FROM ' . $this->sql->t('umami_block') . " WHERE id = {$id}");

        return null === $row ? null : $this->withTranslations('block', $id, $row);
    }

    /** @param array<string, mixed> $fields promo_key, promo_type, target_content_id, image_id, {title|summary|link_label|copyright}_{tag}, lock_{tag} */
    public function savePromo(int $id, array $fields, int $actor): int
    {
        if ($id > 0 && null === $this->promo($id)) {
            throw new \RuntimeException('The promo no longer exists.');
        }
        $key = trim(preg_replace('/[^a-z0-9_]+/', '_', mb_strtolower(trim((string) ($fields['promo_key'] ?? '')))) ?? '', '_');
        if ('' === $key) {
            throw new \InvalidArgumentException('A promo key is required.');
        }
        $target = max(0, (int) ($fields['target_content_id'] ?? 0));
        $targetType = $target > 0 ? ($this->sql->one('SELECT type FROM ' . $this->sql->t('umami_item') . " WHERE id = {$target}")['type'] ?? null) : null;
        if ($target > 0 && null === $targetType) {
            throw new \InvalidArgumentException('The promo target does not exist.');
        }
        $image = max(0, (int) ($fields['image_id'] ?? 0));
        $shared = ['block_key' => $key, 'block_type' => mb_substr(trim(preg_replace('/[^a-z0-9_]+/', '_', mb_strtolower((string) ($fields['promo_type'] ?? 'banner'))) ?? '', '_'), 0, 32),
            'target_type' => $targetType ?? '', 'target_id' => $targetType ? $target : null, 'image_id' => $image > 0 ? $image : null];
        // Promo summaries are rich text: the canonicaliser purifies them on write.
        $text = $this->submitted('block', $fields, static fn (string $f, string $v): string => 'summary' === $f ? $v : mb_substr(trim(strip_tags($v)), 0, 255));

        return $this->sql->transaction(function () use ($id, $shared, $text, $fields, $actor): int {
            if (0 === $id) {
                $id = $this->repository->store('block')->create($shared + ['created_at' => time()]);
            } else {
                $this->update('umami_block', 'id', $id, $shared);
            }
            $this->saveText('block', $id, $text, $fields, $actor);

            return $id;
        });
    }

    // ------------------------------------------------------------------ internals

    /**
     * Submitted text per locale; a field absent from the request is left out, never blanked.
     *
     * @param array<string, mixed> $fields
     * @return array<string, array<string, string>> tag => field => value
     */
    private function submitted(string $entity, array $fields, callable $clean): array
    {
        $out = [];
        foreach (self::locales() as $locale) {
            foreach (self::TEXT[$entity] as $field) {
                if (array_key_exists($field . '_' . $locale['tag'], $fields)) {
                    $out[$locale['tag']][$field] = $clean($field, (string) $fields[$field . '_' . $locale['tag']]);
                }
            }
        }

        return $out;
    }

    /**
     * @param array<string, array<string, string>> $text
     * @param array<string, mixed>                 $fields for lock_{tag}
     */
    private function saveText(string $entity, int $id, array $text, array $fields, int $actor): void
    {
        $store = $this->repository->store($entity);
        foreach ($text as $tag => $values) {
            $store->saveEdits($id, $tag, $values, (int) ($fields['lock_' . $tag] ?? $store->lockVersion($id, $tag)), $actor, time());
        }
    }

    /** @param array<string, int|string|null> $columns */
    private function update(string $table, string $key, int $id, array $columns): void
    {
        $this->sql->exec('UPDATE ' . $this->sql->t($table) . ' SET ' . implode(', ', array_map(fn (string $c, mixed $v): string => "{$c} = "
            . (null === $v ? 'NULL' : (is_int($v) ? (string) $v : $this->sql->q((string) $v))), array_keys($columns), $columns)) . " WHERE {$key} = {$id}");
    }

    /**
     * Admin lists show each row's text in the admin's language, falling back along the chain.
     *
     * @param list<array<string, mixed>> $rows
     * @return list<array<string, mixed>>
     */
    private function withTitles(string $entity, array $rows, string $idColumn, string $field, ?callable $extra = null): array
    {
        $ids = array_map(static fn (array $r): int => (int) $r[$idColumn], $rows);
        $text = [] === $ids ? [] : $this->repository->store($entity)->findWorking($ids, $this->repository->chain());
        foreach ($rows as &$row) {
            $row[$field] = (string) ($text[(int) $row[$idColumn]]['fields'][$field] ?? '');
            $row += null === $extra ? [] : $extra($row);
        }
        unset($row);

        return $rows;
    }

    /**
     * Each configured locale's own text (no fallback) and lock version.
     *
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function withTranslations(string $entity, int $id, array $row): array
    {
        $store = $this->repository->store($entity);
        $row['translations'] = [];
        $row['locks'] = [];
        foreach (self::locales() as $locale) {
            $tag = $locale['tag'];
            $fields = $store->findWorking([$id], [$tag])[$id]['fields'] ?? [];
            $row['translations'][$tag] = array_map(static fn ($v): string => (string) $v, array_intersect_key($fields, array_flip(self::TEXT[$entity])));
            $row['locks'][$tag] = $store->lockVersion($id, $tag);
        }

        return $row;
    }

    /** @param array<string, mixed> $upload @return array{string, string, int, int} */
    private function storeUpload(array $upload): array
    {
        if (UPLOAD_ERR_OK !== (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE) || !is_uploaded_file((string) ($upload['tmp_name'] ?? ''))) {
            throw new \RuntimeException('The image upload did not complete.');
        }
        if ((int) ($upload['size'] ?? 0) > 8 * 1024 * 1024) {
            throw new \RuntimeException('The image exceeds the 8 MB limit.');
        }
        $tmp = (string) $upload['tmp_name'];
        $info = @getimagesize($tmp);
        if (!is_array($info)) {
            throw new \RuntimeException('The upload is not a readable image.');
        }
        $mime = (string) ($info['mime'] ?? '');
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        if (!isset($extensions[$mime])) {
            throw new \RuntimeException('Only JPEG, PNG, WebP and GIF images are accepted.');
        }
        $directory = XOOPS_UPLOAD_PATH . '/umami';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new \RuntimeException('The Umami upload directory is unavailable.');
        }
        $base = preg_replace('/[^a-z0-9-]+/', '-', mb_strtolower(pathinfo((string) ($upload['name'] ?? 'image'), PATHINFO_FILENAME))) ?? 'image';
        $base = trim($base, '-') ?: 'image';
        $name = $base . '-' . bin2hex(random_bytes(6)) . '.' . $extensions[$mime];
        if (!move_uploaded_file($tmp, $directory . '/' . $name)) {
            throw new \RuntimeException('The uploaded image could not be stored.');
        }
        ImageVariantGenerator::generate($directory . '/' . $name, 'uploads/umami/' . $name);

        return ['uploads/umami/' . $name, $mime, (int) $info[0], (int) $info[1]];
    }

    // ------------------------------------------------------------------ delete

    /** Removes a term with its names and slugs; content loses the tag and child terms move to the top level. */
    public function deleteTerm(int $id): void
    {
        $this->term($id) ?? throw new \RuntimeException('The term no longer exists.');
        $this->purge('term', $id, [
            'DELETE FROM ' . $this->sql->t('umami_term_items') . " WHERE term_id = {$id}",
            'UPDATE ' . $this->sql->t('umami_terms') . " SET parent_id = 0 WHERE parent_id = {$id}",
        ]);
    }

    /** Removes a promo in every locale; a block configured with its key then renders nothing. */
    public function deletePromo(int $id): void
    {
        $this->promo($id) ?? throw new \RuntimeException('The promo no longer exists.');
        $this->purge('block', $id);
    }

    /**
     * Deletes one non-revisioned entity with its locale rows, field states and slugs, after the
     * entity-specific $first statements, in one transaction.
     *
     * @param list<string> $first
     */
    private function purge(string $entity, int $id, array $first = []): void
    {
        [$table, $pk, $localeTable, $fk] = self::TABLES[$entity];
        $this->sql->transaction(function () use ($entity, $id, $first, $table, $pk, $localeTable, $fk): void {
            foreach ([...$first,
                'DELETE FROM ' . $this->sql->shared('field_state') . " WHERE module = 'umami' AND entity = '{$entity}' AND entity_id = {$id}",
                'DELETE FROM ' . $this->sql->shared('slug') . " WHERE module = 'umami' AND entity_type = '{$entity}' AND entity_id = {$id}",
                'DELETE FROM ' . $this->sql->t($localeTable) . " WHERE {$fk} = {$id}",
                'DELETE FROM ' . $this->sql->t($table) . " WHERE {$pk} = {$id}",
            ] as $statement) {
                $this->sql->exec($statement);
            }
        });
    }

    private static function page(int $limit, int $offset): string
    {
        return $limit > 0 ? ' LIMIT ' . max(0, $offset) . ', ' . $limit : '';
    }
}
