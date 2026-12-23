<?php

declare(strict_types=1);

$dirname = basename(dirname(__DIR__));

return [
    'name' => 'UMAMI PathConfigurator',
    'dirname' => $dirname,
    'admin' => XOOPS_ROOT_PATH . '/modules/' . $dirname . '/admin',
    'modPath' => XOOPS_ROOT_PATH . '/modules/' . $dirname,
    'modUrl' => XOOPS_URL . '/modules/' . $dirname,
    'uploadPath' => XOOPS_UPLOAD_PATH . '/' . $dirname,
    'uploadUrl' => XOOPS_UPLOAD_URL . '/' . $dirname,
    'uploadFolders' => [XOOPS_UPLOAD_PATH . '/' . $dirname],
];
