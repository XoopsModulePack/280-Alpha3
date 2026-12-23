<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiTaxonomiesRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_taxonomies',
            'taxonomy_id',
            ['taxonomy_id', 'name', 'label', 'module', 'hierarchical', 'created_at'],
            UmamiTaxonomiesEntity::class,
            UmamiTaxonomiesEntity::fromArray(...),
            static fn (UmamiTaxonomiesEntity $entity): array => $entity->toArray(),
        );
    }
}
