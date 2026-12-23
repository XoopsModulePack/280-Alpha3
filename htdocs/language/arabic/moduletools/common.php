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

$define('_CO_MTOOLS_GDLIBSTATUS', 'دعم مكتبة GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'إصدار مكتبة GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>معطَّلة</span> (لا تتوفر صور مصغرة)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>مفعَّلة</span> (الصور المصغرة متاحة)');
$define('_CO_MTOOLS_IMAGEINFO', 'حالة الخادم');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'الحد الأقصى المسموح لحجم الإرسال (التوجيه post_max_size في php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'الحد الأقصى المسموح لحجم الرفع (التوجيه upload_max_filesize في php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'حد الذاكرة (التوجيه memory_limit في php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>إصدار بيانات التنزيلات الوصفية:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>متوقف</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>مفعَّل</span>');
$define('_CO_MTOOLS_SERVERPATH', 'مسار جذر XOOPS على الخادم: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'حالة الرفع على الخادم: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>معلومات مأخوذة من ملف إعدادات PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'ملاحظة: يجب أن يحتوي مسار الرفع على المسار الكامل لمجلد الرفع على الخادم.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>طباعة</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>إنشاء PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'فشل التحديث - تعذرت إعادة تسمية الحقل \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'فشل التحديث - تعذرت إضافة الحقول الجديدة');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'فشل التحديث - تعذرت إعادة تسمية الجدول \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'تعذر إنشاء العمود في قاعدة البيانات: %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'تتطلب هذه الوحدة XOOPS %s أو أحدث (المثبَّت %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'تتطلب هذه الوحدة PHP بالإصدار %s أو أحدث (المثبَّت %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'تعذرت إزالة الوسوم من وحدة الوسوم');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'تم حذف مجلدات الرفع');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'تعذر حذف المجلد %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'تعذر حذف %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'تعذر تحميل الإضافة');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'العودة إلى إدارة ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'نظرة عامة');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'إخلاء المسؤولية');
$define('_CO_MTOOLS_' . 'LICENSE', 'الترخيص');
$define('_CO_MTOOLS_' . 'SUPPORT', 'الدعم');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'توليد بيانات اختبار');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'عدد السجلات');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'اللغة');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'البذرة (اختياري)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'إضافة');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'استبدال');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'لا يوجد مولِّد نصوص لهذه اللغة');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'خيارات التوليد غير صالحة.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'النموذج غير صالح أو منتهي الصلاحية. افتح النموذج من جديد.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'يحذف الاستبدال جميع الصفوف الموجودة في هذه الجداول.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'لا يمكن التراجع عن عمليات الكتابة هذه.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'تأكيد الاستبدال');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'تم توليد %d من الصفوف بالبذرة %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'لم يتغير أي صف. تعذر نسخ الملفات المرفوعة التجريبية إلى %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'قارن عمليات كتابة الملفات المكتملة هذه بنسختك الاحتياطية المأخوذة قبل الاستيراد واستعدها عند الحاجة: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'مجموعة البيانات');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'صفوف');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'استيراد البيانات التجريبية');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'تصدير الجداول إلى YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'تُحفظ عمليات التصدير في مجلد عام للوحدة، وينبغي ألا تحتوي إلا على بيانات تجريبية.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'تسمية التصدير (اختياري)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'حذف مجموعة البيانات هذه');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'النموذج غير صالح أو منتهي الصلاحية. افتح النموذج من جديد.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'لا يمكن حذف إلا التصدير المحلي.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'هل تريد حذف %s وملفاتها المرفوعة؟');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'هل تريد استيراد %s؟ سيؤدي هذا إلى حذف جميع بيانات الوحدة الحالية. لا يمكن التراجع عن تغييرات MyISAM.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'تستخدم البيانات التجريبية إصدار الوحدة %s. الإصدار المثبَّت هو %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'لا تحتوي هذه المجموعة على ملفات مرفوعة. قد تكون الملفات المشار إليها مفقودة.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'تأكيد');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'تمت إزالة مجموعة البيانات.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'إعادة محاولة حذف');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'استيراد البيانات التجريبية (سيحذف جميع البيانات الحالية)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'هل أنت متأكد من استيراد البيانات التجريبية؟ (سيتم حذف جميع البيانات الحالية)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'تم استيراد البيانات التجريبية بنجاح');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'تم استيراد صفوف البيانات التجريبية، لكن تعذر نسخ هذه المجلدات (نسخ الملفات يتطلب مدير الموقع): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'تصدير الجداول إلى YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'تم تصدير الجداول إلى YAML بنجاح');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'مسح البيانات التجريبية');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'تم مسح البيانات التجريبية');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'هل أنت متأكد من مسح البيانات التجريبية؟ (سيتم حذف جميع البيانات الحالية)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'تصدير مخطط قاعدة البيانات إلى YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'تم تصدير مخطط قاعدة البيانات إلى YAML بنجاح');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'خطأ: فشل تصدير مخطط قاعدة البيانات إلى YAML');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'إظهار زر البيانات التجريبية؟');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'عند اختيار «نعم» يظهر زر «إضافة بيانات تجريبية» للمدير. القيمة الافتراضية «نعم» عند التثبيت الأول.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'إخفاء أزرار الاستيراد');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'إظهار أزرار الاستيراد');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'فشل استيراد البيانات التجريبية');

