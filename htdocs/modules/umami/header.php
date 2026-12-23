<?php

declare(strict_types=1);

use Xmf\Metagen;
use XoopsModules\Umami\{
    Helper,
    I18n\LocaleResolver,
    Security\Permission
};

require_once dirname(__DIR__, 2) . '/mainfile.php';
require_once __DIR__ . '/bootstrap.php';

$umamiHelper = Helper::getInstance();
$umamiHelper->loadLanguage('main');
$umamiLocale = LocaleResolver::current();
if (!Permission::allows('umami_view')) {
    redirect_header(XOOPS_URL . '/', 3, _NOPERM);
    exit;
}

function umami_prepare_theme(): void
{
    if (isset($GLOBALS['xoTheme']) && is_object($GLOBALS['xoTheme'])) {
        $GLOBALS['xoTheme']->addStylesheet(XOOPS_URL . '/modules/umami/assets/css/umami.css');
        $GLOBALS['xoTheme']->addScript(XOOPS_URL . '/modules/umami/assets/js/umami.js', ['defer' => 'defer']);
    }
}

/** @return array<string, mixed>|null */
function umami_find_item(int $id, string $type): ?array
{
    global $umamiHelper, $umamiLocale;
    $requestedPreview = 1 === \Xmf\Request::getInt('preview', 0, 'GET');
    $preview = false;
    $item = null;
    if ($requestedPreview) {
        $candidate = $umamiHelper->repository()->findCurrent($id, $umamiLocale);
        $user = $GLOBALS['xoopsUser'] ?? null;
        $ownsItem = $user instanceof \XoopsUser && (int) ($candidate['owner_id'] ?? 0) === (int) $user->getVar('uid');
        if (Permission::allows('umami_manage') || (Permission::allows('umami_author') && $ownsItem)) {
            $item = $candidate;
            $preview = true;
        }
    }
    if (null === $item) {
        $item = $umamiHelper->repository()->findPublished($id, $umamiLocale);
    }
    if (null === $item || $type !== (string) $item['type']) {
        return null;
    }
    $GLOBALS['xoopsTpl']->assign('umami_preview', $preview);

    return $item;
}

/** @param array<string, mixed> $content */
function umami_meta(array $content): void
{
    $title = trim((string) ($content['title'] ?? ''));
    $description = trim(strip_tags((string) ($content['summary'] ?? $content['body'] ?? '')));
    if ('' !== $title) {
        Metagen::assignTitle($title);
    }
    if ('' !== $description) {
        Metagen::assignDescription(mb_substr($description, 0, 300));
    }
    $url = (string) ($content['url'] ?? '');
    if ('' === $url || !isset($GLOBALS['xoTheme']) || !is_object($GLOBALS['xoTheme'])) {
        return;
    }
    $parts = parse_url($url);
    $canonical = $url;
    $query = [];
    if (is_array($parts)) {
        if (isset($parts['query'])) {
            parse_str((string) $parts['query'], $query);
        }
        unset($query['locale']);
        $canonical = (string) ($parts['scheme'] ?? 'http') . '://' . (string) ($parts['host'] ?? '')
            . (isset($parts['port']) ? ':' . (int) $parts['port'] : '') . (string) ($parts['path'] ?? '');
        if ([] !== $query) {
            $canonical .= '?' . http_build_query($query);
        }
    }
    $localizedUrl = static function (string $locale) use ($canonical, $query): string {
        $separator = str_contains($canonical, '?') ? '&' : '?';

        return $canonical . $separator . http_build_query(['locale' => $locale]);
    };
    $GLOBALS['xoTheme']->addLink('canonical', $canonical, [], 'umami-canonical');
    foreach (LocaleResolver::options() as $language) {
        $GLOBALS['xoTheme']->addLink('alternate', $localizedUrl($language['locale']), ['hreflang' => LocaleResolver::bcp47($language['locale'])], 'umami-hreflang-' . $language['locale']);
    }
    $GLOBALS['xoTheme']->addLink('alternate', $canonical, ['hreflang' => 'x-default'], 'umami-hreflang-default');
    $GLOBALS['xoTheme']->addMeta('meta', 'og:title', $title);
    $GLOBALS['xoTheme']->addMeta('meta', 'og:description', $description);
    $GLOBALS['xoTheme']->addMeta('meta', 'og:url', $canonical);
    $GLOBALS['xoTheme']->addMeta('meta', 'og:type', 'article' === ($content['type'] ?? '') ? 'article' : 'website');
    if ('' !== (string) ($content['image_url'] ?? '')) {
        $GLOBALS['xoTheme']->addMeta('meta', 'og:image', (string) $content['image_url']);
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'recipe' === ($content['type'] ?? '') ? 'Recipe' : ('article' === ($content['type'] ?? '') ? 'Article' : 'WebPage'),
        'name' => $title,
        'description' => $description,
        'url' => $canonical,
        'inLanguage' => LocaleResolver::bcp47(),
    ];
    if ('' !== (string) ($content['image_url'] ?? '')) {
        $schema['image'] = [(string) $content['image_url']];
    }
    if ('Recipe' === $schema['@type']) {
        $recipe = is_array($content['recipe'] ?? null) ? $content['recipe'] : [];
        $schema['prepTime'] = 'PT' . max(0, (int) ($recipe['preparation_time'] ?? 0)) . 'M';
        $schema['cookTime'] = 'PT' . max(0, (int) ($recipe['cooking_time'] ?? 0)) . 'M';
        $schema['recipeYield'] = (string) max(0, (int) ($recipe['servings'] ?? 0));
        $schema['recipeIngredient'] = array_values(array_map(static fn (array $row): string => (string) ($row['text'] ?? ''), (array) ($content['ingredients'] ?? [])));
        $schema['recipeInstructions'] = array_values(array_map(static fn (array $row): array => ['@type' => 'HowToStep', 'text' => (string) ($row['text'] ?? '')], (array) ($content['steps'] ?? [])));
    }
    $json = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    if (is_string($json)) {
        $GLOBALS['xoTheme']->headContent([], '<script type="application/ld+json">' . $json . '</script>', $GLOBALS['xoopsTpl'], false);
    }
}

