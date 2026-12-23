<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'Datoteka %s je bila posodobljena, tako da Apache 2.4 zavrača dostop do nje enako kot Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Datoteke %s ni bilo mogoče zapisati. Še vedno uporablja sintakso Apache 2.2, na katero Apache 2.4 odgovori s strežniško napako namesto z zavrnitvijo dostopa. Zamenjajte jo z datoteko xoops_data/.htaccess iz te izdaje.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Zastarelega vira %s ni bilo mogoče odstraniti. Odstranite ga ročno ali popravite dovoljenja njegove mape in poskusite znova.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Datoteke %s ni bilo mogoče pregledati. Preverite dovoljenja datotek in map ter poskusite znova.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Arhiviraj neuporabljene datoteke Bootstrap tem');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Izbirno čiščenje za xBootstrap5 in xSwatch5. To izberite le, če vaše predloge in lastne strani ne nalagajo več Bootstrapa iz map tem. Prepoznane standardne datoteke bodo premaknjene v mapo za obnovitev v xoops_data. Z nadaljevanjem jih pustite na mestu.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Mapa za obnovitev: %s. Za obnovitev arhivirane datoteke jo skopirajte nazaj na ustrezno pot teme.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '%s ni bilo mogoče varno arhivirati. Preverite, ali sta xoops_data in mapa teme zapisljivi ter podpirata trde povezave na istem datotečnem sistemu.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Čiščenja %s ni bilo mogoče dokončati. Preden ga ročno obnovite, preglejte ohranjeni vnos na %s.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Indeksov tabele %1$s iz information_schema ni bilo mogoče prebrati, zato indeksa za odstranjevanje potečenih prijavnih žetonov ni bilo mogoče preveriti ali dodati. Preverite dnevnik napak zbirke podatkov in ali ima uporabnik zbirke podatkov pravice za to tabelo, nato poskusite znova; nadgradnja se ne more končati, dokler ne more prebrati indeksov, tudi če indeks dodate sami (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Indeksa za odstranjevanje potečenih prijavnih žetonov ni bilo mogoče dodati v %1$s. Dodajte ga sami in poskusite znova: %2$s');
