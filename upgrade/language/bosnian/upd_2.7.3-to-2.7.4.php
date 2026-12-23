<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Nije moguće pročitati information_schema radi provjere tabele user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Nije moguće pročitati information_schema; tabela user_2fa nije kreirana');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Nije moguće pročitati tabelu config radi provjere postavke twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Nije moguće pročitati tabelu configoption radi provjere opcija postavke twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Nije moguće pročitati tabelu config; postavka twofactor_mode nije umetnuta');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Red postavke twofactor_mode nije pronađen nakon umetanja');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Nije moguće pročitati tabelu configoption; opcije postavke twofactor_mode nisu umetnute');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Nije moguće pročitati tabelu smiles radi provjere SCEditor emotikona');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Postavke editora nisu mogle biti provjerene');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Postavke editora nisu umetnute');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Postavka %s za svoje opcije nije pronađena');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Kategoriju postavki %d već koristi druga kategorija; postavkama editora je potreban taj ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Nije moguće postaviti migracijsko zaključavanje %s; ponovite nadogradnju');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Nije moguće osloboditi migracijsko zaključavanje %s');
