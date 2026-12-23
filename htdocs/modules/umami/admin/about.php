<?php

declare(strict_types=1);

require __DIR__ . '/admin_header.php';
xoops_cp_header();
umami_admin_prepare();
$adminObject->displayNavigation(basename(__FILE__));
// Core module card: version, release date, credits, licence, requirements and docs/changelog.txt.
$adminObject->displayAbout(false);
// GD and upload limits, which media uploads and image variants depend on.
echo \Xoops\ModuleTools\Common\SysUtility::getServerStats();
$GLOBALS['xoopsTpl']->assign([
    'source_commit' => 'dd283a4388e8413394387253c33b30fdcd27e457',
]);
$GLOBALS['xoopsTpl']->display(XOOPS_ROOT_PATH . '/modules/umami/templates/admin/umami_admin_about.tpl');
require __DIR__ . '/admin_footer.php';
