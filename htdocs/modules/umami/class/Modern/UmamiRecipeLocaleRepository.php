<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiRecipeLocaleRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_recipe_locale',
            'id',
            ['id', 'recipe_id', 'locale', 'draft_revision_id', 'published_revision_id', 'workflow_state', 'published_at', 'publish_at', 'lock_version'],
            UmamiRecipeLocaleEntity::class,
            UmamiRecipeLocaleEntity::fromArray(...),
            static fn (UmamiRecipeLocaleEntity $entity): array => $entity->toArray(),
        );
    }
}
