<?php

declare(strict_types=1);

$GLOBALS['xoopsOption']['template_main'] = 'umami_credits.tpl';
require __DIR__ . '/header.php';
require XOOPS_ROOT_PATH . '/header.php';
umami_prepare_theme();

$GLOBALS['xoopsTpl']->assign([
    'credits' => $umamiHelper->repository()->mediaCredits($umamiLocale),
    'license_url' => XOOPS_URL . '/modules/umami/assets/images/content/LICENSE.txt',
]);
umami_assign_shell();
umami_meta([
    'title' => _MD_UMAMI_CREDITS,
    'summary' => _MD_UMAMI_CREDITS_INTRO,
    'url' => XOOPS_URL . '/modules/umami/credits.php',
    'type' => 'page',
]);

require XOOPS_ROOT_PATH . '/footer.php';
