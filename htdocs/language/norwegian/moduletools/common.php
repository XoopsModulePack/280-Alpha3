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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Støtte for GD-biblioteket: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Versjon av GD-biblioteket: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Deaktivert</span> (Ingen miniatyrbilder tilgjengelig)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Aktivert</span> (Miniatyrbilder tilgjengelig)');
$define('_CO_MTOOLS_IMAGEINFO', 'Serverstatus');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Største tillatte innleggsstørrelse (direktivet post_max_size i php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Største tillatte opplastingsstørrelse (direktivet upload_max_filesize i php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Minnegrense (direktivet memory_limit i php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Metaversjon for nedlastinger:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>AV</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>PÅ</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Serversti til XOOPS-rotmappen: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Status for opplasting til serveren: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Informasjon hentet fra PHP ini-filen:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Merk. Opplastingsstien *MÅ* inneholde den fullstendige serverstien til opplastingsmappen din.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Skriv ut</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Lag PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Oppdateringen mislyktes - kunne ikke gi feltet \'%s\' nytt navn');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Oppdateringen mislyktes - kunne ikke legge til nye felt');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Oppdateringen mislyktes - kunne ikke gi tabellen \'%s\' nytt navn');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Kunne ikke opprette kolonne i databasen : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Denne modulen krever XOOPS %s+ (%s er installert)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Denne modulen krever PHP versjon %s+ (%s er installert)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Kunne ikke fjerne stikkord fra Tag-modulen');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Opplastingsmappene er slettet');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Kunne ikke slette katalogen %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Kunne ikke slette %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Kunne ikke laste inn programtillegget');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Tilbake til administrasjon av ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Oversikt');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Ansvarsfraskrivelse');
$define('_CO_MTOOLS_' . 'LICENSE', 'Lisens');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Støtte');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Generer testdata');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Antall poster');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Språk');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Startverdi (valgfritt)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Legg til');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Erstatt');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'ingen tekstgenerator for dette språket');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Ugyldige genereringsvalg.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Ugyldig eller utløpt skjema. Åpne skjemaet på nytt.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Erstatt sletter alle eksisterende rader i disse tabellene.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Disse skriveoperasjonene kan ikke angres.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Bekreft erstatning');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Genererte %d rader med startverdi %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Ingen rader ble endret. Kunne ikke kopiere eksempelopplastingene til %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Kontroller disse fullførte filskrivingene mot sikkerhetskopien fra før importen, og gjenopprett dem ved behov: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Datasett');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'rader');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Importer eksempeldata');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Eksporter tabeller til YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Eksporter lagres i en offentlig mappe i modulen og bør bare inneholde eksempeldata.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Etikett for eksporten (valgfritt)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Slett dette datasettet');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Ugyldig eller utløpt skjema. Åpne skjemaet på nytt.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Bare en lokal eksport kan slettes.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Slette %s og de tilhørende opplastingene?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Importere %s? Dette sletter ALLE nåværende moduldata. MyISAM-endringer kan ikke angres.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Eksempelet bruker modulversjon %s. Den installerte versjonen er %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Dette settet har ingen opplastinger. Refererte filer kan mangle.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Bekreft');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Datasettet er fjernet.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Prøv på nytt å slette');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Importer eksempeldata (sletter ALLE nåværende data)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Er du sikker på at du vil importere eksempeldata? (Dette sletter ALLE nåværende data)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Eksempeldata er importert');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Radene med eksempeldata ble importert, men disse mappene kunne ikke kopieres (kopiering av filer krever en webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Eksporter tabeller til YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tabellene er eksportert til YAML');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Tøm eksempeldata');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Eksempeldataene er tømt');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Er du sikker på at du vil tømme eksempeldataene? (Dette sletter ALLE nåværende data)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Eksporter databaseskjemaet til YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Databaseskjemaet er eksportert til YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'FEIL: Eksport av databaseskjemaet til YAML mislyktes');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Vise eksempelknappen?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Hvis ja, blir knappen «Legg til eksempeldata» synlig for administratoren. Standard er Ja ved første installasjon.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Skjul importknappene');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Vis importknappene');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Import av eksempeldata mislyktes');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Bekreft');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Bla alfabetisk gjennom elementer</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Annet');
$define('_CO_MTOOLS_' . 'ALL', 'Alle');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Tilgangsrettigheter');
$define('_CO_MTOOLS_' . 'ACTION', 'Handling');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Aktive rettigheter');
$define('_CO_MTOOLS_' . 'BADMIN', 'Blokkadministrasjon');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Beskrivelse');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Midtstilt, midten');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Midtstilt, venstre');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Midtstilt, høyre');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Venstre');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Høyre');
$define('_CO_MTOOLS_' . 'SIDE', 'Justering');
$define('_CO_MTOOLS_' . 'TITLE', 'Tittel');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Synlig');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Synlig i');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Vekt');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Tillatelser');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Blokkadmin');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Blokk-/gruppeadmin');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Administrer');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Legg til ny blokk');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Rediger blokk');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Klon blokk');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Administratorgrupper');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Hurtigbuffertid');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Blokkadmin');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Oppdateringen var vellykket');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Malbehandling');
$define('_CO_MTOOLS_' . 'GENERATE', 'Generer');
$define('_CO_MTOOLS_' . 'FILENAME', 'Filnavn');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrer');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Mappen «%s» finnes');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Mappen «%s» finnes ikke. Opprett den angitte mappen med CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Vise knappen for utviklerverktøy?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Hvis ja, blir fanen «Migrer» og andre utviklerverktøy synlige for administratoren.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Tilbakemelding');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Databasen er migrert til gjeldende skjema.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Advarsel! Dette er bare beregnet på utviklere. Bekreft at skjemafilen skal skrives fra gjeldende database.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Gjeldende skjemafil er skrevet');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Ny versjon: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Tilgjengelig</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Ikke tilgjengelig</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Skulle hatt tillatelsen ( %d ), men har ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Opprett mappe');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Angi tillatelsen');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Katalogen er opprettet');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Katalogen kan ikke opprettes');
$define('_CO_MTOOLS_' . 'PERMSET', 'Tillatelsen er angitt');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Tillatelsen kan ikke angis');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Filen er kopiert');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Filen kan ikke kopieres');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Konfigurasjon av EKSTERNE bilder');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Visningsbredde for bilder');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Visningsbredde for bildet');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Visningshøyde for bilder');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Visningshøyde for bildet');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Konfigurasjon av EKSTERNE bilder ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Opplastingssti for bilder');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Sti for opplasting av bilder');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Filstørrelse for bilder (i byte)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Største tillatte filstørrelse for bildefilen (i byte)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Modulstatistikk');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Kategorier:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Elementer');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Upublisert');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Publisert');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Avvist');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Innsendt');

