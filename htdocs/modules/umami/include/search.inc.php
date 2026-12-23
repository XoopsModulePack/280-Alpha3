<?php

declare(strict_types=1);

use XoopsModules\Umami\Helper;

/**
 * XOOPS global search supplies an array of terms, while userinfo/profile
 * supplies an empty string and a user ID to request that owner's content.
 *
 * @param string[]|string $queryarray
 * @return list<array<string, mixed>>
 */
function umami_search(array|string $queryarray, string $andor, int $limit, int $offset, int $userid = 0): array
{
    require_once dirname(__DIR__) . '/bootstrap.php';
    $query = trim(is_array($queryarray) ? implode(' ', array_map('strval', $queryarray)) : $queryarray);
    $ownerId = $userid > 0 ? $userid : null;
    if ('' === $query && null === $ownerId) {
        return [];
    }

    $repository = Helper::getInstance()->repository();
    $items = '' === $query
        ? $repository->published('', $limit, $offset, null, null, $ownerId)
        : $repository->search($query, $limit, $offset, null, $ownerId);

    $results = [];
    foreach ($items as $item) {
        $results[] = [
            'image' => 'assets/images/logo.svg',
            'link' => str_replace(XOOPS_URL . '/modules/umami/', '', (string) $item['url']),
            'title' => (string) $item['title'],
            'time' => (int) $item['published_at'],
            'uid' => (int) $item['owner_id'],
        ];
    }

    return $results;
}
