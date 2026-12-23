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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Suport pentru biblioteca GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Versiunea bibliotecii GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Dezactivată</span> (Miniaturile nu sunt disponibile)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Activată</span> (Miniaturile sunt disponibile)');
$define('_CO_MTOOLS_IMAGEINFO', 'Starea serverului');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Dimensiunea maximă permisă pentru POST (directiva post_max_size din php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Dimensiunea maximă permisă la încărcare (directiva upload_max_filesize din php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Limita de memorie (directiva memory_limit din php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Versiunea meta Downloads:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>OPRIT</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>PORNIT</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Calea pe server către rădăcina XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Starea încărcărilor pe server: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Informații preluate din fișierul ini al PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Notă. Calea de încărcare *TREBUIE* să conțină calea completă de pe server a folderului de încărcare.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Tipărește</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Creează PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Actualizare eșuată - câmpul \'%s\' nu a putut fi redenumit');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Actualizare eșuată - nu s-au putut adăuga câmpuri noi');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Actualizare eșuată - tabelul \'%s\' nu a putut fi redenumit');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Nu s-a putut crea coloana în baza de date : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Acest modul necesită XOOPS %s+ (instalat: %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Acest modul necesită PHP versiunea %s+ (instalată: %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Nu s-au putut elimina etichetele din modulul Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Folderele de încărcare au fost șterse');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Nu s-a putut șterge directorul %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Nu s-a putut șterge %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Nu s-a putut încărca pluginul');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Înapoi la administrarea modulului ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Prezentare generală');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Declinare a responsabilității');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licență');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Asistență');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Generează date de test');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Număr de înregistrări');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Limbă');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Seed (opțional)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Adaugă');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Înlocuiește');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'nu există generator de text pentru această limbă');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Opțiuni de generare nevalide.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Formular nevalid sau expirat. Deschideți formularul din nou.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Înlocuirea șterge toate rândurile existente din aceste tabele.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Aceste scrieri nu pot fi anulate.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Confirmă înlocuirea');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'S-au generat %d rânduri cu seed-ul %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Nu s-a modificat niciun rând. Fișierele de exemplu nu au putut fi copiate în %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Comparați aceste scrieri de fișiere finalizate cu copia de rezervă făcută înainte de import și restaurați-le dacă este necesar: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Set de date');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'rânduri');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Importă date de exemplu');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Exportă tabelele în YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Exporturile sunt stocate într-un folder public al modulului și trebuie să conțină numai date de exemplu.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Etichetă de export (opțional)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Șterge acest set de date');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Formular nevalid sau expirat. Deschideți formularul din nou.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Se poate șterge numai un export local.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Ștergeți %s și fișierele sale încărcate?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Importați %s? Această operațiune șterge TOATE datele actuale ale modulului. Modificările MyISAM nu pot fi anulate.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Exemplul folosește versiunea %s a modulului. Versiunea instalată este %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Acest set nu are fișiere încărcate. Fișierele la care se face referire pot lipsi.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Confirmă');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Setul de date a fost eliminat.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Reîncearcă ștergerea pentru');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Importă date de exemplu (va șterge TOATE datele actuale)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Sigur importați datele de exemplu? (Se vor șterge TOATE datele actuale)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Datele de exemplu au fost importate cu succes');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Rândurile cu date de exemplu au fost importate, dar aceste foldere nu au putut fi copiate (copierea fișierelor necesită un webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Exportă tabelele în YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tabelele au fost exportate în YAML cu succes');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Golește datele de exemplu');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Datele de exemplu au fost golite');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Sigur goliți datele de exemplu? (Se vor șterge TOATE datele actuale)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Exportă schema bazei de date în YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Schema bazei de date a fost exportată în YAML cu succes');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'EROARE: Exportul schemei bazei de date în YAML a eșuat');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Afișați butonul pentru date de exemplu?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Dacă alegeți Da, butonul „Adaugă date de exemplu” va fi vizibil pentru administrator. La prima instalare, valoarea implicită este Da.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Ascunde butoanele de import');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Afișează butoanele de import');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Importul datelor de exemplu a eșuat');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Confirmă');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Răsfoiește elementele în ordine alfabetică</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Altele');
$define('_CO_MTOOLS_' . 'ALL', 'Toate');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Drepturi de acces');
$define('_CO_MTOOLS_' . 'ACTION', 'Acțiune');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Drepturi active');
$define('_CO_MTOOLS_' . 'BADMIN', 'Administrarea blocurilor');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Descriere');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Centru - mijloc');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Centru - stânga');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Centru - dreapta');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Stânga');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Dreapta');
$define('_CO_MTOOLS_' . 'SIDE', 'Aliniere');
$define('_CO_MTOOLS_' . 'TITLE', 'Titlu');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Vizibil');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Vizibil în');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Greutate');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Permisiuni');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Administrare blocuri');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Administrare blocuri/grupuri');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Gestionează');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Adaugă un bloc nou');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Editează un bloc');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Clonează un bloc');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Grupuri de administratori');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Durata cache-ului');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Administrare blocuri');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Actualizare reușită');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Gestionarea șabloanelor');
$define('_CO_MTOOLS_' . 'GENERATE', 'Generează');
$define('_CO_MTOOLS_' . 'FILENAME', 'Numele fișierului');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrare');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Folderul "%s" există');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Folderul "%s" nu există. Creați folderul specificat cu CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Afișați butonul pentru instrumentele de dezvoltare?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Dacă alegeți Da, fila „Migrare” și alte instrumente de dezvoltare vor fi vizibile pentru administrator.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Feedback');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Baza de date a fost migrată la schema curentă.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Atenție! Această funcție este destinată numai dezvoltatorilor. Confirmați scrierea fișierului de schemă din baza de date curentă.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Fișierul schemei curente a fost scris');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Versiune nouă: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Disponibil</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Indisponibil</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Ar trebui să aibă permisiunea ( %d ), dar are ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Creează folderul');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Setează permisiunea');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Directorul a fost creat');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Directorul nu poate fi creat');
$define('_CO_MTOOLS_' . 'PERMSET', 'Permisiunea a fost setată');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Permisiunea nu poate fi setată');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Fișierul a fost copiat');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Fișierul nu poate fi copiat');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Configurarea imaginilor EXTERNE');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Lățimea de afișare a imaginii');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Lățimea de afișare pentru imagine');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Înălțimea de afișare a imaginii');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Înălțimea de afișare pentru imagine');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Configurarea imaginilor EXTERNE ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Calea de încărcare a imaginilor');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Calea pentru încărcarea imaginilor');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Dimensiunea fișierului imagine (în octeți)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Dimensiunea maximă a fișierului imagine (în octeți)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Statisticile modulului');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Categorii:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Elemente');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Nepublicate');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Publicate');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Respinse');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'În așteptare');

