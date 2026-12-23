<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiFieldState aggregate generated from the install schema. */
final class UmamiFieldStateEntity
{
    public function __construct(
        public int $id = 0,
        public string $module = '',
        public string $entity = '',
        public int $entityId = 0,
        public string $locale = '',
        public string $field = '',
        public int $delta = 0,
        public int $revisionId = 0,
        public string $valueHash = '',
        public ?string $sourceLocale = null,
        public ?int $sourceRevisionId = null,
        public ?string $sourceHash = null,
        public string $origin = '',
        public ?int $reviewedBy = null,
        public ?int $reviewedAt = null,
        public ?int $overrideBy = null,
        public ?int $overrideAt = null,
        public ?string $overrideHash = null,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            module: (string) ($row['module'] ?? ''),
            entity: (string) ($row['entity'] ?? ''),
            entityId: (int) ($row['entity_id'] ?? 0),
            locale: (string) ($row['locale'] ?? ''),
            field: (string) ($row['field'] ?? ''),
            delta: (int) ($row['delta'] ?? 0),
            revisionId: (int) ($row['revision_id'] ?? 0),
            valueHash: (string) ($row['value_hash'] ?? ''),
            sourceLocale: array_key_exists('source_locale', $row) && $row['source_locale'] !== null ? (string) ($row['source_locale']) : null,
            sourceRevisionId: array_key_exists('source_revision_id', $row) && $row['source_revision_id'] !== null ? (int) ($row['source_revision_id']) : null,
            sourceHash: array_key_exists('source_hash', $row) && $row['source_hash'] !== null ? (string) ($row['source_hash']) : null,
            origin: (string) ($row['origin'] ?? ''),
            reviewedBy: array_key_exists('reviewed_by', $row) && $row['reviewed_by'] !== null ? (int) ($row['reviewed_by']) : null,
            reviewedAt: array_key_exists('reviewed_at', $row) && $row['reviewed_at'] !== null ? (int) ($row['reviewed_at']) : null,
            overrideBy: array_key_exists('override_by', $row) && $row['override_by'] !== null ? (int) ($row['override_by']) : null,
            overrideAt: array_key_exists('override_at', $row) && $row['override_at'] !== null ? (int) ($row['override_at']) : null,
            overrideHash: array_key_exists('override_hash', $row) && $row['override_hash'] !== null ? (string) ($row['override_hash']) : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'module' => $this->module,
            'entity' => $this->entity,
            'entity_id' => $this->entityId,
            'locale' => $this->locale,
            'field' => $this->field,
            'delta' => $this->delta,
            'revision_id' => $this->revisionId,
            'value_hash' => $this->valueHash,
            'source_locale' => $this->sourceLocale,
            'source_revision_id' => $this->sourceRevisionId,
            'source_hash' => $this->sourceHash,
            'origin' => $this->origin,
            'reviewed_by' => $this->reviewedBy,
            'reviewed_at' => $this->reviewedAt,
            'override_by' => $this->overrideBy,
            'override_at' => $this->overrideAt,
            'override_hash' => $this->overrideHash,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
