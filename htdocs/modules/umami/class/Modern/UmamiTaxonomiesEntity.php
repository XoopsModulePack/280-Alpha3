<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiTaxonomies aggregate generated from the install schema. */
final class UmamiTaxonomiesEntity
{
    public function __construct(
        public int $taxonomyId = 0,
        public string $name = '',
        public string $label = '',
        public string $module = '',
        public int $hierarchical = 0,
        public int $createdAt = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            taxonomyId: (int) ($row['taxonomy_id'] ?? 0),
            name: (string) ($row['name'] ?? ''),
            label: (string) ($row['label'] ?? ''),
            module: (string) ($row['module'] ?? ''),
            hierarchical: (int) ($row['hierarchical'] ?? 0),
            createdAt: (int) ($row['created_at'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'taxonomy_id' => $this->taxonomyId,
            'name' => $this->name,
            'label' => $this->label,
            'module' => $this->module,
            'hierarchical' => $this->hierarchical,
            'created_at' => $this->createdAt,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->taxonomyId;
    }
}
