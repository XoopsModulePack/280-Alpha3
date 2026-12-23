<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'הקובץ %s עודכן כך ש-Apache 2.4 יחסום גישה אליו כפי ש-Apache 2.2 עושה');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'לא ניתן היה לכתוב את %s. הוא עדיין משתמש בתחביר של Apache 2.2, ש-Apache 2.4 מגיב עליו בשגיאת שרת במקום לחסום גישה. החליפו אותו בקובץ xoops_data/.htaccess מגרסה זו.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'לא ניתן היה להסיר את הנכס המיושן %s. הסירו אותו ידנית או תקנו את הרשאות התיקייה שלו ונסו שוב.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'לא ניתן היה לבדוק את %s. בדקו את הרשאות הקבצים והתיקיות ונסו שוב.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'העברה לארכיון של קובצי Bootstrap שאינם בשימוש בערכות הנושא');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'ניקוי אופציונלי עבור xBootstrap5 ו-xSwatch5. בחרו באפשרות זו רק אם התבניות והדפים המותאמים שלכם אינם טוענים עוד את Bootstrap מתיקיות ערכת הנושא שלהם. קבצים סטנדרטיים מזוהים יועברו לתיקיית שחזור בתוך xoops_data. המשיכו כדי להשאיר אותם במקומם.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'תיקיית שחזור: %s. כדי לשחזר קובץ שהועבר לארכיון, העתיקו אותו בחזרה לנתיב ערכת הנושא התואם.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'לא ניתן היה להעביר את %s לארכיון באופן בטוח. ודאו ש-xoops_data ותיקיית ערכת הנושא ניתנות לכתיבה ותומכות בקישורים קשיחים באותה מערכת קבצים.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'לא ניתן היה להשלים את הניקוי של %s. עיינו ברשומה שנשמרה ב-%s לפני שחזור ידני.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'לא ניתן היה לקרוא את האינדקסים של %1$s מתוך information_schema, ולכן לא ניתן היה לבדוק או להוסיף את האינדקס להסרת אסימוני כניסה שפג תוקפם. בדקו את יומן שגיאות מסד הנתונים ואת הרשאות משתמש מסד הנתונים על הטבלה, ונסו שוב; לא ניתן להשלים את השדרוג עד שניתן יהיה לקרוא את האינדקסים, גם אם תוסיפו את האינדקס בעצמכם (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'לא ניתן היה להוסיף את האינדקס להסרת אסימוני כניסה שפג תוקפם אל %1$s. הוסיפו אותו בעצמכם ונסו שוב: %2$s');
