<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'information_schema konnte nicht gelesen werden, um die Tabelle user_2fa zu prüfen');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'information_schema konnte nicht gelesen werden; die Tabelle user_2fa wurde nicht erstellt');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Die Tabelle config konnte nicht gelesen werden, um die Einstellung twofactor_mode zu prüfen');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Die Tabelle configoption konnte nicht gelesen werden, um die Optionen von twofactor_mode zu prüfen');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Die Tabelle config konnte nicht gelesen werden; die Einstellung twofactor_mode wurde nicht eingefügt');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Die Zeile der Einstellung twofactor_mode wurde nach dem Einfügen nicht gefunden');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Die Tabelle configoption konnte nicht gelesen werden; die Optionen von twofactor_mode wurden nicht eingefügt');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Die Tabelle smiles konnte nicht gelesen werden, um die SCEditor-Emoticons zu prüfen');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Die Editor-Einstellungen konnten nicht geprüft werden');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Die Editor-Einstellungen wurden nicht eingefügt');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Die Einstellung %s für ihre Optionen wurde nicht gefunden');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Die Einstellungskategorie %d wird bereits von einer anderen Kategorie verwendet; die Editor-Einstellungen benötigen diese ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Die Migrationssperre %s konnte nicht gesetzt werden; wiederholen Sie das Upgrade');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Die Migrationssperre %s konnte nicht freigegeben werden');
