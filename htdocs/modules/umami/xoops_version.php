<?php

declare(strict_types=1);


require_once __DIR__ . '/preloads/autoloader.php';
$moduleDirName = basename(__DIR__);

$modversion = [
    'version'             => '1.0.0',
    'module_status'       => 'Alpha 1',
    'release_date'        => '2026/08/05',
    'name'                => _MI_UMAMI_NAME,
    'description'         => _MI_UMAMI_DESC,
    'author'              => 'XOOPS Development Team',
    'credits'             => 'Drupal Umami contributors and XOOPS Development Team',
    'license'             => 'GPL 2.0 or later; demo images CC BY-SA 4.0',
    'license_url'         => 'https://www.gnu.org/licenses/gpl-2.0.html',
    // The core About screen prefixes module_website_url with http://.
    'module_website_url'  => 'xoops.org',
    'module_website_name' => 'XOOPS',
    'min_php'             => '8.4', // XOOPS 2.8.0 floor
    'min_xoops'           => '2.8.0',
    'min_admin'           => '1.2',
    'min_db'              => ['mysql' => '5.7'],
    'image'               => 'assets/images/logo.svg',
    'dirname'             => $moduleDirName,
    'hasAdmin'            => 1,
    'system_menu'         => 1,
    'adminindex'          => 'admin/index.php',
    'adminmenu'           => 'admin/menu.php',
    'hasMain'             => 1,
    'onInstall'           => 'include/oninstall.php',
    'onUpdate'            => 'include/onupdate.php',
    'onUninstall'         => 'include/onuninstall.php',
    // The golden DDL is the only schema source (docs/umami/translation-layer-design.md).
    'sqlfile'             => ['mysql' => 'sql/translation-layer.golden.sql'],
    'tables'              => [
        'umami_item', 'umami_recipe', 'umami_recipe_locale', 'umami_recipe_revision',
        'umami_recipe_ingredient', 'umami_article', 'umami_article_locale', 'umami_article_revision',
        'umami_page', 'umami_page_locale', 'umami_page_revision', 'umami_media',
        'umami_media_locale', 'umami_block', 'umami_block_locale', 'umami_taxonomies',
        'umami_terms', 'umami_term_locale', 'umami_term_items', 'umami_field_state',
        'umami_translation_memory', 'umami_glossary', 'umami_slug', 'umami_workflow_log',
    ],
];

$modversion['sub'][] = ['name' => _MI_UMAMI_MENU_RECIPES, 'url' => 'recipes.php'];
$modversion['sub'][] = ['name' => _MI_UMAMI_MENU_ARTICLES, 'url' => 'articles.php'];
$modversion['sub'][] = ['name' => _MI_UMAMI_MENU_ABOUT, 'url' => 'page.php?id=1'];

$modversion['hasSearch']      = 1;
$modversion['search']['file'] = 'include/search.inc.php';
$modversion['search']['func'] = 'umami_search';

$modversion['hasComments']          = 1;
$modversion['comments']['itemName'] = 'id';
$modversion['comments']['pageName'] = 'content.php';
$modversion['comments']['callbackFile']        = 'include/comment_functions.php';
$modversion['comments']['callback']['approve'] = 'umami_comments_approve';
$modversion['comments']['callback']['update']  = 'umami_comments_update';

$modversion['hasNotification'] = 1;
$modversion['notification'] = [
    'lookup_file' => 'include/notification.inc.php',
    'lookup_func' => 'umami_notify_iteminfo',
    'category' => [
        ['name' => 'global', 'title' => _MI_UMAMI_NOTIFY_GLOBAL, 'description' => _MI_UMAMI_NOTIFY_GLOBAL_DESC, 'subscribe_from' => ['index.php']],
        ['name' => 'content', 'title' => _MI_UMAMI_NOTIFY_CONTENT, 'description' => _MI_UMAMI_NOTIFY_CONTENT_DESC, 'subscribe_from' => ['article.php', 'recipe.php'], 'item_name' => 'id', 'allow_bookmark' => 1],
    ],
    'event' => [
        ['name' => 'new_content', 'category' => 'global', 'title' => _MI_UMAMI_NOTIFY_NEW, 'caption' => _MI_UMAMI_NOTIFY_NEW_CAPTION, 'description' => _MI_UMAMI_NOTIFY_NEW_DESC, 'mail_template' => 'new_content', 'mail_subject' => _MI_UMAMI_NOTIFY_NEW_SUBJECT],
        ['name' => 'content_updated', 'category' => 'content', 'title' => _MI_UMAMI_NOTIFY_UPDATED, 'caption' => _MI_UMAMI_NOTIFY_UPDATED_CAPTION, 'description' => _MI_UMAMI_NOTIFY_UPDATED_DESC, 'mail_template' => 'content_updated', 'mail_subject' => _MI_UMAMI_NOTIFY_UPDATED_SUBJECT],
    ],
];

