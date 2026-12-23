<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Det gick inte att läsa information_schema för att kontrollera tabellen user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Det gick inte att läsa information_schema; tabellen user_2fa skapades inte');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Det gick inte att läsa tabellen config för att kontrollera inställningen twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Det gick inte att läsa tabellen configoption för att kontrollera alternativen för twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Det gick inte att läsa tabellen config; inställningen twofactor_mode infogades inte');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Raden för inställningen twofactor_mode hittades inte efter att den infogats');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Det gick inte att läsa tabellen configoption; alternativen för twofactor_mode infogades inte');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Det gick inte att läsa tabellen smiles för att kontrollera SCEditors emotikoner');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Redigerarinställningarna kunde inte kontrolleras');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Redigerarinställningarna infogades inte');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Det gick inte att hitta inställningen %s för dess alternativ');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Inställningskategori %d används redan av en annan kategori; redigerarinställningarna behöver det ID:t');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Det gick inte att få migreringslåset %s; försök uppgradera igen');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Det gick inte att frigöra migreringslåset %s');
