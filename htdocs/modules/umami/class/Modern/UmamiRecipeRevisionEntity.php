<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiRecipeRevision aggregate generated from the install schema. */
final class UmamiRecipeRevisionEntity
{
    public function __construct(
        public int $id = 0,
        public int $localeId = 0,
        public ?string $title = null,
        public ?string $summary = null,
        public ?string $instructions = null,
        public ?string $metaTitle = null,
        public ?string $metaDescription = null,
        public int $authorId = 0,
        public int $createdAt = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            localeId: (int) ($row['locale_id'] ?? 0),
            title: array_key_exists('title', $row) && $row['title'] !== null ? (string) ($row['title']) : null,
            summary: array_key_exists('summary', $row) && $row['summary'] !== null ? (string) ($row['summary']) : null,
            instructions: array_key_exists('instructions', $row) && $row['instructions'] !== null ? (string) ($row['instructions']) : null,
            metaTitle: array_key_exists('meta_title', $row) && $row['meta_title'] !== null ? (string) ($row['meta_title']) : null,
            metaDescription: array_key_exists('meta_description', $row) && $row['meta_description'] !== null ? (string) ($row['meta_description']) : null,
            authorId: (int) ($row['author_id'] ?? 0),
            createdAt: (int) ($row['created_at'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'locale_id' => $this->localeId,
            'title' => $this->title,
            'summary' => $this->summary,
            'instructions' => $this->instructions,
            'meta_title' => $this->metaTitle,
            'meta_description' => $this->metaDescription,
            'author_id' => $this->authorId,
            'created_at' => $this->createdAt,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
