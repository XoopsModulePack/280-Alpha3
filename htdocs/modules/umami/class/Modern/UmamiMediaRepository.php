<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiMediaRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_media',
            'id',
            ['id', 'source_id', 'file_name', 'mime_type', 'width', 'height', 'author_name', 'license', 'attribution', 'source_url', 'created_at'],
            UmamiMediaEntity::class,
            UmamiMediaEntity::fromArray(...),
            static fn (UmamiMediaEntity $entity): array => $entity->toArray(),
        );
    }
}
