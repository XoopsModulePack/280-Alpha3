<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiRecipeRevisionRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_recipe_revision',
            'id',
            ['id', 'locale_id', 'title', 'summary', 'instructions', 'meta_title', 'meta_description', 'author_id', 'created_at'],
            UmamiRecipeRevisionEntity::class,
            UmamiRecipeRevisionEntity::fromArray(...),
            static fn (UmamiRecipeRevisionEntity $entity): array => $entity->toArray(),
        );
    }
}
