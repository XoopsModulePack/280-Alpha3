<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiGlossary aggregate generated from the install schema. */
final class UmamiGlossaryEntity
{
    public function __construct(
        public int $id = 0,
        public string $sourceLocale = '',
        public string $term = '',
        public ?string $targetLocale = null,
        public ?string $translation = null,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            sourceLocale: (string) ($row['source_locale'] ?? ''),
            term: (string) ($row['term'] ?? ''),
            targetLocale: array_key_exists('target_locale', $row) && $row['target_locale'] !== null ? (string) ($row['target_locale']) : null,
            translation: array_key_exists('translation', $row) && $row['translation'] !== null ? (string) ($row['translation']) : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'source_locale' => $this->sourceLocale,
            'term' => $this->term,
            'target_locale' => $this->targetLocale,
            'translation' => $this->translation,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
