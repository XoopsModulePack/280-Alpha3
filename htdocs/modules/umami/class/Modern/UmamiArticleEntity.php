<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiArticle aggregate generated from the install schema. */
final class UmamiArticleEntity
{
    public function __construct(
        public int $id = 0,
        public ?int $sourceId = null,
        public int $ownerId = 0,
        public ?int $imageId = null,
        public int $promoted = 0,
        public int $featured = 0,
        public string $authorName = '',
        public int $createdAt = 0,
        public int $updatedAt = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            sourceId: array_key_exists('source_id', $row) && $row['source_id'] !== null ? (int) ($row['source_id']) : null,
            ownerId: (int) ($row['owner_id'] ?? 0),
            imageId: array_key_exists('image_id', $row) && $row['image_id'] !== null ? (int) ($row['image_id']) : null,
            promoted: (int) ($row['promoted'] ?? 0),
            featured: (int) ($row['featured'] ?? 0),
            authorName: (string) ($row['author_name'] ?? ''),
            createdAt: (int) ($row['created_at'] ?? 0),
            updatedAt: (int) ($row['updated_at'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'source_id' => $this->sourceId,
            'owner_id' => $this->ownerId,
            'image_id' => $this->imageId,
            'promoted' => $this->promoted,
            'featured' => $this->featured,
            'author_name' => $this->authorName,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
