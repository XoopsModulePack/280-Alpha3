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
define('_AM_SYSTEM_MENUS_NAV_MAIN', '菜单管理');
define('_AM_SYSTEM_MENUS_NAV_BACK', '返回菜单列表');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', '分类视图');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>提示：</strong><ul><li>使用语言常量（例如 MENUS_HOME）作为标题，以便翻译。</li><li>在您的语言文件夹中创建自定义的 menus.php，可覆盖常量的值。</li><li>拖动菜单项可重新排序。最多支持 3 级嵌套。</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', '启用状态');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', '已启用');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', '已禁用');
define('_AM_SYSTEM_MENUS_SAVED', '保存成功');
define('_AM_SYSTEM_MENUS_DELETED', '删除成功');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', '排序已保存');
define('_AM_SYSTEM_MENUS_LISTCAT', '分类列表');
define('_AM_SYSTEM_MENUS_LISTITEM', '菜单项列表');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', '添加分类');
define('_AM_SYSTEM_MENUS_EDITCAT', '编辑分类');
define('_AM_SYSTEM_MENUS_DELCAT', '删除分类');
define('_AM_SYSTEM_MENUS_CATTITLE', '分类标题');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', '此处可使用语言常量名称（例如 MENUS_HOME），使标签可被翻译。');
define('_AM_SYSTEM_MENUS_CATPREFIX', '前缀 (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', '显示在分类标题之前的可选标记，例如 Font Awesome 图标。');
define('_AM_SYSTEM_MENUS_CATSUFFIX', '后缀 (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', '显示在分类标题之后的可选标记。');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', '分类本身的链接，例如“index.php”或绝对 URL。');
define('_AM_SYSTEM_MENUS_CATTARGET', '链接打开方式');
define('_AM_SYSTEM_MENUS_CATPOSITION', '位置');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', '确定要删除分类“%s”及其所有菜单项吗？');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', '添加菜单项');
define('_AM_SYSTEM_MENUS_EDITITEM', '编辑菜单项');
define('_AM_SYSTEM_MENUS_DELITEM', '删除菜单项');
define('_AM_SYSTEM_MENUS_ITEMTITLE', '菜单项标题');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', '此处可使用语言常量名称，使标签可被翻译。');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', '前缀 (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', '显示在菜单项标题之前的可选标记，例如 Font Awesome 图标。');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', '后缀 (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', '显示在菜单项标题之后的可选标记。支持 <{xoInboxCount}> 占位符。');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', '链接打开方式');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', '位置');
define('_AM_SYSTEM_MENUS_ITEMPARENT', '父菜单项');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', '分类');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', '确定要删除菜单项“%s”及其子菜单项吗？');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', '当前窗口');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', '新窗口');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', '可查看此分类的用户组');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', '用户必须先拥有分类的访问权限，其下的菜单项才会显示。');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', '可查看此菜单项的用户组');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', '菜单项权限会在检查父分类权限之后再检查。');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', '菜单更改已保存，但无法保存用户组权限。请检查哪些用户组拥有访问权限。');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', '未找到分类');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', '无法删除受保护的分类');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', '无法启用：该分类未启用');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', '未找到菜单项');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', '无法删除受保护的菜单项');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', '选择了无效的父菜单项');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', '无法设置父级：这将造成循环引用');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', '超出最大嵌套深度（3 级）');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', '无法启用：父菜单项未启用');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', '此分类中没有子菜单项。');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', '请先启用此菜单项再进行编辑');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', '请先启用此菜单项再进行删除');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
