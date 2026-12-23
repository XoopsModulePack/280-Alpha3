<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Infrastructure;

use XoopsModules\Umami\{
    I18n\LocaleResolver,
    Presentation\Url,
    Translation\Canonicalizer,
    Translation\EntityDefinition,
    Translation\LocaleChain,
    Translation\SlugRegistry,
    Translation\Sql,
    Translation\TranslatableStore
};

/**
 * Read model for the Umami public site and dashboard, on the translation layer.
 *
 * Same public methods and row shapes as before the layer, so pages, blocks, search,
 * comments and templates are unchanged. Public reads use published revisions only,
 * field by field along the locale chain; unreviewed machine text is never returned.
 * Queries are batched per content type, so cost does not grow with the number of locales.
 */
final class ContentRepository
{
    private const TYPES = ['recipe', 'article', 'page'];

    private readonly Sql $sql;

    /** @var array<string, TranslatableStore> */
    private array $stores = [];

    /** @var array<string, list<string>> */
    private array $chains = [];

    /** @param Sql|null $sql injected by tests to run on an isolated schema */
    public function __construct(private readonly \XoopsMySQLDatabase $db, ?Sql $sql = null)
    {
        $this->sql = $sql ?? Sql::forSite($db, \XoopsModules\Umami\Helper::SHARED_TABLES);
        $canon = new Canonicalizer();
        $slugs = new SlugRegistry($this->sql);
        foreach ([...self::TYPES, 'media', 'block', 'term'] as $entity) {
            $this->stores[$entity] = new TranslatableStore($this->sql, [EntityDefinition::class, $entity](), $canon, $slugs);
        }
    }

    public function store(string $entity): TranslatableStore
    {
        return $this->stores[$entity];
    }

    /** @return list<string> BCP 47 chain: requested -> registry fallback_tag hops -> module fallback -> en */
    public function chain(?string $locale = null): array
    {
        $requested = LocaleResolver::normalize($locale ?? LocaleResolver::current());
        if (isset($this->chains[$requested])) {
            return $this->chains[$requested];
        }
        $chain = array_map([LocaleChain::class, 'canonical'], LocaleResolver::fallbackChain($requested));
        try {
            $registry = new \Xmf\I18n\Xoops\Registry\LocaleRegistry($this->db);
            if ($registry->isAvailable()) {
                $chain = array_values(array_unique([...LocaleChain::fromRegistry($registry, LocaleResolver::fallback())->for($requested), ...$chain]));
            }
        } catch (\Throwable) {
            // registry unavailable: the module chain above still ends at English
        }

        return $this->chains[$requested] = $chain;
    }

    /** @return list<array<string, mixed>> */
    public function published(string $type = '', int $limit = 12, int $offset = 0, ?string $locale = null, ?int $termId = null, ?int $ownerId = null): array
    {
        $chain = $this->chain($locale);
        $refs = $this->sql->rows($this->listing($type, $chain, $termId, $ownerId)
            . ' ORDER BY featured DESC, promoted DESC, published_at DESC, id DESC LIMIT ' . max(0, $offset) . ', ' . max(1, min(100, $limit)));

        return $this->hydrate($refs, $chain, $locale, false);
    }

    /** @return list<array<string, mixed>> */
    public function featured(int $limit = 1, ?string $locale = null): array
    {
        return array_slice(array_values(array_filter($this->published('', 50, 0, $locale), static fn (array $r): bool => 1 === (int) $r['featured'])), 0, $limit);
    }

    /** @return list<array<string, mixed>> */
    public function promoted(int $limit = 4, ?string $locale = null): array
    {
        return array_slice(array_values(array_filter($this->published('', 50, 0, $locale), static fn (array $r): bool => 1 === (int) $r['promoted'])), 0, $limit);
    }

    /** @return array<string, mixed>|null */
    public function findPublished(int $id, ?string $locale = null): ?array
    {
        $type = $this->typeOf($id);
        if (null === $type) {
            return null;
        }
        $chain = $this->chain($locale);
        $published = $this->sql->one('SELECT id FROM ' . $this->sql->t("umami_{$type}_locale") . " WHERE {$type}_id = {$id}"
            . ' AND published_revision_id IS NOT NULL AND locale IN ' . $this->sql->in($chain) . ' LIMIT 1');

        return null === $published ? null : ($this->hydrate([['id' => $id, 'type' => $type]], $chain, $locale, true, false)[0] ?? null);
    }

