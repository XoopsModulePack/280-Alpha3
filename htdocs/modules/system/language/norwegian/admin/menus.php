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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Menybehandling');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Tilbake til menylisten');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Kategorivisning');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Tips:</strong><ul><li>Bruk språkkonstanter (f.eks. MENUS_HOME) som titler, slik at de kan oversettes.</li><li>Opprett en egen menus.php i språkmappen din for å overstyre verdiene til konstantene.</li><li>Dra elementer for å endre rekkefølgen. Nesting støttes opptil 3 nivåer dypt.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Aktiv');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Aktivert');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Deaktivert');
define('_AM_SYSTEM_MENUS_SAVED', 'Lagret');
define('_AM_SYSTEM_MENUS_DELETED', 'Slettet');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Rekkefølgen er lagret');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Vis kategorier');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Vis elementer');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Legg til kategori');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Rediger kategori');
define('_AM_SYSTEM_MENUS_DELCAT', 'Slett kategori');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Kategoritittel');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Du kan bruke navnet på en språkkonstant (f.eks. MENUS_HOME) her, slik at teksten kan oversettes.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Prefiks (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Valgfri markup som vises foran kategoritittelen, for eksempel et Font Awesome-ikon.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Suffiks (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Valgfri markup som vises etter kategoritittelen.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Lenke for selve kategorien, for eksempel «index.php» eller en absolutt URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Lenkemål');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Plassering');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Er du sikker på at du vil slette kategorien «%s» og alle elementene i den?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Legg til element');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Rediger element');
define('_AM_SYSTEM_MENUS_DELITEM', 'Slett element');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Elementtittel');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Du kan bruke navnet på en språkkonstant her, slik at teksten kan oversettes.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Prefiks (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Valgfri markup som vises foran elementtittelen, for eksempel et Font Awesome-ikon.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Suffiks (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Valgfri markup som vises etter elementtittelen. Støtter plassholderen <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Lenkemål');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Plassering');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Overordnet element');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Kategori');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Er du sikker på at du vil slette elementet «%s» og underelementene?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Samme vindu');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Nytt vindu');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Grupper som kan se denne kategorien');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Brukere må ha tilgang til kategorien før noen av elementene i den blir synlige.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Grupper som kan se dette elementet');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Tillatelser for elementer kontrolleres etter tillatelsen til den overordnede kategorien.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Menyendringene ble lagret, men gruppetillatelsene kunne ikke lagres. Kontroller hvilke grupper som har tilgang.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Kategorien ble ikke funnet');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'En beskyttet kategori kan ikke slettes');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Kan ikke aktiveres: kategorien er inaktiv');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Elementet ble ikke funnet');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Et beskyttet element kan ikke slettes');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Ugyldig overordnet element valgt');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Kan ikke angi overordnet element: det ville skapt en sirkulær referanse');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Maksimal nestingsdybde (3 nivåer) er overskredet');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Kan ikke aktiveres: det overordnede elementet er inaktivt');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Det finnes ingen undermenyelementer i denne kategorien.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Aktiver dette elementet før du redigerer det');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Aktiver dette elementet før du sletter det');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
