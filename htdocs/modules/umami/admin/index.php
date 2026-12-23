<?php

declare(strict_types=1);

require __DIR__ . '/admin_header.php';
xoops_cp_header();
umami_admin_prepare();
$adminObject->displayNavigation(basename(__FILE__));

$repository = $helper->repository();
// An item counts under each state one of its locales is in.
$stats = ['total' => $repository->adminCount()];
foreach (['published', 'draft', 'archived'] as $state) {
    $stats[$state] = $repository->adminCount($state);
}
$GLOBALS['xoopsTpl']->assign(['stats' => $stats, 'recent' => $repository->adminList('', '', 8)]);
$GLOBALS['xoopsTpl']->display(XOOPS_ROOT_PATH . '/modules/umami/templates/admin/umami_admin_index.tpl');
require __DIR__ . '/admin_footer.php';
