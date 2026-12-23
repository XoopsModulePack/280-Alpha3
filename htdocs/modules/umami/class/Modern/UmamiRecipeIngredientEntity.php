<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiRecipeIngredient aggregate generated from the install schema. */
final class UmamiRecipeIngredientEntity
{
    public function __construct(
        public int $id = 0,
        public int $revisionId = 0,
        public int $delta = 0,
        public ?string $value = null,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            revisionId: (int) ($row['revision_id'] ?? 0),
            delta: (int) ($row['delta'] ?? 0),
            value: array_key_exists('value', $row) && $row['value'] !== null ? (string) ($row['value']) : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'revision_id' => $this->revisionId,
            'delta' => $this->delta,
            'value' => $this->value,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
