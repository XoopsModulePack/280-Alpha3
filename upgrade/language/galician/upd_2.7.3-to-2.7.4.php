<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Non se puido ler information_schema para comprobar a táboa user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Non se puido ler information_schema; non se creou a táboa user_2fa');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Non se puido ler a táboa config para comprobar a preferencia twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Non se puido ler a táboa configoption para comprobar as opcións de twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Non se puido ler a táboa config; non se inseriu a preferencia twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Non se atopou a fila da preferencia twofactor_mode despois de inserila');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Non se puido ler a táboa configoption; non se inseriron as opcións de twofactor_mode');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Non se puido ler a táboa smiles para comprobar as emoticonas de SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Non se puideron comprobar as preferencias de Editores');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Non se inseriron as preferencias de Editores');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Non se atopou a preferencia %s para as súas opcións');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'A categoría de preferencias %d xa a usa outra categoría; as preferencias de Editores necesitan ese ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Non se puido obter o bloqueo de migración %s; tente de novo a actualización');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Non se puido liberar o bloqueo de migración %s');
