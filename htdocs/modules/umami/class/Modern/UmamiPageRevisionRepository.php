<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiPageRevisionRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_page_revision',
            'id',
            ['id', 'locale_id', 'title', 'summary', 'body', 'meta_title', 'meta_description', 'author_id', 'created_at'],
            UmamiPageRevisionEntity::class,
            UmamiPageRevisionEntity::fromArray(...),
            static fn (UmamiPageRevisionEntity $entity): array => $entity->toArray(),
        );
    }
}
