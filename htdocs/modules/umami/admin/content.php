<?php

declare(strict_types=1);

use Xmf\Request;
use XoopsModules\Umami\{
    Application\AdminDataService,
    Application\ContentEditor,
    I18n\LocaleResolver,
    Security\Permission,
    Translation\TranslationException
};

require __DIR__ . '/admin_header.php';

/** @var \XoopsMySQLDatabase $db */
$db = \XoopsDatabaseFactory::getDatabaseConnection();
$editor = new ContentEditor($db);
$repository = $editor->repository();
$op = Request::getString('op', 'list', 'request');
$id = Request::getInt('id', 0, 'request');
$actorId = (int) $GLOBALS['xoopsUser']->getVar('uid');
$canManage = Permission::allows('umami_manage');
$canPublish = Permission::allows('umami_publish');
try {
    $locale = $editor->contentLocale(Request::getString('locale', '', 'request') ?: LocaleResolver::current());
} catch (\InvalidArgumentException) {
    $locale = $editor->contentLocale(LocaleResolver::fallback());
}
$editUrl = static fn (int $id, string $locale): string => 'content.php?op=edit&id=' . $id . '&locale=' . rawurlencode($locale);

/** Authors may only touch their own items; managers any. */
$assertOwner = static function (int $id) use ($editor, $actorId, $canManage): void {
    $editor->typeOf($id) ?? throw new \RuntimeException('The content no longer exists.');
    $owner = (int) ($editor->repository()->findCurrent($id)['owner_id'] ?? 0);
    if (!$canManage && $owner !== $actorId) {
        throw new \RuntimeException(_NOPERM);
    }
};
$fail = static function (\Throwable $e, string $back): never {
    $message = $e instanceof TranslationException ? match ($e->reason) {
        TranslationException::PUBLISH_BLOCKED => sprintf(_AM_UMAMI_PUBLISH_BLOCKED, implode(', ', $e->fields)),
        TranslationException::STALE_EDIT => _AM_UMAMI_STALE_EDIT,
        default => $e->getMessage(),
    } : $e->getMessage();
    redirect_header($back, 5, sprintf(_AM_UMAMI_ERROR, $message));
    exit;
};

if (in_array($op, ['save', 'archive', 'restore', 'discard', 'review', 'override', 'confirm', 'delete'], true)) {
    $back = $id > 0 ? $editUrl($id, $locale) : 'content.php';
    if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || !$GLOBALS['xoopsSecurity']->check()) {
        redirect_header($back, 3, _AM_UMAMI_INVALID_TOKEN);
    }
    $lock = Request::getInt('lock_version', 0, 'post');
    try {
        if ($id > 0) {
            $assertOwner($id);
        }
        if (in_array($op, ['archive', 'restore', 'review', 'override', 'delete'], true) && !$canPublish) {
            throw new \RuntimeException(_NOPERM);
        }
        if ('save' === $op) {
            $publish = 'publish' === Request::getString('submit_action', 'draft', 'post');
            if ($publish && !$canPublish) {
                throw new \RuntimeException(_NOPERM);
            }
            $type = $id > 0 ? (string) $editor->typeOf($id) : Request::getString('content_type', 'article', 'post');
            $termIds = array_map('intval', Request::getArray('term_ids', [], 'post'));
            $termIds[] = Request::getInt('category_id', 0, 'post');
            $saved = $editor->save($id, $type, $locale, [
                'title' => Request::getString('title', '', 'post'),
                'slug' => Request::getString('slug', '', 'post'),
                'summary' => Request::getString('summary', '', 'post'),
                // Raw on purpose: the canonicaliser purifies HTML fields before anything is stored.
                'body' => Request::getString('body', '', 'post', Request::MASK_ALLOW_RAW),
                'instructions' => Request::getString('body', '', 'post', Request::MASK_ALLOW_RAW),
                'ingredients' => preg_split('/\R/u', Request::getString('ingredients', '', 'post')) ?: [],
            ], [
                'author_name' => Request::getString('author_name', '', 'post'),
                'promoted' => Request::getInt('promoted', 0, 'post'),
                'featured' => Request::getInt('featured', 0, 'post'),
                'image_id' => Request::getInt('image_id', 0, 'post'),
                'prep_time' => Request::getInt('preparation_time', 0, 'post'),
                'cook_time' => Request::getInt('cooking_time', 0, 'post'),
                'servings' => Request::getInt('servings', 0, 'post'),
                'difficulty' => Request::getString('difficulty', 'easy', 'post'),
                'term_ids' => $termIds,
            ], $lock, $actorId, false);
            $back = $editUrl($saved['id'], $locale);
            if ($publish) {
                $editor->publish($saved['id'], $locale, $saved['lock_version'], $actorId, null, 0 === $id);
            }
        } elseif ('delete' === $op) {
            $editor->delete($id);
            $mid = (int) $GLOBALS['xoopsModule']->getVar('mid');
            xoops_comment_delete($mid, $id);
            xoops_notification_deletebyitem($mid, 'content', $id);
            $back = 'content.php';
        } elseif (in_array($op, ['archive', 'restore', 'discard'], true)) {
            $editor->transition($id, $locale, $op, $lock, $actorId);
        } else {
            $editor->fieldAction($id, $locale, Request::getString('field', '', 'post'), $op, $lock, $actorId);
        }
    } catch (\Throwable $e) {
        $fail($e, $back);
    }
    redirect_header($back, 2, match ($op) { 'restore' => _AM_UMAMI_RESTORED, 'delete' => _AM_UMAMI_DELETED, default => _AM_UMAMI_SAVED });
}

