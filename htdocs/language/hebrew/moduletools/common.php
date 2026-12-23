<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.
*/

/**
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    XOOPS Development Team
 */

$define = static function (string $name, mixed $value): void {
    if (!\defined($name)) {
        \define($name, $value);
    }
};

$define('_CO_MTOOLS_GDLIBSTATUS', 'תמיכה בספריית GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'גרסת ספריית GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>מושבת</span> (אין תמונות ממוזערות)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>מופעל</span> (תמונות ממוזערות זמינות)');
$define('_CO_MTOOLS_IMAGEINFO', 'מצב השרת');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'גודל post מרבי מותר (ההנחיה post_max_size בקובץ php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'גודל העלאה מרבי מותר (ההנחיה upload_max_filesize בקובץ php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'מגבלת זיכרון (ההנחיה memory_limit בקובץ php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>גרסת מטא של ההורדות:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>כבוי</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>פועל</span>');
$define('_CO_MTOOLS_SERVERPATH', 'נתיב בשרת לתיקיית השורש של XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'מצב ההעלאות בשרת: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>מידע שנלקח מקובץ ה-ini של PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'הערה. נתיב ההעלאה *חייב* להכיל את הנתיב המלא בשרת של תיקיית ההעלאות שלך.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>הדפסה</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>צור PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'העדכון נכשל - לא ניתן לשנות את שם השדה \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'העדכון נכשל - לא ניתן להוסיף שדות חדשים');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'העדכון נכשל - לא ניתן לשנות את שם הטבלה \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'לא ניתן ליצור עמודה במסד הנתונים : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'מודול זה דורש XOOPS %s+ (מותקנת גרסה %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'מודול זה דורש PHP בגרסה %s+ (מותקנת גרסה %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'לא ניתן להסיר תגיות ממודול התגיות');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'תיקיות ההעלאה נמחקו');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'לא ניתן למחוק את הספרייה %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'לא ניתן למחוק את %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'לא ניתן לטעון את התוסף');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'חזרה לניהול של ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'סקירה כללית');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'כתב ויתור');
$define('_CO_MTOOLS_' . 'LICENSE', 'רישיון');
$define('_CO_MTOOLS_' . 'SUPPORT', 'תמיכה');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'יצירת נתוני בדיקה');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'מספר הרשומות');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'שפה');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'גרעין אקראיות (אופציונלי)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'הוסף');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'החלף');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'אין מחולל טקסט לשפה זו');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'אפשרויות יצירה לא תקינות.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'טופס לא תקין או שפג תוקפו. פתח את הטופס מחדש.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'החלפה מוחקת את כל השורות הקיימות בטבלאות אלה.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'לא ניתן לבטל כתיבות אלה.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'אישור ההחלפה');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'נוצרו %d שורות עם גרעין אקראיות %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'לא שונתה אף שורה. לא ניתן להעתיק את העלאות הדוגמה אל %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'בדוק את כתיבות הקבצים שהושלמו מול הגיבוי שלפני הייבוא ושחזר אותם במידת הצורך: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'ערכת נתונים');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'שורות');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'ייבוא נתוני דוגמה');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'ייצוא טבלאות ל-YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'הייצוא נשמר בתיקייה ציבורית של המודול וצריך להכיל נתוני דוגמה בלבד.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'תווית ייצוא (אופציונלי)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'מחק ערכת נתונים זו');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'טופס לא תקין או שפג תוקפו. פתח את הטופס מחדש.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'ניתן למחוק רק ייצוא מקומי.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'למחוק את %s ואת ההעלאות שלו?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'לייבא את %s? פעולה זו מוחקת את כל הנתונים הנוכחיים של המודול. לא ניתן לבטל שינויים ב-MyISAM.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'הדוגמה משתמשת בגרסת מודול %s. הגרסה המותקנת היא %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'לערכה זו אין העלאות. ייתכן שקבצים שיש אליהם הפניה חסרים.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'אישור');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'ערכת הנתונים הוסרה.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'נסה שוב למחוק את');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'ייבוא נתוני דוגמה (ימחק את כל הנתונים הנוכחיים)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'האם אתה בטוח שברצונך לייבא נתוני דוגמה? (כל הנתונים הנוכחיים יימחקו)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'נתוני הדוגמה יובאו בהצלחה');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'שורות נתוני הדוגמה יובאו, אך לא ניתן היה להעתיק את התיקיות הבאות (העתקת קבצים דורשת מנהל אתר): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'ייצוא טבלאות ל-YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'ייצוא הטבלאות ל-YAML הושלם בהצלחה');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'ניקוי נתוני דוגמה');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'נתוני הדוגמה נוקו');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'האם אתה בטוח שברצונך לנקות את נתוני הדוגמה? (כל הנתונים הנוכחיים יימחקו)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'ייצוא סכמת מסד הנתונים ל-YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'ייצוא סכמת מסד הנתונים ל-YAML הצליח');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'שגיאה: ייצוא סכמת מסד הנתונים ל-YAML נכשל');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'להציג את לחצן הדוגמה?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'אם כן, הלחצן "הוסף נתוני דוגמה" יוצג למנהל. בהתקנה ראשונה ברירת המחדל היא כן.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'הסתר את לחצני הייבוא');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'הצג את לחצני הייבוא');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'ייבוא נתוני הדוגמה נכשל');

