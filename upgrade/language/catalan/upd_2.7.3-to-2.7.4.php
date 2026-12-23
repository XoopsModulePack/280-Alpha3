<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'No s\'ha pogut llegir information_schema per comprovar la taula user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'No s\'ha pogut llegir information_schema; no s\'ha creat la taula user_2fa');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'No s\'ha pogut llegir la taula config per comprovar la preferència twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'No s\'ha pogut llegir la taula configoption per comprovar les opcions de twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'No s\'ha pogut llegir la taula config; no s\'ha inserit la preferència twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'No s\'ha trobat la fila de la preferència twofactor_mode després d\'inserir-la');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'No s\'ha pogut llegir la taula configoption; no s\'han inserit les opcions de twofactor_mode');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'No s\'ha pogut llegir la taula smiles per comprovar les emoticones de SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'No s\'han pogut comprovar les preferències dels editors');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'No s\'han inserit les preferències dels editors');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'No s\'ha trobat la preferència %s per a les seves opcions');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'La categoria de preferències %d ja l\'utilitza una altra categoria; les preferències dels editors necessiten aquest ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'No s\'ha pogut obtenir el bloqueig de migració %s; torneu a provar l\'actualització');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'No s\'ha pogut alliberar el bloqueig de migració %s');
