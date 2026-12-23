<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

/** Persistence-ignorant UmamiArticleLocale aggregate generated from the install schema. */
final class UmamiArticleLocaleEntity
{
    public function __construct(
        public int $id = 0,
        public int $articleId = 0,
        public string $locale = '',
        public ?int $draftRevisionId = null,
        public ?int $publishedRevisionId = null,
        public string $workflowState = '',
        public ?int $publishedAt = null,
        public ?int $publishAt = null,
        public int $lockVersion = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            id: (int) ($row['id'] ?? 0),
            articleId: (int) ($row['article_id'] ?? 0),
            locale: (string) ($row['locale'] ?? ''),
            draftRevisionId: array_key_exists('draft_revision_id', $row) && $row['draft_revision_id'] !== null ? (int) ($row['draft_revision_id']) : null,
            publishedRevisionId: array_key_exists('published_revision_id', $row) && $row['published_revision_id'] !== null ? (int) ($row['published_revision_id']) : null,
            workflowState: (string) ($row['workflow_state'] ?? ''),
            publishedAt: array_key_exists('published_at', $row) && $row['published_at'] !== null ? (int) ($row['published_at']) : null,
            publishAt: array_key_exists('publish_at', $row) && $row['publish_at'] !== null ? (int) ($row['publish_at']) : null,
            lockVersion: (int) ($row['lock_version'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'article_id' => $this->articleId,
            'locale' => $this->locale,
            'draft_revision_id' => $this->draftRevisionId,
            'published_revision_id' => $this->publishedRevisionId,
            'workflow_state' => $this->workflowState,
            'published_at' => $this->publishedAt,
            'publish_at' => $this->publishAt,
            'lock_version' => $this->lockVersion,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->id;
    }
}
