<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiArticleRevisionRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_article_revision',
            'id',
            ['id', 'locale_id', 'title', 'summary', 'body', 'meta_title', 'meta_description', 'author_id', 'created_at'],
            UmamiArticleRevisionEntity::class,
            UmamiArticleRevisionEntity::fromArray(...),
            static fn (UmamiArticleRevisionEntity $entity): array => $entity->toArray(),
        );
    }
}