xoops_cp_header();
umami_admin_prepare();
$adminObject->displayNavigation(basename(__FILE__));

if ('edit' === $op || 'new' === $op) {
    $type = $id > 0 ? $editor->typeOf($id) : Request::getString('type', 'article', 'get');
    if (null === $type || !in_array($type, ContentEditor::TYPES, true)) {
        redirect_header('content.php', 3, _AM_UMAMI_ERROR);
    }
    try {
        if ($id > 0) {
            $assertOwner($id);
        }
    } catch (\Throwable) {
        redirect_header('content.php', 3, _NOPERM);
    }
    $form = $editor->form($id, $type, $locale);
    $bodyField = 'recipe' === $type ? 'instructions' : 'body';
    xoops_load('xoopsformeditor');
    $body = new \XoopsFormEditor('', (string) ($GLOBALS['xoopsModuleConfig']['editor'] ?? 'sceditor'), [
        'name' => 'body', 'value' => (string) ($form['text'][$bodyField] ?? ''), 'rows' => 18, 'cols' => 80, 'width' => '100%', 'height' => '360px',
    ], false, 'textarea');
    $languages = array_column($form['locales'], null, 'tag');
    $GLOBALS['xoopsTpl']->assign([
        'form_mode' => true,
        'form' => $form,
        'language' => $languages[$locale] ?? ['label' => $locale, 'direction' => 'ltr'],
        'source_language' => $languages[$form['source_locale'] ?? ''] ?? null,
        'body_field' => $bodyField,
        'body_editor' => $body->render(),
        'ingredients' => implode("\n", (array) ($form['text']['ingredients'] ?? [])),
        'categories' => $repository->terms('recipe_category'),
        'tags' => $repository->terms('tags'),
        'selected_term_map' => array_fill_keys($form['term_ids'], true),
        'history' => $id > 0 ? $repository->revisions($id) : [],
        'media' => (new AdminDataService($db))->media(),
        'token' => $GLOBALS['xoopsSecurity']->getTokenHTML(),
        'can_publish' => $canPublish,
    ]);
} else {
    foreach (['article' => _AM_UMAMI_ADD_ARTICLE, 'recipe' => _AM_UMAMI_ADD_RECIPE, 'page' => _AM_UMAMI_ADD_PAGE] as $newType => $label) {
        $adminObject->addItemButton($label, 'content.php?op=new&type=' . $newType, 'add');
    }
    $adminObject->displayButton('left');
    $state = Request::getString('state', '', 'get');
    $listType = Request::getString('type', '', 'get');
    $owner = $canManage ? null : $actorId;
    $pager = umami_admin_pager($repository->adminCount($state, $listType, $owner), http_build_query(['state' => $state, 'type' => $listType]));
    $GLOBALS['xoopsTpl']->assign([
        'form_mode' => false,
        'items' => $repository->adminList($state, $listType, $pager['limit'], $pager['start'], null, $owner),
        'locale' => $locale,
        'pagenav' => $pager['nav'],
        'token' => $GLOBALS['xoopsSecurity']->getTokenHTML(),
        'can_publish' => $canPublish,
    ]);
}
$GLOBALS['xoopsTpl']->display(XOOPS_ROOT_PATH . '/modules/umami/templates/admin/umami_admin_content.tpl');
require __DIR__ . '/admin_footer.php';
