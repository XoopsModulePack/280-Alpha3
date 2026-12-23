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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'મેનુ મેનેજર');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'મેનુ યાદી પર પાછા જાઓ');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'શ્રેણી દૃશ્ય');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>ટીપ્સ:</strong><ul><li>શીર્ષક તરીકે ભાષા કોન્સ્ટન્ટ્સ (દા.ત. MENUS_HOME) વાપરો, જેથી તેનો અનુવાદ થઈ શકે.</li><li>કોન્સ્ટન્ટ મૂલ્યો ઓવરરાઇડ કરવા માટે તમારા ભાષા ફોલ્ડરમાં કસ્ટમ menus.php બનાવો.</li><li>ક્રમ બદલવા માટે આઇટમ્સ ખેંચો. નેસ્ટિંગ 3 સ્તર સુધી સપોર્ટેડ છે.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'સક્રિય');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'સક્ષમ');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'અક્ષમ');
define('_AM_SYSTEM_MENUS_SAVED', 'સફળતાપૂર્વક સાચવ્યું');
define('_AM_SYSTEM_MENUS_DELETED', 'સફળતાપૂર્વક કાઢી નાખ્યું');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'ક્રમ સાચવ્યો');
define('_AM_SYSTEM_MENUS_LISTCAT', 'શ્રેણીઓની યાદી');
define('_AM_SYSTEM_MENUS_LISTITEM', 'આઇટમ્સની યાદી');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'શ્રેણી ઉમેરો');
define('_AM_SYSTEM_MENUS_EDITCAT', 'શ્રેણી સંપાદિત કરો');
define('_AM_SYSTEM_MENUS_DELCAT', 'શ્રેણી કાઢી નાખો');
define('_AM_SYSTEM_MENUS_CATTITLE', 'શ્રેણીનું શીર્ષક');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'લેબલ અનુવાદિત થઈ શકે તે માટે અહીં ભાષા કૉન્સ્ટન્ટનું નામ (દા.ત. MENUS_HOME) વાપરી શકાય છે.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'પ્રીફિક્સ (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'શ્રેણીના શીર્ષક પહેલાં બતાવાતું વૈકલ્પિક માર્કઅપ, જેમ કે Font Awesome આઇકન.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'સફિક્સ (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'શ્રેણીના શીર્ષક પછી બતાવાતું વૈકલ્પિક માર્કઅપ.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'શ્રેણી માટે જ લિંક, જેમ કે "index.php" અથવા સંપૂર્ણ URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'લિંક લક્ષ્ય');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'સ્થાન');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'શું તમે ખરેખર શ્રેણી "%s" અને તેની બધી આઇટમ્સ કાઢી નાખવા માંગો છો?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'આઇટમ ઉમેરો');
define('_AM_SYSTEM_MENUS_EDITITEM', 'આઇટમ સંપાદિત કરો');
define('_AM_SYSTEM_MENUS_DELITEM', 'આઇટમ કાઢી નાખો');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'આઇટમનું શીર્ષક');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'લેબલ અનુવાદિત થઈ શકે તે માટે અહીં ભાષા કૉન્સ્ટન્ટનું નામ વાપરી શકાય છે.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'પ્રીફિક્સ (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'આઇટમના શીર્ષક પહેલાં બતાવાતું વૈકલ્પિક માર્કઅપ, જેમ કે Font Awesome આઇકન.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'સફિક્સ (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'આઇટમના શીર્ષક પછી બતાવાતું વૈકલ્પિક માર્કઅપ. <{xoInboxCount}> પ્લેસહોલ્ડરને સપોર્ટ કરે છે.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'લિંક લક્ષ્ય');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'સ્થાન');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'મુખ્ય આઇટમ');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'શ્રેણી');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'શું તમે ખરેખર આઇટમ "%s" અને તેની પેટા-આઇટમ્સ કાઢી નાખવા માંગો છો?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'એ જ વિન્ડો');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'નવી વિન્ડો');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'આ શ્રેણી જોઈ શકે તેવા જૂથો');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'કોઈ પણ આઇટમ દેખાય તે પહેલાં વપરાશકર્તાઓ પાસે શ્રેણીની ઍક્સેસ હોવી જરૂરી છે.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'આ આઇટમ જોઈ શકે તેવા જૂથો');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'આઇટમની પરવાનગીઓ મુખ્ય શ્રેણીની પરવાનગી પછી તપાસવામાં આવે છે.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'મેનુ ફેરફારો સાચવ્યા, પરંતુ જૂથ પરવાનગીઓ સાચવી શકાઈ નથી. કયા જૂથો પાસે ઍક્સેસ છે તે તપાસો.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'શ્રેણી મળી નથી');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'સુરક્ષિત શ્રેણી કાઢી શકાતી નથી');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'સક્રિય કરી શકાતું નથી: શ્રેણી નિષ્ક્રિય છે');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'આઇટમ મળી નથી');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'સુરક્ષિત આઇટમ કાઢી શકાતી નથી');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'અમાન્ય મુખ્ય આઇટમ પસંદ કરી');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'મુખ્ય આઇટમ સેટ કરી શકાતી નથી: તેનાથી વર્તુળાકાર સંદર્ભ બનશે');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'મહત્તમ નેસ્ટિંગ ઊંડાઈ (3 સ્તર) ઓળંગાઈ ગઈ');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'સક્રિય કરી શકાતું નથી: મુખ્ય આઇટમ નિષ્ક્રિય છે');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'આ શ્રેણીમાં કોઈ સબમેનુ આઇટમ્સ નથી.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'સંપાદિત કરતા પહેલાં આ આઇટમ સક્ષમ કરો');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'કાઢી નાખતા પહેલાં આ આઇટમ સક્ષમ કરો');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
