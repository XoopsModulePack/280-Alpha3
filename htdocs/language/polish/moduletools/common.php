<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.
*/

/**
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    XOOPS Development Team
 */

$define = static function (string $name, mixed $value): void {
    if (!\defined($name)) {
        \define($name, $value);
    }
};

$define('_CO_MTOOLS_GDLIBSTATUS', 'Obsługa biblioteki GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Wersja biblioteki GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Wyłączona</span> (miniatury niedostępne)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Włączona</span> (miniatury dostępne)');
$define('_CO_MTOOLS_IMAGEINFO', 'Stan serwera');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Maksymalny dozwolony rozmiar danych POST (dyrektywa post_max_size w php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Maksymalny dozwolony rozmiar przesyłanego pliku (dyrektywa upload_max_filesize w php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Limit pamięci (dyrektywa memory_limit w php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Wersja meta modułu Downloads:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>WYŁ.</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>WŁ.</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Ścieżka na serwerze do katalogu głównego XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Stan przesyłania plików na serwer: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Informacje pobrane z pliku PHP ini:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Uwaga. Ścieżka przesyłania *MUSI* zawierać pełną ścieżkę serwera do folderu przesyłanych plików.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Drukuj</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Utwórz PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Aktualizacja nie powiodła się - nie można zmienić nazwy pola \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Aktualizacja nie powiodła się - nie można dodać nowych pól');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Aktualizacja nie powiodła się - nie można zmienić nazwy tabeli \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Nie można utworzyć kolumny w bazie danych : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Ten moduł wymaga XOOPS %s+ (zainstalowana wersja: %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Ten moduł wymaga PHP w wersji %s+ (zainstalowana wersja: %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Nie można usunąć tagów z modułu Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Foldery przesyłanych plików zostały usunięte');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Nie można usunąć katalogu %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Nie można usunąć %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Nie można załadować wtyczki');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Powrót do administracji modułu ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Przegląd');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Zastrzeżenia');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licencja');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Wsparcie');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Generowanie danych testowych');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Liczba rekordów');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Język');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Ziarno (opcjonalnie)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Dodaj');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Zastąp');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'brak generatora tekstu dla tego języka');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Nieprawidłowe opcje generowania.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Formularz jest nieprawidłowy lub wygasł. Otwórz formularz ponownie.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Opcja Zastąp usuwa wszystkie istniejące wiersze w tych tabelach.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Tych zapisów nie można cofnąć.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Potwierdź zastąpienie');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Wygenerowane wiersze: %d, ziarno: %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Nie zmieniono żadnych wierszy. Nie można skopiować przykładowych plików do %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Porównaj te zakończone zapisy plików z kopią zapasową sprzed importu i w razie potrzeby je przywróć: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Zestaw danych');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'wiersze');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Importuj przykładowe dane');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Eksportuj tabele do YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Eksporty są przechowywane w publicznym folderze modułu i powinny zawierać wyłącznie przykładowe dane.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Etykieta eksportu (opcjonalnie)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Usuń ten zestaw danych');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Formularz jest nieprawidłowy lub wygasł. Otwórz formularz ponownie.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Można usunąć tylko lokalny eksport.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Usunąć %s wraz z należącymi do niego plikami?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Importować %s? Spowoduje to usunięcie WSZYSTKICH bieżących danych modułu. Zmian w tabelach MyISAM nie można cofnąć.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Przykład używa modułu w wersji %s. Zainstalowana wersja to %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Ten zestaw nie zawiera przesłanych plików. Może brakować plików, do których się odwołuje.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Potwierdź');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Zestaw danych został usunięty.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Ponów usuwanie');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Importuj przykładowe dane (usunie WSZYSTKIE bieżące dane)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Czy na pewno chcesz zaimportować przykładowe dane? (Spowoduje to usunięcie WSZYSTKICH bieżących danych)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Przykładowe dane zostały zaimportowane');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Wiersze przykładowych danych zostały zaimportowane, ale nie można było skopiować tych folderów (kopiowanie plików wymaga webmastera): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Eksportuj tabele do YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tabele zostały wyeksportowane do YAML');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Wyczyść przykładowe dane');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Przykładowe dane zostały wyczyszczone');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Czy na pewno chcesz wyczyścić przykładowe dane? (Spowoduje to usunięcie WSZYSTKICH bieżących danych)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Eksportuj schemat bazy danych do YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Schemat bazy danych został wyeksportowany do YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'BŁĄD: Eksport schematu bazy danych do YAML nie powiódł się');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Pokazywać przycisk przykładowych danych?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Jeśli tak, przycisk „Dodaj przykładowe dane” będzie widoczny dla administratora. Przy pierwszej instalacji domyślnie ustawione jest Tak.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Ukryj przyciski importu');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Pokaż przyciski importu');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Import przykładowych danych nie powiódł się');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Potwierdź');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Przeglądaj elementy alfabetycznie</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Inne');
$define('_CO_MTOOLS_' . 'ALL', 'Wszystkie');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Prawa dostępu');
$define('_CO_MTOOLS_' . 'ACTION', 'Działanie');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Aktywne prawa');
$define('_CO_MTOOLS_' . 'BADMIN', 'Administracja blokami');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Opis');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Środek - centrum');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Środek - lewo');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Środek - prawo');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Lewo');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Prawo');
$define('_CO_MTOOLS_' . 'SIDE', 'Wyrównanie');
$define('_CO_MTOOLS_' . 'TITLE', 'Tytuł');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Widoczny');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Widoczny w');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Waga');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Uprawnienia');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Administracja blokami');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Administracja blokami i grupami');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Zarządzaj');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Dodaj nowy blok');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Edytuj blok');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Klonuj blok');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Grupy administratorów');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Czas pamięci podręcznej');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Administracja blokami');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Aktualizacja zakończona pomyślnie');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Zarządzanie szablonami');
$define('_CO_MTOOLS_' . 'GENERATE', 'Generuj');
$define('_CO_MTOOLS_' . 'FILENAME', 'Nazwa pliku');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migracja');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Folder „%s” istnieje');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Folder „%s” nie istnieje. Utwórz wskazany folder z uprawnieniami CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Pokazywać przycisk narzędzi deweloperskich?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Jeśli tak, karta „Migracja” i inne narzędzia deweloperskie będą widoczne dla administratora.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Opinie');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Baza danych została zmigrowana do bieżącego schematu.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Ostrzeżenie! Funkcja przeznaczona wyłącznie dla programistów. Potwierdź zapis pliku schematu na podstawie bieżącej bazy danych.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Zapisano bieżący plik schematu');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Nowa wersja: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Dostępne</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Niedostępne</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Wymagane uprawnienia ( %d ), a są ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Utwórz folder');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Ustaw uprawnienia');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Katalog został utworzony');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Nie można utworzyć katalogu');
$define('_CO_MTOOLS_' . 'PERMSET', 'Uprawnienia zostały ustawione');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Nie można ustawić uprawnień');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Plik został skopiowany');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Nie można skopiować pliku');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Konfiguracja obrazów ZEWNĘTRZNYCH');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Szerokość wyświetlania obrazu');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Szerokość, z jaką wyświetlany jest obraz');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Wysokość wyświetlania obrazu');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Wysokość, z jaką wyświetlany jest obraz');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Konfiguracja obrazów ZEWNĘTRZNYCH ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Ścieżka przesyłania obrazów');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Ścieżka, do której przesyłane są obrazy');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Rozmiar pliku obrazu (w bajtach)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Maksymalny rozmiar pliku obrazu (w bajtach)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Statystyki modułu');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Kategorie:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Elementy');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Nieopublikowane');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Opublikowane');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Odrzucone');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Nadesłane');

