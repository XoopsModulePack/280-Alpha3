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

$define('_CO_MTOOLS_GDLIBSTATUS', 'پشتیبانی از کتابخانه GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'نسخه کتابخانه GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>غیرفعال</span> (تصاویر بندانگشتی در دسترس نیست)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>فعال</span> (تصاویر بندانگشتی در دسترس است)');
$define('_CO_MTOOLS_IMAGEINFO', 'وضعیت سرور');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'حداکثر اندازه مجاز ارسال (دستور post_max_size در php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'حداکثر اندازه مجاز بارگذاری (دستور upload_max_filesize در php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'محدودیت حافظه (دستور memory_limit در php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>نسخه فراداده دریافت‌ها:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>خاموش</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>روشن</span>');
$define('_CO_MTOOLS_SERVERPATH', 'مسیر سرور تا ریشه XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'وضعیت بارگذاری در سرور: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>اطلاعات برگرفته از فایل ini مربوط به PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'توجه: مسیر بارگذاری *باید* شامل مسیر کامل سرور تا پوشه بارگذاری شما باشد.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>چاپ</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>ایجاد PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'به‌روزرسانی ناموفق بود - تغییر نام فیلد \'%s\' ممکن نشد');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'به‌روزرسانی ناموفق بود - افزودن فیلدهای جدید ممکن نشد');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'به‌روزرسانی ناموفق بود - تغییر نام جدول \'%s\' ممکن نشد');
$define('_CO_MTOOLS_ERROR_COLUMN', 'ایجاد ستون در پایگاه داده ممکن نشد : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'این ماژول به XOOPS نسخه %s یا بالاتر نیاز دارد (نسخه نصب‌شده: %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'این ماژول به PHP نسخه %s یا بالاتر نیاز دارد (نسخه نصب‌شده: %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'حذف برچسب‌ها از ماژول Tag ممکن نشد');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'پوشه‌های بارگذاری حذف شدند');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'حذف شاخه %s ممکن نشد');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'حذف %s ممکن نشد');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'بارگیری افزونه ممکن نشد');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'بازگشت به مدیریت ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'نمای کلی');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'سلب مسئولیت');
$define('_CO_MTOOLS_' . 'LICENSE', 'مجوز انتشار');
$define('_CO_MTOOLS_' . 'SUPPORT', 'پشتیبانی');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'تولید داده آزمایشی');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'تعداد رکوردها');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'زبان');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'بذر تصادفی (اختیاری)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'افزودن');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'جایگزینی');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'برای این زبان تولیدکننده متن وجود ندارد');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'گزینه‌های تولید نامعتبر است.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'فرم نامعتبر یا منقضی شده است. فرم را دوباره باز کنید.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'جایگزینی، همه ردیف‌های موجود در این جدول‌ها را حذف می‌کند.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'این نوشتن‌ها قابل برگشت نیستند.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'تأیید جایگزینی');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '%d ردیف با بذر %d تولید شد.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'هیچ ردیفی تغییر نکرد. کپی فایل‌های بارگذاری نمونه به %s ممکن نشد.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'این نوشتن‌های کامل‌شده فایل را با نسخه پشتیبان پیش از درون‌ریزی مقایسه کنید و در صورت نیاز آن‌ها را بازیابی کنید: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'مجموعه داده');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'ردیف');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'درون‌ریزی داده نمونه');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'برون‌بری جدول‌ها به YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'برون‌بری‌ها در پوشه‌ای عمومی از ماژول ذخیره می‌شوند و باید فقط حاوی داده نمونه باشند.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'برچسب برون‌بری (اختیاری)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'حذف این مجموعه داده');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'فرم نامعتبر یا منقضی شده است. فرم را دوباره باز کنید.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'فقط برون‌بری محلی را می‌توان حذف کرد.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', '%s و فایل‌های بارگذاری مخصوص آن حذف شود؟');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', '%s درون‌ریزی شود؟ این کار همه داده‌های فعلی ماژول را حذف می‌کند. تغییرات MyISAM قابل برگشت نیستند.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'این نمونه از نسخه %s ماژول استفاده می‌کند. نسخه نصب‌شده %s است.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'این مجموعه فایل بارگذاری‌شده‌ای ندارد. ممکن است فایل‌های ارجاع‌شده موجود نباشند.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'تأیید');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'مجموعه داده حذف شد.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'تلاش دوباره برای حذف');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'درون‌ریزی داده نمونه (همه داده‌های فعلی حذف می‌شود)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'آیا از درون‌ریزی داده نمونه مطمئن هستید؟ (همه داده‌های فعلی حذف می‌شود)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'داده نمونه با موفقیت درون‌ریزی شد');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'ردیف‌های داده نمونه درون‌ریزی شدند، اما کپی این پوشه‌ها ممکن نشد (کپی فایل‌ها به مدیر وب‌سایت نیاز دارد): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'برون‌بری جدول‌ها به YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'جدول‌ها با موفقیت به YAML برون‌بری شدند');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'پاک کردن داده نمونه');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'داده نمونه پاک شد');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'آیا از پاک کردن داده نمونه مطمئن هستید؟ (همه داده‌های فعلی حذف می‌شود)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'برون‌بری طرح‌واره پایگاه داده به YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'طرح‌واره پایگاه داده با موفقیت به YAML برون‌بری شد');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'خطا: برون‌بری طرح‌واره پایگاه داده به YAML ناموفق بود');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'دکمه نمونه نمایش داده شود؟');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'اگر بله باشد، دکمه «افزودن داده نمونه» برای مدیر نمایش داده می‌شود. در نصب نخست، مقدار پیش‌فرض بله است.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'مخفی کردن دکمه‌های درون‌ریزی');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'نمایش دکمه‌های درون‌ریزی');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'درون‌ریزی داده نمونه ناموفق بود');

