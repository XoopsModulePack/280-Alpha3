<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Kunne ikke lese information_schema for å sjekke tabellen user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Kunne ikke lese information_schema; tabellen user_2fa ble ikke opprettet');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Kunne ikke lese config-tabellen for å sjekke innstillingen twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Kunne ikke lese tabellen configoption for å sjekke alternativene for twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Kunne ikke lese config-tabellen; innstillingen twofactor_mode ble ikke satt inn');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Raden for innstillingen twofactor_mode ble ikke funnet etter at den var satt inn');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Kunne ikke lese tabellen configoption; alternativene for twofactor_mode ble ikke satt inn');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Kunne ikke lese smiles-tabellen for å sjekke smilefjesene i SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Innstillingene for redigeringsprogrammer kunne ikke sjekkes');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Innstillingene for redigeringsprogrammer ble ikke satt inn');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Kunne ikke finne innstillingen %s for alternativene');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Innstillingskategori %d er allerede i bruk av en annen kategori; innstillingene for redigeringsprogrammer trenger denne ID-en');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Kunne ikke få migreringslåsen %s; prøv oppgraderingen på nytt');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Kunne ikke frigjøre migreringslåsen %s');
