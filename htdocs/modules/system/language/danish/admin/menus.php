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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Menuadministration');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Tilbage til menulisten');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Kategorivisning');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Tips:</strong><ul><li>Brug sprogkonstanter (f.eks. MENUS_HOME) som titler, så de kan oversættes.</li><li>Opret en egen menus.php i din sprogmappe for at tilsidesætte konstanternes værdier.</li><li>Træk punkterne for at ændre rækkefølgen. Indlejring understøttes op til 3 niveauer.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Aktiv');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Aktiveret');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Deaktiveret');
define('_AM_SYSTEM_MENUS_SAVED', 'Gemt');
define('_AM_SYSTEM_MENUS_DELETED', 'Slettet');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Rækkefølgen er gemt');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Vis kategorier');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Vis punkter');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Tilføj kategori');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Rediger kategori');
define('_AM_SYSTEM_MENUS_DELCAT', 'Slet kategori');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Kategoriens titel');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Her kan du bruge navnet på en sprogkonstant (f.eks. MENUS_HOME), så teksten kan oversættes.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Præfiks (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Valgfri markup, der vises før kategoriens titel, f.eks. et Font Awesome-ikon.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Suffiks (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Valgfri markup, der vises efter kategoriens titel.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Link for selve kategorien, f.eks. „index.php“ eller en absolut URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Linkmål');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Placering');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Er du sikker på, at du vil slette kategorien „%s“ og alle dens punkter?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Tilføj punkt');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Rediger punkt');
define('_AM_SYSTEM_MENUS_DELITEM', 'Slet punkt');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Punktets titel');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Her kan du bruge navnet på en sprogkonstant, så teksten kan oversættes.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Præfiks (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Valgfri markup, der vises før punktets titel, f.eks. et Font Awesome-ikon.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Suffiks (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Valgfri markup, der vises efter punktets titel. Understøtter pladsholderen <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Linkmål');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Placering');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Overordnet punkt');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Kategori');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Er du sikker på, at du vil slette punktet „%s“ og dets underpunkter?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Samme vindue');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Nyt vindue');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Grupper, der kan se denne kategori');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Brugere skal have adgang til kategorien, før nogen af dens punkter bliver synlige.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Grupper, der kan se dette punkt');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Punkters rettigheder kontrolleres efter den overordnede kategoris rettighed.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Menuændringerne blev gemt, men gruppernes rettigheder kunne ikke gemmes. Kontroller, hvilke grupper der har adgang.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Kategorien blev ikke fundet');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'En beskyttet kategori kan ikke slettes');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Kan ikke aktiveres: kategorien er inaktiv');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Punktet blev ikke fundet');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Et beskyttet punkt kan ikke slettes');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Ugyldigt overordnet punkt valgt');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Det overordnede punkt kan ikke angives: det ville skabe en cirkulær reference');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Den maksimale indlejringsdybde (3 niveauer) er overskredet');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Kan ikke aktiveres: det overordnede punkt er inaktivt');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Der er ingen undermenupunkter i denne kategori.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Aktivér dette punkt, før du redigerer det');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Aktivér dette punkt, før du sletter det');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
