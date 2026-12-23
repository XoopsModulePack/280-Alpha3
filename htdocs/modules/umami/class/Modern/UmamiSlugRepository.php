<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiSlugRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_slug',
            'id',
            ['id', 'slug', 'module', 'entity_type', 'entity_id', 'locale', 'is_canonical', 'created_at'],
            UmamiSlugEntity::class,
            UmamiSlugEntity::fromArray(...),
            static fn (UmamiSlugEntity $entity): array => $entity->toArray(),
        );
    }
}
