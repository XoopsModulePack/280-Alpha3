<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiRecipeIngredientRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_recipe_ingredient',
            'id',
            ['id', 'revision_id', 'delta', 'value'],
            UmamiRecipeIngredientEntity::class,
            UmamiRecipeIngredientEntity::fromArray(...),
            static fn (UmamiRecipeIngredientEntity $entity): array => $entity->toArray(),
        );
    }
}
