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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'مدير القوائم');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'العودة إلى قائمة القوائم');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'عرض الفئات');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>نصائح:</strong><ul><li>استخدم الثوابت اللغوية (مثل MENUS_HOME) كعناوين لكي يمكن ترجمتها.</li><li>أنشئ ملف menus.php مخصصاً في مجلد لغتك لتجاوز قيم الثوابت.</li><li>اسحب العناصر لإعادة ترتيبها. التداخل مدعوم حتى 3 مستويات.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'نشط');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'مفعّل');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'معطّل');
define('_AM_SYSTEM_MENUS_SAVED', 'تم الحفظ بنجاح');
define('_AM_SYSTEM_MENUS_DELETED', 'تم الحذف بنجاح');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'تم حفظ الترتيب');
define('_AM_SYSTEM_MENUS_LISTCAT', 'قائمة الفئات');
define('_AM_SYSTEM_MENUS_LISTITEM', 'قائمة العناصر');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'إضافة فئة');
define('_AM_SYSTEM_MENUS_EDITCAT', 'تعديل الفئة');
define('_AM_SYSTEM_MENUS_DELCAT', 'حذف الفئة');
define('_AM_SYSTEM_MENUS_CATTITLE', 'عنوان الفئة');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'يمكن استخدام اسم ثابت لغوي (مثل MENUS_HOME) هنا لتكون التسمية قابلة للترجمة.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'بادئة (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'شيفرة اختيارية تُعرض قبل عنوان الفئة، مثل أيقونة Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'لاحقة (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'شيفرة اختيارية تُعرض بعد عنوان الفئة.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'رابط الفئة نفسها، مثل «index.php» أو عنوان URL مطلق.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'هدف الرابط');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'الموضع');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'هل أنت متأكد من أنك تريد حذف الفئة «%s» وجميع عناصرها؟');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'إضافة عنصر');
define('_AM_SYSTEM_MENUS_EDITITEM', 'تعديل العنصر');
define('_AM_SYSTEM_MENUS_DELITEM', 'حذف العنصر');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'عنوان العنصر');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'يمكن استخدام اسم ثابت لغوي هنا لتكون التسمية قابلة للترجمة.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'بادئة (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'شيفرة اختيارية تُعرض قبل عنوان العنصر، مثل أيقونة Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'لاحقة (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'شيفرة اختيارية تُعرض بعد عنوان العنصر. تدعم العنصر النائب <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'هدف الرابط');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'الموضع');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'العنصر الأصل');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'الفئة');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'هل أنت متأكد من أنك تريد حذف العنصر «%s» وعناصره الفرعية؟');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'النافذة نفسها');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'نافذة جديدة');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'المجموعات التي يمكنها رؤية هذه الفئة');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'يجب أن يتوفر للمستخدمين حق الوصول إلى الفئة قبل أن يظهر أي من عناصرها.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'المجموعات التي يمكنها رؤية هذا العنصر');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'تُفحص أذونات العنصر بعد إذن الفئة الأصل.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'تم حفظ تغييرات القائمة، لكن تعذر حفظ أذونات المجموعات. تحقق من المجموعات التي لديها حق الوصول.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'الفئة غير موجودة');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'لا يمكن حذف فئة محمية');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'لا يمكن التفعيل: الفئة غير نشطة');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'العنصر غير موجود');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'لا يمكن حذف عنصر محمي');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'تم اختيار عنصر أصل غير صالح');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'لا يمكن تعيين العنصر الأصل: سيؤدي ذلك إلى مرجع دائري');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'تم تجاوز الحد الأقصى لعمق التداخل (3 مستويات)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'لا يمكن التفعيل: العنصر الأصل غير نشط');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'لا توجد عناصر قائمة فرعية في هذه الفئة.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'فعّل هذا العنصر قبل تعديله');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'فعّل هذا العنصر قبل حذفه');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
