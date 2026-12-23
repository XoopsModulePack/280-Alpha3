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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Gestor de menus');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Voltar à lista de menus');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Vista por categoria');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Dicas:</strong><ul><li>Use constantes de idioma (p. ex., MENUS_HOME) como títulos para que possam ser traduzidos.</li><li>Crie um menus.php personalizado na pasta do seu idioma para substituir os valores das constantes.</li><li>Arraste os itens para os reordenar. O aninhamento é suportado até 3 níveis de profundidade.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Ativo');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Ativado');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Desativado');
define('_AM_SYSTEM_MENUS_SAVED', 'Guardado com sucesso');
define('_AM_SYSTEM_MENUS_DELETED', 'Eliminado com sucesso');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Ordem guardada');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Listar categorias');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Listar itens');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Adicionar categoria');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Editar categoria');
define('_AM_SYSTEM_MENUS_DELCAT', 'Eliminar categoria');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Título da categoria');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Pode usar aqui o nome de uma constante de idioma (p. ex., MENUS_HOME) para que a etiqueta seja traduzível.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Prefixo (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Marcação opcional apresentada antes do título da categoria, como um ícone do Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Sufixo (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Marcação opcional apresentada depois do título da categoria.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Ligação da própria categoria, como «index.php» ou um URL absoluto.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Destino da ligação');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Posição');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Tem a certeza de que pretende eliminar a categoria «%s» e todos os seus itens?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Adicionar item');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Editar item');
define('_AM_SYSTEM_MENUS_DELITEM', 'Eliminar item');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Título do item');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Pode usar aqui o nome de uma constante de idioma para que a etiqueta seja traduzível.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Prefixo (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Marcação opcional apresentada antes do título do item, como um ícone do Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Sufixo (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Marcação opcional apresentada depois do título do item. Suporta o marcador <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Destino da ligação');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Posição');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Item principal');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Categoria');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Tem a certeza de que pretende eliminar o item «%s» e os seus subitens?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Mesma janela');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Nova janela');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Grupos que podem ver esta categoria');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Os utilizadores têm de ter acesso à categoria para que qualquer um dos seus itens fique visível.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Grupos que podem ver este item');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'As permissões do item são verificadas depois da permissão da categoria principal.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'As alterações ao menu foram guardadas, mas não foi possível guardar as permissões dos grupos. Verifique quais os grupos que têm acesso.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Categoria não encontrada');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Não é possível eliminar uma categoria protegida');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Não é possível ativar: a categoria está inativa');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Item não encontrado');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Não é possível eliminar um item protegido');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Foi selecionado um item principal inválido');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Não é possível definir o item principal: criaria uma referência circular');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Profundidade máxima de aninhamento (3 níveis) excedida');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Não é possível ativar: o item principal está inativo');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Não existem itens de submenu nesta categoria.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Ative este item antes de o editar');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Ative este item antes de o eliminar');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
