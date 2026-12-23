<?php

declare(strict_types=1);

use Xmf\Module\Admin;

require dirname(__DIR__) . '/bootstrap.php';
\XoopsModules\Umami\Helper::getInstance()->loadLanguage('modinfo');
$icons = Admin::menuIconPath('');
$adminmenu = [
    ['title' => _MI_UMAMI_ADMENU_DASHBOARD, 'link' => 'admin/index.php', 'icon' => $icons . '/home.png'],
    ['title' => _MI_UMAMI_ADMENU_CONTENT, 'link' => 'admin/content.php', 'icon' => $icons . '/content.png'],
    ['title' => _MI_UMAMI_ADMENU_MEDIA, 'link' => 'admin/media.php', 'icon' => $icons . '/images.png'],
    ['title' => _MI_UMAMI_ADMENU_TAXONOMY, 'link' => 'admin/taxonomy.php', 'icon' => $icons . '/category.png'],
    ['title' => _MI_UMAMI_ADMENU_PROMOS, 'link' => 'admin/promos.php', 'icon' => $icons . '/blocks.png'],
    ['title' => _MI_UMAMI_ADMENU_IMPORT, 'link' => 'admin/import.php', 'icon' => $icons . '/database_go.png'],
    ['title' => _MI_UMAMI_ADMENU_SETUP, 'link' => 'admin/setup.php', 'icon' => $icons . '/settings.png'],
    ['title' => _MI_UMAMI_ADMENU_PERMISSIONS, 'link' => 'admin/permissions.php', 'icon' => $icons . '/permissions.png'],
    ['title' => _MI_UMAMI_ADMENU_ABOUT, 'link' => 'admin/about.php', 'icon' => $icons . '/about.png'],
];
