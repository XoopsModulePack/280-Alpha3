<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiBlockLocale aggregate generated from the install schema. */
final class UmamiBlockLocaleEntity
{
    public function __construct(
        public int $id = 0,
        public int $blockId = 0,
        public string $locale = '',
        public ?string $title = null,
        public ?string $summary = null,
        public ?string $linkLabel = null,
        public ?string $copyright = null,
        public int $lockVersion = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            blockId: (int) ($row['block_id'] ?? 0),
            locale: (string) ($row['locale'] ?? ''),
            title: array_key_exists('title', $row) && $row['title'] !== null ? (string) ($row['title']) : null,
            summary: array_key_exists('summary', $row) && $row['summary'] !== null ? (string) ($row['summary']) : null,
            linkLabel: array_key_exists('link_label', $row) && $row['link_label'] !== null ? (string) ($row['link_label']) : null,
            copyright: array_key_exists('copyright', $row) && $row['copyright'] !== null ? (string) ($row['copyright']) : null,
            lockVersion: (int) ($row['lock_version'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'block_id' => $this->blockId,
            'locale' => $this->locale,
            'title' => $this->title,
            'summary' => $this->summary,
            'link_label' => $this->linkLabel,
            'copyright' => $this->copyright,
            'lock_version' => $this->lockVersion,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
