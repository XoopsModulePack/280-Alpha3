<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiMediaLocaleRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_media_locale',
            'id',
            ['id', 'media_id', 'locale', 'title', 'alt', 'caption', 'lock_version'],
            UmamiMediaLocaleEntity::class,
            UmamiMediaLocaleEntity::fromArray(...),
            static fn (UmamiMediaLocaleEntity $entity): array => $entity->toArray(),
        );
    }
}
