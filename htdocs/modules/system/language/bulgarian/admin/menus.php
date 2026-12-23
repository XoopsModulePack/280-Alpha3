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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Мениджър на менюта');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Назад към списъка с менюта');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Изглед на категория');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Съвети:</strong><ul><li>Използвайте езикови константи (напр. MENUS_HOME) като заглавия, за да могат да бъдат преведени.</li><li>Създайте собствен menus.php в папката на вашия език, за да замените стойностите на константите.</li><li>Плъзгайте елементите, за да ги пренареждате. Влагането се поддържа до 3 нива на дълбочина.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Активно');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Разрешено');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Забранено');
define('_AM_SYSTEM_MENUS_SAVED', 'Запазено успешно');
define('_AM_SYSTEM_MENUS_DELETED', 'Изтрито успешно');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Редът е запазен');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Списък на категориите');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Списък на елементите');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Добавяне на категория');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Редактиране на категория');
define('_AM_SYSTEM_MENUS_DELCAT', 'Изтриване на категория');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Заглавие на категорията');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Тук може да се използва име на езикова константа (напр. MENUS_HOME), за да бъде етикетът преводим.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Префикс (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Незадължителен код, показван преди заглавието на категорията, например икона от Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Суфикс (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Незадължителен код, показван след заглавието на категорията.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Връзка на самата категория, например „index.php“ или абсолютен URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Цел на връзката');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Позиция');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Наистина ли искате да изтриете категорията „%s“ и всичките ѝ елементи?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Добавяне на елемент');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Редактиране на елемент');
define('_AM_SYSTEM_MENUS_DELITEM', 'Изтриване на елемент');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Заглавие на елемента');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Тук може да се използва име на езикова константа, за да бъде етикетът преводим.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Префикс (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Незадължителен код, показван преди заглавието на елемента, например икона от Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Суфикс (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Незадължителен код, показван след заглавието на елемента. Поддържа заместителя <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Цел на връзката');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Позиция');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Родителски елемент');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Категория');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Наистина ли искате да изтриете елемента „%s“ и неговите поделементи?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Същия прозорец');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Нов прозорец');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Групи, които могат да виждат тази категория');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Потребителите трябва да имат достъп до категорията, преди някой от елементите ѝ да стане видим.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Групи, които могат да виждат този елемент');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Правата на елементите се проверяват след правото на родителската категория.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Промените в менюто бяха запазени, но правата на групите не можаха да бъдат запазени. Проверете кои групи имат достъп.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Категорията не е намерена');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Защитена категория не може да бъде изтрита');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Не може да се активира: категорията е неактивна');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Елементът не е намерен');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Защитен елемент не може да бъде изтрит');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Избран е невалиден родителски елемент');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Родителят не може да бъде зададен: би се получила циклична връзка');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Надвишена е максималната дълбочина на влагане (3 нива)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Не може да се активира: родителският елемент е неактивен');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'В тази категория няма елементи на подменю.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Разрешете този елемент, преди да го редактирате');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Разрешете този елемент, преди да го изтриете');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