$define('_CO_MTOOLS_' . 'CONFIRM', 'تأیید');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>مرور موارد به ترتیب الفبا</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'سایر');
$define('_CO_MTOOLS_' . 'ALL', 'همه');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'حقوق دسترسی');
$define('_CO_MTOOLS_' . 'ACTION', 'عملیات');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'حقوق فعال');
$define('_CO_MTOOLS_' . 'BADMIN', 'مدیریت بلوک‌ها');
$define('_CO_MTOOLS_' . 'BLKDESC', 'توضیحات');
$define('_CO_MTOOLS_' . 'CBCENTER', 'مرکز - وسط');
$define('_CO_MTOOLS_' . 'CBLEFT', 'مرکز - چپ');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'مرکز - راست');
$define('_CO_MTOOLS_' . 'SBLEFT', 'چپ');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'راست');
$define('_CO_MTOOLS_' . 'SIDE', 'تراز');
$define('_CO_MTOOLS_' . 'TITLE', 'عنوان');
$define('_CO_MTOOLS_' . 'VISIBLE', 'قابل مشاهده');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'قابل مشاهده در');
$define('_CO_MTOOLS_' . 'WEIGHT', 'وزن');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'مجوزها');
$define('_CO_MTOOLS_' . 'BLOCKS', 'مدیریت بلوک‌ها');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'مدیریت بلوک‌ها/گروه‌ها');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'مدیریت');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'افزودن بلوک جدید');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'ویرایش بلوک');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'تکثیر بلوک');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'گروه‌های مدیر');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'زمان حافظه نهان');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'مدیریت بلوک‌ها');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'به‌روزرسانی موفق بود');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'مدیریت قالب‌ها');
$define('_CO_MTOOLS_' . 'GENERATE', 'تولید');
$define('_CO_MTOOLS_' . 'FILENAME', 'نام فایل');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'مهاجرت');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'پوشه «%s» وجود دارد');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'پوشه «%s» وجود ندارد. پوشه مشخص‌شده را با CHMOD 777 ایجاد کنید.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'دکمه ابزارهای توسعه نمایش داده شود؟');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'اگر بله باشد، زبانه «مهاجرت» و سایر ابزارهای توسعه برای مدیر نمایش داده می‌شوند.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'بازخورد');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'پایگاه داده به طرح‌واره فعلی مهاجرت داده شد.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'هشدار! این کار فقط برای توسعه‌دهندگان است. نوشتن فایل طرح‌واره از پایگاه داده فعلی را تأیید کنید.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'فایل طرح‌واره فعلی نوشته شد');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'نسخه جدید: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>در دسترس</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>در دسترس نیست</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>باید مجوز ( %d ) داشته باشد، اما مجوز ( %d ) دارد</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'ایجاد پوشه');
$define('_CO_MTOOLS_' . 'SETMPERM', 'تنظیم مجوز');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'شاخه ایجاد شد');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'ایجاد شاخه ممکن نیست');
$define('_CO_MTOOLS_' . 'PERMSET', 'مجوز تنظیم شد');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'تنظیم مجوز ممکن نیست');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'فایل کپی شد');
$define('_CO_MTOOLS_FILENOTCOPIED', 'کپی فایل ممکن نیست');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'پیکربندی تصاویر خارجی');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'عرض نمایش تصویر');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'عرض نمایش برای تصویر');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'ارتفاع نمایش تصویر');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'ارتفاع نمایش برای تصویر');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- پیکربندی تصاویر خارجی ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'مسیر بارگذاری تصاویر');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'مسیر برای بارگذاری تصاویر');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'اندازه فایل تصویر (به بایت)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','حداکثر اندازه فایل تصویر (به بایت)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'آمار ماژول');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'دسته‌بندی‌ها:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'موارد');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'منتشر نشده');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'منتشر شده');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'رد شده');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'در انتظار بررسی');

