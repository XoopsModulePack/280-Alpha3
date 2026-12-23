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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Správce menu');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Zpět na seznam menu');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Zobrazení kategorie');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Tipy:</strong><ul><li>Jako názvy používejte jazykové konstanty (např. MENUS_HOME), aby bylo možné je přeložit.</li><li>Chcete-li přepsat hodnoty konstant, vytvořte ve složce svého jazyka vlastní soubor menus.php.</li><li>Položky přetažením změníte jejich pořadí. Zanořování je podporováno do hloubky 3 úrovní.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Aktivní');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Povoleno');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Zakázáno');
define('_AM_SYSTEM_MENUS_SAVED', 'Úspěšně uloženo');
define('_AM_SYSTEM_MENUS_DELETED', 'Úspěšně smazáno');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Pořadí uloženo');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Seznam kategorií');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Seznam položek');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Přidat kategorii');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Upravit kategorii');
define('_AM_SYSTEM_MENUS_DELCAT', 'Smazat kategorii');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Název kategorie');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Zde lze použít název jazykové konstanty (např. MENUS_HOME), aby byl popisek přeložitelný.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Předpona (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Volitelný kód zobrazený před názvem kategorie, například ikona Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Přípona (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Volitelný kód zobrazený za názvem kategorie.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Odkaz samotné kategorie, například „index.php“ nebo absolutní adresa URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Cíl odkazu');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Pozice');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Opravdu chcete smazat kategorii „%s“ a všechny její položky?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Přidat položku');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Upravit položku');
define('_AM_SYSTEM_MENUS_DELITEM', 'Smazat položku');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Název položky');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Zde lze použít název jazykové konstanty, aby byl popisek přeložitelný.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Předpona (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Volitelný kód zobrazený před názvem položky, například ikona Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Přípona (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Volitelný kód zobrazený za názvem položky. Podporuje zástupný symbol <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Cíl odkazu');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Pozice');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Nadřazená položka');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Kategorie');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Opravdu chcete smazat položku „%s“ a její podpoložky?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Stejné okno');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Nové okno');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Skupiny, které mohou vidět tuto kategorii');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Uživatelé musí mít přístup ke kategorii, aby se jim zobrazila kterákoli její položka.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Skupiny, které mohou vidět tuto položku');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Oprávnění položky se kontrolují po oprávnění nadřazené kategorie.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Změny menu byly uloženy, ale oprávnění skupin se nepodařilo uložit. Zkontrolujte, které skupiny mají přístup.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Kategorie nebyla nalezena');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Chráněnou kategorii nelze smazat');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Nelze aktivovat: kategorie je neaktivní');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Položka nebyla nalezena');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Chráněnou položku nelze smazat');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Byla vybrána neplatná nadřazená položka');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Nadřazenou položku nelze nastavit: vznikl by cyklický odkaz');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Byla překročena maximální hloubka zanoření (3 úrovně)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Nelze aktivovat: nadřazená položka je neaktivní');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'V této kategorii nejsou žádné položky podmenu.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Před úpravou tuto položku povolte');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Před smazáním tuto položku povolte');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
