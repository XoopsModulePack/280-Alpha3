<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Не можа да се прочете information_schema, за да се провери таблицата user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Не можа да се прочете information_schema; таблицата user_2fa не беше създадена');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Не можа да се прочете таблицата config, за да се провери настройката twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Не можа да се прочете таблицата configoption, за да се проверят опциите на twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Не можа да се прочете таблицата config; настройката twofactor_mode не беше вмъкната');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Редът на настройката twofactor_mode не беше намерен след вмъкването');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Не можа да се прочете таблицата configoption; опциите на twofactor_mode не бяха вмъкнати');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Не можа да се прочете таблицата smiles, за да се проверят емотиконите на SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Настройките на редакторите не можаха да бъдат проверени');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Настройките на редакторите не бяха вмъкнати');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Настройката %s за нейните опции не беше намерена');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Категорията настройки %d вече се използва от друга категория; настройките на редакторите се нуждаят от това ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Не можа да се постави заключването за миграция %s; опитайте надграждането отново');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Не можа да се освободи заключването за миграция %s');
