<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'تم تحديث %s بحيث يرفض Apache 2.4 الوصول إليه كما يفعل Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'تعذرت كتابة %s. ما زال يستخدم صيغة Apache 2.2 التي يرد عليها Apache 2.4 بخطأ في الخادم بدلاً من رفض الوصول. استبدله بالملف xoops_data/.htaccess من هذا الإصدار.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'تعذرت إزالة المورد القديم %s. أزله يدوياً أو صحح أذونات مجلده ثم أعد المحاولة.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'تعذر فحص %s. تحقق من أذونات الملفات والمجلدات ثم أعد المحاولة.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'أرشفة ملفات Bootstrap غير المستخدمة في القوالب');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'تنظيف اختياري لـ xBootstrap5 و xSwatch5. اختر هذا فقط إذا لم تعد قوالبك وصفحاتك المخصصة تحمّل Bootstrap من مجلدات القالب الخاصة بها. ستُنقل الملفات الأصلية المعروفة إلى مجلد استرداد داخل xoops_data. اختر متابعة لإبقائها في مكانها.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'مجلد الاسترداد: %s. لاستعادة ملف مؤرشف، انسخه مرة أخرى إلى مسار القالب المطابق له.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'تعذرت أرشفة %s بأمان. تحقق من أن xoops_data ومجلد القالب قابلان للكتابة ويدعمان الروابط الصلبة على نظام الملفات نفسه.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'تعذر إكمال تنظيف %s. راجع المدخل المحفوظ في %s قبل استعادته يدوياً.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'تعذرت قراءة فهارس %1$s من information_schema، لذا تعذر فحص أو إضافة الفهرس الخاص بإزالة رموز تسجيل الدخول المنتهية. تحقق من سجل أخطاء قاعدة البيانات ومن أن مستخدم قاعدة البيانات يملك صلاحيات على ذلك الجدول ثم أعد المحاولة؛ لا يمكن إنهاء الترقية حتى تتم قراءة الفهارس، حتى لو أضفت الفهرس بنفسك (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'تعذرت إضافة الفهرس الخاص بإزالة رموز تسجيل الدخول المنتهية إلى %1$s. أضفه بنفسك ثم أعد المحاولة: %2$s');
