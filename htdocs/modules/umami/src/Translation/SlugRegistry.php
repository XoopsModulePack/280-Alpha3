<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Translation;

/**
 * Per-locale slugs with redirects (the 2.8 twin of xmf_slugs).
 *
 * Retired slugs keep their row (is_canonical = 0) and occupy that slug for its
 * (module, entity_type, locale). An old slug resolves to the entity's CURRENT
 * canonical slug, looked up by entity, so redirect chains and loops can't form.
 */
final class SlugRegistry
{
    public function __construct(private readonly Sql $sql)
    {
    }

    public function publish(string $module, string $entityType, int $entityId, string $locale, string $slug, int $now): void
    {
        $locale = LocaleChain::canonical($locale);
        $t = $this->sql->shared('slug');
        $where = 'module = ' . $this->sql->q($module) . ' AND entity_type = ' . $this->sql->q($entityType)
            . ' AND locale = ' . $this->sql->q($locale);
        $existing = $this->sql->one("SELECT id, entity_id FROM {$t} WHERE {$where} AND slug = " . $this->sql->q($slug));
        if (null !== $existing && (int) $existing['entity_id'] !== $entityId) {
            throw new TranslationException(TranslationException::SLUG_TAKEN, "Slug '{$slug}' belongs to another {$entityType} in {$locale}.");
        }
        $this->sql->exec("UPDATE {$t} SET is_canonical = 0 WHERE {$where} AND entity_id = {$entityId}");
        if (null !== $existing) {
            $this->sql->exec("UPDATE {$t} SET is_canonical = 1 WHERE id = " . (int) $existing['id']);

            return;
        }
        $this->sql->exec("INSERT INTO {$t} (slug, module, entity_type, entity_id, locale, is_canonical, created_at) VALUES ("
            . $this->sql->q($slug) . ', ' . $this->sql->q($module) . ', ' . $this->sql->q($entityType) . ", {$entityId}, "
            . $this->sql->q($locale) . ", 1, {$now})");
    }

    /** @return array{entity_id:int, slug:string, redirect:bool}|null */
    public function resolve(string $slug, string $locale, string $module, string $entityType): ?array
    {
        $locale = LocaleChain::canonical($locale);
        $t = $this->sql->shared('slug');
        $scope = 'module = ' . $this->sql->q($module) . ' AND entity_type = ' . $this->sql->q($entityType)
            . ' AND locale = ' . $this->sql->q($locale);
        $row = $this->sql->one("SELECT entity_id, is_canonical FROM {$t} WHERE {$scope} AND slug = " . $this->sql->q($slug));
        if (null === $row) {
            return null;
        }
        $entityId = (int) $row['entity_id'];
        if (1 === (int) $row['is_canonical']) {
            return ['entity_id' => $entityId, 'slug' => $slug, 'redirect' => false];
        }
        $canonical = $this->sql->one("SELECT slug FROM {$t} WHERE {$scope} AND entity_id = {$entityId} AND is_canonical = 1");

        return null === $canonical ? null : ['entity_id' => $entityId, 'slug' => (string) $canonical['slug'], 'redirect' => true];
    }
}
