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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Menedżer menu');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Powrót do listy menu');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Widok kategorii');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Wskazówki:</strong><ul><li>Używaj stałych językowych (np. MENUS_HOME) jako tytułów, aby można je było tłumaczyć.</li><li>Utwórz własny plik menus.php w folderze swojego języka, aby zastąpić wartości stałych.</li><li>Przeciągaj pozycje, aby zmienić ich kolejność. Zagnieżdżanie jest obsługiwane do 3 poziomów w głąb.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Aktywne');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Włączone');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Wyłączone');
define('_AM_SYSTEM_MENUS_SAVED', 'Zapisano pomyślnie');
define('_AM_SYSTEM_MENUS_DELETED', 'Usunięto pomyślnie');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Kolejność zapisana');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Lista kategorii');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Lista pozycji');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Dodaj kategorię');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Edytuj kategorię');
define('_AM_SYSTEM_MENUS_DELCAT', 'Usuń kategorię');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Tytuł kategorii');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Można tu użyć nazwy stałej językowej (np. MENUS_HOME), aby etykieta była tłumaczalna.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Prefiks (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Opcjonalny kod wyświetlany przed tytułem kategorii, np. ikona Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Sufiks (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Opcjonalny kod wyświetlany po tytule kategorii.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Łącze samej kategorii, np. „index.php” lub bezwzględny adres URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Cel łącza');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Pozycja');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Czy na pewno usunąć kategorię „%s” wraz ze wszystkimi jej pozycjami?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Dodaj pozycję');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Edytuj pozycję');
define('_AM_SYSTEM_MENUS_DELITEM', 'Usuń pozycję');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Tytuł pozycji');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Można tu użyć nazwy stałej językowej, aby etykieta była tłumaczalna.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Prefiks (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Opcjonalny kod wyświetlany przed tytułem pozycji, np. ikona Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Sufiks (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Opcjonalny kod wyświetlany po tytule pozycji. Obsługuje symbol zastępczy <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Cel łącza');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Pozycja');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Pozycja nadrzędna');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Kategoria');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Czy na pewno usunąć pozycję „%s” wraz z jej podpozycjami?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'To samo okno');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Nowe okno');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Grupy, które widzą tę kategorię');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Użytkownicy muszą mieć dostęp do kategorii, aby którakolwiek z jej pozycji była widoczna.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Grupy, które widzą tę pozycję');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Uprawnienia pozycji są sprawdzane po uprawnieniach kategorii nadrzędnej.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Zmiany w menu zostały zapisane, ale nie udało się zapisać uprawnień grup. Sprawdź, które grupy mają dostęp.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Nie znaleziono kategorii');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Nie można usunąć chronionej kategorii');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Nie można aktywować: kategoria jest nieaktywna');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Nie znaleziono pozycji');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Nie można usunąć chronionej pozycji');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Wybrano nieprawidłową pozycję nadrzędną');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Nie można ustawić elementu nadrzędnego: powstałoby odwołanie cykliczne');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Przekroczono maksymalną głębokość zagnieżdżenia (3 poziomy)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Nie można aktywować: pozycja nadrzędna jest nieaktywna');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'W tej kategorii nie ma pozycji podmenu.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Włącz tę pozycję przed jej edycją');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Włącz tę pozycję przed jej usunięciem');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
