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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Upravitelj izbornika');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Natrag na popis izbornika');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Prikaz kategorije');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Savjeti:</strong><ul><li>Kao naslove koristite jezične konstante (npr. MENUS_HOME) kako bi se mogli prevesti.</li><li>Izradite vlastitu datoteku menus.php u mapi svog jezika kako biste nadjačali vrijednosti konstanti.</li><li>Povlačenjem stavki promijenite redoslijed. Ugniježđivanje je podržano do 3 razine dubine.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Aktivno');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Omogućeno');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Onemogućeno');
define('_AM_SYSTEM_MENUS_SAVED', 'Uspješno spremljeno');
define('_AM_SYSTEM_MENUS_DELETED', 'Uspješno izbrisano');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Redoslijed spremljen');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Popis kategorija');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Popis stavki');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Dodaj kategoriju');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Uredi kategoriju');
define('_AM_SYSTEM_MENUS_DELCAT', 'Izbriši kategoriju');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Naslov kategorije');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Ovdje se može koristiti naziv jezične konstante (npr. MENUS_HOME) kako bi se oznaka mogla prevesti.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Prefiks (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Neobavezni kod koji se prikazuje ispred naslova kategorije, na primjer ikona Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Sufiks (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Neobavezni kod koji se prikazuje iza naslova kategorije.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Poveznica same kategorije, na primjer „index.php” ili apsolutni URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Cilj poveznice');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Položaj');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Jeste li sigurni da želite izbrisati kategoriju „%s” i sve njezine stavke?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Dodaj stavku');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Uredi stavku');
define('_AM_SYSTEM_MENUS_DELITEM', 'Izbriši stavku');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Naslov stavke');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Ovdje se može koristiti naziv jezične konstante kako bi se oznaka mogla prevesti.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Prefiks (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Neobavezni kod koji se prikazuje ispred naslova stavke, na primjer ikona Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Sufiks (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Neobavezni kod koji se prikazuje iza naslova stavke. Podržava rezervirano mjesto <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Cilj poveznice');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Položaj');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Nadređena stavka');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Kategorija');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Jeste li sigurni da želite izbrisati stavku „%s” i njezine podstavke?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Isti prozor');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Novi prozor');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Grupe koje mogu vidjeti ovu kategoriju');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Korisnici moraju imati pristup kategoriji da bi bilo koja njezina stavka postala vidljiva.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Grupe koje mogu vidjeti ovu stavku');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Dopuštenja stavke provjeravaju se nakon dopuštenja nadređene kategorije.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Promjene izbornika su spremljene, ali se dopuštenja grupa nisu mogla spremiti. Provjerite koje grupe imaju pristup.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Kategorija nije pronađena');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Zaštićena kategorija ne može se izbrisati');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Aktivacija nije moguća: kategorija je neaktivna');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Stavka nije pronađena');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Zaštićena stavka ne može se izbrisati');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Odabrana je nevaljana nadređena stavka');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Nadređena stavka ne može se postaviti: nastala bi kružna referenca');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Premašena je najveća dubina ugniježđenja (3 razine)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Aktivacija nije moguća: nadređena stavka je neaktivna');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'U ovoj kategoriji nema stavki podizbornika.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Omogućite ovu stavku prije uređivanja');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Omogućite ovu stavku prije brisanja');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
