<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'information_schema kon niet worden gelezen om de tabel user_2fa te controleren');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'information_schema kon niet worden gelezen; de tabel user_2fa is niet aangemaakt');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'De tabel config kon niet worden gelezen om de voorkeur twofactor_mode te controleren');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'De tabel configoption kon niet worden gelezen om de opties van twofactor_mode te controleren');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'De tabel config kon niet worden gelezen; de voorkeur twofactor_mode is niet ingevoegd');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'De rij van de voorkeur twofactor_mode is na het invoegen niet gevonden');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'De tabel configoption kon niet worden gelezen; de opties van twofactor_mode zijn niet ingevoegd');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'De tabel smiles kon niet worden gelezen om de SCEditor-emoticons te controleren');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'De editorvoorkeuren konden niet worden gecontroleerd');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'De editorvoorkeuren zijn niet ingevoegd');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'De voorkeur %s voor de bijbehorende opties kon niet worden gevonden');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Voorkeurencategorie %d wordt al door een andere categorie gebruikt; de editorvoorkeuren hebben dat ID nodig');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'De migratievergrendeling %s kon niet worden verkregen; probeer de upgrade opnieuw');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'De migratievergrendeling %s kon niet worden vrijgegeven');
