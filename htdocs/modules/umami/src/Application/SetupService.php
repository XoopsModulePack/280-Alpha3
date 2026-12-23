<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Application;

use XoopsModules\Umami\Infrastructure\SchemaMigration;

/** Explicit, repeatable site-level setup operations for the demonstration. */
final class SetupService
{
    public function __construct(
        private readonly \XoopsMySQLDatabase $db,
        private readonly string $moduleRoot,
    ) {
    }

    /** @param array{import?: bool, theme?: bool, startpage?: bool, blocks?: bool} $choices */
    public function apply(array $choices): void
    {
        if (!empty($choices['import'])) {
            $migration = new SchemaMigration($this->db, $this->moduleRoot);
            if (!$migration->hasContent()) {
                $migration->import(1);
            }
        }
        if (!empty($choices['theme'])) {
            // Module preference only: core applies it on Umami pages per request.
            $this->setConfig('theme', 'umami', $this->moduleId());
        }
        if (!empty($choices['startpage'])) {
            $this->setConfig('startpage', 'umami');
        }
        if (!empty($choices['blocks'])) {
            $this->enableBlocks();
        }
        if (function_exists('xoops_setActiveModules')) {
            xoops_setActiveModules();
        }
        if (class_exists('XoopsCache')) {
            \XoopsCache::delete('xoops_config');
        }
    }

    /** @return array<string, int|string|bool> */
    public function status(): array
    {
        $row = $this->one('SELECT COUNT(*) AS total FROM ' . $this->db->prefix('umami_item'));
        $blocks = $this->one('SELECT COUNT(*) AS total FROM ' . $this->db->prefix('newblocks') . " WHERE dirname='umami' AND visible=1");

        return [
            'content' => (int) ($row['total'] ?? 0),
            'theme' => $this->config('theme', $this->moduleId()),
            'startpage' => $this->config('startpage'),
            'blocks' => (int) ($blocks['total'] ?? 0),
        ];
    }

    private function enableBlocks(): void
    {
        $result = $this->db->query('SELECT bid FROM ' . $this->db->prefix('newblocks') . " WHERE dirname='umami' ORDER BY func_num");
        if (false === $result) {
            throw new \RuntimeException('Unable to read Umami blocks.');
        }
        /** @var \XoopsGroupPermHandler $permissions */
        $permissions = xoops_getHandler('groupperm');
        $weight = 20;
        while (false !== ($row = $this->db->fetchArray($result))) {
            $bid = (int) $row['bid'];
            $this->run('UPDATE ' . $this->db->prefix('newblocks') . ' SET visible=1, side=0, weight=' . $weight . ' WHERE bid=' . $bid);
            foreach ([XOOPS_GROUP_ADMIN, XOOPS_GROUP_USERS, XOOPS_GROUP_ANONYMOUS] as $groupId) {
                if (!in_array($groupId, $permissions->getGroupIds('block_read', $bid, 1), true)) {
                    $permissions->addRight('block_read', $bid, $groupId, 1);
                }
            }
            ++$weight;
        }
    }

    private function setConfig(string $name, string $value, int $moduleId = 0): void
    {
        if (null === $this->one('SELECT conf_id FROM ' . $this->db->prefix('config')
            . ' WHERE conf_modid=' . $moduleId . ' AND conf_name=' . $this->db->quote($name))) {
            throw new \RuntimeException('Missing preference "' . $name . '"; update the Umami module first.');
        }
        $this->run('UPDATE ' . $this->db->prefix('config') . ' SET conf_value=' . $this->db->quote($value)
            . ' WHERE conf_modid=' . $moduleId . ' AND conf_name=' . $this->db->quote($name));
    }

    private function config(string $name, int $moduleId = 0): string
    {
        $row = $this->one('SELECT conf_value FROM ' . $this->db->prefix('config')
            . ' WHERE conf_modid=' . $moduleId . ' AND conf_name=' . $this->db->quote($name));

        return (string) ($row['conf_value'] ?? '');
    }

    private function moduleId(): int
    {
        $row = $this->one('SELECT mid FROM ' . $this->db->prefix('modules') . " WHERE dirname='umami'");

        return (int) ($row['mid'] ?? 0);
    }

    /** @return array<string, mixed>|null */
    private function one(string $sql): ?array
    {
        $result = $this->db->query($sql, 1);
        if (false === $result || false === ($row = $this->db->fetchArray($result))) {
            return null;
        }

        return $row;
    }

    private function run(string $sql): void
    {
        if (!$this->db->exec($sql)) {
            throw new \RuntimeException('Setup database write failed: ' . $this->db->error());
        }
    }
}
