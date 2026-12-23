<?php

declare(strict_types=1);

use Xmf\Request;
use XoopsModules\Umami\Helper;

require_once dirname(__DIR__, 2) . '/mainfile.php';
require __DIR__ . '/bootstrap.php';
$id = Request::getInt('id', 0, 'GET');
$item = Helper::getInstance()->repository()->findPublished($id);
$target = match ($item['type'] ?? '') {
    'recipe' => 'recipe.php',
    'article' => 'article.php',
    default => 'page.php',
};
$query = ['id' => $id, 'locale' => \XoopsModules\Umami\I18n\LocaleResolver::current()];
$mode = Request::getString('com_mode', '', 'GET');
if (in_array($mode, ['flat', 'thread', 'nest'], true)) {
    $query['com_mode'] = $mode;
}
foreach (['com_order', 'com_id', 'com_rootid'] as $parameter) {
    $value = Request::getInt($parameter, 0, 'GET');
    if ($value > 0) {
        $query[$parameter] = $value;
    }
}
header('Location: ' . XOOPS_URL . '/modules/umami/' . $target . '?' . http_build_query($query), true, 302);
exit;
