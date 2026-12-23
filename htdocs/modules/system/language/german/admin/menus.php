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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Menü-Manager');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Zurück zur Menüliste');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Kategorieansicht');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Tipps:</strong><ul><li>Verwenden Sie Sprachkonstanten (z. B. MENUS_HOME) als Titel, damit sie übersetzt werden können.</li><li>Legen Sie in Ihrem Sprachordner eine eigene menus.php an, um Konstantenwerte zu überschreiben.</li><li>Ziehen Sie Einträge, um sie neu zu ordnen. Die Verschachtelung wird bis zu 3 Ebenen tief unterstützt.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Aktiv');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Aktiviert');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Deaktiviert');
define('_AM_SYSTEM_MENUS_SAVED', 'Erfolgreich gespeichert');
define('_AM_SYSTEM_MENUS_DELETED', 'Erfolgreich gelöscht');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Reihenfolge gespeichert');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Kategorien auflisten');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Einträge auflisten');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Kategorie hinzufügen');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Kategorie bearbeiten');
define('_AM_SYSTEM_MENUS_DELCAT', 'Kategorie löschen');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Kategorietitel');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Hier kann der Name einer Sprachkonstante (z. B. MENUS_HOME) verwendet werden, damit die Bezeichnung übersetzbar ist.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Präfix (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Optionales Markup, das vor dem Kategorietitel angezeigt wird, z. B. ein Font-Awesome-Symbol.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Suffix (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Optionales Markup, das nach dem Kategorietitel angezeigt wird.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Link der Kategorie selbst, z. B. „index.php“ oder eine absolute URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Link-Ziel');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Position');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Möchten Sie die Kategorie „%s“ und alle ihre Einträge wirklich löschen?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Eintrag hinzufügen');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Eintrag bearbeiten');
define('_AM_SYSTEM_MENUS_DELITEM', 'Eintrag löschen');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Eintragstitel');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Hier kann der Name einer Sprachkonstante verwendet werden, damit die Bezeichnung übersetzbar ist.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Präfix (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Optionales Markup, das vor dem Eintragstitel angezeigt wird, z. B. ein Font-Awesome-Symbol.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Suffix (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Optionales Markup, das nach dem Eintragstitel angezeigt wird. Unterstützt den Platzhalter <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Link-Ziel');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Position');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Übergeordneter Eintrag');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Kategorie');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Möchten Sie den Eintrag „%s“ und seine Untereinträge wirklich löschen?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Gleiches Fenster');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Neues Fenster');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Gruppen, die diese Kategorie sehen können');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Benutzer benötigen Zugriff auf die Kategorie, bevor einer ihrer Einträge sichtbar wird.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Gruppen, die diesen Eintrag sehen können');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Die Eintragsberechtigungen werden nach der Berechtigung der übergeordneten Kategorie geprüft.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Die Menüänderungen wurden gespeichert, die Gruppenberechtigungen konnten jedoch nicht gespeichert werden. Prüfen Sie, welche Gruppen Zugriff haben.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Kategorie nicht gefunden');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Eine geschützte Kategorie kann nicht gelöscht werden');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Aktivieren nicht möglich: Die Kategorie ist inaktiv');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Eintrag nicht gefunden');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Ein geschützter Eintrag kann nicht gelöscht werden');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Ungültigen übergeordneten Eintrag ausgewählt');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Der übergeordnete Eintrag kann nicht festgelegt werden: Es entstünde ein Zirkelbezug');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Maximale Verschachtelungstiefe (3 Ebenen) überschritten');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Aktivieren nicht möglich: Der übergeordnete Eintrag ist inaktiv');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'In dieser Kategorie gibt es keine Untermenü-Einträge.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Aktivieren Sie diesen Eintrag, bevor Sie ihn bearbeiten');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Aktivieren Sie diesen Eintrag, bevor Sie ihn löschen');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
