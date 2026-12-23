<?php

declare(strict_types=1);

use Xmf\Request;
use XoopsModules\Umami\Application\SetupService;

require __DIR__ . '/admin_header.php';
xoops_cp_header();
umami_admin_prepare();
$adminObject->displayNavigation(basename(__FILE__));
/** @var \XoopsMySQLDatabase $db */
$db = \XoopsDatabaseFactory::getDatabaseConnection();
$service = new SetupService($db, dirname(__DIR__));
if ('apply' === Request::getString('op', '', 'post')) {
    if (!$GLOBALS['xoopsSecurity']->check()) {
        redirect_header('setup.php', 3, _AM_UMAMI_INVALID_TOKEN);
    }
    try {
        $service->apply([
            'import' => 1 === Request::getInt('import', 0, 'post'),
            'theme' => 1 === Request::getInt('theme', 0, 'post'),
            'startpage' => 1 === Request::getInt('startpage', 0, 'post'),
            'blocks' => 1 === Request::getInt('blocks', 0, 'post'),
        ]);
        redirect_header('setup.php', 2, _AM_UMAMI_SETUP_DONE);
    } catch (\Throwable $exception) {
        redirect_header('setup.php', 4, sprintf(_AM_UMAMI_ERROR, $exception->getMessage()));
    }
}
$GLOBALS['xoopsTpl']->assign(['status' => $service->status(), 'token' => $GLOBALS['xoopsSecurity']->getTokenHTML()]);
$GLOBALS['xoopsTpl']->display(XOOPS_ROOT_PATH . '/modules/umami/templates/admin/umami_admin_setup.tpl');
require __DIR__ . '/admin_footer.php';
