<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiTermsSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'term_id',
            fields: [
                'term_id' => \XOBJ_DTYPE_INT,
                'taxonomy_id' => \XOBJ_DTYPE_INT,
                'parent_id' => \XOBJ_DTYPE_INT,
                'source_id' => \XOBJ_DTYPE_INT,
                'weight' => \XOBJ_DTYPE_INT,
                'count' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiTermsEntity::fromArray(...),
            toRow: static fn (UmamiTermsEntity $entity): array => $entity->toArray(),
        );
    }
}
