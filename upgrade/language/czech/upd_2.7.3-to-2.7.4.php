<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Nepodařilo se přečíst information_schema pro kontrolu tabulky user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Nepodařilo se přečíst information_schema; tabulka user_2fa nebyla vytvořena');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Nepodařilo se přečíst tabulku config pro kontrolu nastavení twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Nepodařilo se přečíst tabulku configoption pro kontrolu voleb twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Nepodařilo se přečíst tabulku config; nastavení twofactor_mode nebylo vloženo');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Řádek nastavení twofactor_mode nebyl po vložení nalezen');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Nepodařilo se přečíst tabulku configoption; volby twofactor_mode nebyly vloženy');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Nepodařilo se přečíst tabulku smiles pro kontrolu emotikon SCEditoru');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Nastavení Editorů se nepodařilo zkontrolovat');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Nastavení Editorů nebylo vloženo');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Nepodařilo se najít nastavení %s pro jeho volby');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Kategorie nastavení %d je již používána jinou kategorií; nastavení Editorů toto ID potřebuje');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Nepodařilo se získat zámek migrace %s; zopakujte aktualizaci');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Nepodařilo se uvolnit zámek migrace %s');
