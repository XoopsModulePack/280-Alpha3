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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Valikkojen hallinta');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Takaisin valikkoluetteloon');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Luokkanäkymä');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Vinkkejä:</strong><ul><li>Käytä otsikoina kielivakioita (esim. MENUS_HOME), jotta ne voidaan kääntää.</li><li>Luo oma menus.php kielikansioosi ohittaaksesi vakioiden arvot.</li><li>Järjestä kohteet vetämällä. Sisäkkäisyys tuetaan enintään 3 tasoon asti.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Aktiivinen');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Käytössä');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Pois käytöstä');
define('_AM_SYSTEM_MENUS_SAVED', 'Tallennettu');
define('_AM_SYSTEM_MENUS_DELETED', 'Poistettu');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Järjestys tallennettu');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Luettele luokat');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Luettele kohteet');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Lisää luokka');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Muokkaa luokkaa');
define('_AM_SYSTEM_MENUS_DELCAT', 'Poista luokka');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Luokan otsikko');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Tähän voi kirjoittaa kielivakion nimen (esim. MENUS_HOME), jolloin teksti on käännettävissä.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Etuliite (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Valinnainen merkintä, joka näytetään ennen luokan otsikkoa, esimerkiksi Font Awesome -kuvake.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Jälkiliite (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Valinnainen merkintä, joka näytetään luokan otsikon jälkeen.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Itse luokan linkki, esimerkiksi ”index.php” tai absoluuttinen URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Linkin kohde');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Sijainti');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Haluatko varmasti poistaa luokan ”%s” ja kaikki sen kohteet?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Lisää kohde');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Muokkaa kohdetta');
define('_AM_SYSTEM_MENUS_DELITEM', 'Poista kohde');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Kohteen otsikko');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Tähän voi kirjoittaa kielivakion nimen, jolloin teksti on käännettävissä.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Etuliite (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Valinnainen merkintä, joka näytetään ennen kohteen otsikkoa, esimerkiksi Font Awesome -kuvake.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Jälkiliite (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Valinnainen merkintä, joka näytetään kohteen otsikon jälkeen. Tukee paikkamerkkiä <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Linkin kohde');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Sijainti');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Ylätason kohde');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Luokka');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Haluatko varmasti poistaa kohteen ”%s” ja sen alikohteet?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Sama ikkuna');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Uusi ikkuna');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Ryhmät, jotka näkevät tämän luokan');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Käyttäjillä on oltava pääsy luokkaan, ennen kuin mikään sen kohteista tulee näkyviin.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Ryhmät, jotka näkevät tämän kohteen');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Kohteiden oikeudet tarkistetaan ylätason luokan oikeuksien jälkeen.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Valikkomuutokset tallennettiin, mutta ryhmäoikeuksia ei voitu tallentaa. Tarkista, millä ryhmillä on pääsy.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Luokkaa ei löytynyt');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Suojattua luokkaa ei voi poistaa');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Aktivointi ei onnistu: luokka ei ole aktiivinen');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Kohdetta ei löytynyt');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Suojattua kohdetta ei voi poistaa');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Virheellinen ylätason kohde valittu');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Ylätasoa ei voi asettaa: se aiheuttaisi kehäviittauksen');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Enimmäissisäkkäisyys (3 tasoa) ylittyi');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Aktivointi ei onnistu: ylätason kohde ei ole aktiivinen');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Tässä luokassa ei ole alavalikon kohteita.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Ota kohde käyttöön ennen sen muokkaamista');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Ota kohde käyttöön ennen sen poistamista');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
