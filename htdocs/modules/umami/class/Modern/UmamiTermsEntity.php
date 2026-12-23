<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiTerms aggregate generated from the install schema. */
final class UmamiTermsEntity
{
    public function __construct(
        public int $termId = 0,
        public int $taxonomyId = 0,
        public int $parentId = 0,
        public ?int $sourceId = null,
        public int $weight = 0,
        public int $count = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            termId: (int) ($row['term_id'] ?? 0),
            taxonomyId: (int) ($row['taxonomy_id'] ?? 0),
            parentId: (int) ($row['parent_id'] ?? 0),
            sourceId: array_key_exists('source_id', $row) && $row['source_id'] !== null ? (int) ($row['source_id']) : null,
            weight: (int) ($row['weight'] ?? 0),
            count: (int) ($row['count'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'term_id' => $this->termId,
            'taxonomy_id' => $this->taxonomyId,
            'parent_id' => $this->parentId,
            'source_id' => $this->sourceId,
            'weight' => $this->weight,
            'count' => $this->count,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->termId;
    }
}
