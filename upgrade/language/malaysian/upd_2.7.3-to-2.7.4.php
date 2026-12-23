<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'information_schema tidak dapat dibaca untuk menyemak jadual user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'information_schema tidak dapat dibaca; jadual user_2fa tidak dicipta');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Jadual config tidak dapat dibaca untuk menyemak keutamaan twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Jadual configoption tidak dapat dibaca untuk menyemak pilihan twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Jadual config tidak dapat dibaca; keutamaan twofactor_mode tidak dimasukkan');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Baris keutamaan twofactor_mode tidak ditemui selepas dimasukkan');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Jadual configoption tidak dapat dibaca; pilihan twofactor_mode tidak dimasukkan');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Jadual smiles tidak dapat dibaca untuk menyemak emotikon SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Keutamaan Editor tidak dapat disemak');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Keutamaan Editor tidak dimasukkan');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Keutamaan %s untuk pilihannya tidak ditemui');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Kategori keutamaan %d sudah digunakan oleh kategori lain; keutamaan Editor memerlukan ID tersebut');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Kunci migrasi %s tidak dapat diperoleh; cuba semula naik taraf');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Kunci migrasi %s tidak dapat dilepaskan');
