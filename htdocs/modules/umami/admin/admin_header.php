<?php

declare(strict_types=1);

use Xmf\Module\Admin;
use XoopsModules\Umami\{
    Helper,
    Security\Permission
};

require dirname(__DIR__, 3) . '/include/cp_header.php';
require dirname(__DIR__) . '/bootstrap.php';

$helper = Helper::getInstance();
$helper->loadLanguage('admin');
$helper->loadLanguage('modinfo');
$adminObject = Admin::getInstance();

$adminScript = basename((string) ($_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? ''));
$mayAuthor = 'content.php' === $adminScript && Permission::allows('umami_author');
if (!Permission::allows('umami_manage') && !$mayAuthor) {
    redirect_header(XOOPS_URL . '/modules/umami/', 3, _NOPERM);
    exit;
}

/** After xoops_cp_header(): the admin stylesheet and the translate plugin for admin templates. */
function umami_admin_prepare(): void
{
    if (isset($GLOBALS['xoTheme']) && is_object($GLOBALS['xoTheme'])) {
        $GLOBALS['xoTheme']->addStylesheet(XOOPS_URL . '/modules/umami/assets/css/admin.css');
    }
    if (!isset($GLOBALS['xoopsTpl']) || !is_object($GLOBALS['xoopsTpl'])) {
        return;
    }
    $GLOBALS['xoopsTpl']->registerPlugin('function', 'translate', static function (array $params): string {
        $key = (string) ($params['key'] ?? '');
        $value = defined($key) ? (string) constant($key) : $key;
        if ('javascript' === ($params['escape'] ?? '')) {
            return htmlspecialchars(addslashes($value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    });
}

/**
 * Per-locale form fields ({name}_{tag}) and locks (lock_{tag}) from the POST; absent fields stay absent.
 *
 * @param list<string> $names
 * @param list<string> $raw   fields whose HTML the canonicaliser purifies on write
 * @return array<string, int|string>
 */
function umami_admin_locale_fields(array $names, array $raw = []): array
{
    $fields = [];
    foreach (\XoopsModules\Umami\Application\AdminDataService::locales() as $locale) {
        foreach ($names as $name) {
            $key = $name . '_' . $locale['tag'];
            if (\Xmf\Request::hasVar($key, 'POST')) {
                $fields[$key] = in_array($name, $raw, true)
                    ? \Xmf\Request::getString($key, '', 'post', \Xmf\Request::MASK_ALLOW_RAW)
                    : \Xmf\Request::getString($key, '', 'post');
            }
        }
        if (\Xmf\Request::hasVar('lock_' . $locale['tag'], 'POST')) {
            $fields['lock_' . $locale['tag']] = \Xmf\Request::getInt('lock_' . $locale['tag'], 0, 'post');
        }
    }

    return $fields;
}

/**
 * One page of an admin list: rows per page from the admin_items_per_page preference, the requested
 * start, and the page links (empty when everything fits on one page).
 *
 * @return array{limit: int, start: int, nav: string}
 */
function umami_admin_pager(int $total, string $extra = ''): array
{
    $limit = max(1, min(200, (int) ($GLOBALS['xoopsModuleConfig']['admin_items_per_page'] ?? 25)));
    $start = max(0, \Xmf\Request::getInt('start', 0, 'get'));
    xoops_load('XoopsPageNav');

    return ['limit' => $limit, 'start' => $start, 'nav' => (new \XoopsPageNav($total, $limit, $start, 'start', $extra))->renderNav()];
}

/** Handles op=delete for a list page: token-checked POST, then back to the list with the outcome. */
function umami_admin_delete(string $page, callable $delete): never
{
    if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || !$GLOBALS['xoopsSecurity']->check()) {
        redirect_header($page, 3, _AM_UMAMI_INVALID_TOKEN);
    }
    try {
        $delete();
    } catch (\Throwable $exception) {
        redirect_header($page, 4, sprintf(_AM_UMAMI_ERROR, $exception->getMessage()));
    }
    redirect_header($page, 2, _AM_UMAMI_DELETED);
    exit;
}
