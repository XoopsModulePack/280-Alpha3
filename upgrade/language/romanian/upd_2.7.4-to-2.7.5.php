<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'Fișierul %s a fost actualizat astfel încât Apache 2.4 să refuze accesul la el, la fel ca Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Fișierul %s nu a putut fi scris. Folosește în continuare sintaxa Apache 2.2, la care Apache 2.4 răspunde cu o eroare de server în loc să refuze accesul. Înlocuiți-l cu xoops_data/.htaccess din această versiune.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Resursa învechită %s nu a putut fi eliminată. Eliminați-o manual sau corectați permisiunile directorului ei și încercați din nou.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Fișierul %s nu a putut fi inspectat. Verificați permisiunile fișierelor și directoarelor și încercați din nou.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Arhivează fișierele Bootstrap neutilizate ale temelor');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Curățare opțională pentru xBootstrap5 și xSwatch5. Alegeți această opțiune doar dacă șabloanele și paginile personalizate nu mai încarcă Bootstrap din dosarele temelor. Fișierele standard recunoscute vor fi mutate într-un dosar de recuperare din xoops_data. Continuați pentru a le păstra pe loc.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Dosar de recuperare: %s. Pentru a restaura un fișier arhivat, copiați-l înapoi în calea temei corespunzătoare.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '%s nu a putut fi arhivat în siguranță. Verificați că xoops_data și dosarul temei sunt inscriptibile și acceptă legături fizice pe același sistem de fișiere.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Curățarea %s nu a putut fi finalizată. Verificați intrarea păstrată la %s înainte de a o restaura manual.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Indexurile tabelului %1$s nu au putut fi citite din information_schema, deci indexul pentru eliminarea token-urilor de autentificare expirate nu a putut fi verificat sau adăugat. Verificați jurnalul de erori al bazei de date și că utilizatorul bazei de date are privilegii asupra acelui tabel, apoi încercați din nou; actualizarea nu poate fi finalizată până nu poate citi indexurile, chiar dacă adăugați indexul singur (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Indexul pentru eliminarea token-urilor de autentificare expirate nu a putut fi adăugat la %1$s. Adăugați-l singur și încercați din nou: %2$s');
