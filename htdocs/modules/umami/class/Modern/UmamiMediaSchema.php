<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiMediaSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'source_id' => \XOBJ_DTYPE_INT,
                'file_name' => \XOBJ_DTYPE_TXTBOX,
                'mime_type' => \XOBJ_DTYPE_TXTBOX,
                'width' => \XOBJ_DTYPE_INT,
                'height' => \XOBJ_DTYPE_INT,
                'author_name' => \XOBJ_DTYPE_TXTBOX,
                'license' => \XOBJ_DTYPE_TXTBOX,
                'attribution' => \XOBJ_DTYPE_TXTBOX,
                'source_url' => \XOBJ_DTYPE_TXTBOX,
                'created_at' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiMediaEntity::fromArray(...),
            toRow: static fn (UmamiMediaEntity $entity): array => $entity->toArray(),
        );
    }
}
