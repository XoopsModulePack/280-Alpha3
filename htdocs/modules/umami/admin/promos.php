<?php

declare(strict_types=1);

use Xmf\Request;
use XoopsModules\Umami\Application\AdminDataService;

require __DIR__ . '/admin_header.php';
/** @var \XoopsMySQLDatabase $db */
$db = \XoopsDatabaseFactory::getDatabaseConnection();
$service = new AdminDataService($db);
$op = Request::getString('op', 'list', 'request');
$id = Request::getInt('id', 0, 'request');
$actorId = (int) $GLOBALS['xoopsUser']->getVar('uid');
if ('delete' === $op) {
    umami_admin_delete('promos.php', static fn () => $service->deletePromo($id));
}
if ('save' === $op) {
    if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || !$GLOBALS['xoopsSecurity']->check()) {
        redirect_header('promos.php', 3, _AM_UMAMI_INVALID_TOKEN);
    }
    try {
        $service->savePromo($id, [
            'promo_key' => Request::getString('promo_key', '', 'post'),
            'promo_type' => Request::getString('promo_type', 'banner', 'post'),
            'target_content_id' => Request::getInt('target_content_id', 0, 'post'),
            'image_id' => Request::getInt('image_id', 0, 'post'),
        ] + umami_admin_locale_fields(['title', 'summary', 'link_label', 'copyright'], ['summary']), $actorId);
        redirect_header('promos.php', 2, _AM_UMAMI_SAVED);
    } catch (\Throwable $exception) {
        redirect_header('promos.php' . ($id > 0 ? '?op=edit&id=' . $id : ''), 4, sprintf(_AM_UMAMI_ERROR, $exception->getMessage()));
    }
}
xoops_cp_header();
umami_admin_prepare();
$adminObject->displayNavigation(basename(__FILE__));
$formMode = in_array($op, ['edit', 'new'], true);
$pager = $formMode ? null : umami_admin_pager($service->count('block'));
if (!$formMode) {
    $adminObject->addItemButton(_AM_UMAMI_ADD_PROMO, 'promos.php?op=new', 'add');
    $adminObject->displayButton('left');
}
$GLOBALS['xoopsTpl']->assign([
    'form_mode' => $formMode,
    'item' => ($formMode && $id > 0 ? $service->promo($id) : null) ?? ['id' => 0, 'block_key' => '', 'block_type' => 'banner', 'target_id' => 0, 'image_id' => 0, 'translations' => [], 'locks' => []],
    'items' => null === $pager ? [] : $service->promos($pager['limit'], $pager['start']),
    'pagenav' => $pager['nav'] ?? '',
    'media' => $service->media(),
    'token' => $GLOBALS['xoopsSecurity']->getTokenHTML(),
    'locales' => AdminDataService::locales(),
]);
$GLOBALS['xoopsTpl']->display(XOOPS_ROOT_PATH . '/modules/umami/templates/admin/umami_admin_promos.tpl');
require __DIR__ . '/admin_footer.php';
