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
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Volver a la lista de menús');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Vista por categoría');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Consejos:</strong><ul><li>Use constantes de idioma (p. ej., MENUS_HOME) como títulos para que puedan traducirse.</li><li>Cree un menus.php personalizado en su carpeta de idioma para sobrescribir los valores de las constantes.</li><li>Arrastre los elementos para reordenarlos. Se admite el anidamiento hasta 3 niveles de profundidad.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Activo');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Habilitado');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Deshabilitado');
define('_AM_SYSTEM_MENUS_SAVED', 'Guardado correctamente');
define('_AM_SYSTEM_MENUS_DELETED', 'Eliminado correctamente');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Orden guardado');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Listar categorías');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Listar elementos');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Añadir categoría');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Editar categoría');
define('_AM_SYSTEM_MENUS_DELCAT', 'Eliminar categoría');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Título de la categoría');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Aquí se puede usar el nombre de una constante de idioma (p. ej., MENUS_HOME) para que la etiqueta sea traducible.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Prefijo (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Marcado opcional que se muestra antes del título de la categoría, como un icono de Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Sufijo (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Marcado opcional que se muestra después del título de la categoría.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Enlace de la propia categoría, como «index.php» o una URL absoluta.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Destino del enlace');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Posición');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', '¿Está seguro de que desea eliminar la categoría «%s» y todos sus elementos?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Añadir elemento');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Editar elemento');
define('_AM_SYSTEM_MENUS_DELITEM', 'Eliminar elemento');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Título del elemento');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Aquí se puede usar el nombre de una constante de idioma para que la etiqueta sea traducible.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Prefijo (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Marcado opcional que se muestra antes del título del elemento, como un icono de Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Sufijo (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Marcado opcional que se muestra después del título del elemento. Admite el marcador <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Destino del enlace');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Posición');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Elemento padre');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Categoría');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', '¿Está seguro de que desea eliminar el elemento «%s» y sus subelementos?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Misma ventana');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Nueva ventana');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Grupos que pueden ver esta categoría');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Los usuarios deben tener acceso a la categoría para que alguno de sus elementos sea visible.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Grupos que pueden ver este elemento');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Los permisos del elemento se comprueban después del permiso de la categoría padre.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Se guardaron los cambios del menú, pero no se pudieron guardar los permisos de grupo. Compruebe qué grupos tienen acceso.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Categoría no encontrada');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'No se puede eliminar una categoría protegida');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'No se puede activar: la categoría está inactiva');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Elemento no encontrado');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'No se puede eliminar un elemento protegido');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Se seleccionó un elemento padre no válido');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'No se puede establecer el padre: crearía una referencia circular');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Se superó la profundidad máxima de anidamiento (3 niveles)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'No se puede activar: el elemento padre está inactivo');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'No hay elementos de submenú en esta categoría.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Habilite este elemento antes de editarlo');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Habilite este elemento antes de eliminarlo');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
