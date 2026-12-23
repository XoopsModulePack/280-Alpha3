<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiPageRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_page',
            'id',
            ['id', 'source_id', 'owner_id', 'image_id', 'promoted', 'featured', 'author_name', 'created_at', 'updated_at'],
            UmamiPageEntity::class,
            UmamiPageEntity::fromArray(...),
            static fn (UmamiPageEntity $entity): array => $entity->toArray(),
        );
    }
}
