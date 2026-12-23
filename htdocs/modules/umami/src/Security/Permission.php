<?php

declare(strict_types=1);

namespace XoopsModules\Umami\Security;

final class Permission
{
    public static function allows(string $name): bool
    {
        $user = $GLOBALS['xoopsUser'] ?? null;
        $module = $GLOBALS['xoopsModule'] ?? null;
        if (!$module instanceof \XoopsModule) {
            return false;
        }
        if ($user instanceof \XoopsUser && $user->isAdmin((int) $module->getVar('mid'))) {
            return true;
        }
        /** @var \XoopsGroupPermHandler $handler */
        $handler = xoops_getHandler('groupperm');

        $groups = $user instanceof \XoopsUser ? $user->getGroups() : [XOOPS_GROUP_ANONYMOUS];

        return $handler->checkRight($name, 1, $groups, (int) $module->getVar('mid'));
    }
}
