<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s is bijgewerkt zodat Apache 2.4 de toegang ertoe weigert, net zoals Apache 2.2 dat doet');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '%s kon niet worden geschreven. Het gebruikt nog steeds de syntaxis van Apache 2.2, waarop Apache 2.4 met een serverfout antwoordt in plaats van de toegang te weigeren. Vervang het door xoops_data/.htaccess uit deze release.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Het verouderde bestand %s kon niet worden verwijderd. Verwijder het handmatig of corrigeer de maprechten en probeer het opnieuw.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', '%s kon niet worden gecontroleerd. Controleer de bestands- en maprechten en probeer het opnieuw.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Ongebruikte Bootstrap-bestanden van thema\'s archiveren');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Optionele opschoning voor xBootstrap5 en xSwatch5. Kies dit alleen als uw sjablonen en aangepaste pagina\'s Bootstrap niet meer uit hun themamappen laden. Herkende standaardbestanden worden verplaatst naar een herstelmap in xoops_data. Ga door om ze op hun plaats te laten.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Herstelmap: %s. Om een gearchiveerd bestand te herstellen, kopieert u het terug naar het bijbehorende themapad.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '%s kon niet veilig worden gearchiveerd. Controleer of xoops_data en de themamap beschrijfbaar zijn en hardlinks op hetzelfde bestandssysteem ondersteunen.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'De opschoning van %s kon niet worden voltooid. Controleer het bewaarde item op %s voordat u het handmatig herstelt.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'De indexen van %1$s konden niet uit information_schema worden gelezen, dus de index voor het verwijderen van verlopen aanmeldtokens kon niet worden gecontroleerd of toegevoegd. Controleer het foutenlogboek van de database en of de databasegebruiker rechten heeft op die tabel en probeer het opnieuw; de upgrade kan pas worden voltooid als de indexen gelezen kunnen worden, ook als u de index zelf toevoegt (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'De index voor het verwijderen van verlopen aanmeldtokens kon niet aan %1$s worden toegevoegd. Voeg hem zelf toe en probeer het opnieuw: %2$s');
