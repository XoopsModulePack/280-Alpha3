<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Translation;

/**
 * What the Blueprint declaration says about one translatable entity.
 *
 * Revisioned entities keep their translatable fields on `{entity}_revision`;
 * others keep them on `{entity}_locale`. Multi-value fields live in child tables
 * keyed by revision (or by locale row when not revisioned).
 */
final class EntityDefinition
{
    /**
     * @param list<string>          $fields      translatable scalar fields
     * @param list<string>          $htmlFields  subset of $fields canonicalised as HTML
     * @param array<string, string> $multiValue  field => bare child table name
     */
    public function __construct(
        public readonly string $module,
        public readonly string $entity,
        public readonly bool $revisioned,
        public readonly array $fields,
        public readonly array $htmlFields = [],
        public readonly array $multiValue = [],
        private readonly ?string $baseTableOverride = null,
        public readonly ?string $identityTable = null,
    ) {
    }

    public static function recipe(): self
    {
        return new self('umami', 'recipe', true, ['title', 'summary', 'instructions'], ['instructions'], ['ingredients' => 'umami_recipe_ingredient'], null, 'umami_item');
    }

    public static function article(): self
    {
        return new self('umami', 'article', true, ['title', 'summary', 'body'], ['body'], [], null, 'umami_item');
    }

    public static function page(): self
    {
        return new self('umami', 'page', true, ['title', 'summary', 'body'], ['body'], [], null, 'umami_item');
    }

    public static function media(): self
    {
        return new self('umami', 'media', false, ['title', 'alt', 'caption']);
    }

    /** Promos: disclaimer, footer promo, banners. */
    public static function block(): self
    {
        return new self('umami', 'block', false, ['title', 'summary', 'link_label', 'copyright'], ['summary']);
    }

    /** Taxonomy terms: base row is the XMF-shaped `umami_terms` (after-shape of xmf_terms). */
    public static function term(): self
    {
        return new self('umami', 'term', false, ['name', 'description'], [], [], 'umami_terms');
    }

    public function baseTable(): string
    {
        return $this->baseTableOverride ?? $this->module . '_' . $this->entity;
    }

    public function localeTable(): string
    {
        return $this->module . '_' . $this->entity . '_locale';
    }

    public function revisionTable(): string
    {
        return $this->module . '_' . $this->entity . '_revision';
    }

    public function ownerColumn(): string
    {
        return $this->entity . '_id';
    }

    /** @return list<string> every translatable field, scalar and multi-value */
    public function allFields(): array
    {
        return [...$this->fields, ...array_keys($this->multiValue)];
    }

    public function isHtml(string $field): bool
    {
        return in_array($field, $this->htmlFields, true);
    }
}