$define('_CO_MTOOLS_' . 'CONFIRM', 'تأكيد');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>تصفح العناصر أبجديًا</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'أخرى');
$define('_CO_MTOOLS_' . 'ALL', 'الكل');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'صلاحيات الوصول');
$define('_CO_MTOOLS_' . 'ACTION', 'الإجراء');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'الصلاحيات النشطة');
$define('_CO_MTOOLS_' . 'BADMIN', 'إدارة الكتل');
$define('_CO_MTOOLS_' . 'BLKDESC', 'الوصف');
$define('_CO_MTOOLS_' . 'CBCENTER', 'الوسط - المنتصف');
$define('_CO_MTOOLS_' . 'CBLEFT', 'الوسط - يسار');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'الوسط - يمين');
$define('_CO_MTOOLS_' . 'SBLEFT', 'يسار');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'يمين');
$define('_CO_MTOOLS_' . 'SIDE', 'المحاذاة');
$define('_CO_MTOOLS_' . 'TITLE', 'العنوان');
$define('_CO_MTOOLS_' . 'VISIBLE', 'مرئي');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'مرئي في');
$define('_CO_MTOOLS_' . 'WEIGHT', 'الترتيب');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'الصلاحيات');
$define('_CO_MTOOLS_' . 'BLOCKS', 'إدارة الكتل');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'إدارة الكتل والمجموعات');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'إدارة');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'إضافة كتلة جديدة');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'تعديل كتلة');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'استنساخ كتلة');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'مجموعات الإدارة');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'مدة التخزين المؤقت');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'إدارة الكتل');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'تم التحديث بنجاح');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'إدارة القوالب');
$define('_CO_MTOOLS_' . 'GENERATE', 'توليد');
$define('_CO_MTOOLS_' . 'FILENAME', 'اسم الملف');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'ترحيل');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'المجلد "%s" موجود');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'المجلد "%s" غير موجود. أنشئ المجلد المحدد بالأذونات CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'إظهار زر أدوات التطوير؟');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'عند اختيار «نعم» يظهر للمدير تبويب «ترحيل» وأدوات التطوير الأخرى.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'الملاحظات');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'تم ترحيل قاعدة البيانات إلى المخطط الحالي.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'تحذير! هذا مخصص للمطورين فقط. أكِّد كتابة ملف المخطط من قاعدة البيانات الحالية.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'تمت كتابة ملف المخطط الحالي');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'إصدار جديد: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>متاح</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>غير متاح</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>يجب أن تكون الأذونات ( %d )، لكنها ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'إنشاء المجلد');
$define('_CO_MTOOLS_' . 'SETMPERM', 'ضبط الأذونات');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'تم إنشاء المجلد');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'تعذر إنشاء المجلد');
$define('_CO_MTOOLS_' . 'PERMSET', 'تم ضبط الأذونات');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'تعذر ضبط الأذونات');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'تم نسخ الملف');
$define('_CO_MTOOLS_FILENOTCOPIED', 'تعذر نسخ الملف');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'إعدادات الصور الخارجية');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'عرض الصورة');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'العرض الذي تظهر به الصورة');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'ارتفاع الصورة');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'الارتفاع الذي تظهر به الصورة');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- إعدادات الصور الخارجية ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'مسار رفع الصور');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'المسار الذي تُرفع إليه الصور');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'حجم ملف الصورة (بالبايت)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','الحد الأقصى لحجم ملف الصورة (بالبايت)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'إحصاءات الوحدة');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'الأقسام:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'العناصر');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'غير المعروض');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'المنشور');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'المرفوض');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'المُرسَل');