    /** Preview: the working copy (draft, else published), for editors only. */
    public function findCurrent(int $id, ?string $locale = null): ?array
    {
        $type = $this->typeOf($id);

        return null === $type ? null : ($this->hydrate([['id' => $id, 'type' => $type]], $this->chain($locale), $locale, true, true)[0] ?? null);
    }

    /** @return list<array<string, mixed>> */
    public function adminList(string $state = '', string $type = '', int $limit = 50, int $offset = 0, ?string $locale = null, ?int $ownerId = null): array
    {
        $union = $this->adminUnion($state, $type, $ownerId);
        if (null === $union) {
            return [];
        }
        $refs = $this->sql->rows($union . ' ORDER BY updated_at DESC, id DESC LIMIT ' . max(0, $offset) . ', ' . max(1, min(200, $limit)));

        return $this->hydrate($refs, $this->chain($locale), $locale, false, true);
    }

    public function adminCount(string $state = '', string $type = '', ?int $ownerId = null): int
    {
        $union = $this->adminUnion($state, $type, $ownerId);

        return null === $union ? 0 : (int) ($this->sql->one("SELECT COUNT(*) AS n FROM ({$union}) x")['n'] ?? 0);
    }

    /** UNION of (id, type, updated_at) over the requested types, or null when no type qualifies. */
    private function adminUnion(string $state, string $type, ?int $ownerId): ?string
    {
        $parts = [];
        foreach ('' === $type ? self::TYPES : [$type] as $t) {
            if (!in_array($t, self::TYPES, true)) {
                continue;
            }
            $where = [];
            if (in_array($state, ['draft', 'review', 'published', 'archived'], true)) {
                $where[] = 'EXISTS (SELECT 1 FROM ' . $this->sql->t("umami_{$t}_locale") . " x WHERE x.{$t}_id = b.id AND x.workflow_state = " . $this->sql->q($state) . ')';
            }
            if (null !== $ownerId && $ownerId > 0) {
                $where[] = "b.owner_id = {$ownerId}";
            }
            $parts[] = "SELECT b.id, '{$t}' AS type, b.updated_at FROM " . $this->sql->t("umami_{$t}") . ' b' . ([] === $where ? '' : ' WHERE ' . implode(' AND ', $where));
        }

        return [] === $parts ? null : implode(' UNION ALL ', $parts);
    }

    /** @return list<array<string, mixed>> transition history of one item, newest first */
    public function revisions(int $contentId, ?string $locale = null): array
    {
        return $this->sql->rows('SELECT revision_id AS id, entity_id AS content_id, locale, to_state AS state, actor_id, from_state, to_state, created_at AS created FROM '
            . $this->sql->shared('workflow_log') . " WHERE module = 'umami' AND entity_id = " . max(1, $contentId)
            . ' AND entity = (SELECT type FROM ' . $this->sql->t('umami_item') . ' WHERE id = ' . max(1, $contentId) . ')'
            . (null === $locale ? '' : ' AND locale = ' . $this->sql->q(LocaleChain::canonical($locale))) . ' ORDER BY created_at DESC, id DESC');
    }

    public function countPublished(string $type = '', ?int $termId = null): int
    {
        return (int) ($this->sql->one('SELECT COUNT(*) AS n FROM (' . $this->listing($type, $this->chain(), $termId, null) . ') x')['n'] ?? 0);
    }

    /** @return list<array<string, mixed>> id, vocabulary, weight, name, slug */
    public function terms(string $vocabulary = '', ?string $locale = null): array
    {
        $chain = $this->chain($locale);
        $rows = $this->sql->rows('SELECT t.term_id AS id, x.name AS vocabulary, t.weight FROM ' . $this->sql->t('umami_terms') . ' t JOIN '
            . $this->sql->t('umami_taxonomies') . ' x ON x.taxonomy_id = t.taxonomy_id' . ('' === $vocabulary ? '' : ' WHERE x.name = ' . $this->sql->q($vocabulary)));
        $ids = array_map(static fn (array $r): int => (int) $r['id'], $rows);
        $text = $this->stores['term']->findPublished($ids, $chain);
        $slugs = $this->slugs('term', $ids, $chain);
        foreach ($rows as &$row) {
            $row['name'] = (string) ($text[(int) $row['id']]['fields']['name'] ?? '');
            $row['slug'] = $slugs[(int) $row['id']] ?? '';
        }
        unset($row);
        usort($rows, static fn (array $a, array $b): int => [(int) $a['weight'], $a['name']] <=> [(int) $b['weight'], $b['name']]);

        return $rows;
    }

