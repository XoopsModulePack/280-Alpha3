<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Import;

/**
 * Reads Drupal's demo_umami_content `default_content` (CSV + HTML, unchanged from upstream)
 * into the record shape LayerImporter consumes. Every `languages/<locale>` folder is a locale;
 * `en` is the source. Images are not read here: they ship in assets/images/content.
 */
final class DefaultContentReader
{
    public const UPSTREAM_COMMIT = 'dd283a4388e8413394387253c33b30fdcd27e457';
    private const SOURCE = 'en';

    /** @return array{manifest: array<string, mixed>, media: list<array<string, mixed>>, terms: list<array<string, mixed>>, content: list<array<string, mixed>>, promos: list<array<string, mixed>>} */
    public static function read(string $root): array
    {
        $locales = array_map('basename', glob($root . '/languages/*', GLOB_ONLYDIR) ?: []);
        if (!in_array(self::SOURCE, $locales, true)) {
            throw new \RuntimeException('No source locale in ' . $root . '/languages');
        }
        sort($locales);
        $locales = array_values(array_unique([self::SOURCE, ...$locales]));

        $seed = [
            'manifest' => ['format' => 1, 'upstream' => 'drupal/drupal:core/profiles/demo_umami', 'upstream_commit' => self::UPSTREAM_COMMIT, 'locales' => $locales],
            'media' => [], 'terms' => [], 'content' => [], 'promos' => [],
        ];

        foreach ($locales as $locale) {
            $dir = $root . '/languages/' . $locale;

            foreach (self::csv($dir . '/media/image.csv') as $row) {
                $id = (int) $row['id'];
                $seed['media'][$id] ??= [
                    'id' => $id, 'source_id' => $id, 'file_name' => basename($row['image']), 'author_name' => $row['author'],
                    'license' => 'CC BY-SA 4.0', 'attribution' => $row['author'], 'translations' => [],
                ];
                $seed['media'][$id]['translations'][$locale] = ['title' => $row['title'], 'alt_text' => $row['alt']];
            }

            // Tags are offset by 100 so both vocabularies share one id space.
            foreach (['recipe_category' => 0, 'tags' => 100] as $vocabulary => $offset) {
                foreach (self::csv($dir . '/taxonomy_term/' . $vocabulary . '.csv') as $row) {
                    $sourceId = (int) $row['id'];
                    $id = $sourceId + $offset;
                    $seed['terms'][$id] ??= ['id' => $id, 'vocabulary' => $vocabulary, 'source_id' => $sourceId, 'weight' => $sourceId, 'translations' => []];
                    $seed['terms'][$id]['translations'][$locale] = [
                        'name' => $row['term'],
                        'slug' => strtolower(trim((string) preg_replace('/[^\pL\pN]+/u', '-', $row['term']), '-')),
                    ];
                }
            }

            // Content ids: pages as-is, articles +100, recipes +200.
            foreach (self::csv($dir . '/node/page.csv') as $row) {
                $id = (int) $row['id'];
                $seed['content'][$id] ??= [
                    'id' => $id, 'type' => 'page', 'source_id' => $id, 'promoted' => 0, 'featured' => 0, 'image_id' => null,
                    'author_name' => $row['author'], 'terms' => [], 'translations' => [],
                ];
                $seed['content'][$id]['translations'][$locale] = [
                    'title' => $row['title'], 'summary' => '', 'body' => self::cleanHtml($row['field_body']), 'slug' => $row['slug'],
                ];
            }

            foreach (self::csv($dir . '/node/article.csv') as $row) {
                $sourceId = (int) $row['id'];
                $id = 100 + $sourceId;
                $body = self::cleanHtml((string) file_get_contents($dir . '/article_body/' . basename($row['field_body'])));
                $summary = mb_substr(trim((string) preg_replace('/\s+/u', ' ', strip_tags($body))), 0, 240, 'UTF-8');
                $seed['content'][$id] ??= [
                    'id' => $id, 'type' => 'article', 'source_id' => $sourceId,
                    'promoted' => $sourceId <= 3 ? 1 : 0, 'featured' => 0,
                    'image_id' => (int) $row['image_reference'], 'author_name' => $row['author'],
                    'terms' => self::ids($row['tags'], 100), 'translations' => [],
                ];
                $seed['content'][$id]['translations'][$locale] = ['title' => $row['title'], 'summary' => $summary, 'body' => $body, 'slug' => $row['slug']];
            }

            foreach (self::csv($dir . '/node/recipe.csv') as $row) {
                $sourceId = (int) $row['id'];
                $id = 200 + $sourceId;
                $seed['content'][$id] ??= [
                    'id' => $id, 'type' => 'recipe', 'source_id' => $sourceId,
                    'promoted' => $sourceId <= 4 ? 1 : 0, 'featured' => 3 === $sourceId ? 1 : 0,
                    'image_id' => (int) $row['image_reference'], 'author_name' => $row['author'],
                    'terms' => array_values(array_unique([(int) $row['recipe_category'], ...self::ids($row['tags'], 100)])),
                    'recipe' => [
                        'category_id' => (int) $row['recipe_category'],
                        'preparation_time' => (int) $row['preparation_time'],
                        'cooking_time' => (int) $row['cooking_time'],
                        'servings' => (int) $row['number_of_servings'],
                        'difficulty' => $row['difficulty'],
                    ],
                    'translations' => [], 'ingredients' => [], 'steps' => [],
                ];
                $seed['content'][$id]['translations'][$locale] = ['title' => $row['title'], 'summary' => $row['summary'], 'body' => '', 'slug' => $row['slug']];
                $children = [
                    'ingredients' => array_values(array_filter(array_map('trim', explode(',', $row['ingredients'])))),
                    'steps' => self::listItems($dir . '/recipe_instructions/' . basename($row['recipe_instruction'])),
                ];
                foreach ($children as $collection => $values) {
                    foreach ($values as $i => $value) {
                        $seed['content'][$id][$collection][$i + 1]['position'] = $i + 1;
                        $seed['content'][$id][$collection][$i + 1]['translations'][$locale] = $value;
                    }
                }
            }

            foreach (['banner_block.csv' => 'banner', 'footer_promo_block.csv' => 'footer_promo', 'disclaimer_block.csv' => 'disclaimer'] as $file => $type) {
                foreach (self::csv($dir . '/block_content/' . $file) as $row) {
                    $key = $row['id'];
                    $target = match ($row['content_type'] ?? null) {
                        'article' => 100 + (int) $row['node_id'],
                        'recipe' => 200 + (int) $row['node_id'],
                        'page' => (int) $row['node_id'],
                        default => null,
                    };
                    $seed['promos'][$key] ??= [
                        'key' => $key, 'type' => $type, 'target_content_id' => $target,
                        'image_id' => isset($row['image_reference']) ? (int) $row['image_reference'] : null, 'translations' => [],
                    ];
                    $seed['promos'][$key]['translations'][$locale] = [
                        'title' => $row['field_title'] ?? $row['info'] ?? '',
                        'summary' => $row['field_summary'] ?? $row['field_disclaimer'] ?? '',
                        'link_label' => $row['field_content_link_title'] ?? '',
                        'copyright' => $row['field_copyright'] ?? '',
                    ];
                }
            }
        }

        foreach (['media', 'terms', 'content', 'promos'] as $collection) {
            ksort($seed[$collection]);
            foreach ($seed[$collection] as &$record) {
                ksort($record['translations']);
                foreach (['ingredients', 'steps'] as $children) {
                    if (isset($record[$children])) {
                        ksort($record[$children]);
                        foreach ($record[$children] as &$child) {
                            ksort($child['translations']);
                        }
                        unset($child);
                    }
                }
            }
            unset($record);
            $seed[$collection] = array_values($seed[$collection]);
        }

        return $seed;
    }

