<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiPageSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'source_id' => \XOBJ_DTYPE_INT,
                'owner_id' => \XOBJ_DTYPE_INT,
                'image_id' => \XOBJ_DTYPE_INT,
                'promoted' => \XOBJ_DTYPE_INT,
                'featured' => \XOBJ_DTYPE_INT,
                'author_name' => \XOBJ_DTYPE_TXTBOX,
                'created_at' => \XOBJ_DTYPE_INT,
                'updated_at' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiPageEntity::fromArray(...),
            toRow: static fn (UmamiPageEntity $entity): array => $entity->toArray(),
        );
    }
}
