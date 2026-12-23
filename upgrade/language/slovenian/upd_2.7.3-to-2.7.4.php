<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Ni bilo mogoče prebrati information_schema za preverjanje tabele user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Ni bilo mogoče prebrati information_schema; tabela user_2fa ni bila ustvarjena');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Ni bilo mogoče prebrati tabele config za preverjanje nastavitve twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Ni bilo mogoče prebrati tabele configoption za preverjanje možnosti twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Ni bilo mogoče prebrati tabele config; nastavitev twofactor_mode ni bila vstavljena');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Vrstica nastavitve twofactor_mode po vstavljanju ni bila najdena');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Ni bilo mogoče prebrati tabele configoption; možnosti twofactor_mode niso bile vstavljene');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Ni bilo mogoče prebrati tabele smiles za preverjanje emotikonov SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Nastavitev Urejevalnikov ni bilo mogoče preveriti');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Nastavitve Urejevalnikov niso bile vstavljene');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Nastavitve %s za njene možnosti ni bilo mogoče najti');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Kategorijo nastavitev %d že uporablja druga kategorija; nastavitve Urejevalnikov potrebujejo ta ID');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Ključavnice selitve %s ni bilo mogoče pridobiti; ponovite nadgradnjo');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Ključavnice selitve %s ni bilo mogoče sprostiti');
