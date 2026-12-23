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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Podpora za knjižnico GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Različica knjižnice GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Onemogočeno</span> (sličice niso na voljo)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Omogočeno</span> (sličice so na voljo)');
$define('_CO_MTOOLS_IMAGEINFO', 'Stanje strežnika');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Največja dovoljena velikost zahteve POST (direktiva post_max_size v php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Največja dovoljena velikost nalaganja (direktiva upload_max_filesize v php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Omejitev pomnilnika (direktiva memory_limit v php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Meta različica Downloads:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>IZKLOPLJENO</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>VKLOPLJENO</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Strežniška pot do korenske mape XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Stanje nalaganja na strežnik: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Podatki iz datoteke ini za PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Opomba. Pot za nalaganje *MORA* vsebovati celotno strežniško pot do vaše mape za nalaganje.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Natisni</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Ustvari PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Posodobitev ni uspela - polja \'%s\' ni bilo mogoče preimenovati');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Posodobitev ni uspela - novih polj ni bilo mogoče dodati');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Posodobitev ni uspela - tabele \'%s\' ni bilo mogoče preimenovati');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Stolpca v bazi podatkov ni bilo mogoče ustvariti : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Ta modul zahteva XOOPS %s+ (nameščena različica: %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Ta modul zahteva PHP različice %s+ (nameščena različica: %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Oznak ni bilo mogoče odstraniti iz modula Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Mape za nalaganje so bile izbrisane');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Imenika %s ni bilo mogoče izbrisati');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', '%s ni bilo mogoče izbrisati');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Vtičnika ni bilo mogoče naložiti');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Nazaj na upravljanje modula ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Pregled');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Zavrnitev odgovornosti');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licenca');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Podpora');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Ustvari preskusne podatke');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Število zapisov');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Jezik');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Seme (neobvezno)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Dodaj');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Zamenjaj');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'za ta jezik ni generatorja besedila');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Neveljavne možnosti ustvarjanja.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Obrazec je neveljaven ali je potekel. Znova odprite obrazec.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Zamenjava izbriše vse obstoječe vrstice v teh tabelah.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Teh zapisovanj ni mogoče razveljaviti.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Potrdi zamenjavo');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Ustvarjene vrstice: %d, seme: %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Nobena vrstica ni bila spremenjena. Vzorčnih naloženih datotek ni bilo mogoče kopirati v %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Primerjajte ta dokončana zapisovanja datotek z varnostno kopijo, narejeno pred uvozom, in jih po potrebi obnovite: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Nabor podatkov');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'vrstic');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Uvozi vzorčne podatke');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Izvozi tabele v YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Izvozi so shranjeni v javni mapi modula in naj vsebujejo samo vzorčne podatke.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Oznaka izvoza (neobvezno)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Izbriši ta nabor podatkov');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Obrazec je neveljaven ali je potekel. Znova odprite obrazec.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Izbrisati je mogoče samo lokalni izvoz.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Izbrišem %s in njegove naložene datoteke?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Uvozim %s? S tem se izbrišejo VSI trenutni podatki modula. Sprememb MyISAM ni mogoče razveljaviti.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Vzorec uporablja različico modula %s. Nameščena različica je %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Ta nabor nima naloženih datotek. Datoteke, na katere se sklicuje, morda manjkajo.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Potrdi');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Nabor podatkov je odstranjen.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Poskusi znova izbrisati');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Uvozi vzorčne podatke (izbrisani bodo VSI trenutni podatki)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Ali res želite uvoziti vzorčne podatke? (Izbrisani bodo VSI trenutni podatki)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Vzorčni podatki so bili uspešno uvoženi');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Vrstice vzorčnih podatkov so bile uvožene, vendar teh map ni bilo mogoče kopirati (za kopiranje datotek je potreben spletni skrbnik): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Izvozi tabele v YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tabele so bile uspešno izvožene v YAML');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Počisti vzorčne podatke');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Vzorčni podatki so bili počiščeni');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Ali res želite počistiti vzorčne podatke? (Izbrisani bodo VSI trenutni podatki)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Izvozi shemo baze podatkov v YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Shema baze podatkov je bila uspešno izvožena v YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'NAPAKA: Izvoz sheme baze podatkov v YAML ni uspel');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Prikažem gumb za vzorčne podatke?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Če izberete Da, bo gumb »Dodaj vzorčne podatke« viden skrbniku. Ob prvi namestitvi je privzeto Da.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Skrij gumbe za uvoz');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Pokaži gumbe za uvoz');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Uvoz vzorčnih podatkov ni uspel');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Potrdi');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Brskaj po elementih po abecedi</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Drugo');
$define('_CO_MTOOLS_' . 'ALL', 'Vse');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Pravice dostopa');
$define('_CO_MTOOLS_' . 'ACTION', 'Dejanje');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Aktivne pravice');
$define('_CO_MTOOLS_' . 'BADMIN', 'Upravljanje blokov');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Opis');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Na sredini v sredini');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Na sredini levo');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Na sredini desno');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Levo');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Desno');
$define('_CO_MTOOLS_' . 'SIDE', 'Poravnava');
$define('_CO_MTOOLS_' . 'TITLE', 'Naslov');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Vidno');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Vidno v');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Teža');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Dovoljenja');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Upravljanje blokov');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Upravljanje blokov in skupin');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Upravljaj');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Dodaj nov blok');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Uredi blok');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Kloniraj blok');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Skrbniške skupine');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Čas predpomnjenja');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Upravljanje blokov');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Posodobitev je uspela');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Upravljanje predlog');
$define('_CO_MTOOLS_' . 'GENERATE', 'Ustvari');
$define('_CO_MTOOLS_' . 'FILENAME', 'Ime datoteke');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migracija');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Mapa "%s" obstaja');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Mapa "%s" ne obstaja. Ustvarite navedeno mapo z dovoljenji CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Prikažem gumb za razvojna orodja?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Če izberete Da, bodo zavihek »Migracija« in druga razvojna orodja vidni skrbniku.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Povratne informacije');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Baza podatkov je migrirana na trenutno shemo.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Opozorilo! To je namenjeno samo razvijalcem. Potrdite zapis datoteke sheme iz trenutne baze podatkov.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Datoteka trenutne sheme je zapisana');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Nova različica: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Na voljo</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Ni na voljo</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Dovoljenje bi moralo biti ( %d ), vendar je ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Ustvari mapo');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Nastavi dovoljenje');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Imenik je bil ustvarjen');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Imenika ni mogoče ustvariti');
$define('_CO_MTOOLS_' . 'PERMSET', 'Dovoljenje je nastavljeno');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Dovoljenja ni mogoče nastaviti');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Datoteka je bila kopirana');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Datoteke ni mogoče kopirati');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Nastavitve ZUNANJIH slik');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Širina prikaza slike');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Širina, s katero se prikaže slika');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Višina prikaza slike');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Višina, s katero se prikaže slika');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Nastavitve ZUNANJIH slik ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Pot za nalaganje slik');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Pot, kamor se nalagajo slike');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Velikost slikovne datoteke (v bajtih)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Največja velikost slikovne datoteke (v bajtih)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Statistika modula');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Kategorije:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Elementi');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Neobjavljeno');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Objavljeno');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Zavrnjeno');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Čaka na pregled');

