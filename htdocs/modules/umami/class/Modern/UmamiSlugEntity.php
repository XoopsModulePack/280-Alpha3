<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiSlug aggregate generated from the install schema. */
final class UmamiSlugEntity
{
    public function __construct(
        public int $id = 0,
        public string $slug = '',
        public string $module = '',
        public string $entityType = '',
        public int $entityId = 0,
        public string $locale = '',
        public int $isCanonical = 0,
        public int $createdAt = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            slug: (string) ($row['slug'] ?? ''),
            module: (string) ($row['module'] ?? ''),
            entityType: (string) ($row['entity_type'] ?? ''),
            entityId: (int) ($row['entity_id'] ?? 0),
            locale: (string) ($row['locale'] ?? ''),
            isCanonical: (int) ($row['is_canonical'] ?? 0),
            createdAt: (int) ($row['created_at'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'module' => $this->module,
            'entity_type' => $this->entityType,
            'entity_id' => $this->entityId,
            'locale' => $this->locale,
            'is_canonical' => $this->isCanonical,
            'created_at' => $this->createdAt,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
