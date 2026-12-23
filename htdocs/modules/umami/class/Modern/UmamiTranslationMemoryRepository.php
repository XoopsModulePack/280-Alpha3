<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiTranslationMemoryRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_translation_memory',
            'id',
            ['id', 'source_locale', 'target_locale', 'domain', 'source_hash', 'source_text', 'target_text', 'origin', 'reviewed_by', 'reviewed_at'],
            UmamiTranslationMemoryEntity::class,
            UmamiTranslationMemoryEntity::fromArray(...),
            static fn (UmamiTranslationMemoryEntity $entity): array => $entity->toArray(),
        );
    }
}
