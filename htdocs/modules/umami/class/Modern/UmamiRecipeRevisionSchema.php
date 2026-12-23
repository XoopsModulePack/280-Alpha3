<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiRecipeRevisionSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'locale_id' => \XOBJ_DTYPE_INT,
                'title' => \XOBJ_DTYPE_TXTBOX,
                'summary' => \XOBJ_DTYPE_TXTAREA,
                'instructions' => \XOBJ_DTYPE_TXTAREA,
                'meta_title' => \XOBJ_DTYPE_TXTBOX,
                'meta_description' => \XOBJ_DTYPE_TXTBOX,
                'author_id' => \XOBJ_DTYPE_INT,
                'created_at' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiRecipeRevisionEntity::fromArray(...),
            toRow: static fn (UmamiRecipeRevisionEntity $entity): array => $entity->toArray(),
        );
    }
}
