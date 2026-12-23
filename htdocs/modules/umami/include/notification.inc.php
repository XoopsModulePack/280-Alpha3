<?php

declare(strict_types=1);

use XoopsModules\Umami\Helper;

/** @return array<string, string> */
function umami_notify_iteminfo(string $category, int $itemId): array
{
    require_once dirname(__DIR__) . '/bootstrap.php';
    $item = Helper::getInstance()->repository()->findPublished($itemId);
    if (null === $item) {
        return ['name' => '', 'url' => ''];
    }

    return ['name' => (string) $item['title'], 'url' => (string) $item['url']];
}
