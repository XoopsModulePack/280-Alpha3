<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Nu s-a putut citi information_schema pentru a verifica tabelul user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Nu s-a putut citi information_schema; tabelul user_2fa nu a fost creat');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Nu s-a putut citi tabelul config pentru a verifica preferința twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Nu s-a putut citi tabelul configoption pentru a verifica opțiunile twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Nu s-a putut citi tabelul config; preferința twofactor_mode nu a fost inserată');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Rândul preferinței twofactor_mode nu a fost găsit după inserare');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Nu s-a putut citi tabelul configoption; opțiunile twofactor_mode nu au fost inserate');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Nu s-a putut citi tabelul smiles pentru a verifica emoticoanele SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Preferințele Editoare nu au putut fi verificate');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Preferințele Editoare nu au fost inserate');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Preferința %s pentru opțiunile sale nu a fost găsită');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Categoria de preferințe %d este deja folosită de altă categorie; preferințele Editoare au nevoie de acel ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Blocarea de migrare %s nu a putut fi obținută; reîncercați actualizarea');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Blocarea de migrare %s nu a putut fi eliberată');
