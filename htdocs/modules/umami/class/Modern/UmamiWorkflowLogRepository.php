<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiWorkflowLogRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_workflow_log',
            'id',
            ['id', 'module', 'entity', 'entity_id', 'locale', 'revision_id', 'from_state', 'to_state', 'actor_id', 'created_at'],
            UmamiWorkflowLogEntity::class,
            UmamiWorkflowLogEntity::fromArray(...),
            static fn (UmamiWorkflowLogEntity $entity): array => $entity->toArray(),
        );
    }
}