    /** @return list<array<string, string>> */
    private static function csv(string $path): array
    {
        $stream = fopen($path, 'rb');
        if (false === $stream) {
            throw new \RuntimeException('Unable to read ' . $path);
        }
        try {
            $header = fgetcsv($stream, null, ',', '"', '');
            if (!is_array($header)) {
                throw new \RuntimeException('Missing CSV header in ' . $path);
            }
            $rows = [];
            while (false !== ($values = fgetcsv($stream, null, ',', '"', ''))) {
                if (count($values) !== count($header)) {
                    throw new \RuntimeException('Malformed CSV row in ' . $path);
                }
                $rows[] = array_combine($header, $values);
            }

            return $rows;
        } finally {
            fclose($stream);
        }
    }

    /** Upstream HTML is trusted demo content; this keeps the formatting tags and drops handlers and script URLs. */
    private static function cleanHtml(string $html): string
    {
        $html = strip_tags($html, '<p><br><strong><em><b><i><ul><ol><li><h2><h3><h4><a><blockquote>');
        $html = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/iu', '', $html) ?? '';
        $html = preg_replace('/(<a\b[^>]*\bhref\s*=\s*["\'])\s*(?:javascript|data):[^"\']*(["\'])/iu', '$1#$2', $html) ?? '';

        return trim($html);
    }

    /** @return list<string> */
    private static function listItems(string $path): array
    {
        preg_match_all('/<li\b[^>]*>(.*?)<\/li>/isu', (string) file_get_contents($path), $matches);

        return array_values(array_filter(array_map(
            static fn (string $v): string => trim(html_entity_decode(strip_tags($v), ENT_QUOTES | ENT_HTML5, 'UTF-8')),
            $matches[1],
        ), static fn (string $v): bool => '' !== $v));
    }

    /** @return list<int> */
    private static function ids(string $value, int $offset): array
    {
        return '' === trim($value) ? [] : array_map(static fn (string $id): int => (int) trim($id) + $offset, explode(',', $value));
    }
}