    /** @return array<string, mixed>|null */
    public function term(int $id, ?string $locale = null): ?array
    {
        foreach ($this->terms('', $locale) as $term) {
            if ((int) $term['id'] === $id) {
                return $term;
            }
        }

        return null;
    }

    /** @return array<string, mixed>|null */
    public function promo(string $key, ?string $locale = null): ?array
    {
        $block = $this->sql->one('SELECT * FROM ' . $this->sql->t('umami_block') . ' WHERE block_key = ' . $this->sql->q($key));
        if (null === $block) {
            return null;
        }
        $id = (int) $block['id'];
        $fields = $this->stores['block']->findPublished([$id], $this->chain($locale))[$id]['fields'];
        $image = $this->media(null === $block['image_id'] ? [] : [(int) $block['image_id']], $this->chain($locale))[(int) $block['image_id']] ?? [];
        $row = ['id' => $id, 'promo_key' => (string) $block['block_key'], 'promo_type' => (string) $block['block_type'],
            'target_content_id' => null === $block['target_id'] ? null : (int) $block['target_id'], 'image_id' => $block['image_id'],
            'file_name' => $image['file_name'] ?? '', 'image_width' => $image['image_width'] ?? 0, 'image_height' => $image['image_height'] ?? 0,
            'title' => (string) ($fields['title'] ?? ''), 'summary' => (string) ($fields['summary'] ?? ''),
            'link_label' => (string) ($fields['link_label'] ?? ''), 'copyright_text' => (string) ($fields['copyright'] ?? '')];
        $row['image_url'] = '' !== $row['file_name'] ? Url::asset($row['file_name']) : '';
        $row['image_srcset'] = '' !== $row['file_name'] ? Url::imageSrcset($row['file_name'], (int) $row['image_width']) : '';
        $target = null === $row['target_content_id'] ? null : $this->findPublished((int) $row['target_content_id'], $locale);
        $row['url'] = null === $target ? '' : (string) $target['url'];

        return $row;
    }

    /** @return list<array<string, mixed>> */
    public function search(string $query, int $limit = 20, int $offset = 0, ?string $locale = null, ?int $ownerId = null): array
    {
        $query = trim($query);
        if ('' === $query) {
            return [];
        }
        $chain = $this->chain($locale);
        $like = $this->sql->q('%' . addcslashes($query, '%_\\') . '%');
        $parts = [];
        foreach (self::TYPES as $t) {
            $body = 'recipe' === $t ? 'r.instructions' : 'r.body';
            $parts[] = "SELECT b.id, '{$t}' AS type, MAX(l.published_at) AS published_at FROM " . $this->sql->t("umami_{$t}") . ' b JOIN '
                . $this->sql->t("umami_{$t}_locale") . " l ON l.{$t}_id = b.id AND l.published_revision_id IS NOT NULL AND l.locale IN " . $this->sql->in($chain)
                . ' JOIN ' . $this->sql->t("umami_{$t}_revision") . ' r ON r.id = l.published_revision_id'
                . " WHERE (r.title LIKE {$like} OR r.summary LIKE {$like} OR {$body} LIKE {$like})"
                . (null !== $ownerId && $ownerId > 0 ? " AND b.owner_id = {$ownerId}" : '') . ' GROUP BY b.id';
        }
        // Candidates match somewhere in the chain; a result must match the text a visitor actually
        // sees (per-field fallback), never hidden fallback text behind a translation. Paging applies
        // to that visible set, so every candidate is checked before the offset.
        // ponytail: hydrates every SQL match; a stored per-locale search text is the upgrade if content grows past a few thousand items.
        $candidates = $this->sql->rows(implode(' UNION ALL ', $parts) . ' ORDER BY published_at DESC, id DESC');
        $needle = mb_strtolower($query);
        $visible = array_values(array_filter($this->hydrate($candidates, $chain, $locale, false), static fn (array $row): bool =>
            str_contains(mb_strtolower(strip_tags((string) $row['title'] . "\n" . $row['summary'] . "\n" . $row['body'] . "\n" . ($row['instructions'] ?? ''))), $needle)));

        return array_slice($visible, max(0, $offset), max(1, min(100, $limit)));
    }

