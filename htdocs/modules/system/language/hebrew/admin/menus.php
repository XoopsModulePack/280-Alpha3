<?php
/**
 * @copyright    2000-2026 XOOPS Project https://xoops.org/
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       XOOPS Development Team
 * _LANGCODE    en
 * _CHARSET     UTF-8
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

//2.7.0

// Navigation
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'מנהל התפריטים');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'חזרה לרשימת התפריטים');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'תצוגת קטגוריות');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>טיפים:</strong><ul><li>השתמש בקבועי שפה (למשל MENUS_HOME) ככותרות כדי שניתן יהיה לתרגם אותן.</li><li>צור קובץ menus.php מותאם בתיקיית השפה שלך כדי לעקוף את ערכי הקבועים.</li><li>גרור פריטים כדי לשנות את הסדר. ניתן לקנן עד 3 רמות.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'פעיל');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'מופעל');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'מושבת');
define('_AM_SYSTEM_MENUS_SAVED', 'נשמר בהצלחה');
define('_AM_SYSTEM_MENUS_DELETED', 'נמחק בהצלחה');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'הסדר נשמר');
define('_AM_SYSTEM_MENUS_LISTCAT', 'רשימת קטגוריות');
define('_AM_SYSTEM_MENUS_LISTITEM', 'רשימת פריטים');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'הוסף קטגוריה');
define('_AM_SYSTEM_MENUS_EDITCAT', 'ערוך קטגוריה');
define('_AM_SYSTEM_MENUS_DELCAT', 'מחק קטגוריה');
define('_AM_SYSTEM_MENUS_CATTITLE', 'כותרת הקטגוריה');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'אפשר להשתמש כאן בשם של קבוע שפה (למשל MENUS_HOME) כדי שהתווית תהיה ניתנת לתרגום.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'קידומת (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'קוד אופציונלי שמוצג לפני כותרת הקטגוריה, כגון סמל של Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'סיומת (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'קוד אופציונלי שמוצג אחרי כותרת הקטגוריה.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'קישור לקטגוריה עצמה, כגון ״index.php״ או כתובת URL מלאה.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'יעד הקישור');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'מיקום');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'האם אתה בטוח שברצונך למחוק את הקטגוריה ״%s״ ואת כל הפריטים שבה?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'הוסף פריט');
define('_AM_SYSTEM_MENUS_EDITITEM', 'ערוך פריט');
define('_AM_SYSTEM_MENUS_DELITEM', 'מחק פריט');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'כותרת הפריט');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'אפשר להשתמש כאן בשם של קבוע שפה כדי שהתווית תהיה ניתנת לתרגום.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'קידומת (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'קוד אופציונלי שמוצג לפני כותרת הפריט, כגון סמל של Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'סיומת (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'קוד אופציונלי שמוצג אחרי כותרת הפריט. תומך בתחליף <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'יעד הקישור');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'מיקום');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'פריט אב');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'קטגוריה');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'האם אתה בטוח שברצונך למחוק את הפריט ״%s״ ואת תתי-הפריטים שלו?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'אותו חלון');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'חלון חדש');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'קבוצות שיכולות לראות קטגוריה זו');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'למשתמשים חייבת להיות גישה לקטגוריה לפני שאחד מהפריטים שלה ייראה.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'קבוצות שיכולות לראות פריט זה');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'הרשאות הפריט נבדקות אחרי ההרשאה של קטגוריית האב.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'שינויי התפריט נשמרו, אך לא ניתן היה לשמור את הרשאות הקבוצות. בדוק לאילו קבוצות יש גישה.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'הקטגוריה לא נמצאה');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'אי אפשר למחוק קטגוריה מוגנת');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'אי אפשר להפעיל: הקטגוריה אינה פעילה');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'הפריט לא נמצא');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'אי אפשר למחוק פריט מוגן');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'נבחר פריט אב לא תקין');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'אי אפשר להגדיר אב: הדבר ייצור הפניה מעגלית');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'חרגת מעומק השכבות המרבי (3 רמות)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'אי אפשר להפעיל: פריט האב אינו פעיל');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'אין תתי-פריטים בקטגוריה זו.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'הפעל את הפריט לפני עריכתו');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'הפעל את הפריט לפני מחיקתו');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
