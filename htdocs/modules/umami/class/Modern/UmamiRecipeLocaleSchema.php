<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiRecipeLocaleSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'recipe_id' => \XOBJ_DTYPE_INT,
                'locale' => \XOBJ_DTYPE_TXTBOX,
                'draft_revision_id' => \XOBJ_DTYPE_INT,
                'published_revision_id' => \XOBJ_DTYPE_INT,
                'workflow_state' => \XOBJ_DTYPE_TXTBOX,
                'published_at' => \XOBJ_DTYPE_INT,
                'publish_at' => \XOBJ_DTYPE_INT,
                'lock_version' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiRecipeLocaleEntity::fromArray(...),
            toRow: static fn (UmamiRecipeLocaleEntity $entity): array => $entity->toArray(),
        );
    }
}
