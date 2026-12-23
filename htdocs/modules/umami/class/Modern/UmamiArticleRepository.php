<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiArticleRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_article',
            'id',
            ['id', 'source_id', 'owner_id', 'image_id', 'promoted', 'featured', 'author_name', 'created_at', 'updated_at'],
            UmamiArticleEntity::class,
            UmamiArticleEntity::fromArray(...),
            static fn (UmamiArticleEntity $entity): array => $entity->toArray(),
        );
    }
}
