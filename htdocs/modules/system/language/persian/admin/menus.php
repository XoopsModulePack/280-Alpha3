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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'مدیریت منوها');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'بازگشت به فهرست منوها');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'نمای دسته‌ها');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>نکته‌ها:</strong><ul><li>برای قابل ترجمه بودن عنوان‌ها، از ثابت‌های زبان (مثلاً MENUS_HOME) به‌عنوان عنوان استفاده کنید.</li><li>برای بازنویسی مقادیر ثابت‌ها، یک menus.php سفارشی در پوشهٔ زبان خود بسازید.</li><li>برای تغییر ترتیب، موارد را بکشید. تودرتویی تا ۳ سطح پشتیبانی می‌شود.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'فعال');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'فعال‌شده');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'غیرفعال‌شده');
define('_AM_SYSTEM_MENUS_SAVED', 'با موفقیت ذخیره شد');
define('_AM_SYSTEM_MENUS_DELETED', 'با موفقیت حذف شد');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'ترتیب ذخیره شد');
define('_AM_SYSTEM_MENUS_LISTCAT', 'فهرست دسته‌ها');
define('_AM_SYSTEM_MENUS_LISTITEM', 'فهرست موارد');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'افزودن دسته');
define('_AM_SYSTEM_MENUS_EDITCAT', 'ویرایش دسته');
define('_AM_SYSTEM_MENUS_DELCAT', 'حذف دسته');
define('_AM_SYSTEM_MENUS_CATTITLE', 'عنوان دسته');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'برای قابل ترجمه بودن برچسب، می‌توانید در اینجا نام یک ثابت زبان (مثلاً MENUS_HOME) را به کار ببرید.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'پیشوند (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'کد اختیاری که پیش از عنوان دسته نمایش داده می‌شود، مانند یک آیکون Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'پسوند (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'کد اختیاری که پس از عنوان دسته نمایش داده می‌شود.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'پیوند خود دسته، مانند «index.php» یا یک نشانی URL کامل.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'مقصد پیوند');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'موقعیت');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'آیا مطمئنید که می‌خواهید دستهٔ «%s» و همهٔ موارد آن را حذف کنید؟');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'افزودن مورد');
define('_AM_SYSTEM_MENUS_EDITITEM', 'ویرایش مورد');
define('_AM_SYSTEM_MENUS_DELITEM', 'حذف مورد');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'عنوان مورد');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'برای قابل ترجمه بودن برچسب، می‌توانید در اینجا نام یک ثابت زبان را به کار ببرید.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'پیشوند (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'کد اختیاری که پیش از عنوان مورد نمایش داده می‌شود، مانند یک آیکون Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'پسوند (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'کد اختیاری که پس از عنوان مورد نمایش داده می‌شود. از جانگهدار <{xoInboxCount}> پشتیبانی می‌کند.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'مقصد پیوند');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'موقعیت');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'مورد والد');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'دسته');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'آیا مطمئنید که می‌خواهید مورد «%s» و زیرمجموعه‌های آن را حذف کنید؟');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'همان پنجره');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'پنجرهٔ جدید');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'گروه‌هایی که می‌توانند این دسته را ببینند');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'کاربران باید پیش از دیده شدن هر یک از موارد یک دسته، به خود آن دسته دسترسی داشته باشند.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'گروه‌هایی که می‌توانند این مورد را ببینند');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'مجوزهای مورد پس از مجوز دستهٔ والد بررسی می‌شوند.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'تغییرات منو ذخیره شد، اما ذخیرهٔ مجوزهای گروه‌ها ممکن نبود. بررسی کنید کدام گروه‌ها دسترسی دارند.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'دسته پیدا نشد');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'حذف دستهٔ محافظت‌شده ممکن نیست');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'فعال‌سازی ممکن نیست: دسته غیرفعال است');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'مورد پیدا نشد');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'حذف مورد محافظت‌شده ممکن نیست');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'مورد والد نامعتبر انتخاب شده است');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'تعیین والد ممکن نیست: این کار یک ارجاع دایره‌ای ایجاد می‌کند');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'از حداکثر عمق تودرتویی (۳ سطح) فراتر رفته است');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'فعال‌سازی ممکن نیست: مورد والد غیرفعال است');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'در این دسته هیچ زیرمنویی وجود ندارد.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'پیش از ویرایش این مورد، آن را فعال کنید');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'پیش از حذف این مورد، آن را فعال کنید');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
