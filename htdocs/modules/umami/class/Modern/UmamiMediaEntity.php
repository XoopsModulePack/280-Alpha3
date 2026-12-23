<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiMedia aggregate generated from the install schema. */
final class UmamiMediaEntity
{
    public function __construct(
        public int $id = 0,
        public ?int $sourceId = null,
        public string $fileName = '',
        public string $mimeType = '',
        public ?int $width = null,
        public ?int $height = null,
        public string $authorName = '',
        public string $license = '',
        public string $attribution = '',
        public string $sourceUrl = '',
        public int $createdAt = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            sourceId: array_key_exists('source_id', $row) && $row['source_id'] !== null ? (int) ($row['source_id']) : null,
            fileName: (string) ($row['file_name'] ?? ''),
            mimeType: (string) ($row['mime_type'] ?? ''),
            width: array_key_exists('width', $row) && $row['width'] !== null ? (int) ($row['width']) : null,
            height: array_key_exists('height', $row) && $row['height'] !== null ? (int) ($row['height']) : null,
            authorName: (string) ($row['author_name'] ?? ''),
            license: (string) ($row['license'] ?? ''),
            attribution: (string) ($row['attribution'] ?? ''),
            sourceUrl: (string) ($row['source_url'] ?? ''),
            createdAt: (int) ($row['created_at'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'source_id' => $this->sourceId,
            'file_name' => $this->fileName,
            'mime_type' => $this->mimeType,
            'width' => $this->width,
            'height' => $this->height,
            'author_name' => $this->authorName,
            'license' => $this->license,
            'attribution' => $this->attribution,
            'source_url' => $this->sourceUrl,
            'created_at' => $this->createdAt,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