$define('_CO_MTOOLS_' . 'CONFIRM', 'אישור');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>עיון בפריטים לפי א-ב</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'אחר');
$define('_CO_MTOOLS_' . 'ALL', 'הכל');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'זכויות גישה');
$define('_CO_MTOOLS_' . 'ACTION', 'פעולה');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'זכויות פעילות');
$define('_CO_MTOOLS_' . 'BADMIN', 'ניהול בלוקים');
$define('_CO_MTOOLS_' . 'BLKDESC', 'תיאור');
$define('_CO_MTOOLS_' . 'CBCENTER', 'מרכז - אמצע');
$define('_CO_MTOOLS_' . 'CBLEFT', 'מרכז - שמאל');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'מרכז - ימין');
$define('_CO_MTOOLS_' . 'SBLEFT', 'שמאל');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'ימין');
$define('_CO_MTOOLS_' . 'SIDE', 'יישור');
$define('_CO_MTOOLS_' . 'TITLE', 'כותרת');
$define('_CO_MTOOLS_' . 'VISIBLE', 'גלוי');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'גלוי ב');
$define('_CO_MTOOLS_' . 'WEIGHT', 'משקל');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'הרשאות');
$define('_CO_MTOOLS_' . 'BLOCKS', 'ניהול בלוקים');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'ניהול בלוקים/קבוצות');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'ניהול');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'הוספת בלוק חדש');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'עריכת בלוק');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'שכפול בלוק');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'קבוצות ניהול');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'זמן מטמון');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'ניהול בלוקים');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'העדכון הצליח');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'ניהול תבניות');
$define('_CO_MTOOLS_' . 'GENERATE', 'צור');
$define('_CO_MTOOLS_' . 'FILENAME', 'שם קובץ');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'הגירה');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'התיקייה "%s" קיימת');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'התיקייה "%s" אינה קיימת. צור את התיקייה המצוינת עם CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'להציג את לחצן כלי הפיתוח?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'אם כן, הלשונית "הגירה" וכלי פיתוח אחרים יוצגו למנהל.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'משוב');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'מסד הנתונים הוגר לסכמה הנוכחית.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'אזהרה! פעולה זו מיועדת למפתחים בלבד. אשר את כתיבת קובץ הסכמה ממסד הנתונים הנוכחי.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'קובץ הסכמה הנוכחי נכתב');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'גרסה חדשה: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>זמין</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>לא זמין</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>נדרשת הרשאה ( %d ), אך קיימת ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'צור תיקייה');
$define('_CO_MTOOLS_' . 'SETMPERM', 'הגדר הרשאה');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'הספרייה נוצרה');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'לא ניתן ליצור את הספרייה');
$define('_CO_MTOOLS_' . 'PERMSET', 'ההרשאה הוגדרה');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'לא ניתן להגדיר את ההרשאה');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'הקובץ הועתק');
$define('_CO_MTOOLS_FILENOTCOPIED', 'לא ניתן להעתיק את הקובץ');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'הגדרות תמונה חיצוניות');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'רוחב תצוגת התמונה');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'רוחב התצוגה של התמונה');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'גובה תצוגת התמונה');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'גובה התצוגה של התמונה');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- הגדרות תמונה חיצוניות ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'נתיב העלאת תמונות');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'הנתיב להעלאת תמונות');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'גודל קובץ תמונה (בבתים)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','הגודל המרבי של קובץ התמונה (בבתים)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'סטטיסטיקות המודול');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'קטגוריות:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'פריטים');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'לא מפורסמים');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'פורסמו');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'נדחו');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'הוגשו');

