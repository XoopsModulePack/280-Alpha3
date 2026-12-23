<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiRecipeSchema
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
                'prep_time' => \XOBJ_DTYPE_INT,
                'cook_time' => \XOBJ_DTYPE_INT,
                'servings' => \XOBJ_DTYPE_INT,
                'difficulty' => \XOBJ_DTYPE_TXTBOX,
                'promoted' => \XOBJ_DTYPE_INT,
                'featured' => \XOBJ_DTYPE_INT,
                'author_name' => \XOBJ_DTYPE_TXTBOX,
                'created_at' => \XOBJ_DTYPE_INT,
                'updated_at' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiRecipeEntity::fromArray(...),
            toRow: static fn (UmamiRecipeEntity $entity): array => $entity->toArray(),
        );
    }
}
