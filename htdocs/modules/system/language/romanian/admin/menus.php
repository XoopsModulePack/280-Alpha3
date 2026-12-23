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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Manager de meniuri');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Înapoi la lista de meniuri');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Vizualizare categorie');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Sfaturi:</strong><ul><li>Folosiți constante de limbă (de ex. MENUS_HOME) ca titluri, pentru ca acestea să poată fi traduse.</li><li>Creați un fișier menus.php propriu în dosarul limbii dumneavoastră pentru a suprascrie valorile constantelor.</li><li>Trageți elementele pentru a le reordona. Imbricarea este acceptată până la 3 niveluri de adâncime.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Activ');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Activat');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Dezactivat');
define('_AM_SYSTEM_MENUS_SAVED', 'Salvat cu succes');
define('_AM_SYSTEM_MENUS_DELETED', 'Șters cu succes');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Ordinea a fost salvată');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Listează categoriile');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Listează elementele');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Adaugă categorie');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Editează categoria');
define('_AM_SYSTEM_MENUS_DELCAT', 'Șterge categoria');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Titlul categoriei');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Aici se poate folosi numele unei constante de limbă (de ex. MENUS_HOME), astfel încât eticheta să fie traductibilă.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Prefix (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Cod opțional afișat înaintea titlului categoriei, de exemplu o pictogramă Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Sufix (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Cod opțional afișat după titlul categoriei.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Legătura categoriei înseși, de exemplu „index.php” sau un URL absolut.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Țintă legătură');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Poziție');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Sigur doriți să ștergeți categoria „%s” și toate elementele ei?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Adaugă element');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Editează elementul');
define('_AM_SYSTEM_MENUS_DELITEM', 'Șterge elementul');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Titlul elementului');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Aici se poate folosi numele unei constante de limbă, astfel încât eticheta să fie traductibilă.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Prefix (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Cod opțional afișat înaintea titlului elementului, de exemplu o pictogramă Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Sufix (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Cod opțional afișat după titlul elementului. Acceptă substituentul <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Țintă legătură');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Poziție');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Element părinte');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Categorie');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Sigur doriți să ștergeți elementul „%s” și subelementele sale?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Aceeași fereastră');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Fereastră nouă');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Grupuri care pot vedea această categorie');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Utilizatorii trebuie să aibă acces la categorie înainte ca vreunul dintre elementele ei să devină vizibil.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Grupuri care pot vedea acest element');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Permisiunile elementelor se verifică după permisiunea categoriei părinte.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Modificările meniului au fost salvate, dar permisiunile grupurilor nu au putut fi salvate. Verificați ce grupuri au acces.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Categoria nu a fost găsită');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'O categorie protejată nu poate fi ștearsă');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Activarea nu este posibilă: categoria este inactivă');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Elementul nu a fost găsit');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Un element protejat nu poate fi șters');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'A fost selectat un element părinte nevalid');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Elementul părinte nu poate fi setat: ar rezulta o referință circulară');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Adâncimea maximă de imbricare (3 niveluri) a fost depășită');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Activarea nu este posibilă: elementul părinte este inactiv');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Nu există elemente de submeniu în această categorie.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Activați acest element înainte de a-l edita');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Activați acest element înainte de a-l șterge');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