$define('_CO_MTOOLS_ERROR403', 'شما اجازه مشاهده این صفحه را ندارید!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'تعداد نویسه‌ها برای کوتاه کردن فیلد متن بلند');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'حداکثر تعداد نویسه‌ها برای کوتاه کردن فیلدهای متن بلند را تعیین کنید');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'آیا از حذف این بلوک مطمئن هستید؟');

//Cloning
$define('_CO_MTOOLS_CLONE', 'تکثیر');
$define('_CO_MTOOLS_CLONE_DSC', 'تکثیر ماژول هرگز به این آسانی نبوده است! فقط نام دلخواه را وارد کنید و دکمه ارسال را بزنید!');
$define('_CO_MTOOLS_CLONE_TITLE', 'تکثیر %s');
$define('_CO_MTOOLS_CLONE_NAME', 'نامی برای ماژول جدید انتخاب کنید');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'از نویسه‌های ویژه استفاده نکنید! <br>نام شاخه ماژول یا نام جدول پایگاه داده‌ای را که از پیش وجود دارد انتخاب نکنید!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'خطا: نام ماژول نامعتبر است، لطفاً نام دیگری را امتحان کنید!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'خطا: این نام ماژول قبلاً استفاده شده است، لطفاً نام دیگری را امتحان کنید!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'تبریک! %s با موفقیت ایجاد شد!<br>شاید بخواهید در فایل‌های زبان تغییراتی بدهید.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'توجه: ایجاد نشان‌واره ماژول جدید ناموفق بود. لطفاً assets/images/logo_module.png را به صورت دستی تغییر دهید!');
$define('_CO_MTOOLS_CLONE_FAIL', 'متأسفیم، ایجاد نسخه تکثیرشده جدید ناموفق بود. شاید لازم باشد موقتاً مجوز نوشتن (CHMOD 777) را برای پوشه \'modules\' تنظیم کنید و دوباره تلاش کنید.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'تولید نشانه‌گذاری طرح‌واره با JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'ماژول خود را با داده‌های ساختاریافته نشانه‌گذاری کنید تا موتورهای جستجو محتوای صفحه وب شما را بهتر درک کنند');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'مخزن یافت نشد: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'نسخه منتشرشده یافت نشد: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'تغییر نام پوشه بارگذاری ممکن نشد، لطفاً نام آن را دستی تغییر دهید');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS در /class/libraries/vendor/tecnickcom/tcpdf/ نصب نشده است <br> لطفاً /docs/readme.txt را بخوانید یا روی زبانه راهنما کلیک کنید تا روش دریافت آن را بدانید!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'برون‌بری ناموفق بود و چیزی برون‌بری نشد: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'برون‌بری طرح‌واره پایگاه داده در دسترس نیست.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'مجوزهای بلوک ذخیره نشد و بازیابی مجوزهای قبلی نیز ممکن نشد. مجوزهای بلوک را بررسی کنید.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'مجوزهای بلوک ذخیره نشد؛ مجوزهای قبلی حفظ شدند.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'جدول‌های ثبت‌شده: %s. نوشتن‌های کامل‌شده فایل: %s. کپی پوشه‌های ناموفق را دوباره امتحان کنید، یا داده‌ها و فایل‌های فهرست‌شده را از نسخه پشتیبان پیش از درون‌ریزی بازیابی کنید. فایل‌های تازه ایجادشده را حذف کنید.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'این ماژول فایل نمونه مجوز ندارد؛ مجوزهای آن بدون تغییر ماند.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'ردیف‌های نامعتبر مجوز که نادیده گرفته شدند: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'جدول‌ها بدون تراکنش تغییر کردند، زیرا %s: در صورت خطا، برگرداندن تغییرات ممکن نبود.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'فایل نمونه مجوز شامل اعطای دسترسی برای بیش از یک ماژول است، بنابراین نادیده گرفته شد؛ مجوزهای ماژول بدون تغییر ماند.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'خواندن کامل کلیدهای خارجی ارجاع‌دهنده به %s ممکن نشد. بررسی کنید که آیا حذف ردیف‌ها روی جدول‌های دیگر اثر گذاشته است.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'فایل نمونه مجوز هیچ اعطای دسترسی معتبری ندارد، بنابراین نادیده گرفته شد؛ مجوزهای ماژول بدون تغییر ماند.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'برخی مجوزهای بلوک ذخیره شدند و ذخیره برخی دیگر ممکن نشد؛ آن بلوک‌ها مجوزهای قبلی خود را حفظ کردند. مجوزهای بلوک را بررسی کنید.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'بلوک حذف شد، اما حذف مجوزهای آن ممکن نشد. مجوزهای بلوک را بررسی کنید.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'مدیر وب‌سایت باید فایل ارجاع‌شده %s را برون‌بری کند.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'نام یا پسوند فایل در %s مجاز نیست. پیش از برون‌بری، ارجاع را اصلاح کنید.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'فایل در %s وجود ندارد. فایل را در آنجا قرار دهید یا رکوردی را که به آن ارجاع می‌دهد حذف کنید، سپس دوباره برون‌بری کنید.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'فایل %s به جایی بیرون از پوشه بارگذاری ماژول اشاره می‌کند. آن را داخل همان پوشه قرار دهید.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'فایل یا پوشه بارگذاری برای %s یک پیوند است. از فایل و پوشه معمولی استفاده کنید.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'مقصد برون‌بری برای %s ناامن است. شاخه نمونه و پیوندهای آن را بررسی کنید.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'ایجاد پوشه برون‌بری برای %s ممکن نیست. مجوزهای شاخه و فضای آزاد را بررسی کنید.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'خواندن یا کپی %s ممکن نیست. مجوزهای فایل و فضای آزاد را بررسی کنید.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'جمع آزمای %s در حین برون‌بری تغییر کرد. منتظر بمانید تا به‌روزرسانی فایل‌ها تمام شود و دوباره تلاش کنید.');
