<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiTranslationMemory aggregate generated from the install schema. */
final class UmamiTranslationMemoryEntity
{
    public function __construct(
        public int $id = 0,
        public string $sourceLocale = '',
        public string $targetLocale = '',
        public string $domain = '',
        public string $sourceHash = '',
        public string $sourceText = '',
        public string $targetText = '',
        public string $origin = '',
        public int $reviewedBy = 0,
        public int $reviewedAt = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            sourceLocale: (string) ($row['source_locale'] ?? ''),
            targetLocale: (string) ($row['target_locale'] ?? ''),
            domain: (string) ($row['domain'] ?? ''),
            sourceHash: (string) ($row['source_hash'] ?? ''),
            sourceText: (string) ($row['source_text'] ?? ''),
            targetText: (string) ($row['target_text'] ?? ''),
            origin: (string) ($row['origin'] ?? ''),
            reviewedBy: (int) ($row['reviewed_by'] ?? 0),
            reviewedAt: (int) ($row['reviewed_at'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'source_locale' => $this->sourceLocale,
            'target_locale' => $this->targetLocale,
            'domain' => $this->domain,
            'source_hash' => $this->sourceHash,
            'source_text' => $this->sourceText,
            'target_text' => $this->targetText,
            'origin' => $this->origin,
            'reviewed_by' => $this->reviewedBy,
            'reviewed_at' => $this->reviewedAt,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
