<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiWorkflowLogSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'module' => \XOBJ_DTYPE_TXTBOX,
                'entity' => \XOBJ_DTYPE_TXTBOX,
                'entity_id' => \XOBJ_DTYPE_INT,
                'locale' => \XOBJ_DTYPE_TXTBOX,
                'revision_id' => \XOBJ_DTYPE_INT,
                'from_state' => \XOBJ_DTYPE_TXTBOX,
                'to_state' => \XOBJ_DTYPE_TXTBOX,
                'actor_id' => \XOBJ_DTYPE_INT,
                'created_at' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiWorkflowLogEntity::fromArray(...),
            toRow: static fn (UmamiWorkflowLogEntity $entity): array => $entity->toArray(),
        );
    }
}
