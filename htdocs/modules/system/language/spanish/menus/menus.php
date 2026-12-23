<?php
/*
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

/**
 * Front-end labels for the default system menu.
 *
 * These constants are never referenced by name in PHP, so a grep will not
 * find their uses. include/menu_seed.php stores the constant NAME as the
 * item or category title, and XoopsMenusItems::getResolvedTitle() /
 * XoopsMenusCategory::getResolvedTitle() turn it back into text at render
 * time (see class/theme.php). Any title that starts with MENUS_ and matches
 * a defined constant is resolved the same way, so a site can add its own.
 *
 * To translate, create language/<lang>/menus/menus.php with the same
 * defines (menus.dist.php is a template for that).
 *
 * @copyright    2000-2026 XOOPS Project https://xoops.org/
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       XOOPS Development Team
 * _LANGCODE    es
 * _CHARSET     UTF-8
 */
defined('XOOPS_ROOT_PATH') || exit('Restricted access');

define('MENUS_HOME', 'Inicio');
define('MENUS_ADMIN', 'Administración');
define('MENUS_ACCOUNT', 'Cuenta');
define('MENUS_ACCOUNT_EDIT', 'Editar cuenta');
define('MENUS_ACCOUNT_LOGIN', 'Iniciar sesión');
define('MENUS_ACCOUNT_LOGOUT', 'Cerrar sesión');
define('MENUS_ACCOUNT_REGISTER', 'Registrarse');
define('MENUS_ACCOUNT_MESSAGES', 'Mensajes');
define('MENUS_ACCOUNT_NOTIFICATIONS', 'Notificaciones');
define('MENUS_ACCOUNT_TOOLBAR', 'Barra de herramientas');
