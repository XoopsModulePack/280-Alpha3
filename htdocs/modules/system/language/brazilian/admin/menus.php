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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Gerenciador de menus');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Voltar à lista de menus');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Exibição por categoria');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Dicas:</strong><ul><li>Use constantes de idioma (por ex., MENUS_HOME) como títulos para que possam ser traduzidos.</li><li>Crie um menus.php personalizado na pasta do seu idioma para substituir os valores das constantes.</li><li>Arraste os itens para reordená-los. O aninhamento é aceito até 3 níveis de profundidade.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Ativo');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Habilitado');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Desabilitado');
define('_AM_SYSTEM_MENUS_SAVED', 'Salvo com sucesso');
define('_AM_SYSTEM_MENUS_DELETED', 'Excluído com sucesso');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Ordem salva');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Listar categorias');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Listar itens');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Adicionar categoria');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Editar categoria');
define('_AM_SYSTEM_MENUS_DELCAT', 'Excluir categoria');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Título da categoria');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Você pode usar aqui o nome de uma constante de idioma (por ex., MENUS_HOME) para que o rótulo seja traduzível.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Prefixo (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Marcação opcional exibida antes do título da categoria, como um ícone do Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Sufixo (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Marcação opcional exibida depois do título da categoria.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Link da própria categoria, como «index.php» ou uma URL absoluta.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Destino do link');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Posição');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Tem certeza de que deseja excluir a categoria «%s» e todos os seus itens?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Adicionar item');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Editar item');
define('_AM_SYSTEM_MENUS_DELITEM', 'Excluir item');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Título do item');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Você pode usar aqui o nome de uma constante de idioma para que o rótulo seja traduzível.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Prefixo (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Marcação opcional exibida antes do título do item, como um ícone do Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Sufixo (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Marcação opcional exibida depois do título do item. Aceita o marcador <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Destino do link');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Posição');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Item pai');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Categoria');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Tem certeza de que deseja excluir o item «%s» e seus subitens?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Mesma janela');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Nova janela');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Grupos que podem ver esta categoria');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Os usuários precisam ter acesso à categoria para que qualquer um dos itens dela fique visível.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Grupos que podem ver este item');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'As permissões do item são verificadas depois da permissão da categoria pai.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'As alterações no menu foram salvas, mas não foi possível salvar as permissões dos grupos. Verifique quais grupos têm acesso.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Categoria não encontrada');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Não é possível excluir uma categoria protegida');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Não é possível ativar: a categoria está inativa');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Item não encontrado');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Não é possível excluir um item protegido');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Item pai selecionado inválido');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Não é possível definir o pai: isso criaria uma referência circular');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Profundidade máxima de aninhamento (3 níveis) excedida');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Não é possível ativar: o item pai está inativo');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Não há itens de submenu nesta categoria.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Habilite este item antes de editá-lo');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Habilite este item antes de excluí-lo');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
