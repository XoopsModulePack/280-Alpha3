<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'Plik %s został zaktualizowany, aby Apache 2.4 odmawiał do niego dostępu tak samo jak Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Nie udało się zapisać pliku %s. Nadal używa on składni Apache 2.2, na którą Apache 2.4 odpowiada błędem serwera zamiast odmową dostępu. Zastąp go plikiem xoops_data/.htaccess z tego wydania.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Nie udało się usunąć przestarzałego zasobu %s. Usuń go ręcznie lub popraw uprawnienia jego katalogu i spróbuj ponownie.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Nie udało się sprawdzić %s. Sprawdź uprawnienia pliku i katalogu, a następnie spróbuj ponownie.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Archiwizuj nieużywane pliki Bootstrap motywów');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Opcjonalne porządki dla xBootstrap5 i xSwatch5. Wybierz tę opcję tylko wtedy, gdy Twoje szablony i niestandardowe strony nie wczytują już Bootstrap z folderów motywów. Rozpoznane standardowe pliki zostaną przeniesione do folderu odzyskiwania w xoops_data. Kontynuuj, aby pozostawić je na miejscu.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Folder odzyskiwania: %s. Aby przywrócić zarchiwizowany plik, skopiuj go z powrotem do odpowiedniej ścieżki motywu.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Nie udało się bezpiecznie zarchiwizować %s. Sprawdź, czy xoops_data i katalog motywu są zapisywalne oraz obsługują twarde dowiązania w tym samym systemie plików.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Nie udało się dokończyć czyszczenia %s. Przejrzyj zachowany wpis w %s, zanim przywrócisz go ręcznie.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Nie udało się odczytać indeksów tabeli %1$s z information_schema, więc nie można było sprawdzić ani dodać indeksu do usuwania wygasłych tokenów logowania. Sprawdź dziennik błędów bazy danych oraz to, czy użytkownik bazy danych ma uprawnienia do tej tabeli, a następnie spróbuj ponownie; aktualizacja nie może zostać ukończona, dopóki nie odczyta indeksów, nawet jeśli sam dodasz indeks (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Nie udało się dodać do %1$s indeksu do usuwania wygasłych tokenów logowania. Dodaj go samodzielnie i spróbuj ponownie: %2$s');
