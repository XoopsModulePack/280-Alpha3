<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s به‌روزرسانی شد تا Apache 2.4 مانند Apache 2.2 دسترسی به آن را رد کند');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'نوشتن %s ممکن نبود. این فایل هنوز از نحو Apache 2.2 استفاده می‌کند که Apache 2.4 به‌جای رد دسترسی، با خطای سرور به آن پاسخ می‌دهد. آن را با xoops_data/.htaccess از این نسخه جایگزین کنید.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'حذف دارایی منسوخ %s ممکن نبود. آن را به‌صورت دستی حذف کنید یا مجوزهای پوشه‌اش را اصلاح کنید و دوباره تلاش کنید.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'بررسی %s ممکن نبود. مجوزهای فایل و پوشه را بررسی کنید و دوباره تلاش کنید.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'بایگانی فایل‌های Bootstrap استفاده‌نشده در قالب‌ها');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'پاکسازی اختیاری برای xBootstrap5 و xSwatch5. این گزینه را فقط زمانی انتخاب کنید که قالب‌ها و صفحه‌های سفارشی شما دیگر Bootstrap را از پوشه‌های قالب خود بارگذاری نمی‌کنند. فایل‌های اصلی شناسایی‌شده به یک پوشه بازیابی در xoops_data منتقل می‌شوند. برای نگه داشتن آن‌ها در جای خود، ادامه دهید.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'پوشه بازیابی: %s. برای بازگرداندن یک فایل بایگانی‌شده، آن را به مسیر قالب متناظرش کپی کنید.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'بایگانی امن %s ممکن نبود. بررسی کنید که xoops_data و پوشه قالب قابل نوشتن باشند و پیوندهای سخت را روی همان سیستم فایل پشتیبانی کنند.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'پاکسازی %s کامل نشد. پیش از بازگردانی دستی، ورودی حفظ‌شده در %s را بررسی کنید.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'خواندن ایندکس‌های %1$s از information_schema ممکن نبود، بنابراین ایندکس حذف توکن‌های ورود منقضی‌شده را نمی‌شد بررسی یا اضافه کرد. گزارش خطای پایگاه داده و دسترسی‌های کاربر پایگاه داده روی آن جدول را بررسی کنید و دوباره تلاش کنید؛ ارتقا تا زمانی که خواندن ایندکس‌ها ممکن نشود کامل نمی‌شود، حتی اگر خودتان ایندکس را اضافه کنید (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'افزودن ایندکس حذف توکن‌های ورود منقضی‌شده به %1$s ممکن نبود. خودتان آن را اضافه کنید و دوباره تلاش کنید: %2$s');
