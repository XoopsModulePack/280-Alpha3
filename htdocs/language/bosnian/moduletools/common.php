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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Podrška za GD biblioteku: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Verzija GD biblioteke: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Onemogućeno</span> (Sličice nisu dostupne)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Omogućeno</span> (Sličice su dostupne)');
$define('_CO_MTOOLS_IMAGEINFO', 'Status servera');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Najveća dozvoljena veličina slanja (direktiva post_max_size u php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Najveća dozvoljena veličina datoteke za učitavanje (direktiva upload_max_filesize u php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Ograničenje memorije (direktiva memory_limit u php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Verzija meta podataka za preuzimanja:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>ISKLJUČENO</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>UKLJUČENO</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Serverska putanja do XOOPS korijena: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Status učitavanja na server: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Informacije preuzete iz PHP ini datoteke:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Napomena. Putanja za učitavanje *MORA* sadržavati punu serversku putanju vašeg foldera za učitavanje.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Štampaj</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Kreiraj PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Ažuriranje nije uspjelo - polje \'%s\' nije moguće preimenovati');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Ažuriranje nije uspjelo - nova polja nije moguće dodati');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Ažuriranje nije uspjelo - tabelu \'%s\' nije moguće preimenovati');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Nije moguće kreirati kolonu u bazi podataka : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Ovaj modul zahtijeva XOOPS %s+ (instalirano: %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Ovaj modul zahtijeva PHP verziju %s+ (instalirano: %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Nije moguće ukloniti oznake iz modula Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Folderi za učitavanje su obrisani');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Nije moguće obrisati direktorij %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Nije moguće obrisati %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Nije moguće učitati dodatak');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Nazad na administraciju modula ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Pregled');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Odricanje od odgovornosti');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licenca');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Podrška');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Generiši testne podatke');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Broj zapisa');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Jezik');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Sjeme generatora (neobavezno)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Dodaj');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Zamijeni');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'nema generatora teksta za ovaj jezik');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Neispravne opcije generisanja.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Obrazac je neispravan ili je istekao. Otvorite obrazac ponovo.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Zamjena briše sve postojeće redove u ovim tabelama.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Ove upise nije moguće poništiti.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Potvrdi zamjenu');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Generisano redova: %d, sjeme generatora: %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Nijedan red nije promijenjen. Nije moguće kopirati uzorke datoteka u %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Provjerite ove dovršene upise datoteka u odnosu na sigurnosnu kopiju napravljenu prije uvoza i po potrebi ih vratite: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Skup podataka');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'redovi');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Uvezi primjere podataka');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Izvezi tabele u YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Izvozi se čuvaju u javnom folderu modula i trebaju sadržavati samo primjere podataka.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Oznaka izvoza (neobavezno)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Obriši ovaj skup podataka');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Obrazac je neispravan ili je istekao. Otvorite obrazac ponovo.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Moguće je obrisati samo lokalni izvoz.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Obrisati %s i njegove učitane datoteke?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Uvesti %s? Ovim se brišu SVI trenutni podaci modula. MyISAM izmjene nije moguće poništiti.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Primjer koristi verziju modula %s. Instalirana verzija je %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Ovaj skup nema učitanih datoteka. Datoteke na koje se upućuje možda nedostaju.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Potvrdi');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Skup podataka je uklonjen.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Ponovi brisanje za');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Uvezi primjere podataka (obrisat će SVE trenutne podatke)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Jeste li sigurni da želite uvesti primjere podataka? (Obrisat će SVE trenutne podatke)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Primjeri podataka su uspješno uvezeni');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Redovi primjera podataka su uvezeni, ali ove foldere nije bilo moguće kopirati (za kopiranje datoteka potreban je webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Izvezi tabele u YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tabele su uspješno izvezene u YAML');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Očisti primjere podataka');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Primjeri podataka su očišćeni');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Jeste li sigurni da želite očistiti primjere podataka? (Obrisat će SVE trenutne podatke)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Izvezi šemu baze u YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Šema baze je uspješno izvezena u YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'GREŠKA: Izvoz šeme baze u YAML nije uspio');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Prikazati dugme za primjere?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Ako je odgovor Da, dugme "Dodaj primjere podataka" bit će vidljivo administratoru. Pri prvoj instalaciji zadano je Da.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Sakrij dugmad za uvoz');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Prikaži dugmad za uvoz');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Uvoz primjera podataka nije uspio');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Potvrdi');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Pregledaj stavke po abecedi</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Ostalo');
$define('_CO_MTOOLS_' . 'ALL', 'Sve');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Prava pristupa');
$define('_CO_MTOOLS_' . 'ACTION', 'Akcija');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Aktivna prava');
$define('_CO_MTOOLS_' . 'BADMIN', 'Administracija blokova');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Opis');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Sredina centar');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Sredina lijevo');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Sredina desno');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Lijevo');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Desno');
$define('_CO_MTOOLS_' . 'SIDE', 'Poravnanje');
$define('_CO_MTOOLS_' . 'TITLE', 'Naslov');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Vidljivo');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Vidljivo u');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Težina');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Dozvole');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Administracija blokova');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Administracija blokova/grupa');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Upravljanje');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Dodaj novi blok');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Uredi blok');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Kloniraj blok');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Administratorske grupe');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Trajanje keša');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Administracija blokova');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Ažuriranje je uspjelo');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Upravljanje šablonima');
$define('_CO_MTOOLS_' . 'GENERATE', 'Generiši');
$define('_CO_MTOOLS_' . 'FILENAME', 'Naziv datoteke');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migracija');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Folder "%s" postoji');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Folder "%s" ne postoji. Kreirajte navedeni folder sa CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Prikazati dugme za razvojne alate?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Ako je odgovor Da, kartica "Migracija" i drugi razvojni alati bit će vidljivi administratoru.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Povratne informacije');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Baza podataka je migrirana na trenutnu šemu.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Upozorenje! Ovo je namijenjeno samo programerima. Potvrdite upis datoteke šeme iz trenutne baze podataka.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Datoteka trenutne šeme je zapisana');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Nova verzija: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Dostupno</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Nije dostupno</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Potrebna je dozvola ( %d ), a postavljena je ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Kreiraj folder');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Postavi dozvolu');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Direktorij je kreiran');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Direktorij nije moguće kreirati');
$define('_CO_MTOOLS_' . 'PERMSET', 'Dozvola je postavljena');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Dozvolu nije moguće postaviti');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Datoteka je kopirana');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Datoteku nije moguće kopirati');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Konfiguracija VANJSKIH slika');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Širina prikaza slike');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Širina u kojoj se slika prikazuje');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Visina prikaza slike');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Visina u kojoj se slika prikazuje');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Konfiguracija VANJSKIH slika ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Putanja za učitavanje slika');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Putanja u koju se učitavaju slike');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Veličina datoteke slike (u bajtovima)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Najveća veličina datoteke slike (u bajtovima)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Statistika modula');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Kategorije:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Stavke');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Neobjavljeno');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Objavljeno');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Odbijeno');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Čeka pregled');

