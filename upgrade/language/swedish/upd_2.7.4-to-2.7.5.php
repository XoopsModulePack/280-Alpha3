<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s har uppdaterats så att Apache 2.4 nekar åtkomst till filen, precis som Apache 2.2 gör');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '%s kunde inte skrivas. Filen använder fortfarande Apache 2.2-syntax, som Apache 2.4 besvarar med ett serverfel i stället för att neka åtkomst. Ersätt den med xoops_data/.htaccess från den här utgåvan.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Det föråldrade tillgångsobjektet %s kunde inte tas bort. Ta bort det manuellt eller rätta katalogbehörigheterna och försök igen.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', '%s kunde inte kontrolleras. Kontrollera fil- och katalogbehörigheterna och försök igen.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Arkivera oanvända Bootstrap-filer i teman');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Valfri städning för xBootstrap5 och xSwatch5. Välj detta endast om dina mallar och egna sidor inte längre läser in Bootstrap från sina temamappar. Kända standardfiler flyttas till en återställningsmapp under xoops_data. Fortsätt för att låta dem ligga kvar.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Återställningsmapp: %s. Om du vill återställa en arkiverad fil kopierar du tillbaka den till motsvarande temasökväg.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '%s kunde inte arkiveras på ett säkert sätt. Kontrollera att xoops_data och temakatalogen är skrivbara och stöder hårda länkar i samma filsystem.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Städningen av %s kunde inte slutföras. Granska den bevarade posten på %s innan du återställer den manuellt.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Indexen för %1$s kunde inte läsas från information_schema, så indexet för borttagning av utgångna inloggningstoken kunde inte kontrolleras eller läggas till. Kontrollera databasens felloggen och att databasanvändaren har behörighet till tabellen och försök igen; uppgraderingen kan inte slutföras förrän indexen kan läsas, även om du lägger till indexet själv (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Indexet för borttagning av utgångna inloggningstoken kunde inte läggas till i %1$s. Lägg till det själv och försök igen: %2$s');
