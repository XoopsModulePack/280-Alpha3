<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiFieldStateRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_field_state',
            'id',
            ['id', 'module', 'entity', 'entity_id', 'locale', 'field', 'delta', 'revision_id', 'value_hash', 'source_locale', 'source_revision_id', 'source_hash', 'origin', 'reviewed_by', 'reviewed_at', 'override_by', 'override_at', 'override_hash'],
            UmamiFieldStateEntity::class,
            UmamiFieldStateEntity::fromArray(...),
            static fn (UmamiFieldStateEntity $entity): array => $entity->toArray(),
        );
    }
}