$modversion['templates'] = [
    ['file' => 'umami_nav.tpl', 'description' => _MI_UMAMI_TPL_INDEX],
    ['file' => 'umami_index.tpl', 'description' => _MI_UMAMI_TPL_INDEX],
    ['file' => 'umami_listing.tpl', 'description' => _MI_UMAMI_TPL_LISTING],
    ['file' => 'umami_recipe.tpl', 'description' => _MI_UMAMI_TPL_RECIPE],
    ['file' => 'umami_article.tpl', 'description' => _MI_UMAMI_TPL_ARTICLE],
    ['file' => 'umami_page.tpl', 'description' => _MI_UMAMI_TPL_PAGE],
    ['file' => 'umami_taxonomy.tpl', 'description' => _MI_UMAMI_TPL_TAXONOMY],
    ['file' => 'umami_credits.tpl', 'description' => _MI_UMAMI_TPL_PAGE],
    ['file' => 'admin/umami_admin_index.tpl', 'description' => _MI_UMAMI_TPL_ADMIN_INDEX],
    ['file' => 'admin/umami_admin_content.tpl', 'description' => _MI_UMAMI_TPL_ADMIN_CONTENT],
    ['file' => 'admin/umami_admin_import.tpl', 'description' => _MI_UMAMI_TPL_ADMIN_IMPORT],
    ['file' => 'admin/umami_admin_about.tpl', 'description' => _MI_UMAMI_TPL_ADMIN_INDEX],
    ['file' => 'admin/umami_admin_media.tpl', 'description' => _MI_UMAMI_TPL_ADMIN_CONTENT],
    ['file' => 'admin/umami_admin_taxonomy.tpl', 'description' => _MI_UMAMI_TPL_ADMIN_CONTENT],
    ['file' => 'admin/umami_admin_promos.tpl', 'description' => _MI_UMAMI_TPL_ADMIN_CONTENT],
    ['file' => 'admin/umami_admin_setup.tpl', 'description' => _MI_UMAMI_TPL_ADMIN_INDEX],
];

$blocks = [
    ['featured', _MI_UMAMI_BLOCK_FEATURED, 'umami_featured_show', 'umami_featured_edit', '1'],
    ['promoted', _MI_UMAMI_BLOCK_PROMOTED, 'umami_promoted_show', 'umami_promoted_edit', '4'],
    ['collections', _MI_UMAMI_BLOCK_COLLECTIONS, 'umami_collections_show', '', ''],
    ['latest', _MI_UMAMI_BLOCK_LATEST, 'umami_latest_show', 'umami_latest_edit', '4'],
];
foreach ($blocks as [$file, $name, $show, $edit, $options]) {
    $block = [
        'file' => 'umami.php', 'name' => $name, 'description' => '',
        'show_func' => $show, 'options' => $options,
        'template' => 'umami_' . $file . '.tpl',
    ];
    if ('' !== $edit) {
        $block['edit_func'] = $edit;
    }
    $modversion['blocks'][] = $block;
}

xoops_load('xoopseditorhandler');
$editorHandler = \XoopsEditorHandler::getInstance();
$modversion['config'][] = [
    'name' => 'editor', 'title' => '_MI_UMAMI_EDITOR', 'description' => '_MI_UMAMI_EDITOR_DESC',
    'formtype' => 'select', 'valuetype' => 'text', 'options' => $editorHandler->getOptionList(), 'default' => 'tinymce7',
];
$modversion['config'][] = [
    'name' => 'items_per_page', 'title' => '_MI_UMAMI_ITEMS_PER_PAGE', 'description' => '_MI_UMAMI_ITEMS_PER_PAGE_DESC',
    'formtype' => 'textbox', 'valuetype' => 'int', 'default' => 12,
];
$modversion['config'][] = [
    'name' => 'admin_items_per_page', 'title' => '_MI_UMAMI_ADMIN_ITEMS_PER_PAGE', 'description' => '_MI_UMAMI_ADMIN_ITEMS_PER_PAGE_DESC',
    'formtype' => 'textbox', 'valuetype' => 'int', 'default' => 25,
];
$modversion['config'][] = [
    'name' => 'content_locales', 'title' => '_MI_UMAMI_CONTENT_LOCALES', 'description' => '_MI_UMAMI_CONTENT_LOCALES_DESC',
    'formtype' => 'textbox', 'valuetype' => 'text', 'default' => 'en,es',
];
$modversion['config'][] = [
    'name' => 'fallback_locale', 'title' => '_MI_UMAMI_FALLBACK_LOCALE', 'description' => '_MI_UMAMI_FALLBACK_LOCALE_DESC',
    'formtype' => 'textbox', 'valuetype' => 'text', 'default' => 'en',
];
$modversion['config'][] = [
    'name' => 'show_build_overlay', 'title' => '_MI_UMAMI_BUILD_OVERLAY', 'description' => '_MI_UMAMI_BUILD_OVERLAY_DESC',
    'formtype' => 'yesno', 'valuetype' => 'int', 'default' => 1,
];
$modversion['config'][] = [
    'name' => 'theme', 'title' => '_MI_UMAMI_THEME', 'description' => '_MI_UMAMI_THEME_DESC',
    'formtype' => 'theme', 'valuetype' => 'text', 'default' => 'umami',
];
