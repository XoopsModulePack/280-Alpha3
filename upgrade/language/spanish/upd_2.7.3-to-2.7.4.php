<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'No se pudo leer information_schema para comprobar la tabla user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'No se pudo leer information_schema; no se creó la tabla user_2fa');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'No se pudo leer la tabla config para comprobar la preferencia twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'No se pudo leer la tabla configoption para comprobar las opciones de twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'No se pudo leer la tabla config; no se insertó la preferencia twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'No se encontró la fila de la preferencia twofactor_mode después de insertarla');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'No se pudo leer la tabla configoption; no se insertaron las opciones de twofactor_mode');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'No se pudo leer la tabla smiles para comprobar los emoticonos de SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'No se pudieron comprobar las preferencias de los editores');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'No se insertaron las preferencias de los editores');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'No se encontró la preferencia %s para sus opciones');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'La categoría de preferencias %d ya la usa otra categoría; las preferencias de los editores necesitan ese ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'No se pudo obtener el bloqueo de migración %s; vuelva a intentar la actualización');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'No se pudo liberar el bloqueo de migración %s');
