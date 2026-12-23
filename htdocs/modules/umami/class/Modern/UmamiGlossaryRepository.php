<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiGlossaryRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_glossary',
            'id',
            ['id', 'source_locale', 'term', 'target_locale', 'translation'],
            UmamiGlossaryEntity::class,
            UmamiGlossaryEntity::fromArray(...),
            static fn (UmamiGlossaryEntity $entity): array => $entity->toArray(),
        );
    }
}
