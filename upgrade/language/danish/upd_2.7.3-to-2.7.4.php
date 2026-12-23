<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Kunne ikke læse information_schema for at kontrollere tabellen user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Kunne ikke læse information_schema; tabellen user_2fa blev ikke oprettet');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Kunne ikke læse config-tabellen for at kontrollere indstillingen twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Kunne ikke læse tabellen configoption for at kontrollere indstillingerne for twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Kunne ikke læse config-tabellen; indstillingen twofactor_mode blev ikke indsat');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Rækken for indstillingen twofactor_mode blev ikke fundet, efter den var indsat');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Kunne ikke læse tabellen configoption; indstillingerne for twofactor_mode blev ikke indsat');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Kunne ikke læse smiles-tabellen for at kontrollere humørikonerne i SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Indstillingerne for Editorer kunne ikke kontrolleres');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Indstillingerne for Editorer blev ikke indsat');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Kunne ikke finde indstillingen %s til dens valgmuligheder');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Indstillingskategori %d bruges allerede af en anden kategori; indstillingerne for Editorer har brug for dette ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Kunne ikke få migreringslåsen %s; prøv opgraderingen igen');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Kunne ikke frigive migreringslåsen %s');
