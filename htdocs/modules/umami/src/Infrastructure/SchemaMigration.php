<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Infrastructure;

use XoopsModules\Umami\Import\LayerImporter;
use XoopsModules\Umami\Translation\{Canonicalizer, SlugRegistry, Sql};

/**
 * Moves an installed Umami to the translation-layer schema and guards its shape.
 *
 * The golden DDL (sql/translation-layer.golden.sql) is the only schema source: the XOOPS
 * installer runs it as the module sqlfile, an update from the first-release 17-table schema
 * runs it here, and verify() compares live columns with it and refuses on a mismatch
 * instead of letting a drifted schema look like a successful upgrade.
 */
final class SchemaMigration
{
    /** The first-release schema: renamed to umami_legacy_* (kept), demo content re-imported. */
    public const LEGACY_TABLES = [
        'umami_content_term', 'umami_ingredient_i18n', 'umami_ingredient', 'umami_step_i18n', 'umami_step',
        'umami_recipe_revision', 'umami_revision_i18n', 'umami_workflow_log', 'umami_promo_i18n', 'umami_promo',
        'umami_revision', 'umami_term_i18n', 'umami_term', 'umami_media_i18n', 'umami_media', 'umami_seed_map', 'umami_content',
    ];

    public static function backupName(string $legacyTable): string
    {
        return 'umami_legacy_' . substr($legacyTable, strlen('umami_'));
    }

    public function __construct(private readonly \XoopsMySQLDatabase $db, private readonly string $moduleDir)
    {
    }

    public function goldenPath(): string
    {
        return $this->moduleDir . '/sql/translation-layer.golden.sql';
    }

    /** @return array<string, list<string>> bare table => column names, in golden order */
    public function goldenTables(): array
    {
        $tables = [];
        $current = null;
        foreach (preg_split('/\R/', (string) file_get_contents($this->goldenPath())) ?: [] as $line) {
            if (preg_match('/^CREATE TABLE `([a-z_]+)`/', $line, $m)) {
                $current = $m[1];
                $tables[$current] = [];
            } elseif (null !== $current && preg_match('/^\s+`([a-z_]+)`\s/', $line, $m)) {
                $tables[$current][] = $m[1];
            } elseif (str_starts_with($line, ')')) {
                $current = null;
            }
        }

        return $tables;
    }

    public function needsMigration(): bool
    {
        return $this->exists('umami_content') && !$this->exists('umami_item');
    }

    /**
     * Rename the first-release tables to umami_legacy_*, create the golden ones, re-import the demo content.
     *
     * @return array<string, int> imported rows per kind
     */
    public function migrate(int $actor): array
    {
        $this->db->exec('SET FOREIGN_KEY_CHECKS = 0');
        try {
            // Kept, not dropped: each legacy table is renamed to umami_legacy_* so the switch is
            // reversible and the old data stays inspectable. umami_media and umami_workflow_log
            // exist in both schemas with different columns; the golden DDL recreates them.
            foreach (self::LEGACY_TABLES as $table) {
                if ($this->exists($table)) {
                    $backup = self::backupName($table);
                    $this->run('DROP TABLE IF EXISTS `' . $this->db->prefix($backup) . '`');
                    $this->run('RENAME TABLE `' . $this->db->prefix($table) . '` TO `' . $this->db->prefix($backup) . '`');
                }
            }
        } finally {
            $this->db->exec('SET FOREIGN_KEY_CHECKS = 1');
        }
        $this->createMissingTables();
        $this->assertShape();

        return $this->import($actor);
    }

    /** Import the pinned demo dataset into empty golden tables. */
    public function import(int $actor): array
    {
        $seed = \XoopsModules\Umami\Import\DefaultContentReader::read($this->moduleDir . '/testdata/default_content');
        $sql = Sql::forSite($this->db, \XoopsModules\Umami\Helper::SHARED_TABLES);

        return (new LayerImporter($sql, new Canonicalizer(), new SlugRegistry($sql), $actor, $this->moduleDir . '/assets/images/content'))->import($seed, time());
    }

    public function hasContent(): bool
    {
        $result = $this->db->query('SELECT id FROM ' . $this->db->prefix('umami_item') . ' LIMIT 1');

        return false !== $result && false !== $this->db->fetchArray($result);
    }

    /** @return list<string> human-readable differences between live tables and the golden DDL */
    public function verify(): array
    {
        $problems = [];
        foreach ($this->goldenTables() as $table => $columns) {
            if (!$this->exists($table)) {
                $problems[] = "missing table {$table}";
                continue;
            }
            $live = [];
            $result = $this->db->query('SHOW COLUMNS FROM `' . $this->db->prefix($table) . '`');
            while (false !== $result && false !== ($row = $this->db->fetchArray($result))) {
                $live[] = (string) $row['Field'];
            }
            if ($live !== $columns) {
                $problems[] = "{$table}: expected " . implode(',', $columns) . ' but found ' . implode(',', $live);
            }
        }

        return $problems;
    }

    public function assertShape(): void
    {
        $problems = $this->verify();
        if ([] !== $problems) {
            throw new \RuntimeException('Umami schema does not match sql/translation-layer.golden.sql: ' . implode('; ', $problems));
        }
    }

    /** Create every golden table that doesn't exist yet (fresh install, interrupted migration, new table). */
    public function createMissingTables(): void
    {
        require_once XOOPS_ROOT_PATH . '/class/database/sqlutility.php';
        $pieces = [];
        \SqlUtility::splitMySqlFile($pieces, (string) file_get_contents($this->goldenPath()));
        foreach ($pieces as $piece) {
            $prefixed = \SqlUtility::prefixQuery(trim($piece), $this->db->prefix());
            if (false !== $prefixed && !$this->exists($prefixed[4])) {
                $this->run($prefixed[0]);
            }
        }
    }

    private function exists(string $table): bool
    {
        $result = $this->db->query('SHOW TABLES LIKE ' . $this->db->quote($this->db->prefix($table)));

        return false !== $result && false !== $this->db->fetchArray($result);
    }

    private function run(string $sql): void
    {
        if (!$this->db->exec($sql)) {
            throw new \RuntimeException('Umami schema migration failed: ' . $this->db->error());
        }
    }
}
