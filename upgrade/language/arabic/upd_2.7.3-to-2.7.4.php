<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'تعذرت قراءة information_schema للتحقق من وجود الجدول user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'تعذرت قراءة information_schema؛ لم يتم إنشاء الجدول user_2fa');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'تعذرت قراءة جدول config للتحقق من وجود التفضيل twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'تعذرت قراءة جدول configoption للتحقق من خيارات twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'تعذرت قراءة جدول config؛ لم يتم إدراج التفضيل twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'لم يتم العثور على صف التفضيل twofactor_mode بعد إدراجه');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'تعذرت قراءة جدول configoption؛ لم يتم إدراج خيارات twofactor_mode');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'تعذرت قراءة جدول smiles للتحقق من الوجوه التعبيرية الخاصة بـ SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'تعذر التحقق من تفضيلات المحررات');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'لم يتم إدراج تفضيلات المحررات');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'تعذر العثور على التفضيل %s لخياراته');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'فئة التفضيلات %d مستخدمة بالفعل من فئة أخرى؛ تحتاج تفضيلات المحررات إلى هذا المعرّف');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'تعذر الحصول على قفل الترحيل %s؛ أعد محاولة الترقية');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'تعذر تحرير قفل الترحيل %s');
