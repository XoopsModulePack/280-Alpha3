<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Import;

use XoopsModules\Umami\Translation\{Canonicalizer, EntityDefinition, LocaleChain, SlugRegistry, Sql, TranslatableStore};

/**
 * Loads the Umami dataset into the translation-layer schema.
 *
 * Everything goes through the layer's own write path (saveDraft + publish, origin `import`),
 * so field state, slugs and the workflow log are filled exactly as an editor's actions
 * would fill them. The first manifest locale is the source; every other locale is recorded
 * as translated from it. One transaction: a failure leaves the tables empty.
 */
final class LayerImporter
{
    /** @var array<string, TranslatableStore> */
    private array $stores = [];

    /** @param string|null $imageDir directory holding the seed's image files (for width/height/mime) */
    public function __construct(private readonly Sql $sql, private readonly Canonicalizer $canon, private readonly SlugRegistry $slugs, private readonly int $actor, private readonly ?string $imageDir = null)
    {
        foreach (['recipe', 'article', 'page', 'media', 'block', 'term'] as $entity) {
            $this->stores[$entity] = new TranslatableStore($sql, [EntityDefinition::class, $entity](), $canon, $slugs);
        }
    }

    public function store(string $entity): TranslatableStore
    {
        return $this->stores[$entity];
    }

    /**
     * @param array<string, mixed> $seed DefaultContentReader::read() output
     * @return array<string, int> rows imported per kind
     */
    public function import(array $seed, int $now): array
    {
        if (null !== $this->sql->one('SELECT id FROM ' . $this->sql->t('umami_recipe') . ' LIMIT 1')) {
            throw new \RuntimeException('Umami content is already imported.');
        }
        $locales = array_map([LocaleChain::class, 'canonical'], (array) ($seed['manifest']['locales'] ?? ['en']));
        $source = $locales[0];

        return $this->sql->transaction(function () use ($seed, $locales, $source, $now): array {
            $media = $this->importMedia((array) $seed['media'], $locales, $source, $now);
            $terms = $this->importTerms((array) $seed['terms'], $locales, $source, $now);
            [$content, $links] = $this->importContent((array) $seed['content'], $locales, $source, $media, $terms, $now);
            $blocks = $this->importBlocks((array) $seed['promos'], $locales, $source, $media, $content, $now);
            $this->sql->exec('UPDATE ' . $this->sql->t('umami_terms') . ' t SET count = (SELECT COUNT(*) FROM '
                . $this->sql->t('umami_term_items') . ' i WHERE i.term_id = t.term_id)');
            $types = array_count_values(array_column($content, 0));

            return ['media' => count($media), 'terms' => count($terms), 'recipes' => $types['recipe'] ?? 0,
                'articles' => $types['article'] ?? 0, 'pages' => $types['page'] ?? 0, 'blocks' => $blocks, 'term_links' => $links];
        });
    }

    /**
     * Save every locale of one entity: the source as-is, the others as translations of it.
     *
     * @param array<string, array<string, mixed>> $byLocale locale => field => value
     */
    private function saveLocales(string $entity, int $id, array $byLocale, array $locales, string $source, int $now, ?callable $slugOf = null): void
    {
        $store = $this->stores[$entity];
        foreach ($locales as $locale) {
            if (!isset($byLocale[$locale])) {
                continue;
            }
            $fields = [];
            foreach ($byLocale[$locale] as $field => $value) {
                $fields[$field] = ['value' => $value, 'origin' => 'import', 'source_locale' => $locale === $source ? null : $source];
            }
            $lock = $store->saveDraft($id, $locale, $fields, $store->lockVersion($id, $locale), $this->actor, $now);
            if ([EntityDefinition::class, $entity]()->revisioned) {
                $store->publish($id, $locale, $lock, $this->actor, $now, null === $slugOf ? null : $slugOf($locale));
            }
        }
    }

    /** @return array<int, int> seed id => media id */
    private function importMedia(array $items, array $locales, string $source, int $now): array
    {
        $map = [];
        foreach ($items as $m) {
            $size = null === $this->imageDir ? false : @getimagesize($this->imageDir . '/' . basename((string) $m['file_name']));
            $id = $this->stores['media']->create(['source_id' => (int) $m['source_id'], 'file_name' => (string) $m['file_name'],
                'mime_type' => is_array($size) ? (string) $size['mime'] : '', 'width' => is_array($size) ? (int) $size[0] : null,
                'height' => is_array($size) ? (int) $size[1] : null,
                'author_name' => (string) ($m['author_name'] ?? ''), 'license' => (string) ($m['license'] ?? ''),
                'attribution' => (string) ($m['attribution'] ?? ''), 'created_at' => $now]);
            $byLocale = [];
            foreach ((array) $m['translations'] as $locale => $t) {
                $byLocale[LocaleChain::canonical((string) $locale)] = ['title' => (string) ($t['title'] ?? ''), 'alt' => (string) ($t['alt_text'] ?? '')];
            }
            $this->saveLocales('media', $id, $byLocale, $locales, $source, $now);
            $map[(int) $m['id']] = $id;
        }

        return $map;
    }