    /** @return list<array<string, mixed>> */
    public function mediaCredits(?string $locale = null): array
    {
        $ids = array_map(static fn (array $r): int => (int) $r['id'], $this->sql->rows('SELECT id FROM ' . $this->sql->t('umami_media') . ' WHERE source_id IS NOT NULL'));
        $rows = array_values($this->media($ids, $this->chain($locale)));
        usort($rows, static fn (array $a, array $b): int => strcmp((string) $a['title'], (string) $b['title']));

        return $rows;
    }

    /** @return list<array<string, mixed>> */
    public function byAuthor(string $author, int $limit = 100, ?string $locale = null): array
    {
        $author = trim($author);

        return '' === $author ? [] : array_values(array_filter($this->published('', min(100, $limit), 0, $locale),
            static fn (array $row): bool => 0 === strcasecmp((string) $row['author_name'], $author)));
    }

    /** @return list<array<string, mixed>> */
    public function related(int $contentId, int $limit = 3, ?string $locale = null): array
    {
        $item = $this->findPublished($contentId, $locale);
        if (null === $item) {
            return [];
        }
        $scores = [];
        $items = [];
        foreach ((array) ($item['terms'] ?? []) as $term) {
            foreach ($this->published((string) $item['type'], 100, 0, $locale, (int) $term['id']) as $candidate) {
                if ((int) $candidate['id'] !== $contentId) {
                    $scores[(int) $candidate['id']] = ($scores[(int) $candidate['id']] ?? 0) + 1;
                    $items[(int) $candidate['id']] = $candidate;
                }
            }
        }
        if ([] === $scores) {
            return array_slice(array_values(array_filter($this->published((string) $item['type'], $limit + 1, 0, $locale),
                static fn (array $row): bool => (int) $row['id'] !== $contentId)), 0, $limit);
        }
        arsort($scores);

        return array_slice(array_map(static fn (int $id): array => $items[$id], array_keys($scores)), 0, $limit);
    }

    // ------------------------------------------------------------------ internals

    private function typeOf(int $id): ?string
    {
        if ($id < 1) {
            return null;
        }
        $row = $this->sql->one('SELECT type FROM ' . $this->sql->t('umami_item') . " WHERE id = {$id}");

        return null === $row ? null : (string) $row['type'];
    }

    /** One UNION over the content types: id, type, featured, promoted, latest published_at in the chain. */
    private function listing(string $type, array $chain, ?int $termId, ?int $ownerId): string
    {
        $parts = [];
        foreach ('' === $type ? self::TYPES : [$type] as $t) {
            if (!in_array($t, self::TYPES, true)) {
                continue;
            }
            $parts[] = "SELECT b.id, '{$t}' AS type, b.featured, b.promoted, MAX(l.published_at) AS published_at FROM " . $this->sql->t("umami_{$t}") . ' b JOIN '
                . $this->sql->t("umami_{$t}_locale") . " l ON l.{$t}_id = b.id AND l.published_revision_id IS NOT NULL AND l.locale IN " . $this->sql->in($chain)
                . (null !== $termId && $termId > 0 ? ' JOIN ' . $this->sql->t('umami_term_items') . " ti ON ti.item_type = '{$t}' AND ti.item_id = b.id AND ti.term_id = {$termId}" : '')
                . (null !== $ownerId && $ownerId > 0 ? " WHERE b.owner_id = {$ownerId}" : '') . ' GROUP BY b.id';
        }

        return [] === $parts ? "SELECT 0 AS id, '' AS type, 0 AS featured, 0 AS promoted, 0 AS published_at FROM DUAL WHERE 1 = 0" : implode(' UNION ALL ', $parts);
    }

