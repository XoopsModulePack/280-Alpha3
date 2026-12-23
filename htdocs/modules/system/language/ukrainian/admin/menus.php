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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Керування меню');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Назад до списку меню');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Перегляд категорії');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Поради:</strong><ul><li>Використовуйте мовні константи (наприклад, MENUS_HOME) як назви, щоб їх можна було перекласти.</li><li>Створіть власний menus.php у папці своєї мови, щоб перевизначити значення констант.</li><li>Перетягуйте пункти, щоб змінити їхній порядок. Підтримується вкладеність до 3 рівнів.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Активне');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Увімкнено');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Вимкнено');
define('_AM_SYSTEM_MENUS_SAVED', 'Успішно збережено');
define('_AM_SYSTEM_MENUS_DELETED', 'Успішно видалено');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Порядок збережено');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Список категорій');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Список пунктів');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Додати категорію');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Редагувати категорію');
define('_AM_SYSTEM_MENUS_DELCAT', 'Видалити категорію');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Назва категорії');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Тут можна вказати ім’я мовної константи (наприклад, MENUS_HOME), щоб підпис можна було перекласти.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Префікс (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Необов’язкова розмітка перед назвою категорії, наприклад піктограма Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Суфікс (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Необов’язкова розмітка після назви категорії.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Посилання для самої категорії, наприклад «index.php» або абсолютна URL-адреса.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Ціль посилання');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Позиція');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Ви впевнені, що хочете видалити категорію «%s» і всі її пункти?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Додати пункт');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Редагувати пункт');
define('_AM_SYSTEM_MENUS_DELITEM', 'Видалити пункт');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Назва пункту');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Тут можна вказати ім’я мовної константи, щоб підпис можна було перекласти.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Префікс (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Необов’язкова розмітка перед назвою пункту, наприклад піктограма Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Суфікс (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Необов’язкова розмітка після назви пункту. Підтримує заповнювач <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Ціль посилання');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Позиція');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Батьківський пункт');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Категорія');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Ви впевнені, що хочете видалити пункт «%s» та його підпункти?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Те саме вікно');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Нове вікно');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Групи, які бачать цю категорію');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Користувачі повинні мати доступ до категорії, щоб побачити будь-який із її пунктів.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Групи, які бачать цей пункт');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Дозволи пункту перевіряються після дозволу батьківської категорії.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Зміни меню збережено, але дозволи груп зберегти не вдалося. Перевірте, які групи мають доступ.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Категорію не знайдено');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Не можна видалити захищену категорію');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Не можна активувати: категорія неактивна');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Пункт не знайдено');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Не можна видалити захищений пункт');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Вибрано недійсний батьківський пункт');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Не можна призначити батьківський пункт: це створило б циклічне посилання');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Перевищено максимальну глибину вкладеності (3 рівні)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Не можна активувати: батьківський пункт неактивний');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'У цій категорії немає пунктів підменю.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Увімкніть цей пункт, перш ніж редагувати його');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Увімкніть цей пункт, перш ніж видаляти його');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
