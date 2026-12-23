<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Não foi possível ler o information_schema para verificar a tabela user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Não foi possível ler o information_schema; a tabela user_2fa não foi criada');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Não foi possível ler a tabela config para verificar a preferência twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Não foi possível ler a tabela configoption para verificar as opções de twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Não foi possível ler a tabela config; a preferência twofactor_mode não foi inserida');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'A linha da preferência twofactor_mode não foi encontrada depois de inserida');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Não foi possível ler a tabela configoption; as opções de twofactor_mode não foram inseridas');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Não foi possível ler a tabela smiles para verificar os emoticons do SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Não foi possível verificar as preferências dos editores');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'As preferências dos editores não foram inseridas');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Não foi possível encontrar a preferência %s para as suas opções');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'A categoria de preferências %d já é utilizada por outra categoria; as preferências dos editores precisam desse ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Não foi possível obter o bloqueio de migração %s; tente novamente a atualização');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Não foi possível libertar o bloqueio de migração %s');
