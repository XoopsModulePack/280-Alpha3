<?php

declare(strict_types=1);

use Xmf\Request;

$GLOBALS['xoopsOption']['template_main'] = 'umami_page.tpl';
require __DIR__ . '/header.php';
require XOOPS_ROOT_PATH . '/header.php';
umami_prepare_theme();

$id = Request::getInt('id', 1, 'GET');
$item = umami_find_item($id, 'page');
if (null === $item) {
    redirect_header(XOOPS_URL . '/modules/umami/', 2, _MD_UMAMI_NOT_FOUND);
}
$GLOBALS['xoopsTpl']->assign('item', $item);
umami_assign_shell();
umami_meta($item);

require XOOPS_ROOT_PATH . '/footer.php';
