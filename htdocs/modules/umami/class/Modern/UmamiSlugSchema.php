<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiSlugSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'slug' => \XOBJ_DTYPE_TXTBOX,
                'module' => \XOBJ_DTYPE_TXTBOX,
                'entity_type' => \XOBJ_DTYPE_TXTBOX,
                'entity_id' => \XOBJ_DTYPE_INT,
                'locale' => \XOBJ_DTYPE_TXTBOX,
                'is_canonical' => \XOBJ_DTYPE_INT,
                'created_at' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiSlugEntity::fromArray(...),
            toRow: static fn (UmamiSlugEntity $entity): array => $entity->toArray(),
        );
    }
}
