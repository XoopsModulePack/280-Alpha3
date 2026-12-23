<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

final class UmamiTermsRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'umami_terms',
            'term_id',
            ['term_id', 'taxonomy_id', 'parent_id', 'source_id', 'weight', 'count'],
            UmamiTermsEntity::class,
            UmamiTermsEntity::fromArray(...),
            static fn (UmamiTermsEntity $entity): array => $entity->toArray(),
        );
    }
}
