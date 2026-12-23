<?php

declare(strict_types=1);

use Xmf\Request;
use XoopsModules\Umami\Helper;

require_once dirname(__DIR__, 2) . '/mainfile.php';
require __DIR__ . '/bootstrap.php';

$itemId = Request::getInt('com_itemid', 0, 'GET');
$item = Helper::getInstance()->repository()->findPublished($itemId);
if (null === $item || !in_array((string) $item['type'], ['article', 'recipe'], true)) {
    redirect_header(XOOPS_URL . '/modules/umami/', 2, _NOPERM);
    exit;
}
$com_replytitle = (string) $item['title'];
require XOOPS_ROOT_PATH . '/include/comment_new.php';
