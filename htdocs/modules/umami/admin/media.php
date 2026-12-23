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
    umami_admin_delete('media.php', static fn () => $service->deleteMedia($id));
}
if ('save' === $op) {
    if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || !$GLOBALS['xoopsSecurity']->check()) {
        redirect_header('media.php', 3, _AM_UMAMI_INVALID_TOKEN);
    }
    try {
        $service->saveMedia($id, ['author_name' => Request::getString('author_name', '', 'post')] + umami_admin_locale_fields(['title', 'alt']),
            isset($_FILES['image']) && is_array($_FILES['image']) ? $_FILES['image'] : null, $actorId);
        redirect_header('media.php', 2, _AM_UMAMI_SAVED);
    } catch (\Throwable $exception) {
        redirect_header('media.php' . ($id > 0 ? '?op=edit&id=' . $id : ''), 4, sprintf(_AM_UMAMI_ERROR, $exception->getMessage()));
    }
}
xoops_cp_header();
umami_admin_prepare();
$adminObject->displayNavigation(basename(__FILE__));
$formMode = in_array($op, ['edit', 'new'], true);
$pager = $formMode ? null : umami_admin_pager($service->count('media'));
if (!$formMode) {
    $adminObject->addItemButton(_AM_UMAMI_ADD_MEDIA, 'media.php?op=new', 'add');
    $adminObject->displayButton('left');
}
$GLOBALS['xoopsTpl']->assign([
    'form_mode' => $formMode,
    'item' => ($formMode && $id > 0 ? $service->mediaItem($id) : null) ?? ['id' => 0, 'file_name' => '', 'author_name' => '', 'translations' => [], 'locks' => []],
    'items' => null === $pager ? [] : $service->media($pager['limit'], $pager['start']),
    'pagenav' => $pager['nav'] ?? '',
    'token' => $GLOBALS['xoopsSecurity']->getTokenHTML(),
    'locales' => AdminDataService::locales(),
]);
$GLOBALS['xoopsTpl']->display(XOOPS_ROOT_PATH . '/modules/umami/templates/admin/umami_admin_media.tpl');
require __DIR__ . '/admin_footer.php';