$define('_CO_MTOOLS_ERROR403', 'Nu aveți permisiunea de a vizualiza această pagină!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Numărul de caractere la care se trunchiază câmpul de text lung');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Stabiliți numărul maxim de caractere la care se trunchiază câmpurile de text lung');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Sigur ștergeți acest bloc?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Clonează');
$define('_CO_MTOOLS_CLONE_DSC', 'Clonarea unui modul nu a fost niciodată mai ușoară! Introduceți numele dorit și apăsați butonul de trimitere!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Clonează %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Alegeți un nume pentru noul modul');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Nu folosiți caractere speciale! <br>Nu alegeți un dirname de modul sau un nume de tabel din baza de date care există deja!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'EROARE: Nume de modul nevalid, încercați altul!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'EROARE: Numele modulului este deja folosit, încercați altul!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Felicitări! %s a fost creat cu succes!<br>Poate doriți să faceți modificări în fișierele de limbă.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Atenție, nu am putut crea sigla noului modul. Vă rugăm să modificați manual assets/images/logo_module.png!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Ne pare rău, nu am putut crea noua clonă. Poate trebuie să acordați temporar permisiuni de scriere (CHMOD 777) folderului \'modules\' și să încercați din nou.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Generează marcaj Schema prin JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Marcați modulul cu date structurate pentru a ajuta motoarele de căutare să înțeleagă mai bine conținutul paginii dvs. web');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Depozitul nu a fost găsit: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Versiunea lansată nu a fost găsită: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Folderul de încărcare nu a putut fi redenumit, redenumiți-l manual');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF pentru XOOPS nu este instalat în /class/libraries/vendor/tecnickcom/tcpdf/ <br> Citiți /docs/readme.txt sau faceți clic pe fila Ajutor pentru a afla cum îl puteți obține!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Exportul a eșuat și nu s-a exportat nimic: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Exportul schemei bazei de date nu este disponibil.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Permisiunile blocului nu au putut fi salvate, iar permisiunile anterioare nu au putut fi restaurate. Verificați permisiunile blocului.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Permisiunile blocului nu au putut fi salvate; permisiunile anterioare au fost păstrate.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Tabele confirmate: %s. Scrieri de fișiere finalizate: %s. Reîncercați copierea folderelor care au eșuat sau restaurați datele și fișierele enumerate din copia de rezervă făcută înainte de import. Eliminați fișierele nou create.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Modulul nu are un fișier de exemplu pentru permisiuni; permisiunile sale au rămas neschimbate.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Rânduri de permisiuni nevalide omise: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Tabelele au fost modificate fără tranzacție, deoarece %s: un eșec nu ar fi putut fi anulat.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Fișierul de exemplu pentru permisiuni conține drepturi pentru mai multe module, așa că a fost omis; permisiunile modulului au rămas neschimbate.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Cheile externe care fac referire la %s nu au putut fi citite integral. Verificați dacă ștergerea rândurilor a afectat alte tabele.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Fișierul de exemplu pentru permisiuni nu conține niciun drept valid, așa că a fost omis; permisiunile modulului au rămas neschimbate.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Unele permisiuni ale blocurilor au fost salvate, iar altele nu au putut fi salvate; acele blocuri și-au păstrat permisiunile anterioare. Verificați permisiunile blocurilor.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Blocul a fost șters, dar permisiunile sale nu au putut fi eliminate. Verificați permisiunile blocului.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Un webmaster trebuie să exporte fișierul %s la care se face referire.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Numele sau extensia fișierului din %s nu este permisă. Corectați referința înainte de export.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Fișier lipsă la %s. Puneți fișierul acolo sau ștergeți înregistrarea care face referire la el, apoi exportați din nou.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Fișierul %s se află în afara folderului de încărcare al modulului. Puneți-l în acel folder.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Fișierul sau folderul de încărcare pentru %s este o legătură. Folosiți un fișier și un folder obișnuite.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Destinația de export pentru %s este nesigură. Verificați directorul de exemple și legăturile sale.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Nu se poate crea folderul de export pentru %s. Verificați permisiunile directorului și spațiul disponibil.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Nu se poate citi sau copia %s. Verificați permisiunile fișierului și spațiul disponibil.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Suma de control pentru %s s-a modificat în timpul exportului. Așteptați finalizarea actualizărilor fișierului și încercați din nou.');
