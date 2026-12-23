<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'Soubor %s byl aktualizován, aby Apache 2.4 odepíral přístup stejně jako Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Soubor %s se nepodařilo zapsat. Stále používá syntaxi Apache 2.2, na kterou Apache 2.4 odpovídá chybou serveru místo odepření přístupu. Nahraďte jej souborem xoops_data/.htaccess z tohoto vydání.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Zastaralý soubor %s se nepodařilo odstranit. Odstraňte jej ručně nebo opravte oprávnění jeho adresáře a zkuste to znovu.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Soubor %s se nepodařilo zkontrolovat. Zkontrolujte oprávnění k souborům a adresářům a zkuste to znovu.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Archivovat nepoužívané soubory Bootstrap motivů');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Volitelný úklid pro xBootstrap5 a xSwatch5. Zvolte jej, jen pokud vaše šablony a vlastní stránky již nenačítají Bootstrap ze složek motivů. Rozpoznané standardní soubory budou přesunuty do složky pro obnovu v xoops_data. Pokračováním je ponecháte na místě.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Složka pro obnovu: %s. Archivovaný soubor obnovíte zkopírováním zpět do odpovídající cesty motivu.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Soubor %s se nepodařilo bezpečně archivovat. Zkontrolujte, že xoops_data a složka motivu jsou zapisovatelné a na stejném souborovém systému podporují pevné odkazy.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Úklid %s se nepodařilo dokončit. Před ruční obnovou zkontrolujte zachovanou položku v %s.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Z information_schema se nepodařilo přečíst indexy tabulky %1$s, takže index pro odstraňování vypršených přihlašovacích tokenů nebylo možné zkontrolovat ani přidat. Zkontrolujte protokol chyb databáze a že uživatel databáze má k této tabulce oprávnění, a zkuste to znovu; aktualizace nemůže skončit, dokud nepřečte indexy, ani když index přidáte sami (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Do tabulky %1$s se nepodařilo přidat index pro odstraňování vypršených přihlašovacích tokenů. Přidejte jej sami a zkuste to znovu: %2$s');
