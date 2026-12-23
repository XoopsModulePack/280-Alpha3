<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'خواندن information_schema برای بررسی وجود جدول user_2fa ممکن نبود');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'خواندن information_schema ممکن نبود؛ جدول user_2fa ایجاد نشد');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'خواندن جدول config برای بررسی وجود تنظیم twofactor_mode ممکن نبود');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'خواندن جدول configoption برای بررسی گزینه‌های twofactor_mode ممکن نبود');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'خواندن جدول config ممکن نبود؛ تنظیم twofactor_mode درج نشد');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'ردیف تنظیم twofactor_mode پس از درج پیدا نشد');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'خواندن جدول configoption ممکن نبود؛ گزینه‌های twofactor_mode درج نشدند');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'خواندن جدول smiles برای بررسی شکلک‌های SCEditor ممکن نبود');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'بررسی تنظیمات ویرایشگرها ممکن نبود');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'تنظیمات ویرایشگرها درج نشدند');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'تنظیم %s برای گزینه‌های آن پیدا نشد');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'دستهٔ تنظیمات %d قبلاً توسط دستهٔ دیگری استفاده شده است؛ تنظیمات ویرایشگرها به این شناسه نیاز دارند');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'دریافت قفل مهاجرت %s ممکن نبود؛ ارتقا را دوباره امتحان کنید');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'آزاد کردن قفل مهاجرت %s ممکن نبود');