    /**
     * Turn [id, type] refs into the legacy row shape, keeping their order. Per content type:
     * one text read, one base read, one locale-row read; plus one media read and one slug read.
     *
     * @param list<array<string, mixed>> $refs
     * @return list<array<string, mixed>>
     */
    private function hydrate(array $refs, array $chain, ?string $locale, bool $detail, bool $working = false): array
    {
        $byType = [];
        foreach ($refs as $ref) {
            $byType[(string) $ref['type']][] = (int) $ref['id'];
        }
        $requested = LocaleResolver::normalize($locale ?? LocaleResolver::current());
        $rows = [];
        $imageIds = [];
        foreach ($byType as $type => $ids) {
            $text = $working ? $this->stores[$type]->findWorking($ids, $chain) : $this->stores[$type]->findPublished($ids, $chain);
            $base = [];
            foreach ($this->sql->rows('SELECT * FROM ' . $this->sql->t("umami_{$type}") . ' WHERE id IN ' . $this->sql->inInt($ids)) as $b) {
                $base[(int) $b['id']] = $b;
            }
            $locales = [];
            foreach ($this->sql->rows('SELECT * FROM ' . $this->sql->t("umami_{$type}_locale") . " WHERE {$type}_id IN " . $this->sql->inInt($ids)) as $l) {
                $locales[(int) $l["{$type}_id"]][(string) $l['locale']] = $l;
            }
            $slugs = $this->slugs($type, $ids, $chain);
            foreach ($ids as $id) {
                $b = $base[$id] ?? [];
                $f = $text[$id]['fields'] ?? [];
                $source = $locales[$id][$text[$id]['from']['title'] ?? ''] ?? [];
                $row = ['id' => $id, 'type' => $type, 'owner_id' => (int) ($b['owner_id'] ?? 0), 'created' => (int) ($b['created_at'] ?? 0),
                    'updated' => (int) ($b['updated_at'] ?? 0), 'revision_id' => (int) ($working ? ($source['draft_revision_id'] ?? 0) ?: ($source['published_revision_id'] ?? 0) : ($source['published_revision_id'] ?? 0)),
                    'content_locale' => $requested, 'state' => (string) ($source['workflow_state'] ?? 'published'),
                    'author_name' => (string) ($b['author_name'] ?? ''), 'promoted' => (int) ($b['promoted'] ?? 0), 'featured' => (int) ($b['featured'] ?? 0),
                    'published_at' => (int) ($source['published_at'] ?? 0), 'image_id' => $b['image_id'] ?? null,
                    'title' => (string) ($f['title'] ?? ''), 'summary' => (string) ($f['summary'] ?? ''),
                    'body' => (string) ($f['body'] ?? ''), 'slug' => $slugs[$id] ?? '', 'locales' => array_keys($locales[$id] ?? [])];
                if ('recipe' === $type) {
                    $row['instructions'] = (string) ($f['instructions'] ?? '');
                    // JSON-LD HowToStep list: the list items of the (purified) instructions.
                    preg_match_all('#<li[^>]*>(.*?)</li>#s', $row['instructions'], $items);
                    $row['steps'] = array_map(static fn (int $i, string $t): array => ['id' => $i, 'position' => $i + 1,
                        'text' => trim(html_entity_decode(strip_tags($t), ENT_QUOTES | ENT_HTML5, 'UTF-8'))], array_keys($items[1]), $items[1]);
                    $lines = (array) ($f['ingredients'] ?? []);
                    $row['ingredients'] = array_map(static fn (int $d, string $t): array => ['id' => $d, 'position' => $d + 1, 'text' => $t], array_keys($lines), $lines);
                    $row['recipe'] = ['preparation_time' => (int) ($b['prep_time'] ?? 0), 'cooking_time' => (int) ($b['cook_time'] ?? 0),
                        'servings' => (int) ($b['servings'] ?? 0), 'difficulty' => (string) ($b['difficulty'] ?? '')];
                }
                if (null !== ($b['image_id'] ?? null)) {
                    $imageIds[] = (int) $b['image_id'];
                }
                $rows["{$type}:{$id}"] = $row;
            }
        }
        $media = $this->media(array_values(array_unique($imageIds)), $chain);
        $terms = $detail ? $this->itemTerms($refs, $locale) : [];
        $out = [];
        foreach ($refs as $ref) {
            $row = $rows[$ref['type'] . ':' . (int) $ref['id']] ?? null;
            if (null === $row) {
                continue;
            }
            $image = $media[(int) ($row['image_id'] ?? 0)] ?? [];
            $row += ['file_name' => $image['file_name'] ?? '', 'image_width' => $image['image_width'] ?? 0,
                'image_height' => $image['image_height'] ?? 0, 'image_alt' => $image['image_alt'] ?? ''];
            $row['url'] = Url::content($row);
            $row['image_url'] = '' !== $row['file_name'] ? Url::asset((string) $row['file_name']) : '';
            $row['image_srcset'] = '' !== $row['file_name'] ? Url::imageSrcset((string) $row['file_name'], (int) $row['image_width']) : '';
            if ($detail) {
                $row['terms'] = $terms[(string) $row['type'] . ':' . $row['id']] ?? [];
                if ('recipe' === $row['type']) {
                    foreach ($row['terms'] as $term) {
                        if ('recipe_category' === $term['vocabulary']) {
                            $row['recipe']['category_id'] = (int) $term['id'];
                        }
                    }
                }
            }
            $out[] = $row;
        }

        return $out;
    }

