<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiBlock aggregate generated from the install schema. */
final class UmamiBlockEntity
{
    public function __construct(
        public int $id = 0,
        public string $blockKey = '',
        public string $blockType = '',
        public ?int $imageId = null,
        public string $targetType = '',
        public ?int $targetId = null,
        public int $createdAt = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            blockKey: (string) ($row['block_key'] ?? ''),
            blockType: (string) ($row['block_type'] ?? ''),
            imageId: array_key_exists('image_id', $row) && $row['image_id'] !== null ? (int) ($row['image_id']) : null,
            targetType: (string) ($row['target_type'] ?? ''),
            targetId: array_key_exists('target_id', $row) && $row['target_id'] !== null ? (int) ($row['target_id']) : null,
            createdAt: (int) ($row['created_at'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'block_key' => $this->blockKey,
            'block_type' => $this->blockType,
            'image_id' => $this->imageId,
            'target_type' => $this->targetType,
            'target_id' => $this->targetId,
            'created_at' => $this->createdAt,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
