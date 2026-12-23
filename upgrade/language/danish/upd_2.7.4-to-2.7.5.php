<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s er blevet opdateret, så Apache 2.4 nægter adgang til den, ligesom Apache 2.2 gør');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '%s kunne ikke skrives. Den bruger stadig Apache 2.2-syntaks, som Apache 2.4 svarer på med en serverfejl i stedet for at nægte adgang. Erstat den med xoops_data/.htaccess fra denne udgivelse.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Den forældede ressource %s kunne ikke fjernes. Fjern den manuelt eller ret mappens rettigheder, og prøv igen.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', '%s kunne ikke kontrolleres. Kontroller fil- og mappe-rettighederne, og prøv igen.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Arkiver ubrugte Bootstrap-filer i temaer');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Valgfri oprydning for xBootstrap5 og xSwatch5. Vælg kun dette, hvis dine skabeloner og egne sider ikke længere indlæser Bootstrap fra deres temamapper. Genkendte standardfiler flyttes til en gendannelsesmappe under xoops_data. Fortsæt for at lade dem blive liggende.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Gendannelsesmappe: %s. For at gendanne en arkiveret fil skal du kopiere den tilbage til den tilsvarende temasti.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '%s kunne ikke arkiveres sikkert. Kontroller, at xoops_data og temamappen er skrivbare og understøtter hårde links på samme filsystem.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Oprydningen af %s kunne ikke gennemføres. Gennemgå den bevarede post i %s, før du gendanner den manuelt.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Indeksene for %1$s kunne ikke læses fra information_schema, så indekset til fjernelse af udløbne login-tokens kunne ikke kontrolleres eller tilføjes. Kontroller databasens fejllog og at databasebrugeren har rettigheder til tabellen, og prøv igen; opgraderingen kan ikke gennemføres, før indeksene kan læses, selv hvis du selv tilføjer indekset (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Indekset til fjernelse af udløbne login-tokens kunne ikke tilføjes til %1$s. Tilføj det selv, og prøv igen: %2$s');
