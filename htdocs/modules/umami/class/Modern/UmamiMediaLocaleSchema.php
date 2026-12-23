<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiMediaLocaleSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'media_id' => \XOBJ_DTYPE_INT,
                'locale' => \XOBJ_DTYPE_TXTBOX,
                'title' => \XOBJ_DTYPE_TXTBOX,
                'alt' => \XOBJ_DTYPE_TXTBOX,
                'caption' => \XOBJ_DTYPE_TXTAREA,
                'lock_version' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiMediaLocaleEntity::fromArray(...),
            toRow: static fn (UmamiMediaLocaleEntity $entity): array => $entity->toArray(),
        );
    }
}
