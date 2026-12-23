<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'user_2fa ટેબલ તપાસવા માટે information_schema વાંચી શકાયું નહીં');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'information_schema વાંચી શકાયું નહીં; user_2fa ટેબલ બનાવાયું નથી');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'twofactor_mode પસંદગી તપાસવા માટે config ટેબલ વાંચી શકાયું નહીં');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'twofactor_mode વિકલ્પો તપાસવા માટે configoption ટેબલ વાંચી શકાયું નહીં');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'config ટેબલ વાંચી શકાયું નહીં; twofactor_mode પસંદગી દાખલ કરાઈ નથી');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'twofactor_mode પસંદગીની પંક્તિ દાખલ કર્યા પછી મળી નથી');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'configoption ટેબલ વાંચી શકાયું નહીં; twofactor_mode વિકલ્પો દાખલ કરાયા નથી');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'SCEditor ઇમોટિકોન્સ તપાસવા માટે smiles ટેબલ વાંચી શકાયું નહીં');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'સંપાદકો (Editors) ની પસંદગીઓ તપાસી શકાઈ નથી');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'સંપાદકો (Editors) ની પસંદગીઓ દાખલ કરાઈ નથી');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'તેના વિકલ્પો માટે %s પસંદગી મળી શકી નથી');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'પસંદગી શ્રેણી %d પહેલેથી બીજી શ્રેણી દ્વારા વપરાયેલ છે; સંપાદકો (Editors) ની પસંદગીઓને તે ID જોઈએ છે');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', '%s માઇગ્રેશન લોક મેળવી શકાયું નહીં; અપગ્રેડ ફરી પ્રયાસ કરો');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', '%s માઇગ્રેશન લોક છોડી શકાયું નહીં');
