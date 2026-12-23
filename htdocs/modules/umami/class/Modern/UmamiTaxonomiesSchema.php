<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiTaxonomiesSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'taxonomy_id',
            fields: [
                'taxonomy_id' => \XOBJ_DTYPE_INT,
                'name' => \XOBJ_DTYPE_TXTBOX,
                'label' => \XOBJ_DTYPE_TXTBOX,
                'module' => \XOBJ_DTYPE_TXTBOX,
                'hierarchical' => \XOBJ_DTYPE_INT,
                'created_at' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiTaxonomiesEntity::fromArray(...),
            toRow: static fn (UmamiTaxonomiesEntity $entity): array => $entity->toArray(),
        );
    }
}
