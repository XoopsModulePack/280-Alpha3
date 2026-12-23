<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'Datoteka %s ažurirana je tako da Apache 2.4 uskraćuje pristup njoj kao i Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Datoteku %s nije bilo moguće zapisati. I dalje koristi sintaksu Apache 2.2, na koju Apache 2.4 odgovara pogreškom poslužitelja umjesto uskraćivanjem pristupa. Zamijenite je datotekom xoops_data/.htaccess iz ovog izdanja.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Zastarjeli resurs %s nije bilo moguće ukloniti. Uklonite ga ručno ili ispravite dozvole njegova direktorija i pokušajte ponovno.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Nije bilo moguće pregledati %s. Provjerite dozvole datoteka i direktorija pa pokušajte ponovno.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Arhiviraj nekorištene Bootstrap datoteke tema');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Neobavezno čišćenje za xBootstrap5 i xSwatch5. Odaberite ovo samo ako vaši predlošci i prilagođene stranice više ne učitavaju Bootstrap iz mapa tema. Prepoznate standardne datoteke premjestit će se u mapu za oporavak unutar xoops_data. Nastavite ako ih želite zadržati na mjestu.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Mapa za oporavak: %s. Za vraćanje arhivirane datoteke kopirajte je natrag na odgovarajuću putanju teme.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Nije bilo moguće sigurno arhivirati %s. Provjerite jesu li xoops_data i mapa teme zapisivi te podržavaju li čvrste veze na istom datotečnom sustavu.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Čišćenje %s nije bilo moguće dovršiti. Pregledajte sačuvani zapis na %s prije nego ga ručno vratite.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Nije bilo moguće pročitati indekse tablice %1$s iz information_schema pa indeks za uklanjanje isteklih tokena za prijavu nije bilo moguće provjeriti ni dodati. Provjerite zapisnik pogrešaka baze podataka i ima li korisnik baze podataka ovlasti na toj tablici, zatim pokušajte ponovno; nadogradnja se ne može dovršiti dok ne pročita indekse, čak i ako sami dodate indeks (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Nije bilo moguće dodati indeks za uklanjanje isteklih tokena za prijavu u %1$s. Dodajte ga sami i pokušajte ponovno: %2$s');
