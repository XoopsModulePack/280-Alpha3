<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiBlockLocaleSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'block_id' => \XOBJ_DTYPE_INT,
                'locale' => \XOBJ_DTYPE_TXTBOX,
                'title' => \XOBJ_DTYPE_TXTBOX,
                'summary' => \XOBJ_DTYPE_TXTAREA,
                'link_label' => \XOBJ_DTYPE_TXTBOX,
                'copyright' => \XOBJ_DTYPE_TXTBOX,
                'lock_version' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiBlockLocaleEntity::fromArray(...),
            toRow: static fn (UmamiBlockLocaleEntity $entity): array => $entity->toArray(),
        );
    }
}
