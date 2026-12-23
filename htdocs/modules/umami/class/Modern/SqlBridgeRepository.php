<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Modern;

use Xmf\Bridge\EntityRepositoryInterface;
use Xmf\Bridge\TranslatedCriteria;

/** @internal Transition-only SQL mapper shared by this module's bridge repositories. */
abstract class SqlBridgeRepository implements EntityRepositoryInterface
{
    private readonly string $table;

    /**
     * @param list<string> $columns
     * @param class-string $entityClass
     * @param \Closure(array<string,mixed>):object $fromRow
     * @param \Closure(object):array<string,mixed> $toRow
     */
    protected function __construct(
        private readonly \XoopsMySQLDatabase $db,
        string $table,
        private readonly string $key,
        private readonly array $columns,
        private readonly string $entityClass,
        private readonly \Closure $fromRow,
        private readonly \Closure $toRow,
    ) {
        $this->table = $db->prefix($table);
    }

    public function find(int $id): ?object
    {
        $result = $this->db->query(sprintf(
            'SELECT * FROM `%s` WHERE `%s` = %d LIMIT 1',
            $this->table,
            $this->key,
            $id,
        ));
        if (!$this->db->isResultSet($result) || !($result instanceof \mysqli_result)) {
            return null;
        }
        $row = $this->db->fetchArray($result);
        return is_array($row) ? ($this->fromRow)($row) : null;
    }

    public function save(object $entity, ?bool $isNew = null): object
    {
        $this->assertEntity($entity);
        $row = ($this->toRow)($entity);
        $id = (int) ($row[$this->key] ?? 0);
        if ($isNew ?? ($id === 0)) {
            $insert = $id > 0 ? $row : array_diff_key($row, [$this->key => true]);
            $columns = array_keys($insert);
            $sql = sprintf(
                'INSERT INTO `%s` (`%s`) VALUES (%s)',
                $this->table,
                implode('`, `', $columns),
                implode(', ', array_map($this->renderValue(...), array_values($insert))),
            );
            if (!$this->db->exec($sql)) {
                throw new \RuntimeException('Insert failed for ' . $this->table . ': ' . $this->db->error());
            }
            $row[$this->key] = $id > 0 ? $id : (int) $this->db->getInsertId();
            return ($this->fromRow)($row);
        }

        $assignments = [];
        foreach ($row as $column => $value) {
            if ($column !== $this->key) {
                $assignments[] = sprintf('`%s` = %s', $column, $this->renderValue($value));
            }
        }
        if ($assignments === []) {
            return $entity; // key-only table: nothing to update
        }
        $sql = sprintf(
            'UPDATE `%s` SET %s WHERE `%s` = %d',
            $this->table,
            implode(', ', $assignments),
            $this->key,
            $id,
        );
        if (!$this->db->exec($sql)) {
            throw new \RuntimeException('Update failed for ' . $this->table . ': ' . $this->db->error());
        }
        return $entity;
    }

    public function delete(object $entity): bool
    {
        $this->assertEntity($entity);
        $row = ($this->toRow)($entity);
        return $this->db->exec(sprintf(
            'DELETE FROM `%s` WHERE `%s` = %d',
            $this->table,
            $this->key,
            (int) $row[$this->key],
        ));
    }

    /** @return list<object> */
    public function findBy(TranslatedCriteria $criteria): array
    {
        $sql = 'SELECT * FROM `' . $this->table . '`' . $this->whereClause($criteria);
        if ($criteria->sort !== '') {
            $this->assertColumn($criteria->sort);
            $order = strtoupper(trim($criteria->order));
            if (!in_array($order, ['ASC', 'DESC'], true)) {
                throw new \LogicException(sprintf('%s rejects ORDER BY direction "%s".', static::class, $criteria->order));
            }
            $sql .= sprintf(' ORDER BY `%s` %s', $criteria->sort, $order);
        }
        if ($criteria->limit > 0) {
            $sql .= sprintf(' LIMIT %d OFFSET %d', $criteria->limit, $criteria->start);
        }
        $result = $this->db->query($sql);
        if (!$this->db->isResultSet($result) || !($result instanceof \mysqli_result)) {
            return [];
        }
        $entities = [];
        while (false !== ($row = $this->db->fetchArray($result))) {
            $entities[] = ($this->fromRow)($row);
        }
        return $entities;
    }

    public function countBy(TranslatedCriteria $criteria): int
    {
        $result = $this->db->query(
            'SELECT COUNT(*) AS `count` FROM `' . $this->table . '`' . $this->whereClause($criteria),
        );
        if (!$this->db->isResultSet($result) || !($result instanceof \mysqli_result)) {
            return 0;
        }
        $row = $this->db->fetchArray($result);
        return is_array($row) ? (int) ($row['count'] ?? 0) : 0;
    }

    private function whereClause(TranslatedCriteria $criteria): string
    {
        if ($criteria->isUnfiltered()) {
            return '';
        }
        $parts = [];
        foreach ($criteria->conditions as $condition) {
            $column = (string) $condition['column'];
            $this->assertColumn($column);
            $operator = strtoupper(trim((string) $condition['operator']));
            $connector = strtoupper(trim((string) ($condition['condition'] ?? 'AND')));
            if (!in_array($operator, self::OPERATORS, true) || !in_array($connector, ['AND', 'OR'], true)) {
                throw new \LogicException(sprintf('%s rejects operator "%s" / connector "%s".', static::class, $operator, $connector));
            }
            $value = in_array($operator, ['IN', 'NOT IN'], true)
                ? $this->renderList((array) $condition['value'])
                : $this->renderValue($condition['value']);
            $prefix = $parts === [] ? '' : ' ' . $connector . ' ';
            $clause = sprintf('%s`%s` %s %s', $prefix, $column, $operator, $value);
            if (in_array($operator, ['LIKE', 'NOT LIKE'], true)) {
                $clause .= ' ESCAPE ' . $this->db->quote('\\');
            }
            $parts[] = $clause;
        }
        return ' WHERE ' . implode('', $parts);
    }

    /** @param list<mixed> $values */
    private function renderList(array $values): string
    {
        return $values === []
            ? '(NULL)'
            : '(' . implode(', ', array_map($this->renderValue(...), $values)) . ')';
    }

    private function renderValue(mixed $value): string
    {
        return match (true) {
            $value === null => 'NULL',
            is_int($value) => (string) $value,
            is_float($value) => (string) $value,
            is_bool($value) => $value ? '1' : '0',
            default => $this->db->quote((string) $value),
        };
    }

    private const OPERATORS = ['=', '!=', '<>', '<', '>', '<=', '>=', 'LIKE', 'NOT LIKE', 'IN', 'NOT IN'];

    private function assertColumn(string $column): void
    {
        if (!in_array($column, $this->columns, true)) {
            throw new \LogicException(sprintf('%s column "%s" is not queryable.', static::class, $column));
        }
    }

    private function assertEntity(object $entity): void
    {
        $entityClass = $this->entityClass;
        if (!$entity instanceof $entityClass) {
            throw new \InvalidArgumentException(sprintf('%s accepts %s only.', static::class, $entityClass));
        }
    }
}