$define('_CO_MTOOLS_ERROR403', 'Nie masz uprawnień do wyświetlenia tej strony!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Liczba znaków, do której skracane jest długie pole tekstowe');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Ustaw maksymalną liczbę znaków, do której skracane są długie pola tekstowe');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Czy na pewno chcesz usunąć ten blok?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Klonuj');
$define('_CO_MTOOLS_CLONE_DSC', 'Klonowanie modułu nigdy nie było tak łatwe! Wystarczy wpisać wybraną nazwę i nacisnąć przycisk wysyłania!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Klonuj %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Wybierz nazwę nowego modułu');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Nie używaj znaków specjalnych! <br>Nie wybieraj istniejącej nazwy katalogu modułu ani nazwy tabeli w bazie danych!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'BŁĄD: Nieprawidłowa nazwa modułu, spróbuj innej!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'BŁĄD: Nazwa modułu jest już zajęta, spróbuj innej!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Gratulacje! Pomyślnie utworzono %s!<br>Możesz teraz wprowadzić zmiany w plikach językowych.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Uwaga: nie udało się utworzyć logo nowego modułu. Rozważ ręczną modyfikację pliku assets/images/logo_module.png!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Przepraszamy, nie udało się utworzyć nowego klonu. Być może trzeba tymczasowo nadać folderowi \'modules\' uprawnienia do zapisu (CHMOD 777) i spróbować ponownie.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Generuj znaczniki schematu w formacie JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Oznacz moduł danymi strukturalnymi, aby wyszukiwarki lepiej rozumiały treść Twojej strony internetowej');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Nie znaleziono repozytorium: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Nie znaleziono wydanej wersji: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Nie można zmienić nazwy folderu przesyłanych plików, zmień ją ręcznie');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS nie jest zainstalowany w /class/libraries/vendor/tecnickcom/tcpdf/ <br> Przeczytaj /docs/readme.txt lub kliknij kartę Pomoc, aby dowiedzieć się, jak go zdobyć!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Eksport nie powiódł się i nic nie zostało wyeksportowane: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Eksport schematu bazy danych jest niedostępny.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Nie można było zapisać uprawnień bloku ani przywrócić poprzednich uprawnień. Sprawdź uprawnienia bloku.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Nie można było zapisać uprawnień bloku; zachowano poprzednie uprawnienia.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Zatwierdzone tabele: %s. Zakończone zapisy plików: %s. Ponów kopiowanie folderów, które się nie powiodło, lub przywróć wymienione dane i pliki z kopii zapasowej sprzed importu. Usuń nowo utworzone pliki.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Moduł nie ma przykładowego pliku uprawnień; jego uprawnienia pozostały bez zmian.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Pominięte nieprawidłowe wiersze uprawnień: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Tabele zmieniono bez transakcji, ponieważ %s: w razie błędu nie można byłoby cofnąć zmian.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Przykładowy plik uprawnień zawiera uprawnienia więcej niż jednego modułu, więc został pominięty; uprawnienia modułu pozostały bez zmian.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Nie można było w pełni odczytać kluczy obcych odwołujących się do %s. Sprawdź, czy usunięcie wierszy wpłynęło na inne tabele.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Przykładowy plik uprawnień nie zawiera żadnego prawidłowego uprawnienia, więc został pominięty; uprawnienia modułu pozostały bez zmian.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Niektóre uprawnienia bloków zapisano, a innych nie udało się zapisać; te bloki zachowały poprzednie uprawnienia. Sprawdź uprawnienia bloków.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Blok usunięto, ale nie można było usunąć jego uprawnień. Sprawdź uprawnienia bloku.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Plik %s, do którego jest odwołanie, musi wyeksportować webmaster.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Nazwa lub rozszerzenie pliku w %s są niedozwolone. Popraw odwołanie przed eksportem.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Brak pliku w %s. Umieść tam plik lub usuń rekord, który się do niego odwołuje, a następnie ponów eksport.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Plik %s wskazuje miejsce poza folderem przesyłanych plików modułu. Umieść go w tym folderze.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Plik lub folder przesyłanych plików dla %s jest dowiązaniem. Użyj zwykłego pliku i folderu.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Miejsce docelowe eksportu dla %s nie jest bezpieczne. Sprawdź katalog przykładowych danych i jego dowiązania.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Nie można utworzyć folderu eksportu dla %s. Sprawdź uprawnienia katalogu i dostępne miejsce.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Nie można odczytać ani skopiować %s. Sprawdź uprawnienia pliku i dostępne miejsce.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Suma kontrolna %s zmieniła się podczas eksportu. Poczekaj na zakończenie aktualizacji plików i spróbuj ponownie.');
