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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Upravitelj menijev');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Nazaj na seznam menijev');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Pogled kategorije');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Nasveti:</strong><ul><li>Kot naslove uporabite jezikovne konstante (npr. MENUS_HOME), da jih bo mogoče prevesti.</li><li>V mapi svojega jezika ustvarite lastno datoteko menus.php, da prepišete vrednosti konstant.</li><li>Elemente povlecite, da spremenite vrstni red. Gnezdenje je podprto do 3 ravni globine.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Aktivno');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Omogočeno');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Onemogočeno');
define('_AM_SYSTEM_MENUS_SAVED', 'Uspešno shranjeno');
define('_AM_SYSTEM_MENUS_DELETED', 'Uspešno izbrisano');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Vrstni red shranjen');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Seznam kategorij');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Seznam elementov');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Dodaj kategorijo');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Uredi kategorijo');
define('_AM_SYSTEM_MENUS_DELCAT', 'Izbriši kategorijo');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Naslov kategorije');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Tu lahko uporabite ime jezikovne konstante (npr. MENUS_HOME), da bo oznaka prevedljiva.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Predpona (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Neobvezna koda, prikazana pred naslovom kategorije, na primer ikona Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Pripona (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Neobvezna koda, prikazana za naslovom kategorije.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Povezava same kategorije, na primer »index.php« ali absolutni URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Cilj povezave');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Položaj');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Ali res želite izbrisati kategorijo »%s« in vse njene elemente?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Dodaj element');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Uredi element');
define('_AM_SYSTEM_MENUS_DELITEM', 'Izbriši element');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Naslov elementa');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Tu lahko uporabite ime jezikovne konstante, da bo oznaka prevedljiva.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Predpona (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Neobvezna koda, prikazana pred naslovom elementa, na primer ikona Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Pripona (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Neobvezna koda, prikazana za naslovom elementa. Podpira nadomestno oznako <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Cilj povezave');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Položaj');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Nadrejeni element');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Kategorija');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Ali res želite izbrisati element »%s« in njegove podelemente?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Isto okno');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Novo okno');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Skupine, ki lahko vidijo to kategorijo');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Uporabniki morajo imeti dostop do kategorije, da postane viden kateri koli njen element.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Skupine, ki lahko vidijo ta element');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Dovoljenja elementa se preverjajo po dovoljenjih nadrejene kategorije.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Spremembe menija so bile shranjene, vendar dovoljenj skupin ni bilo mogoče shraniti. Preverite, katere skupine imajo dostop.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Kategorija ni bila najdena');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Zaščitene kategorije ni mogoče izbrisati');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Aktiviranje ni mogoče: kategorija je neaktivna');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Element ni bil najden');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Zaščitenega elementa ni mogoče izbrisati');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Izbran je neveljaven nadrejeni element');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Nadrejenega elementa ni mogoče nastaviti: nastala bi krožna referenca');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Presežena je največja globina gnezdenja (3 ravni)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Aktiviranje ni mogoče: nadrejeni element je neaktiven');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'V tej kategoriji ni elementov podmenija.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Pred urejanjem omogočite ta element');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Pred brisanjem omogočite ta element');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
