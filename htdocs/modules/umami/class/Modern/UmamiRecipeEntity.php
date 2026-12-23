<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiRecipe aggregate generated from the install schema. */
final class UmamiRecipeEntity
{
    public function __construct(
        public int $id = 0,
        public ?int $sourceId = null,
        public int $ownerId = 0,
        public ?int $imageId = null,
        public ?int $prepTime = null,
        public ?int $cookTime = null,
        public ?int $servings = null,
        public ?string $difficulty = null,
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
            prepTime: array_key_exists('prep_time', $row) && $row['prep_time'] !== null ? (int) ($row['prep_time']) : null,
            cookTime: array_key_exists('cook_time', $row) && $row['cook_time'] !== null ? (int) ($row['cook_time']) : null,
            servings: array_key_exists('servings', $row) && $row['servings'] !== null ? (int) ($row['servings']) : null,
            difficulty: array_key_exists('difficulty', $row) && $row['difficulty'] !== null ? (string) ($row['difficulty']) : null,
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
            'prep_time' => $this->prepTime,
            'cook_time' => $this->cookTime,
            'servings' => $this->servings,
            'difficulty' => $this->difficulty,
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
