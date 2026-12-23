<?php

declare(strict_types=1);

use Xoops\ModuleTools\Common\Configurator;
use Xoops\ModuleTools\Module\Installer;
use XoopsModules\Umami\{
    Application\EditorConfiguration,
    Infrastructure\SchemaMigration
};

require dirname(__DIR__) . '/bootstrap.php';

function xoops_module_pre_update_umami(\XoopsModule $module): bool
{
    try {
        Installer::createUploadFolders(new Configurator(dirname(__DIR__)));

        return true;
    } catch (\Throwable $exception) {
        $module->setErrors($exception->getMessage());

        return false;
    }
}

function xoops_module_update_umami(\XoopsModule $module, int|string|null $previousVersion = null): bool
{
    try {
        $configurator = new Configurator(dirname(__DIR__));
        Installer::createUploadFolders($configurator);
        Installer::copyBlankFiles($configurator);
        Installer::purgeHtmlTemplates($module);
        /** @var \XoopsMySQLDatabase $db */
        $db = \XoopsDatabaseFactory::getDatabaseConnection();
        // First-release installs move to the translation-layer schema (demo content is re-imported);
        // later updates only verify the live shape against the golden DDL.
        $migration = new SchemaMigration($db, dirname(__DIR__));
        if ($migration->needsMigration()) {
            $user = $GLOBALS['xoopsUser'] ?? null;
            $migration->migrate($user instanceof \XoopsUser ? (int) $user->getVar('uid') : 1);
        } else {
            $migration->createMissingTables();
            $migration->assertShape();
        }
        EditorConfiguration::repair($module, $db);
        return true;
    } catch (\Throwable $exception) {
        $module->setErrors($exception->getMessage());

        return false;
    }
}
