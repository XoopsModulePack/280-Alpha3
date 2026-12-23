<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiItemSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'type' => \XOBJ_DTYPE_TXTBOX,
                'created_at' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiItemEntity::fromArray(...),
            toRow: static fn (UmamiItemEntity $entity): array => $entity->toArray(),
        );
    }
}