/** @return array<string, string> */
function umami_labels(): array
{
    return [
        'home' => _MD_UMAMI_HOME,
        'recipes' => _MD_UMAMI_RECIPES,
        'articles' => _MD_UMAMI_ARTICLES,
        'about' => _MD_UMAMI_ABOUT,
        'featured' => _MD_UMAMI_FEATURED,
        'fresh' => _MD_UMAMI_FRESH,
        'latest' => _MD_UMAMI_LATEST,
        'collections' => _MD_UMAMI_COLLECTIONS,
        'view_recipe' => _MD_UMAMI_VIEW_RECIPE,
        'read_more' => _MD_UMAMI_READ_MORE,
        'all_recipes' => _MD_UMAMI_ALL_RECIPES,
        'all_articles' => _MD_UMAMI_ALL_ARTICLES,
        'prep_time' => _MD_UMAMI_PREP_TIME,
        'cook_time' => _MD_UMAMI_COOK_TIME,
        'servings' => _MD_UMAMI_SERVINGS,
        'difficulty' => _MD_UMAMI_DIFFICULTY,
        'ingredients' => _MD_UMAMI_INGREDIENTS,
        'method' => _MD_UMAMI_METHOD,
        'tagged' => _MD_UMAMI_TAGGED,
        'no_items' => _MD_UMAMI_NO_ITEMS,
        'build_with' => _MD_UMAMI_BUILD_WITH,
        'build_detail' => _MD_UMAMI_BUILD_DETAIL,
        'language' => _MD_UMAMI_LANGUAGE,
        'english' => _MD_UMAMI_ENGLISH,
        'spanish' => _MD_UMAMI_SPANISH,
        'menu' => _MD_UMAMI_MENU,
        'magazine' => _MD_UMAMI_MAGAZINE,
        'minutes' => _MD_UMAMI_MINUTES,
        'search' => _MD_UMAMI_SEARCH,
        'related' => _MD_UMAMI_RELATED,
        'preview' => _MD_UMAMI_PREVIEW,
        'skip' => _MD_UMAMI_SKIP,
        'credits' => _MD_UMAMI_CREDITS,
        'credits_intro' => _MD_UMAMI_CREDITS_INTRO,
        'creator' => _MD_UMAMI_CREATOR,
        'license' => _MD_UMAMI_LICENSE,
        'categories' => _MD_UMAMI_CATEGORIES,
        'pagination' => _MD_UMAMI_PAGINATION,
        'byline' => _MD_UMAMI_BYLINE,
        'tags' => _MD_UMAMI_TAGS,
        'recipe_category' => _MD_UMAMI_RECIPE_CATEGORY,
        'recipe_instruction' => _MD_UMAMI_RECIPE_INSTRUCTION,
        'more_featured_articles' => _MD_UMAMI_MORE_FEATURED_ARTICLES,
        'view_article' => _MD_UMAMI_VIEW_ARTICLE,
        'login' => _MD_UMAMI_LOGIN,
        'account' => _MD_UMAMI_ACCOUNT,
        'search_placeholder' => _MD_UMAMI_SEARCH_PLACEHOLDER,
        'breadcrumbs' => _MD_UMAMI_BREADCRUMBS,
    ];
}

