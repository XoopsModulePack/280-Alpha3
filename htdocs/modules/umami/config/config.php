<?php

declare(strict_types=1);

$dirname = basename(dirname(__DIR__));

return (object) [
    'name' => 'UMAMI ModuleConfigurator',
    'paths' => [
        'dirname' => $dirname,
        'admin' => XOOPS_ROOT_PATH . '/modules/' . $dirname . '/admin',
        'modPath' => XOOPS_ROOT_PATH . '/modules/' . $dirname,
        'modUrl' => XOOPS_URL . '/modules/' . $dirname,
        'uploadPath' => XOOPS_UPLOAD_PATH . '/' . $dirname,
        'uploadUrl' => XOOPS_UPLOAD_URL . '/' . $dirname,
    ],
    'uploadFolders' => [XOOPS_UPLOAD_PATH . '/' . $dirname],
    'copyBlankFiles' => [XOOPS_UPLOAD_PATH . '/' . $dirname],
    'copyTestFolders' => [],
    'templateFolders' => ['/templates/'],
    'oldFiles' => [],
    'oldFolders' => [],
    'renameTables' => [],
    'renameColumns' => [],
    'moduleStats' => [],
    'modCopyright' => 'XOOPS Project',
];
