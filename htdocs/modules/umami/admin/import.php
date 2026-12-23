<?php

declare(strict_types=1);

use Xmf\Request;
use XoopsModules\Umami\Infrastructure\SchemaMigration;

require __DIR__ . '/admin_header.php';
xoops_cp_header();
umami_admin_prepare();
$adminObject->displayNavigation(basename(__FILE__));

$message = '';
if ('import' === Request::getString('op', '', 'post')) {
    if (!$GLOBALS['xoopsSecurity']->check()) {
        redirect_header('import.php', 3, _AM_UMAMI_INVALID_TOKEN);
    }
    try {
        /** @var \XoopsMySQLDatabase $db */
        $db = \XoopsDatabaseFactory::getDatabaseConnection();
        $migration = new SchemaMigration($db, dirname(__DIR__));
        $message = $migration->hasContent() ? _AM_UMAMI_IMPORTED . ': ' . _YES
            : _AM_UMAMI_IMPORTED . ': ' . json_encode($migration->import((int) $GLOBALS['xoopsUser']->getVar('uid')));
    } catch (\Throwable $exception) {
        $message = sprintf(_AM_UMAMI_ERROR, $exception->getMessage());
    }
}
$seed = \XoopsModules\Umami\Import\DefaultContentReader::read(dirname(__DIR__) . '/testdata/default_content');
$GLOBALS['xoopsTpl']->assign([
    'message' => $message,
    'manifest' => $seed['manifest'] ?? [],
    'seed_counts' => ['content' => count($seed['content'] ?? []), 'terms' => count($seed['terms'] ?? []), 'media' => count($seed['media'] ?? []), 'promos' => count($seed['promos'] ?? [])],
    'token' => $GLOBALS['xoopsSecurity']->getTokenHTML(),
]);
$GLOBALS['xoopsTpl']->display(XOOPS_ROOT_PATH . '/modules/umami/templates/admin/umami_admin_import.tpl');
require __DIR__ . '/admin_footer.php';
