<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Nije se mogao pročitati information_schema radi provjere tablice user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Nije se mogao pročitati information_schema; tablica user_2fa nije izrađena');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Nije se mogla pročitati tablica config radi provjere postavke twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Nije se mogla pročitati tablica configoption radi provjere opcija twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Nije se mogla pročitati tablica config; postavka twofactor_mode nije umetnuta');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Redak postavke twofactor_mode nije pronađen nakon umetanja');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Nije se mogla pročitati tablica configoption; opcije twofactor_mode nisu umetnute');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Nije se mogla pročitati tablica smiles radi provjere emotikona SCEditora');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Postavke uređivača nisu se mogle provjeriti');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Postavke uređivača nisu umetnute');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Nije pronađena postavka %s za njezine opcije');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Kategoriju postavki %d već koristi druga kategorija; postavke uređivača trebaju taj ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Nije se mogla dobiti zaključavanje migracije %s; ponovite nadogradnju');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Nije se moglo otpustiti zaključavanje migracije %s');
