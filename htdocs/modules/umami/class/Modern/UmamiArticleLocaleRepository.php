<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiArticleLocaleRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_article_locale',
            'id',
            ['id', 'article_id', 'locale', 'draft_revision_id', 'published_revision_id', 'workflow_state', 'published_at', 'publish_at', 'lock_version'],
            UmamiArticleLocaleEntity::class,
            UmamiArticleLocaleEntity::fromArray(...),
            static fn (UmamiArticleLocaleEntity $entity): array => $entity->toArray(),
        );
    }
}
