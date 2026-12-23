<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiRecipeIngredientSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'revision_id' => \XOBJ_DTYPE_INT,
                'delta' => \XOBJ_DTYPE_INT,
                'value' => \XOBJ_DTYPE_TXTBOX,
            ],
            toEntity: UmamiRecipeIngredientEntity::fromArray(...),
            toRow: static fn (UmamiRecipeIngredientEntity $entity): array => $entity->toArray(),
        );
    }
}
