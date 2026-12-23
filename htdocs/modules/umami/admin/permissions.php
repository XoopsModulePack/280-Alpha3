<?php

declare(strict_types=1);

use Xmf\Permissions\CapabilityDefinition;
use Xmf\Permissions\PermissionPage;
use Xmf\Permissions\PermissionSection;

require __DIR__ . '/admin_header.php';

// The rows are the same group_permission entries the old four forms wrote.
$page = new PermissionPage((int) $GLOBALS['xoopsModule']->getVar('mid'), [
    new PermissionSection(
        'content',
        _AM_UMAMI_PERMISSIONS,
        [
            new CapabilityDefinition('umami_view', _AM_UMAMI_PERMISSION_VIEW),
            new CapabilityDefinition('umami_author', _AM_UMAMI_PERMISSION_AUTHOR),
            new CapabilityDefinition('umami_publish', _AM_UMAMI_PERMISSION_PUBLISH),
            new CapabilityDefinition('umami_manage', _AM_UMAMI_PERMISSION_MANAGE),
        ],
        [1 => _AM_UMAMI_PERMISSIONS],
        _AM_UMAMI_PERMISSION_DESC,
    ),
]);
$page->handle();

xoops_cp_header();
umami_admin_prepare();
$adminObject->displayNavigation(basename(__FILE__));
echo $page->render();
require __DIR__ . '/admin_footer.php';
