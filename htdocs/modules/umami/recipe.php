<?php

declare(strict_types=1);

use Xmf\Request;

$GLOBALS['xoopsOption']['template_main'] = 'umami_recipe.tpl';
require __DIR__ . '/header.php';
require XOOPS_ROOT_PATH . '/header.php';
umami_prepare_theme();

$id = Request::getInt('id', 0, 'GET');
$item = umami_find_item($id, 'recipe');
if (null === $item) {
    redirect_header(XOOPS_URL . '/modules/umami/recipes.php', 2, _MD_UMAMI_NOT_FOUND);
}
$GLOBALS['xoopsTpl']->assign(['item' => umami_detail_view($item), 'related' => $umamiHelper->repository()->related($id, 3, $umamiLocale)]);
umami_assign_shell();
umami_meta($item);

$GLOBALS['xoopsOption']['commentsnav'] = 'both';
$GLOBALS['xoopsOption']['comment_id'] = $id;
if (!$GLOBALS['xoopsTpl']->getTemplateVars('umami_preview')) {
    require XOOPS_ROOT_PATH . '/include/comment_view.php';
}
require XOOPS_ROOT_PATH . '/footer.php';
