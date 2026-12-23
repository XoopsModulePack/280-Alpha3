<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Application;

/** Keeps the configured rich-text editor within the editors installed in Core. */
final class EditorConfiguration
{
    public static function repair(\XoopsModule $module, \XoopsMySQLDatabase $db): void
    {
        xoops_load('xoopseditorhandler');
        $available = \XoopsEditorHandler::getInstance()->getList(false);
        if ([] === $available) {
            throw new \RuntimeException('XOOPS has no HTML-capable editor available.');
        }
        $result = $db->query('SELECT conf_id, conf_value FROM ' . $db->prefix('config')
            . ' WHERE conf_modid=' . (int) $module->getVar('mid') . " AND conf_name='editor'", 1);
        $row = false === $result ? false : $db->fetchArray($result);
        if (false === $row || isset($available[(string) $row['conf_value']])) {
            return;
        }
        $replacement = isset($available['tinymce7']) ? 'tinymce7' : (string) array_key_first($available);
        if (!$db->exec('UPDATE ' . $db->prefix('config') . ' SET conf_value=' . $db->quote($replacement)
            . ' WHERE conf_id=' . (int) $row['conf_id'])) {
            throw new \RuntimeException('The unavailable Umami editor configuration could not be repaired.');
        }
    }
}