function umami_published_date(int $timestamp): string
{
    if ($timestamp <= 0) {
        return '';
    }
    if (class_exists(\IntlDateFormatter::class)) {
        $formatter = new \IntlDateFormatter(
            LocaleResolver::bcp47(),
            \IntlDateFormatter::LONG,
            \IntlDateFormatter::NONE,
            date_default_timezone_get(),
            \IntlDateFormatter::GREGORIAN
        );
        $formatted = $formatter->format($timestamp);
        if (is_string($formatted)) {
            return $formatted;
        }
    }

    return date('F j, Y', $timestamp);
}

/** @param array<string, mixed> $item @return array<string, mixed> */
function umami_detail_view(array $item): array
{
    $item['published_date'] = umami_published_date((int) ($item['published_at'] ?? 0));
    $item['byline'] = sprintf(_MD_UMAMI_BYLINE, (string) ($item['author_name'] ?? ''));
    $item['category_terms'] = [];
    $item['tag_terms'] = [];
    foreach ((array) ($item['terms'] ?? []) as $term) {
        if (!is_array($term)) {
            continue;
        }
        if ('recipe_category' === (string) ($term['vocabulary'] ?? '')) {
            $item['category_terms'][] = $term;
        } else {
            $item['tag_terms'][] = $term;
        }
    }
    if ('recipe' === (string) ($item['type'] ?? '') && is_array($item['recipe'] ?? null)) {
        $difficulty = strtolower((string) ($item['recipe']['difficulty'] ?? ''));
        $difficultyLabels = [
            'easy' => _MD_UMAMI_DIFFICULTY_EASY,
            'medium' => _MD_UMAMI_DIFFICULTY_MEDIUM,
            'hard' => _MD_UMAMI_DIFFICULTY_HARD,
        ];
        $item['recipe']['difficulty_label'] = $difficultyLabels[$difficulty] ?? ucfirst($difficulty);
    }

    return $item;
}

function umami_assign_shell(): void
{
    global $umamiLocale;
    $requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '/modules/umami/');
    $GLOBALS['xoopsTpl']->assign([
        'umami_locale' => LocaleResolver::bcp47($umamiLocale),
        'umami_dir' => \Xmf\I18n\Direction::dir($umamiLocale),
        'umami_url' => XOOPS_URL . '/modules/umami',
        'umami_labels' => umami_labels(),
        'umami_languages' => array_map(static fn (array $language): array => [
            'locale' => LocaleResolver::bcp47($language['locale']),
            'label' => $language['label'],
            'url' => \XoopsModules\Umami\Presentation\Url::language($requestUri, $language['locale']),
            'active' => $language['locale'] === $umamiLocale,
        ], LocaleResolver::options()),
        'umami_account' => [
            'label' => isset($GLOBALS['xoopsUser']) && $GLOBALS['xoopsUser'] instanceof \XoopsUser
                ? _MD_UMAMI_ACCOUNT
                : _MD_UMAMI_LOGIN,
            'url' => XOOPS_URL . '/user.php',
        ],
        'umami_build_overlay' => !empty($GLOBALS['xoopsModuleConfig']['show_build_overlay'])
            && isset($GLOBALS['xoopsUser']) && $GLOBALS['xoopsUser'] instanceof \XoopsUser && $GLOBALS['xoopsUser']->isAdmin(),
    ]);
}
