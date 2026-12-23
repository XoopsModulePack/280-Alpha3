<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiGlossarySchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'source_locale' => \XOBJ_DTYPE_TXTBOX,
                'term' => \XOBJ_DTYPE_TXTBOX,
                'target_locale' => \XOBJ_DTYPE_TXTBOX,
                'translation' => \XOBJ_DTYPE_TXTBOX,
            ],
            toEntity: UmamiGlossaryEntity::fromArray(...),
            toRow: static fn (UmamiGlossaryEntity $entity): array => $entity->toArray(),
        );
    }
}