$define('_CO_MTOOLS_ERROR403', 'Du har ikke tillatelse til å vise denne siden!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Antall tegn det lange tekstfeltet skal avkortes til');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Angi det største antallet tegn de lange tekstfeltene skal avkortes til');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Er du sikker på at du vil slette denne blokken?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Klon');
$define('_CO_MTOOLS_CLONE_DSC', 'Det har aldri vært så enkelt å klone en modul! Bare skriv inn navnet du vil gi den, og trykk på send-knappen!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Klon %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Velg et navn på den nye modulen');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Ikke bruk spesialtegn! <br>Ikke velg et katalognavn for en modul eller et databasetabellnavn som allerede finnes!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'FEIL: Ugyldig modulnavn, prøv et annet!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'FEIL: Modulnavnet er allerede i bruk, prøv et annet!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Gratulerer! %s ble opprettet!<br>Det kan være lurt å gjøre endringer i språkfilene.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'OBS: Vi klarte ikke å lage logoen til den nye modulen. Vurder å endre assets/images/logo_module.png manuelt!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Beklager, vi klarte ikke å lage den nye klonen. Kanskje du må gi mappen \'modules\' midlertidig skrivetillatelse (CHMOD 777) og prøve igjen.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Generer skjemamarkering med JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Merk modulen med strukturerte data for å hjelpe søkemotorer til å forstå innholdet på nettsiden din bedre');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Fant ikke repositoriet: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Fant ingen utgitt versjon: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Kunne ikke gi opplastingsmappen nytt navn, endre navnet manuelt');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS er ikke installert i /class/libraries/vendor/tecnickcom/tcpdf/ <br> Les /docs/readme.txt eller klikk på Hjelp-fanen for å finne ut hvordan du får tak i det!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Eksporten mislyktes, og ingenting ble eksportert: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Eksport av databaseskjemaet er ikke tilgjengelig.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Blokktillatelsene kunne ikke lagres, og de tidligere tillatelsene kunne ikke gjenopprettes. Kontroller blokktillatelsene.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Blokktillatelsene kunne ikke lagres; de tidligere tillatelsene ble beholdt.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Bekreftede tabeller: %s. Fullførte filskrivinger: %s. Prøv å kopiere de mislykkede mappene på nytt, eller gjenopprett de oppførte dataene og filene fra sikkerhetskopien fra før importen. Fjern filer som nylig ble opprettet.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Modulen har ingen eksempelfil for tillatelser; tillatelsene ble ikke endret.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Ugyldige tillatelsesrader som ble hoppet over: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Tabellene ble endret uten en transaksjon, fordi %s: en feil kunne ikke ha blitt rullet tilbake.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Eksempelfilen for tillatelser inneholder tildelinger for mer enn én modul og ble derfor hoppet over; modulens tillatelser ble ikke endret.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Fremmednøklene som refererer til %s, kunne ikke leses fullstendig. Kontroller om sletting av rader har påvirket andre tabeller.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Eksempelfilen for tillatelser inneholder ingen gyldig tildeling og ble derfor hoppet over; modulens tillatelser ble ikke endret.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Noen blokktillatelser ble lagret, mens andre ikke kunne lagres; disse blokkene beholdt sine tidligere tillatelser. Kontroller blokktillatelsene.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Blokken ble slettet, men tillatelsene kunne ikke fjernes. Kontroller blokktillatelsene.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'En webmaster må eksportere den refererte filen %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Filnavnet eller filtypen i %s er ikke tillatt. Rett referansen før du eksporterer.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Filen mangler på %s. Legg filen der eller slett posten som viser til den, og eksporter på nytt.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Filen %s peker til et sted utenfor modulens opplastingsmappe. Legg den inne i den mappen.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Filen eller opplastingsmappen for %s er en lenke. Bruk en vanlig fil og mappe.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Eksportmålet for %s er utrygt. Kontroller eksempelkatalogen og lenkene i den.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Kan ikke opprette eksportmappen for %s. Kontroller katalogtillatelsene og ledig plass.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Kan ikke lese eller kopiere %s. Kontroller filtillatelsene og ledig plass.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Sjekksummen for %s ble endret under eksporten. Vent til filoppdateringene er ferdige, og prøv igjen.');
