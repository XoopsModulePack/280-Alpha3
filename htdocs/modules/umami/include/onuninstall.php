<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

function xoops_module_pre_uninstall_umami(\XoopsModule $module): bool
{
    // The translation-layer schema has no foreign keys; XOOPS drops the listed tables.
    return true;
}

function xoops_module_uninstall_umami(\XoopsModule $module): bool
{
    /** @var \XoopsGroupPermHandler $permissions */
    $permissions = xoops_getHandler('groupperm');

    return $permissions->deleteByModule((int) $module->getVar('mid'));
}
