<?php

declare(strict_types=1);

use Xoops\ModuleTools\Common\Configurator;
use Xoops\ModuleTools\Module\Installer;
use XoopsModules\Umami\{
    Application\EditorConfiguration,
    Infrastructure\SchemaMigration
};

require dirname(__DIR__) . '/bootstrap.php';

function xoops_module_pre_install_umami(\XoopsModule $module): bool
{
    try {
        Installer::prepare($module, new Configurator(dirname(__DIR__)));

        return true;
    } catch (\Throwable $exception) {
        $module->setErrors($exception->getMessage());

        return false;
    }
}

function xoops_module_install_umami(\XoopsModule $module): bool
{
    try {
        $moduleId = (int) $module->getVar('mid');
        /** @var \XoopsGroupPermHandler $permissions */
        $permissions = xoops_getHandler('groupperm');
        foreach ([XOOPS_GROUP_ADMIN, XOOPS_GROUP_USERS, XOOPS_GROUP_ANONYMOUS] as $groupId) {
            $permissions->addRight('umami_view', 1, $groupId, $moduleId);
        }
        foreach (['umami_author', 'umami_publish', 'umami_manage'] as $permission) {
            $permissions->addRight($permission, 1, XOOPS_GROUP_ADMIN, $moduleId);
        }
        Installer::install($module, new Configurator(dirname(__DIR__)));
        /** @var \XoopsMySQLDatabase $db */
        $db = \XoopsDatabaseFactory::getDatabaseConnection();
        // The installer ran sql/translation-layer.golden.sql; refuse if the result differs from it.
        (new SchemaMigration($db, dirname(__DIR__)))->assertShape();
        EditorConfiguration::repair($module, $db);
        return true;
    } catch (\Throwable $exception) {
        $module->setErrors($exception->getMessage());

        return false;
    }
}
