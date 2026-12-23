<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'Datoteka %s je ažurirana tako da Apache 2.4 uskraćuje pristup njoj kao i Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Datoteku %s nije bilo moguće upisati. I dalje koristi sintaksu Apache 2.2, na koju Apache 2.4 odgovara greškom servera umjesto uskraćivanjem pristupa. Zamijenite je datotekom xoops_data/.htaccess iz ovog izdanja.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Zastarjeli resurs %s nije bilo moguće ukloniti. Uklonite ga ručno ili ispravite dozvole njegovog direktorija i pokušajte ponovo.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Nije bilo moguće pregledati %s. Provjerite dozvole datoteka i direktorija pa pokušajte ponovo.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Arhiviraj nekorištene Bootstrap datoteke tema');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Opcionalno čišćenje za xBootstrap5 i xSwatch5. Odaberite ovo samo ako vaši šabloni i prilagođene stranice više ne učitavaju Bootstrap iz direktorija tema. Prepoznate standardne datoteke bit će premještene u direktorij za oporavak unutar xoops_data. Nastavite da ih zadržite na mjestu.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Direktorij za oporavak: %s. Da biste vratili arhiviranu datoteku, kopirajte je nazad na odgovarajuću putanju teme.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Nije bilo moguće sigurno arhivirati %s. Provjerite jesu li xoops_data i direktorij teme upisivi te podržavaju li čvrste veze na istom sistemu datoteka.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Čišćenje %s nije bilo moguće dovršiti. Pregledajte sačuvani unos na %s prije nego ga ručno vratite.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Nije bilo moguće pročitati indekse tabele %1$s iz information_schema pa indeks za uklanjanje isteklih tokena za prijavu nije bilo moguće provjeriti niti dodati. Provjerite zapisnik grešaka baze podataka i ima li korisnik baze podataka ovlaštenja nad tom tabelom, zatim pokušajte ponovo; nadogradnja se ne može dovršiti dok ne pročita indekse, čak i ako sami dodate indeks (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Nije bilo moguće dodati indeks za uklanjanje isteklih tokena za prijavu u %1$s. Dodajte ga sami i pokušajte ponovo: %2$s');
