<?php

declare(strict_types=1);

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

require_once __DIR__ . '/preloads/autoloader.php';

if (!class_exists(\Xoops\ModuleTools\Bootstrap::class) && defined('XOOPS_PATH')) {
    $autoload = XOOPS_PATH . '/vendor/autoload.php';
    if (is_file($autoload)) {
        require_once $autoload;
    }
}

\Xoops\ModuleTools\Bootstrap::assertRuntime('1.0.0', '1.4.0');
