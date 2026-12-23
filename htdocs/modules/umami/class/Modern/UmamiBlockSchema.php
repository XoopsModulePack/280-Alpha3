<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiBlockSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'block_key' => \XOBJ_DTYPE_TXTBOX,
                'block_type' => \XOBJ_DTYPE_TXTBOX,
                'image_id' => \XOBJ_DTYPE_INT,
                'target_type' => \XOBJ_DTYPE_TXTBOX,
                'target_id' => \XOBJ_DTYPE_INT,
                'created_at' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiBlockEntity::fromArray(...),
            toRow: static fn (UmamiBlockEntity $entity): array => $entity->toArray(),
        );
    }
}
