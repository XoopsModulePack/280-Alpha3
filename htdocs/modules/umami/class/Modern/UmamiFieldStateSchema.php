<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiFieldStateSchema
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
                'field' => \XOBJ_DTYPE_TXTBOX,
                'delta' => \XOBJ_DTYPE_INT,
                'revision_id' => \XOBJ_DTYPE_INT,
                'value_hash' => \XOBJ_DTYPE_TXTBOX,
                'source_locale' => \XOBJ_DTYPE_TXTBOX,
                'source_revision_id' => \XOBJ_DTYPE_INT,
                'source_hash' => \XOBJ_DTYPE_TXTBOX,
                'origin' => \XOBJ_DTYPE_TXTBOX,
                'reviewed_by' => \XOBJ_DTYPE_INT,
                'reviewed_at' => \XOBJ_DTYPE_INT,
                'override_by' => \XOBJ_DTYPE_INT,
                'override_at' => \XOBJ_DTYPE_INT,
                'override_hash' => \XOBJ_DTYPE_TXTBOX,
            ],
            toEntity: UmamiFieldStateEntity::fromArray(...),
            toRow: static fn (UmamiFieldStateEntity $entity): array => $entity->toArray(),
        );
    }
}