$define('_CO_MTOOLS_ERROR403', 'Nije vam dozvoljeno pregledati ovu stranicu!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Broj znakova na koji se skraćuje polje dugog teksta');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Postavite najveći broj znakova na koji se skraćuju polja dugog teksta');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Jeste li sigurni da želite obrisati ovaj blok?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Kloniraj');
$define('_CO_MTOOLS_CLONE_DSC', 'Kloniranje modula nikada nije bilo ovako jednostavno! Samo upišite željeni naziv i kliknite dugme za slanje!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Kloniraj %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Odaberite naziv za novi modul');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Ne koristite posebne znakove! <br>Ne birajte postojeći naziv direktorija modula ili tabele baze podataka!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'GREŠKA: Neispravan naziv modula, pokušajte s drugim!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'GREŠKA: Naziv modula je već zauzet, pokušajte s drugim!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Čestitamo! %s je uspješno kreiran!<br>Možda ćete htjeti izmijeniti jezičke datoteke.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Pažnja, nismo uspjeli kreirati logo novog modula. Razmislite o ručnoj izmjeni datoteke assets/images/logo_module.png!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Nažalost, nismo uspjeli kreirati novi klon. Možda trebate privremeno postaviti dozvole za pisanje (CHMOD 777) na folder \'modules\' i pokušati ponovo.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Generiši Schema oznake putem JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Označite svoj modul strukturiranim podacima kako biste pretraživačima pomogli da bolje razumiju sadržaj vaše web stranice');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Repozitorij nije pronađen: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Objavljena verzija nije pronađena: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Nije moguće preimenovati folder za učitavanje, preimenujte ga ručno');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF za XOOPS nije instaliran u /class/libraries/vendor/tecnickcom/tcpdf/ <br> Pročitajte /docs/readme.txt ili kliknite karticu Pomoć da saznate kako ga nabaviti!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Izvoz nije uspio i ništa nije izvezeno: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Izvoz šeme baze podataka nije dostupan.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Dozvole bloka nije bilo moguće sačuvati, a prethodne dozvole nije bilo moguće vratiti. Provjerite dozvole bloka.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Dozvole bloka nije bilo moguće sačuvati; prethodne dozvole su zadržane.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Potvrđene tabele: %s. Dovršeni upisi datoteka: %s. Ponovite kopiranje neuspjelih foldera ili vratite navedene podatke i datoteke iz sigurnosne kopije napravljene prije uvoza. Uklonite novokreirane datoteke.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Modul nema datoteku s primjerima dozvola; njegove dozvole su ostale nepromijenjene.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Preskočeni neispravni redovi dozvola: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Tabele su izmijenjene bez transakcije, jer %s: neuspjeh se ne bi mogao poništiti.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Datoteka s primjerima dozvola sadrži dodjele za više od jednog modula, pa je preskočena; dozvole modula su ostale nepromijenjene.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Strane ključeve koji upućuju na %s nije bilo moguće u potpunosti pročitati. Provjerite je li brisanje redova uticalo na druge tabele.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Datoteka s primjerima dozvola ne sadrži nijednu ispravnu dodjelu, pa je preskočena; dozvole modula su ostale nepromijenjene.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Neke dozvole blokova su sačuvane, a druge nije bilo moguće sačuvati; ti blokovi su zadržali prethodne dozvole. Provjerite dozvole blokova.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Blok je obrisan, ali njegove dozvole nije bilo moguće ukloniti. Provjerite dozvole bloka.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Webmaster mora izvesti datoteku na koju se upućuje: %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Naziv ili ekstenzija datoteke u %s nisu dozvoljeni. Ispravite referencu prije izvoza.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Datoteka nedostaje na lokaciji %s. Postavite datoteku tamo ili obrišite zapis koji upućuje na nju, a zatim ponovo izvezite.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Datoteka %s vodi izvan foldera za učitavanje modula. Smjestite je unutar tog foldera.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Datoteka ili folder za učitavanje za %s je link. Koristite običnu datoteku i folder.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Odredište izvoza za %s nije sigurno. Provjerite direktorij s primjerima i njegove linkove.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Nije moguće kreirati folder za izvoz za %s. Provjerite dozvole direktorija i raspoloživi prostor.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Nije moguće pročitati ili kopirati %s. Provjerite dozvole datoteke i raspoloživi prostor.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Kontrolni zbir za %s promijenio se tokom izvoza. Sačekajte da se ažuriranje datoteka završi i pokušajte ponovo.');
