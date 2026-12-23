<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiItemRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_item',
            'id',
            ['id', 'type', 'created_at'],
            UmamiItemEntity::class,
            UmamiItemEntity::fromArray(...),
            static fn (UmamiItemEntity $entity): array => $entity->toArray(),
        );
    }
}