$define('_CO_MTOOLS_ERROR403', 'אינך מורשה לצפות בעמוד זה!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'מספר התווים לקיצור שדה הטקסט הארוך');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'הגדר את מספר התווים המרבי לקיצור שדות טקסט ארוכים');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'האם אתה בטוח שברצונך למחוק בלוק זה?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'שכפל');
$define('_CO_MTOOLS_CLONE_DSC', 'שכפול מודול מעולם לא היה קל כל כך! פשוט הקלד את השם הרצוי ולחץ על לחצן השליחה!');
$define('_CO_MTOOLS_CLONE_TITLE', 'שכפול %s');
$define('_CO_MTOOLS_CLONE_NAME', 'בחר שם למודול החדש');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'אין להשתמש בתווים מיוחדים! <br>אין לבחור שם ספרייה של מודול קיים או שם של טבלה במסד הנתונים!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'שגיאה: שם מודול לא תקין, נסה שם אחר!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'שגיאה: שם המודול כבר תפוס, נסה שם אחר!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'ברכות! %s נוצר בהצלחה!<br>ייתכן שתרצה לבצע שינויים בקובצי השפה.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'שים לב, יצירת הלוגו של המודול החדש נכשלה. שקול לשנות את assets/images/logo_module.png ידנית!');
$define('_CO_MTOOLS_CLONE_FAIL', 'מצטערים, יצירת השכפול החדש נכשלה. ייתכן שעליך להגדיר זמנית הרשאות כתיבה (CHMOD 777) לתיקייה \'modules\' ולנסות שוב.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'יצירת סימון Schema באמצעות JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'סמן את המודול שלך בנתונים מובנים כדי לעזור למנועי חיפוש להבין טוב יותר את תוכן עמוד האינטרנט שלך');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'המאגר לא נמצא: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'הגרסה שפורסמה לא נמצאה: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'לא ניתן לשנות את שם תיקיית ההעלאה, שנה את השם ידנית');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF עבור XOOPS אינו מותקן בנתיב /class/libraries/vendor/tecnickcom/tcpdf/ <br> קרא את /docs/readme.txt או לחץ על לשונית העזרה כדי ללמוד כיצד להשיג אותו!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'הייצוא נכשל ושום דבר לא יוצא: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'ייצוא סכמת מסד הנתונים אינו זמין.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'לא ניתן היה לשמור את הרשאות הבלוקים, ולא ניתן היה לשחזר את ההרשאות הקודמות. בדוק את הרשאות הבלוקים.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'לא ניתן היה לשמור את הרשאות הבלוקים; ההרשאות הקודמות נשמרו.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'טבלאות שאושרו: %s. כתיבות קבצים שהושלמו: %s. נסה שוב להעתיק את התיקיות שנכשלו, או שחזר את הנתונים והקבצים המפורטים מהגיבוי שלפני הייבוא. הסר קבצים שנוצרו לאחרונה.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'למודול אין קובץ דוגמה של הרשאות; ההרשאות שלו נותרו ללא שינוי.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'שורות הרשאה לא תקינות שדולגו: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'הטבלאות שונו ללא טרנזקציה, כי %s: לא ניתן היה לבטל כשל.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'קובץ הדוגמה של ההרשאות מכיל הענקות של יותר ממודול אחד, ולכן דולג; הרשאות המודול נותרו ללא שינוי.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'לא ניתן היה לקרוא במלואם את המפתחות הזרים המפנים אל %s. בדוק אם מחיקת שורות השפיעה על טבלאות אחרות.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'קובץ הדוגמה של ההרשאות אינו מכיל אף הענקה תקינה, ולכן דולג; הרשאות המודול נותרו ללא שינוי.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'חלק מהרשאות הבלוקים נשמרו ואת האחרות לא ניתן היה לשמור; בלוקים אלה שמרו על הרשאותיהם הקודמות. בדוק את הרשאות הבלוקים.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'הבלוק נמחק, אך לא ניתן היה להסיר את ההרשאות שלו. בדוק את הרשאות הבלוקים.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'מנהל אתר חייב לייצא את הקובץ %s שיש אליו הפניה.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'שם הקובץ או הסיומת ב-%s אינם מותרים. תקן את ההפניה לפני הייצוא.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'חסר קובץ בנתיב %s. שים שם את הקובץ או מחק את הרשומה המפנה אליו, ואז ייצא שוב.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'הקובץ %s מוביל אל מחוץ לתיקיית ההעלאה של המודול. שים אותו בתוך תיקייה זו.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'הקובץ או תיקיית ההעלאה עבור %s הם קישור. השתמש בקובץ ובתיקייה רגילים.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'יעד הייצוא עבור %s אינו בטוח. בדוק את ספריית הדוגמה ואת הקישורים שלה.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'לא ניתן ליצור את תיקיית הייצוא עבור %s. בדוק את הרשאות הספרייה ואת המקום הפנוי.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'לא ניתן לקרוא או להעתיק את %s. בדוק את הרשאות הקובץ ואת המקום הפנוי.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'סכום הביקורת של %s השתנה במהלך הייצוא. המתן לסיום עדכוני הקבצים ונסה שוב.');
