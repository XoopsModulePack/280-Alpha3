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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Menyhanterare');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Tillbaka till menylistan');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Kategorivy');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Tips:</strong><ul><li>Använd språkkonstanter (t.ex. MENUS_HOME) som titlar så att de kan översättas.</li><li>Skapa en egen menus.php i din språkmapp för att åsidosätta konstantvärden.</li><li>Dra objekt för att ändra ordning. Kapsling stöds upp till 3 nivåer djupt.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Aktiv');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Aktiverad');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Inaktiverad');
define('_AM_SYSTEM_MENUS_SAVED', 'Sparades');
define('_AM_SYSTEM_MENUS_DELETED', 'Raderades');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Ordningen sparades');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Lista kategorier');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Lista objekt');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Lägg till kategori');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Redigera kategori');
define('_AM_SYSTEM_MENUS_DELCAT', 'Radera kategori');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Kategorititel');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Namnet på en språkkonstant (t.ex. MENUS_HOME) kan användas här så att etiketten blir översättningsbar.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Prefix (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Valfri kod som visas före kategorititeln, till exempel en Font Awesome-ikon.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Suffix (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Valfri kod som visas efter kategorititeln.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Länk för själva kategorin, till exempel ”index.php” eller en absolut URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Länkmål');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Position');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Är du säker på att du vill radera kategorin ”%s” och alla dess objekt?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Lägg till objekt');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Redigera objekt');
define('_AM_SYSTEM_MENUS_DELITEM', 'Radera objekt');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Objekttitel');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Namnet på en språkkonstant kan användas här så att etiketten blir översättningsbar.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Prefix (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Valfri kod som visas före objekttiteln, till exempel en Font Awesome-ikon.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Suffix (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Valfri kod som visas efter objekttiteln. Stöder platshållaren <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Länkmål');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Position');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Överordnat objekt');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Kategori');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Är du säker på att du vill radera objektet ”%s” och dess underobjekt?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Samma fönster');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Nytt fönster');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Grupper som kan se den här kategorin');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Användare måste ha åtkomst till kategorin innan något av dess objekt blir synligt.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Grupper som kan se det här objektet');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Objektbehörigheter kontrolleras efter behörigheten för den överordnade kategorin.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Menyändringarna sparades, men gruppbehörigheterna kunde inte sparas. Kontrollera vilka grupper som har åtkomst.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Kategorin hittades inte');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Det går inte att radera en skyddad kategori');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Det går inte att aktivera: kategorin är inaktiv');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Objektet hittades inte');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Det går inte att radera ett skyddat objekt');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Ogiltigt överordnat objekt valdes');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Det går inte att ange överordnat objekt: det skulle skapa en cirkelreferens');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Det maximala kapslingsdjupet (3 nivåer) har överskridits');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Det går inte att aktivera: det överordnade objektet är inaktivt');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Det finns inga undermenyobjekt i den här kategorin.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Aktivera det här objektet innan du redigerar det');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Aktivera det här objektet innan du raderar det');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
