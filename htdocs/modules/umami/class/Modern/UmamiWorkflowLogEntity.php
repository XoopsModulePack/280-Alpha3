<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiWorkflowLog aggregate generated from the install schema. */
final class UmamiWorkflowLogEntity
{
    public function __construct(
        public int $id = 0,
        public string $module = '',
        public string $entity = '',
        public int $entityId = 0,
        public string $locale = '',
        public int $revisionId = 0,
        public string $fromState = '',
        public string $toState = '',
        public int $actorId = 0,
        public int $createdAt = 0,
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
            revisionId: (int) ($row['revision_id'] ?? 0),
            fromState: (string) ($row['from_state'] ?? ''),
            toState: (string) ($row['to_state'] ?? ''),
            actorId: (int) ($row['actor_id'] ?? 0),
            createdAt: (int) ($row['created_at'] ?? 0),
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
            'revision_id' => $this->revisionId,
            'from_state' => $this->fromState,
            'to_state' => $this->toState,
            'actor_id' => $this->actorId,
            'created_at' => $this->createdAt,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
