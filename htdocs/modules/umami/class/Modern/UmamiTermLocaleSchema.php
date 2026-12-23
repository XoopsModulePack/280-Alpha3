<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiTermLocaleSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'term_id' => \XOBJ_DTYPE_INT,
                'locale' => \XOBJ_DTYPE_TXTBOX,
                'name' => \XOBJ_DTYPE_TXTBOX,
                'description' => \XOBJ_DTYPE_TXTAREA,
                'lock_version' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiTermLocaleEntity::fromArray(...),
            toRow: static fn (UmamiTermLocaleEntity $entity): array => $entity->toArray(),
        );
    }
}
