<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiMediaLocale aggregate generated from the install schema. */
final class UmamiMediaLocaleEntity
{
    public function __construct(
        public int $id = 0,
        public int $mediaId = 0,
        public string $locale = '',
        public ?string $title = null,
        public ?string $alt = null,
        public ?string $caption = null,
        public int $lockVersion = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            mediaId: (int) ($row['media_id'] ?? 0),
            locale: (string) ($row['locale'] ?? ''),
            title: array_key_exists('title', $row) && $row['title'] !== null ? (string) ($row['title']) : null,
            alt: array_key_exists('alt', $row) && $row['alt'] !== null ? (string) ($row['alt']) : null,
            caption: array_key_exists('caption', $row) && $row['caption'] !== null ? (string) ($row['caption']) : null,
            lockVersion: (int) ($row['lock_version'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'media_id' => $this->mediaId,
            'locale' => $this->locale,
            'title' => $this->title,
            'alt' => $this->alt,
            'caption' => $this->caption,
            'lock_version' => $this->lockVersion,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
