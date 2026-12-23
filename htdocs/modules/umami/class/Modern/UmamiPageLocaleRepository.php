<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiPageLocaleRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_page_locale',
            'id',
            ['id', 'page_id', 'locale', 'draft_revision_id', 'published_revision_id', 'workflow_state', 'published_at', 'publish_at', 'lock_version'],
            UmamiPageLocaleEntity::class,
            UmamiPageLocaleEntity::fromArray(...),
            static fn (UmamiPageLocaleEntity $entity): array => $entity->toArray(),
        );
    }
}
