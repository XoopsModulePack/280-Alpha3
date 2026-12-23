<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', '无法读取 information_schema，因此无法检查 user_2fa 表');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', '无法读取 information_schema；user_2fa 表未创建');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', '无法读取 config 表，因此无法检查 twofactor_mode 首选项');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', '无法读取 configoption 表，因此无法检查 twofactor_mode 选项');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', '无法读取 config 表；twofactor_mode 首选项未插入');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', '插入后未找到 twofactor_mode 首选项行');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', '无法读取 configoption 表；twofactor_mode 选项未插入');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', '无法读取 smiles 表，因此无法检查 SCEditor 表情');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', '无法检查编辑器首选项');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', '编辑器首选项未插入');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', '找不到其选项所属的 %s 首选项');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', '首选项分类 %d 已被其他分类使用；编辑器首选项需要该 ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', '无法获取 %s 迁移锁；请重试升级');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', '无法释放 %s 迁移锁');
