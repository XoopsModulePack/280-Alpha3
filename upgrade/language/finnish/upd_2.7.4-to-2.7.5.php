<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'Tiedosto %s päivitettiin niin, että Apache 2.4 estää pääsyn siihen samoin kuin Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Tiedostoa %s ei voitu kirjoittaa. Se käyttää edelleen Apache 2.2 -syntaksia, johon Apache 2.4 vastaa palvelinvirheellä pääsyn estämisen sijaan. Korvaa se tämän julkaisun tiedostolla xoops_data/.htaccess.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Vanhentunutta resurssia %s ei voitu poistaa. Poista se käsin tai korjaa hakemiston käyttöoikeudet ja yritä uudelleen.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Kohdetta %s ei voitu tarkistaa. Tarkista tiedosto- ja hakemisto-oikeudet ja yritä uudelleen.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Arkistoi teemojen käyttämättömät Bootstrap-tiedostot');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Valinnainen siivous xBootstrap5- ja xSwatch5-teemoille. Valitse tämä vain, jos mallipohjasi ja omat sivusi eivät enää lataa Bootstrapia teemakansioistaan. Tunnistetut vakiotiedostot siirretään palautuskansioon xoops_data-hakemiston alle. Jatka pitääksesi ne paikoillaan.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Palautuskansio: %s. Palauta arkistoitu tiedosto kopioimalla se takaisin vastaavaan teemapolkuun.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Kohdetta %s ei voitu arkistoida turvallisesti. Tarkista, että xoops_data ja teemahakemisto ovat kirjoitettavissa ja tukevat kovia linkkejä samassa tiedostojärjestelmässä.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Kohteen %s siivousta ei voitu viimeistellä. Tarkista säilytetty merkintä polussa %s ennen kuin palautat sen käsin.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Taulun %1$s indeksejä ei voitu lukea information_schemasta, joten vanhentuneiden kirjautumistunnusten poistoon tarkoitettua indeksiä ei voitu tarkistaa eikä lisätä. Tarkista tietokannan virheloki ja että tietokantakäyttäjällä on oikeudet tauluun, ja yritä uudelleen; päivitystä ei voi viimeistellä ennen kuin indeksit voidaan lukea, vaikka lisäisit indeksin itse (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Vanhentuneiden kirjautumistunnusten poistoon tarkoitettua indeksiä ei voitu lisätä tauluun %1$s. Lisää se itse ja yritä uudelleen: %2$s');