    /**
     * @param list<int> $ids
     * @return array<int, array<string, mixed>> media id => file_name, image_width, image_height, image_alt, title, author_name, license, …
     */
    private function media(array $ids, array $chain): array
    {
        if ([] === $ids) {
            return [];
        }
        $text = $this->stores['media']->findPublished($ids, $chain);
        $out = [];
        foreach ($this->sql->rows('SELECT * FROM ' . $this->sql->t('umami_media') . ' WHERE id IN ' . $this->sql->inInt($ids)) as $m) {
            $id = (int) $m['id'];
            $file = (string) $m['file_name'];
            $out[$id] = ['id' => $id, 'file_name' => $file, 'image_width' => (int) $m['width'], 'image_height' => (int) $m['height'],
                'author_name' => (string) $m['author_name'], 'license' => '' !== (string) $m['license'] ? (string) $m['license'] : 'CC BY-SA 4.0',
                'attribution' => (string) $m['attribution'],
                'title' => (string) ($text[$id]['fields']['title'] ?? '') ?: $file, 'image_alt' => (string) ($text[$id]['fields']['alt'] ?? ''),
                'image_url' => Url::asset($file), 'image_srcset' => Url::imageSrcset($file, (int) $m['width'])];
        }

        return $out;
    }

    /**
     * Canonical slug per entity: the first locale of the chain that has one.
     *
     * @param list<int> $ids
     * @return array<int, string>
     */
    private function slugs(string $entityType, array $ids, array $chain): array
    {
        if ([] === $ids) {
            return [];
        }
        $found = [];
        foreach ($this->sql->rows('SELECT entity_id, locale, slug FROM ' . $this->sql->shared('slug') . " WHERE module = 'umami' AND entity_type = "
            . $this->sql->q($entityType) . ' AND is_canonical = 1 AND entity_id IN ' . $this->sql->inInt($ids) . ' AND locale IN ' . $this->sql->in($chain)) as $s) {
            $found[(int) $s['entity_id']][(string) $s['locale']] = (string) $s['slug'];
        }
        $out = [];
        foreach ($found as $id => $byLocale) {
            foreach ($chain as $loc) {
                if (isset($byLocale[$loc])) {
                    $out[$id] = $byLocale[$loc];
                    break;
                }
            }
        }

        return $out;
    }

    /**
     * @param list<array<string, mixed>> $refs
     * @return array<string, list<array<string, mixed>>> "type:id" => terms
     */
    private function itemTerms(array $refs, ?string $locale): array
    {
        $all = [];
        foreach ($this->terms('', $locale) as $term) {
            $all[(int) $term['id']] = $term;
        }
        $out = [];
        $clauses = [];
        foreach ($refs as $ref) {
            $clauses[] = '(item_type = ' . $this->sql->q((string) $ref['type']) . ' AND item_id = ' . (int) $ref['id'] . ')';
        }
        foreach ([] === $clauses ? [] : $this->sql->rows('SELECT term_id, item_type, item_id FROM ' . $this->sql->t('umami_term_items') . ' WHERE ' . implode(' OR ', $clauses)) as $link) {
            if (isset($all[(int) $link['term_id']])) {
                $out[$link['item_type'] . ':' . (int) $link['item_id']][] = $all[(int) $link['term_id']];
            }
        }

        return $out;
    }
}
