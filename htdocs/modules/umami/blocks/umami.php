<?php

declare(strict_types=1);

use XoopsModules\Umami\{
    Helper,
    Presentation\Url
};

require_once dirname(__DIR__) . '/bootstrap.php';

/** @param array<int, string> $options @return array<string, mixed> */
function umami_featured_show(array $options): array
{
    return ['items' => Helper::getInstance()->repository()->featured(max(1, (int) ($options[0] ?? 1)))];
}

/** @param array<int, string> $options @return array<string, mixed> */
function umami_promoted_show(array $options): array
{
    return ['items' => Helper::getInstance()->repository()->promoted(max(1, (int) ($options[0] ?? 4)))];
}

/** @return array<string, mixed> */
function umami_collections_show(): array
{
    $items = Helper::getInstance()->repository()->terms('recipe_category');
    foreach ($items as &$item) {
        $item['url'] = XOOPS_URL . '/modules/umami/recipes.php?' . http_build_query([
            'term' => (int) $item['id'],
            'locale' => \XoopsModules\Umami\I18n\LocaleResolver::current(),
        ]);
    }
    unset($item);

    return ['items' => $items];
}

/** @param array<int, string> $options @return array<string, mixed> */
function umami_latest_show(array $options): array
{
    return ['items' => Helper::getInstance()->repository()->published('', max(1, (int) ($options[0] ?? 4)))];
}

/** @param array<int, string> $options */
function umami_featured_edit(array $options): string
{
    return umami_block_number_form($options, 1);
}

/** @param array<int, string> $options */
function umami_promoted_edit(array $options): string
{
    return umami_block_number_form($options, 4);
}

/** @param array<int, string> $options */
function umami_latest_edit(array $options): string
{
    return umami_block_number_form($options, 4);
}

/** @param array<int, string> $options */
function umami_block_number_form(array $options, int $default): string
{
    $helper = \XoopsModules\Umami\Helper::getInstance();
    $helper->loadLanguage('blocks');
    $value = max(1, min(20, (int) ($options[0] ?? $default)));

    return '<label>' . htmlspecialchars(_MB_UMAMI_ITEMS, ENT_QUOTES, 'UTF-8')
        . ' <input type="number" name="options[0]" min="1" max="20" value="' . $value . '"></label>';
}
