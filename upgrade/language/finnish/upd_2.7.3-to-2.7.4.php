<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'information_schemaa ei voitu lukea user_2fa-taulun tarkistamiseksi');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'information_schemaa ei voitu lukea; user_2fa-taulua ei luotu');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'config-taulua ei voitu lukea twofactor_mode-asetuksen tarkistamiseksi');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'configoption-taulua ei voitu lukea twofactor_mode-vaihtoehtojen tarkistamiseksi');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'config-taulua ei voitu lukea; twofactor_mode-asetusta ei lisätty');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'twofactor_mode-asetuksen riviä ei löytynyt lisäyksen jälkeen');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'configoption-taulua ei voitu lukea; twofactor_mode-vaihtoehtoja ei lisätty');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'smiles-taulua ei voitu lukea SCEditorin hymiöiden tarkistamiseksi');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Editorien asetuksia ei voitu tarkistaa');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Editorien asetuksia ei lisätty');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Asetusta %s ei löytynyt sen vaihtoehtoja varten');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Asetusluokka %d on jo toisen luokan käytössä; Editorien asetukset tarvitsevat tämän tunnuksen');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Siirtolukkoa %s ei saatu haltuun; yritä päivitystä uudelleen');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Siirtolukkoa %s ei voitu vapauttaa');
