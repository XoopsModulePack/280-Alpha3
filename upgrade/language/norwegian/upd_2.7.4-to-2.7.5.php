<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s ble oppdatert slik at Apache 2.4 nekter tilgang til den, på samme måte som Apache 2.2 gjør');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '%s kunne ikke skrives. Den bruker fortsatt Apache 2.2-syntaks, som Apache 2.4 svarer på med en serverfeil i stedet for å nekte tilgang. Erstatt den med xoops_data/.htaccess fra denne utgivelsen.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Den utdaterte ressursen %s kunne ikke fjernes. Fjern den manuelt eller rett opp mappetillatelsene, og prøv igjen.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', '%s kunne ikke kontrolleres. Kontroller fil- og mappetillatelsene, og prøv igjen.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Arkiver ubrukte Bootstrap-filer i temaer');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Valgfri opprydding for xBootstrap5 og xSwatch5. Velg dette bare hvis malene og egendefinerte sider ikke lenger laster Bootstrap fra temamappene sine. Gjenkjente standardfiler flyttes til en gjenopprettingsmappe under xoops_data. Fortsett for å la dem bli liggende.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Gjenopprettingsmappe: %s. For å gjenopprette en arkivert fil kopierer du den tilbake til den tilsvarende temastien.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '%s kunne ikke arkiveres på en trygg måte. Kontroller at xoops_data og temamappen er skrivbare og støtter harde lenker på samme filsystem.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Oppryddingen av %s kunne ikke fullføres. Se gjennom den bevarte oppføringen i %s før du gjenoppretter den manuelt.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Indeksene til %1$s kunne ikke leses fra information_schema, så indeksen for fjerning av utløpte innloggingstokener kunne ikke kontrolleres eller legges til. Kontroller databasens feillogg og at databasebrukeren har rettigheter til tabellen, og prøv igjen; oppgraderingen kan ikke fullføres før indeksene kan leses, selv om du legger til indeksen selv (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Indeksen for fjerning av utløpte innloggingstokener kunne ikke legges til i %1$s. Legg den til selv og prøv igjen: %2$s');
