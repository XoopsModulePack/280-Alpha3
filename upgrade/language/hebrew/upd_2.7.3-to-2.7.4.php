<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'לא ניתן היה לקרוא את information_schema כדי לבדוק אם קיימת הטבלה user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'לא ניתן היה לקרוא את information_schema; הטבלה user_2fa לא נוצרה');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'לא ניתן היה לקרוא את טבלת config כדי לבדוק אם קיימת ההעדפה twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'לא ניתן היה לקרוא את טבלת configoption כדי לבדוק את האפשרויות של twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'לא ניתן היה לקרוא את טבלת config; ההעדפה twofactor_mode לא הוכנסה');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'שורת ההעדפה twofactor_mode לא נמצאה לאחר הכנסתה');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'לא ניתן היה לקרוא את טבלת configoption; האפשרויות של twofactor_mode לא הוכנסו');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'לא ניתן היה לקרוא את טבלת smiles כדי לבדוק את סמלי ההבעה של SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'לא ניתן היה לבדוק את העדפות העורכים');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'העדפות העורכים לא הוכנסו');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'לא ניתן היה למצוא את ההעדפה %s עבור האפשרויות שלה');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'קטגוריית ההעדפות %d כבר בשימוש על ידי קטגוריה אחרת; העדפות העורכים זקוקות למזהה זה');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'לא ניתן היה לקבל את נעילת ההעברה %s; נסה שוב את השדרוג');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'לא ניתן היה לשחרר את נעילת ההעברה %s');
