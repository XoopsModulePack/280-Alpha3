<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Translation;

/**
 * Thin gateway over XoopsMySQLDatabase used by the translation layer.
 *
 * It resolves bare table names (so tests can run on an isolated prefix), counts
 * statements (so the corpus can prove query counts don't grow with locales), and
 * owns the transaction boundary.
 *
 * Shared-service tables (field state, translation memory, glossary, slugs, workflow log) are
 * named {sharedPrefix}_{service}: a module's own twins on 2.8 (umami_*), the xmf_* tables once
 * the layer moves to XMF. Entity tables are named by EntityDefinition from its module.
 */
final class Sql
{
    public int $statements = 0;

    private int $depth = 0;

    /** @param \Closure(string): string $table bare name => prefixed name */
    public function __construct(private readonly \XoopsMySQLDatabase $db, private readonly \Closure $table, private readonly string $sharedPrefix)
    {
    }

    public static function forSite(\XoopsMySQLDatabase $db, string $sharedPrefix): self
    {
        return new self($db, static fn (string $bare): string => $db->prefix($bare), $sharedPrefix);
    }

    /**
     * A shared-service table, quoted: field_state, translation_memory, glossary, slug, workflow_log.
     * ponytail: the 4.0 design names the slug table xmf_slugs (plural); rename umami_slug in the
     * extraction migration, not before, since onupdate refuses a live schema that differs from the DDL.
     */
    public function shared(string $service): string
    {
        return $this->t($this->sharedPrefix . '_' . $service);
    }

    public function t(string $bare): string
    {
        return '`' . ($this->table)($bare) . '`';
    }

    public function q(?string $value): string
    {
        return null === $value ? 'NULL' : $this->db->quote($value);
    }

    public function n(?int $value): string
    {
        return null === $value ? 'NULL' : (string) $value;
    }

    /** @param list<string> $values */
    public function in(array $values): string
    {
        return [] === $values ? '(NULL)' : '(' . implode(',', array_map(fn (string $v): string => $this->q($v), $values)) . ')';
    }

    /** @param list<int> $values */
    public function inInt(array $values): string
    {
        return [] === $values ? '(0)' : '(' . implode(',', array_map('intval', $values)) . ')';
    }

    /** @return list<array<string, mixed>> */
    public function rows(string $sql): array
    {
        ++$this->statements;
        $result = $this->db->query($sql);
        if (false === $result) {
            throw new \RuntimeException('Query failed: ' . $this->db->error() . ' — ' . $sql);
        }
        $rows = [];
        while (false !== ($row = $this->db->fetchArray($result))) {
            $rows[] = $row;
        }

        return $rows;
    }

    /** @return array<string, mixed>|null */
    public function one(string $sql): ?array
    {
        return $this->rows($sql)[0] ?? null;
    }

    /** @return int affected rows */
    public function exec(string $sql): int
    {
        ++$this->statements;
        if (!$this->db->exec($sql)) {
            throw new \RuntimeException('Write failed: ' . $this->db->error() . ' — ' . $sql);
        }

        return (int) $this->db->getAffectedRows();
    }

    public function insert(string $sql): int
    {
        $this->exec($sql);

        return (int) $this->db->getInsertId();
    }

    /**
     * @template T
     * @param callable(): T $work
     * @return T
     */
    public function transaction(callable $work): mixed
    {
        // Re-entrant: MySQL has no nested transactions, and a second BEGIN would silently
        // commit the outer one. Only the outermost call begins, commits or rolls back.
        if ($this->depth > 0) {
            ++$this->depth;
            try {
                return $work();
            } finally {
                --$this->depth;
            }
        }
        $this->db->conn->begin_transaction();
        $this->depth = 1;
        try {
            $result = $work();
            $this->db->conn->commit();

            return $result;
        } catch (\Throwable $e) {
            $this->db->conn->rollback();
            throw $e;
        } finally {
            $this->depth = 0;
        }
    }
}
