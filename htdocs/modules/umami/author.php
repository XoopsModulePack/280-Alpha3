<?php

declare(strict_types=1);

use Xmf\Request;

$GLOBALS['xoopsOption']['template_main'] = 'umami_listing.tpl';
require __DIR__ . '/header.php';
require XOOPS_ROOT_PATH . '/header.php';
umami_prepare_theme();
$author = trim(Request::getString('name', '', 'GET'));
$items = $umamiHelper->repository()->byAuthor($author, 100, $umamiLocale);
$GLOBALS['xoopsTpl']->assign([
    'listing_title' => '' === $author ? _MD_UMAMI_AUTHORS : $author,
    'listing_intro' => _MD_UMAMI_AUTHOR_ARCHIVE,
    'listing_type' => 'author',
    'items' => $items,
    'categories' => [],
    'pagination' => ['total' => 0, 'left' => '', 'center' => '', 'right' => ''],
    'banner' => null,
]);
umami_assign_shell();
umami_meta(['title' => '' === $author ? _MD_UMAMI_AUTHORS : $author, 'summary' => _MI_UMAMI_DESC, 'url' => XOOPS_URL . '/modules/umami/author.php' . ('' !== $author ? '?name=' . rawurlencode($author) : ''), 'type' => 'page']);
require XOOPS_ROOT_PATH . '/footer.php';
