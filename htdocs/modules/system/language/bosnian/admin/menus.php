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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Upravitelj menija');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Nazad na listu menija');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Prikaz kategorije');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Savjeti:</strong><ul><li>Koristite jezičke konstante (npr. MENUS_HOME) kao naslove kako bi se mogle prevesti.</li><li>Kreirajte vlastitu datoteku menus.php u svom jezičkom direktoriju da biste zamijenili vrijednosti konstanti.</li><li>Povucite stavke da promijenite redoslijed. Ugniježđenje je podržano do 3 nivoa dubine.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Aktivno');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Omogućeno');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Onemogućeno');
define('_AM_SYSTEM_MENUS_SAVED', 'Uspješno sačuvano');
define('_AM_SYSTEM_MENUS_DELETED', 'Uspješno obrisano');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Redoslijed sačuvan');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Prikaži kategorije');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Prikaži stavke');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Dodaj kategoriju');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Uredi kategoriju');
define('_AM_SYSTEM_MENUS_DELCAT', 'Obriši kategoriju');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Naslov kategorije');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Ovdje se može koristiti naziv jezičke konstante (npr. MENUS_HOME) kako bi se oznaka mogla prevesti.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Prefiks (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Opcionalni kod koji se prikazuje ispred naslova kategorije, npr. Font Awesome ikona.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Sufiks (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Opcionalni kod koji se prikazuje iza naslova kategorije.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Veza same kategorije, npr. „index.php“ ili apsolutni URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Cilj veze');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Pozicija');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Jeste li sigurni da želite obrisati kategoriju „%s“ i sve njene stavke?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Dodaj stavku');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Uredi stavku');
define('_AM_SYSTEM_MENUS_DELITEM', 'Obriši stavku');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Naslov stavke');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Ovdje se može koristiti naziv jezičke konstante kako bi se oznaka mogla prevesti.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Prefiks (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Opcionalni kod koji se prikazuje ispred naslova stavke, npr. Font Awesome ikona.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Sufiks (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Opcionalni kod koji se prikazuje iza naslova stavke. Podržava rezervirano mjesto <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Cilj veze');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Pozicija');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Nadređena stavka');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Kategorija');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Jeste li sigurni da želite obrisati stavku „%s“ i njene podstavke?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Isti prozor');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Novi prozor');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Grupe koje mogu vidjeti ovu kategoriju');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Korisnici moraju imati pristup kategoriji prije nego što bilo koja njena stavka postane vidljiva.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Grupe koje mogu vidjeti ovu stavku');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Dozvole stavki provjeravaju se nakon dozvole nadređene kategorije.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Promjene menija su sačuvane, ali dozvole grupa nisu mogle biti sačuvane. Provjerite koje grupe imaju pristup.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Kategorija nije pronađena');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Zaštićena kategorija se ne može obrisati');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Aktiviranje nije moguće: kategorija je neaktivna');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Stavka nije pronađena');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Zaštićena stavka se ne može obrisati');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Odabrana je neispravna nadređena stavka');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Nadređena stavka se ne može postaviti: nastala bi kružna referenca');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Premašena je maksimalna dubina ugniježđenja (3 nivoa)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Aktiviranje nije moguće: nadređena stavka je neaktivna');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'U ovoj kategoriji nema stavki podmenija.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Omogućite ovu stavku prije njenog uređivanja');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Omogućite ovu stavku prije njenog brisanja');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
