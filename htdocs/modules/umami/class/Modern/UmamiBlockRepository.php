<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiBlockRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_block',
            'id',
            ['id', 'block_key', 'block_type', 'image_id', 'target_type', 'target_id', 'created_at'],
            UmamiBlockEntity::class,
            UmamiBlockEntity::fromArray(...),
            static fn (UmamiBlockEntity $entity): array => $entity->toArray(),
        );
    }
}
