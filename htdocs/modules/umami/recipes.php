<?php

declare(strict_types=1);

use Xmf\Request;
use Xoops\ModuleTools\Common\Paginator;

$GLOBALS['xoopsOption']['template_main'] = 'umami_listing.tpl';
require __DIR__ . '/header.php';
require XOOPS_ROOT_PATH . '/header.php';
umami_prepare_theme();

$repository = $umamiHelper->repository();
$termId = Request::getInt('term', 0, 'GET');
$limit = max(1, min(48, (int) ($GLOBALS['xoopsModuleConfig']['items_per_page'] ?? 12)));
$total = $repository->countPublished('recipe', $termId > 0 ? $termId : null);
$paginator = new Paginator($total, $limit);
$bar = $paginator->makeBootStrapBar('page');
$offset = max(0, ($bar['current'] - 1) * $limit);
$term = $termId > 0 ? $repository->term($termId, $umamiLocale) : null;

$GLOBALS['xoopsTpl']->assign([
    'listing_title' => null === $term ? _MD_UMAMI_RECIPES : (string) $term['name'],
    'listing_intro' => '',
    'listing_type' => 'recipe',
    'items' => $repository->published('recipe', $limit, $offset, $umamiLocale, $termId > 0 ? $termId : null),
    'categories' => $repository->terms('recipe_category', $umamiLocale),
    'pagination' => $bar,
    'banner' => $repository->promo('umami_recipes_banner', $umamiLocale),
]);
umami_assign_shell();
umami_meta(['title' => null === $term ? _MD_UMAMI_RECIPES : (string) $term['name'], 'summary' => _MI_UMAMI_DESC, 'url' => XOOPS_URL . '/modules/umami/recipes.php' . ($termId > 0 ? '?term=' . $termId : ''), 'type' => 'page']);

require XOOPS_ROOT_PATH . '/footer.php';
