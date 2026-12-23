<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiBlockLocaleRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_block_locale',
            'id',
            ['id', 'block_id', 'locale', 'title', 'summary', 'link_label', 'copyright', 'lock_version'],
            UmamiBlockLocaleEntity::class,
            UmamiBlockLocaleEntity::fromArray(...),
            static fn (UmamiBlockLocaleEntity $entity): array => $entity->toArray(),
        );
    }
}
