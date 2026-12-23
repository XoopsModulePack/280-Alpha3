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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Menubeheer');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Terug naar menulijst');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Categorieweergave');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Tips:</strong><ul><li>Gebruik taalconstanten (bijv. MENUS_HOME) als titels, zodat ze vertaald kunnen worden.</li><li>Maak een eigen menus.php in uw taalmap om constantewaarden te overschrijven.</li><li>Sleep items om ze opnieuw te ordenen. Nesting wordt ondersteund tot 3 niveaus diep.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Actief');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Ingeschakeld');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Uitgeschakeld');
define('_AM_SYSTEM_MENUS_SAVED', 'Succesvol opgeslagen');
define('_AM_SYSTEM_MENUS_DELETED', 'Succesvol verwijderd');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Volgorde opgeslagen');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Categorieën weergeven');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Items weergeven');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Categorie toevoegen');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Categorie bewerken');
define('_AM_SYSTEM_MENUS_DELCAT', 'Categorie verwijderen');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Categorietitel');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Hier kan de naam van een taalconstante (bijv. MENUS_HOME) worden gebruikt, zodat het label vertaalbaar is.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Voorvoegsel (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Optionele opmaak die vóór de categorietitel wordt getoond, zoals een Font Awesome-pictogram.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Achtervoegsel (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Optionele opmaak die na de categorietitel wordt getoond.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Koppeling voor de categorie zelf, zoals «index.php» of een absolute URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Koppelingsdoel');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Positie');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Weet u zeker dat u de categorie «%s» en alle bijbehorende items wilt verwijderen?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Item toevoegen');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Item bewerken');
define('_AM_SYSTEM_MENUS_DELITEM', 'Item verwijderen');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Item-titel');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Hier kan de naam van een taalconstante worden gebruikt, zodat het label vertaalbaar is.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Voorvoegsel (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Optionele opmaak die vóór de item-titel wordt getoond, zoals een Font Awesome-pictogram.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Achtervoegsel (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Optionele opmaak die na de item-titel wordt getoond. Ondersteunt de plaatsaanduiding <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Koppelingsdoel');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Positie');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Bovenliggend item');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Categorie');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Weet u zeker dat u het item «%s» en de bijbehorende subitems wilt verwijderen?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Hetzelfde venster');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Nieuw venster');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Groepen die deze categorie kunnen zien');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Gebruikers moeten toegang tot de categorie hebben voordat een van de items zichtbaar wordt.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Groepen die dit item kunnen zien');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'De itemrechten worden gecontroleerd na de rechten van de bovenliggende categorie.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'De menuwijzigingen zijn opgeslagen, maar de groepsrechten konden niet worden opgeslagen. Controleer welke groepen toegang hebben.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Categorie niet gevonden');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Een beveiligde categorie kan niet worden verwijderd');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Activeren niet mogelijk: de categorie is inactief');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Item niet gevonden');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Een beveiligd item kan niet worden verwijderd');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Ongeldig bovenliggend item geselecteerd');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Bovenliggend item instellen niet mogelijk: dit zou een circulaire verwijzing veroorzaken');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Maximale nestingdiepte (3 niveaus) overschreden');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Activeren niet mogelijk: het bovenliggende item is inactief');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Er zijn geen submenu-items in deze categorie.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Schakel dit item in voordat u het bewerkt');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Schakel dit item in voordat u het verwijdert');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
