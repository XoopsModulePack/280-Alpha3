<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiTermLocaleRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_term_locale',
            'id',
            ['id', 'term_id', 'locale', 'name', 'description', 'lock_version'],
            UmamiTermLocaleEntity::class,
            UmamiTermLocaleEntity::fromArray(...),
            static fn (UmamiTermLocaleEntity $entity): array => $entity->toArray(),
        );
    }
}
