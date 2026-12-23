<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Nie udało się odczytać information_schema, aby sprawdzić tabelę user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Nie udało się odczytać information_schema; tabela user_2fa nie została utworzona');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Nie udało się odczytać tabeli config, aby sprawdzić preferencję twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Nie udało się odczytać tabeli configoption, aby sprawdzić opcje twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Nie udało się odczytać tabeli config; preferencja twofactor_mode nie została wstawiona');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Nie znaleziono wiersza preferencji twofactor_mode po jego wstawieniu');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Nie udało się odczytać tabeli configoption; opcje twofactor_mode nie zostały wstawione');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Nie udało się odczytać tabeli smiles, aby sprawdzić emotikony SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Nie udało się sprawdzić preferencji Edytorów');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Preferencje Edytorów nie zostały wstawione');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Nie znaleziono preferencji %s dla jej opcji');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Kategoria preferencji %d jest już używana przez inną kategorię; preferencje Edytorów potrzebują tego identyfikatora');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Nie udało się uzyskać blokady migracji %s; ponów aktualizację');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Nie udało się zwolnić blokady migracji %s');
