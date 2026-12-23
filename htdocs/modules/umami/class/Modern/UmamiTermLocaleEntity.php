<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiTermLocale aggregate generated from the install schema. */
final class UmamiTermLocaleEntity
{
    public function __construct(
        public int $id = 0,
        public int $termId = 0,
        public string $locale = '',
        public ?string $name = null,
        public ?string $description = null,
        public int $lockVersion = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            termId: (int) ($row['term_id'] ?? 0),
            locale: (string) ($row['locale'] ?? ''),
            name: array_key_exists('name', $row) && $row['name'] !== null ? (string) ($row['name']) : null,
            description: array_key_exists('description', $row) && $row['description'] !== null ? (string) ($row['description']) : null,
            lockVersion: (int) ($row['lock_version'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'term_id' => $this->termId,
            'locale' => $this->locale,
            'name' => $this->name,
            'description' => $this->description,
            'lock_version' => $this->lockVersion,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
