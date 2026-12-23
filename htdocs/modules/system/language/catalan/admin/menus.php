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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Gestor de menús');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Torna a la llista de menús');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Vista de categoria');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Consells:</strong><ul><li>Feu servir constants d\'idioma (p. ex. MENUS_HOME) com a títols perquè es puguin traduir.</li><li>Creeu un menus.php personalitzat a la carpeta del vostre idioma per substituir els valors de les constants.</li><li>Arrossegueu els elements per reordenar-los. S\'admet la imbricació fins a 3 nivells.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Actiu');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Activat');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Desactivat');
define('_AM_SYSTEM_MENUS_SAVED', 'S\'ha desat correctament');
define('_AM_SYSTEM_MENUS_DELETED', 'S\'ha suprimit correctament');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'S\'ha desat l\'ordre');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Llista de categories');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Llista d\'elements');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Afegeix una categoria');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Edita la categoria');
define('_AM_SYSTEM_MENUS_DELCAT', 'Suprimeix la categoria');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Títol de la categoria');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Aquí es pot utilitzar el nom d\'una constant d\'idioma (p. ex. MENUS_HOME) perquè l\'etiqueta sigui traduïble.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Prefix (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Marcatge opcional que es mostra abans del títol de la categoria, com ara una icona de Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Sufix (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Marcatge opcional que es mostra després del títol de la categoria.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Enllaç de la categoria mateixa, com ara «index.php» o una URL absoluta.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Destinació de l\'enllaç');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Posició');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Esteu segur que voleu suprimir la categoria «%s» i tots els seus elements?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Afegeix un element');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Edita l\'element');
define('_AM_SYSTEM_MENUS_DELITEM', 'Suprimeix l\'element');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Títol de l\'element');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Aquí es pot utilitzar el nom d\'una constant d\'idioma perquè l\'etiqueta sigui traduïble.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Prefix (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Marcatge opcional que es mostra abans del títol de l\'element, com ara una icona de Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Sufix (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Marcatge opcional que es mostra després del títol de l\'element. Admet el marcador de posició <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Destinació de l\'enllaç');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Posició');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Element pare');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Categoria');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Esteu segur que voleu suprimir l\'element «%s» i els seus subelements?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Mateixa finestra');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Finestra nova');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Grups que poden veure aquesta categoria');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Els usuaris han de tenir accés a la categoria perquè es vegi qualsevol dels seus elements.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Grups que poden veure aquest element');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Els permisos de l\'element es comproven després del permís de la categoria pare.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'S\'han desat els canvis del menú, però no s\'han pogut desar els permisos dels grups. Reviseu quins grups tenen accés.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'No s\'ha trobat la categoria');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'No es pot suprimir una categoria protegida');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'No es pot activar: la categoria és inactiva');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'No s\'ha trobat l\'element');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'No es pot suprimir un element protegit');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'S\'ha seleccionat un element pare no vàlid');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'No es pot definir el pare: es crearia una referència circular');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'S\'ha superat la profunditat màxima d\'imbricació (3 nivells)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'No es pot activar: l\'element pare és inactiu');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'No hi ha cap element de submenú en aquesta categoria.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Activeu aquest element abans d\'editar-lo');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Activeu aquest element abans de suprimir-lo');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
