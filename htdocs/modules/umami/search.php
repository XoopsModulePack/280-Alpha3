<?php

declare(strict_types=1);

use Xmf\Request;

$GLOBALS['xoopsOption']['template_main'] = 'umami_listing.tpl';
require __DIR__ . '/header.php';
require XOOPS_ROOT_PATH . '/header.php';
umami_prepare_theme();
$query = trim(Request::getString('q', '', 'GET'));
$items = '' === $query ? [] : $umamiHelper->repository()->search($query, 100, 0, $umamiLocale);
$GLOBALS['xoopsTpl']->assign([
    'listing_title' => _MD_UMAMI_SEARCH_RESULTS,
    'listing_intro' => '' === $query ? _MD_UMAMI_SEARCH_HINT : sprintf(_MD_UMAMI_SEARCH_FOR, $query),
    'listing_type' => 'search',
    'items' => $items,
    'categories' => [],
    'pagination' => ['total' => 0, 'left' => '', 'center' => '', 'right' => ''],
    'banner' => null,
]);
umami_assign_shell();
umami_meta(['title' => _MD_UMAMI_SEARCH_RESULTS, 'summary' => _MI_UMAMI_DESC, 'url' => XOOPS_URL . '/modules/umami/search.php' . ('' !== $query ? '?q=' . rawurlencode($query) : ''), 'type' => 'page']);
require XOOPS_ROOT_PATH . '/footer.php';
