<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiRecipeRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_recipe',
            'id',
            ['id', 'source_id', 'owner_id', 'image_id', 'prep_time', 'cook_time', 'servings', 'difficulty', 'promoted', 'featured', 'author_name', 'created_at', 'updated_at'],
            UmamiRecipeEntity::class,
            UmamiRecipeEntity::fromArray(...),
            static fn (UmamiRecipeEntity $entity): array => $entity->toArray(),
        );
    }
}