    /** @return array<int, int> seed id => term id */
    private function importTerms(array $items, array $locales, string $source, int $now): array
    {
        $vocabularies = [];
        foreach (array_unique(array_column($items, 'vocabulary')) as $name) {
            $vocabularies[$name] = $this->sql->insert('INSERT INTO ' . $this->sql->t('umami_taxonomies')
                . ' (name, label, module, hierarchical, created_at) VALUES (' . $this->sql->q((string) $name) . ', '
                . $this->sql->q(ucwords(str_replace('_', ' ', (string) $name))) . ", 'umami', 0, {$now})");
        }
        $map = [];
        foreach ($items as $t) {
            $id = $this->stores['term']->create(['taxonomy_id' => $vocabularies[$t['vocabulary']], 'source_id' => (int) $t['source_id'], 'weight' => (int) ($t['weight'] ?? 0)]);
            $byLocale = [];
            foreach ((array) $t['translations'] as $locale => $tr) {
                $locale = LocaleChain::canonical((string) $locale);
                $byLocale[$locale] = ['name' => (string) $tr['name']];
                $this->slugs->publish('umami', 'term', $id, $locale, (string) $tr['slug'], $now);
            }
            $this->saveLocales('term', $id, $byLocale, $locales, $source, $now);
            $map[(int) $t['id']] = $id;
        }

        return $map;
    }

    /**
     * @param array<int, int> $media
     * @param array<int, int> $terms
     * @return array{0: array<int, array{0: string, 1: int}>, 1: int} seed id => [type, id]; term links
     */
    private function importContent(array $items, array $locales, string $source, array $media, array $terms, int $now): array
    {
        $map = [];
        $links = 0;
        foreach ($items as $c) {
            $type = (string) $c['type'];
            // Keep the seed's content id: comments and notifications already point at it.
            $shared = ['id' => (int) $c['id'], 'source_id' => (int) $c['source_id'], 'owner_id' => $this->actor, 'image_id' => $media[(int) ($c['image_id'] ?? 0)] ?? null,
                'promoted' => (int) ($c['promoted'] ?? 0), 'featured' => (int) ($c['featured'] ?? 0),
                'author_name' => (string) ($c['author_name'] ?? ''), 'created_at' => $now, 'updated_at' => $now];
            if ('recipe' === $type) {
                $r = (array) $c['recipe'];
                $shared += ['prep_time' => (int) $r['preparation_time'], 'cook_time' => (int) $r['cooking_time'],
                    'servings' => (int) $r['servings'], 'difficulty' => '' === (string) $r['difficulty'] ? null : (string) $r['difficulty']];
            }
            $id = $this->stores[$type]->create($shared);
            $byLocale = [];
            $slugs = [];
            foreach ((array) $c['translations'] as $locale => $t) {
                $locale = LocaleChain::canonical((string) $locale);
                $slugs[$locale] = basename((string) $t['slug']);
                $fields = ['title' => (string) $t['title'], 'summary' => (string) ($t['summary'] ?? '')];
                if ('recipe' === $type) {
                    $fields['instructions'] = $this->stepsHtml((array) ($c['steps'] ?? []), $locale);
                    $fields['ingredients'] = $this->lines((array) ($c['ingredients'] ?? []), $locale);
                } else {
                    $fields['body'] = (string) ($t['body'] ?? '');
                }
                $byLocale[$locale] = $fields;
            }
            $this->saveLocales($type, $id, $byLocale, $locales, $source, $now, static fn (string $l): ?string => $slugs[$l] ?? null);
            $termIds = array_map('intval', (array) ($c['terms'] ?? []));
            if ('recipe' === $type) {
                $termIds[] = (int) $c['recipe']['category_id'];
            }
            foreach (array_unique($termIds) as $seedTerm) {
                if (isset($terms[$seedTerm])) {
                    $links += $this->sql->exec('INSERT IGNORE INTO ' . $this->sql->t('umami_term_items')
                        . ' (term_id, item_type, item_id, created_at) VALUES (' . $terms[$seedTerm] . ', ' . $this->sql->q($type) . ", {$id}, {$now})");
                }
            }
            $map[(int) $c['id']] = [$type, $id];
        }

        return [$map, $links];
    }

    /**
     * @param array<int, int>                      $media
     * @param array<int, array{0: string, 1: int}> $content
     */
    private function importBlocks(array $items, array $locales, string $source, array $media, array $content, int $now): int
    {
        foreach ($items as $p) {
            $target = $content[(int) ($p['target_content_id'] ?? 0)] ?? null;
            $id = $this->stores['block']->create(['block_key' => (string) $p['key'], 'block_type' => (string) $p['type'],
                'image_id' => $media[(int) ($p['image_id'] ?? 0)] ?? null, 'target_type' => $target[0] ?? '',
                'target_id' => $target[1] ?? null, 'created_at' => $now]);
            $byLocale = [];
            foreach ((array) $p['translations'] as $locale => $t) {
                $byLocale[LocaleChain::canonical((string) $locale)] = ['title' => (string) ($t['title'] ?? ''), 'summary' => (string) ($t['summary'] ?? ''),
                    'link_label' => (string) ($t['link_label'] ?? ''), 'copyright' => (string) ($t['copyright'] ?? '')];
            }
            $this->saveLocales('block', $id, $byLocale, $locales, $source, $now);
        }

        return count($items);
    }

    /** @return list<string> ordered by position */
    private function lines(array $items, string $locale): array
    {
        uasort($items, static fn (array $a, array $b): int => (int) $a['position'] <=> (int) $b['position']);
        $out = [];
        foreach ($items as $item) {
            $out[] = (string) ($item['translations'][$locale] ?? '');
        }

        return $out;
    }

    /** Drupal keeps recipe instructions as one rich-text field; the seed has ordered steps. */
    private function stepsHtml(array $steps, string $locale): string
    {
        $items = array_map(static fn (string $s): string => '<li>' . htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</li>', $this->lines($steps, $locale));

        return [] === $items ? '' : '<ol>' . implode('', $items) . '</ol>';
    }
}
