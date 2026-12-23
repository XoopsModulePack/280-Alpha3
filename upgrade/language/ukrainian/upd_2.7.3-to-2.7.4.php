<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Не вдалося прочитати information_schema, щоб перевірити наявність таблиці user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Не вдалося прочитати information_schema; таблицю user_2fa не створено');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Не вдалося прочитати таблицю config, щоб перевірити параметр twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Не вдалося прочитати таблицю configoption, щоб перевірити опції twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Не вдалося прочитати таблицю config; параметр twofactor_mode не вставлено');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Рядок параметра twofactor_mode не знайдено після вставлення');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Не вдалося прочитати таблицю configoption; опції twofactor_mode не вставлено');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Не вдалося прочитати таблицю smiles, щоб перевірити смайлики SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Не вдалося перевірити налаштування редакторів');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Налаштування редакторів не вставлено');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Не вдалося знайти параметр %s для його опцій');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Категорію налаштувань %d уже використовує інша категорія; налаштуванням редакторів потрібен саме цей ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Не вдалося отримати блокування міграції %s; повторіть оновлення');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Не вдалося зняти блокування міграції %s');
