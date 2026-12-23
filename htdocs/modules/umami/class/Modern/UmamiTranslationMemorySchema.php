<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntitySchema;

final class UmamiTranslationMemorySchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'id',
            fields: [
                'id' => \XOBJ_DTYPE_INT,
                'source_locale' => \XOBJ_DTYPE_TXTBOX,
                'target_locale' => \XOBJ_DTYPE_TXTBOX,
                'domain' => \XOBJ_DTYPE_TXTBOX,
                'source_hash' => \XOBJ_DTYPE_TXTBOX,
                'source_text' => \XOBJ_DTYPE_TXTAREA,
                'target_text' => \XOBJ_DTYPE_TXTAREA,
                'origin' => \XOBJ_DTYPE_TXTBOX,
                'reviewed_by' => \XOBJ_DTYPE_INT,
                'reviewed_at' => \XOBJ_DTYPE_INT,
            ],
            toEntity: UmamiTranslationMemoryEntity::fromArray(...),
            toRow: static fn (UmamiTranslationMemoryEntity $entity): array => $entity->toArray(),
        );
    }
}