$define('_CO_MTOOLS_ERROR403', 'غير مسموح لك بعرض هذه الصفحة!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'عدد الأحرف التي يُقتطع عندها حقل النص الطويل');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'حدِّد الحد الأقصى لعدد الأحرف عند اقتطاع حقول النص الطويل');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'هل أنت متأكد من حذف هذه الكتلة؟');

//Cloning
$define('_CO_MTOOLS_CLONE', 'استنساخ');
$define('_CO_MTOOLS_CLONE_DSC', 'لم يكن استنساخ وحدة بهذه السهولة من قبل! اكتب الاسم الذي تريده لها واضغط زر الإرسال!');
$define('_CO_MTOOLS_CLONE_TITLE', 'استنساخ %s');
$define('_CO_MTOOLS_CLONE_NAME', 'اختر اسمًا للوحدة الجديدة');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'لا تستخدم الرموز الخاصة! <br>لا تختر اسم مجلد وحدة موجودة أو اسم جدول موجود في قاعدة البيانات!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'خطأ: اسم الوحدة غير صالح، يرجى تجربة اسم آخر!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'خطأ: اسم الوحدة مستخدم بالفعل، يرجى تجربة اسم آخر!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'تهانينا! تم إنشاء %s بنجاح!<br>قد ترغب في إجراء تغييرات على ملفات اللغة.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'تنبيه: تعذر إنشاء شعار الوحدة الجديدة. يرجى تعديل assets/images/logo_module.png يدويًا!');
$define('_CO_MTOOLS_CLONE_FAIL', 'تعذر إنشاء النسخة الجديدة. قد تحتاج إلى منح أذونات الكتابة مؤقتًا (CHMOD 777) للمجلد \'modules\' ثم المحاولة من جديد.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'توليد ترميز المخطط عبر JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'أضف بيانات منظَّمة إلى وحدتك لمساعدة محركات البحث على فهم محتوى صفحتك بشكل أفضل');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'المستودع غير موجود: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'الإصدار المنشور غير موجود: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'تعذرت إعادة تسمية مجلد الرفع، يرجى إعادة تسميته يدويًا');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'مكتبة TCPDF الخاصة بـ XOOPS غير مثبَّتة في /class/libraries/vendor/tecnickcom/tcpdf/ <br> يرجى قراءة /docs/readme.txt أو النقر على تبويب المساعدة لمعرفة كيفية الحصول عليها!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'فشل التصدير ولم يُصدَّر أي شيء: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'تصدير مخطط قاعدة البيانات غير متاح.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'تعذر حفظ صلاحيات الكتل، وتعذرت استعادة الصلاحيات السابقة. تحقق من صلاحيات الكتل.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'تعذر حفظ صلاحيات الكتل؛ تم الإبقاء على الصلاحيات السابقة.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'الجداول المثبَّتة: %s. عمليات كتابة الملفات المكتملة: %s. أعد محاولة نسخ المجلدات التي فشلت، أو استعد البيانات والملفات المذكورة من نسختك الاحتياطية المأخوذة قبل الاستيراد. أزل الملفات التي أُنشئت حديثًا.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'لا تحتوي الوحدة على ملف صلاحيات تجريبي؛ لم تتغير صلاحياتها.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'صفوف الصلاحيات غير الصالحة التي تم تخطيها: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'تم تغيير الجداول دون معاملة، لأن %s: ما كان بالإمكان التراجع عند حدوث فشل.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'يحتوي ملف الصلاحيات التجريبي على أذونات لأكثر من وحدة، لذلك تم تخطيه؛ لم تتغير صلاحيات الوحدة.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'تعذرت قراءة المفاتيح الخارجية التي تشير إلى %s بالكامل. تحقق مما إذا كان حذف الصفوف قد أثر على جداول أخرى.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'لا يحتوي ملف الصلاحيات التجريبي على أي إذن صالح، لذلك تم تخطيه؛ لم تتغير صلاحيات الوحدة.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'تم حفظ بعض صلاحيات الكتل وتعذر حفظ البعض الآخر؛ احتفظت تلك الكتل بصلاحياتها السابقة. تحقق من صلاحيات الكتل.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'تم حذف الكتلة، لكن تعذرت إزالة صلاحياتها. تحقق من صلاحيات الكتل.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'يجب أن يصدِّر مدير الموقع الملف المشار إليه %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'اسم الملف أو امتداده في %s غير مسموح به. صحِّح المرجع قبل التصدير.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'الملف مفقود في %s. ضع الملف هناك أو احذف السجل الذي يشير إليه، ثم أعد التصدير.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'يقع الملف %s خارج مجلد رفع الوحدة. ضعه داخل ذلك المجلد.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'الملف أو مجلد الرفع الخاص بـ %s هو رابط. استخدم ملفًا ومجلدًا عاديين.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'وجهة التصدير للملف %s غير آمنة. تحقق من مجلد البيانات التجريبية وروابطه.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'تعذر إنشاء مجلد التصدير للملف %s. تحقق من أذونات المجلد والمساحة المتاحة.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'تعذرت قراءة %s أو نسخه. تحقق من أذونات الملف والمساحة المتاحة.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'تغير المجموع الاختباري للملف %s أثناء التصدير. انتظر حتى تنتهي تحديثات الملف ثم حاول من جديد.');
