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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Xestor de menús');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Volver á lista de menús');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Vista de categoría');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Consellos:</strong><ul><li>Use constantes de idioma (p. ex. MENUS_HOME) como títulos para que se poidan traducir.</li><li>Cree un menus.php personalizado no seu cartafol de idioma para substituír os valores das constantes.</li><li>Arrastre os elementos para reordenalos. Admítese o aniñamento ata 3 niveis de profundidade.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Activo');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Activado');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Desactivado');
define('_AM_SYSTEM_MENUS_SAVED', 'Gardado correctamente');
define('_AM_SYSTEM_MENUS_DELETED', 'Eliminado correctamente');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Orde gardada');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Listar categorías');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Listar elementos');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Engadir categoría');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Editar categoría');
define('_AM_SYSTEM_MENUS_DELCAT', 'Eliminar categoría');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Título da categoría');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Aquí pódese usar o nome dunha constante de idioma (p. ex. MENUS_HOME) para que a etiqueta sexa traducible.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Prefixo (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Marcado opcional que se amosa antes do título da categoría, como unha icona de Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Sufixo (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Marcado opcional que se amosa despois do título da categoría.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Ligazón da propia categoría, como «index.php» ou unha URL absoluta.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Destino da ligazón');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Posición');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Seguro que quere eliminar a categoría «%s» e todos os seus elementos?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Engadir elemento');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Editar elemento');
define('_AM_SYSTEM_MENUS_DELITEM', 'Eliminar elemento');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Título do elemento');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Aquí pódese usar o nome dunha constante de idioma para que a etiqueta sexa traducible.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Prefixo (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Marcado opcional que se amosa antes do título do elemento, como unha icona de Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Sufixo (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Marcado opcional que se amosa despois do título do elemento. Admite o marcador <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Destino da ligazón');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Posición');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Elemento pai');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Categoría');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Seguro que quere eliminar o elemento «%s» e os seus subelementos?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Mesma ventá');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Ventá nova');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Grupos que poden ver esta categoría');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Os usuarios deben ter acceso á categoría para que algún dos seus elementos sexa visible.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Grupos que poden ver este elemento');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Os permisos do elemento compróbanse despois do permiso da categoría pai.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Gardáronse os cambios do menú, pero non se puideron gardar os permisos dos grupos. Comprobe que grupos teñen acceso.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Categoría non atopada');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Non se pode eliminar unha categoría protexida');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Non se pode activar: a categoría está inactiva');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Elemento non atopado');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Non se pode eliminar un elemento protexido');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Seleccionouse un elemento pai non válido');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Non se pode definir o pai: crearía unha referencia circular');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Superouse a profundidade máxima de aniñamento (3 niveis)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Non se pode activar: o elemento pai está inactivo');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Non hai elementos de submenú nesta categoría.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Active este elemento antes de editalo');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Active este elemento antes de eliminalo');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