$define('_CO_MTOOLS_ERROR403', 'Nimate dovoljenja za ogled te strani!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Število znakov, na katero se skrajša dolgo besedilno polje');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Nastavite največje število znakov, na katero se skrajšajo dolga besedilna polja');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Ali res želite izbrisati ta blok?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Kloniraj');
$define('_CO_MTOOLS_CLONE_DSC', 'Kloniranje modula še nikoli ni bilo tako preprosto! Vnesite želeno ime in kliknite gumb za pošiljanje!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Kloniraj %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Izberite ime za nov modul');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Ne uporabljajte posebnih znakov! <br>Ne izberite obstoječega imena imenika modula ali imena tabele v bazi podatkov!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'NAPAKA: Neveljavno ime modula, poskusite z drugim!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'NAPAKA: Ime modula je že zasedeno, poskusite z drugim!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Čestitamo! %s je bil uspešno ustvarjen!<br>Morda boste želeli spremeniti jezikovne datoteke.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Pozor, logotipa novega modula ni bilo mogoče ustvariti. Ročno spremenite datoteko assets/images/logo_module.png!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Žal novega klona ni bilo mogoče ustvariti. Morda morate začasno nastaviti dovoljenja za pisanje (CHMOD 777) za mapo \'modules\' in poskusiti znova.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Ustvari označevanje Schema v obliki JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Označite svoj modul s strukturiranimi podatki, da bodo iskalniki bolje razumeli vsebino vaše spletne strani');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Repozitorij ni bil najden: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Izdana različica ni bila najdena: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Mape za nalaganje ni bilo mogoče preimenovati, preimenujte jo ročno');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF za XOOPS ni nameščen v /class/libraries/vendor/tecnickcom/tcpdf/ <br> Preberite /docs/readme.txt ali kliknite zavihek Pomoč, da izveste, kako ga dobite!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Izvoz ni uspel in nič ni bilo izvoženo: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Izvoz sheme baze podatkov ni na voljo.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Dovoljenj bloka ni bilo mogoče shraniti in prejšnjih dovoljenj ni bilo mogoče obnoviti. Preverite dovoljenja bloka.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Dovoljenj bloka ni bilo mogoče shraniti; prejšnja dovoljenja so ohranjena.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Potrjene tabele: %s. Dokončana zapisovanja datotek: %s. Poskusite znova kopirati mape, pri katerih kopiranje ni uspelo, ali obnovite navedene podatke in datoteke iz varnostne kopije, narejene pred uvozom. Odstranite na novo ustvarjene datoteke.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Modul nima vzorčne datoteke z dovoljenji; njegova dovoljenja so ostala nespremenjena.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Preskočene neveljavne vrstice z dovoljenji: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Tabele so bile spremenjene brez transakcije, ker %s: napake ne bi bilo mogoče razveljaviti.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Vzorčna datoteka z dovoljenji vsebuje pravice več kot enega modula, zato je bila preskočena; dovoljenja modula so ostala nespremenjena.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Tujih ključev, ki se sklicujejo na %s, ni bilo mogoče v celoti prebrati. Preverite, ali je brisanje vrstic vplivalo na druge tabele.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Vzorčna datoteka z dovoljenji ne vsebuje nobene veljavne pravice, zato je bila preskočena; dovoljenja modula so ostala nespremenjena.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Nekatera dovoljenja blokov so bila shranjena, drugih pa ni bilo mogoče shraniti; ti bloki so obdržali prejšnja dovoljenja. Preverite dovoljenja blokov.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Blok je bil izbrisan, njegovih dovoljenj pa ni bilo mogoče odstraniti. Preverite dovoljenja bloka.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Datoteko %s, na katero se sklicuje zapis, mora izvoziti spletni skrbnik.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Ime ali pripona datoteke v %s ni dovoljena. Pred izvozom popravite sklic.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Datoteka manjka na %s. Postavite datoteko tja ali izbrišite zapis, ki se sklicuje nanjo, nato znova izvozite.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Datoteka %s kaže zunaj mape za nalaganje modula. Postavite jo v to mapo.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Datoteka ali mapa za nalaganje za %s je povezava. Uporabite navadno datoteko in mapo.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Cilj izvoza za %s ni varen. Preverite imenik z vzorci in njegove povezave.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Mape za izvoz za %s ni mogoče ustvariti. Preverite dovoljenja imenika in razpoložljivi prostor.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', '%s ni mogoče prebrati ali kopirati. Preverite dovoljenja datoteke in razpoložljivi prostor.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Kontrolna vsota za %s se je med izvozom spremenila. Počakajte, da se posodabljanje datotek konča, in poskusite znova.');
