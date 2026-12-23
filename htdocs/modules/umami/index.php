<?php

declare(strict_types=1);

$GLOBALS['xoopsOption']['template_main'] = 'umami_index.tpl';
require __DIR__ . '/header.php';
require XOOPS_ROOT_PATH . '/header.php';
umami_prepare_theme();

$repository = $umamiHelper->repository();
$GLOBALS['xoopsTpl']->assign([
    'hero' => $repository->promo('umami_home_banner', $umamiLocale),
    'featured' => $repository->featured(1, $umamiLocale),
    'recipes' => $repository->published('recipe', 6, 0, $umamiLocale),
    'articles' => $repository->published('article', 3, 0, $umamiLocale),
    'categories' => $repository->terms('recipe_category', $umamiLocale),
    'footer_promo' => $repository->promo('umami_footer_promo', $umamiLocale),
]);
umami_assign_shell();
umami_meta(['title' => _MI_UMAMI_NAME, 'summary' => _MI_UMAMI_DESC, 'url' => XOOPS_URL . '/modules/umami/', 'type' => 'page']);

require XOOPS_ROOT_PATH . '/footer.php';
