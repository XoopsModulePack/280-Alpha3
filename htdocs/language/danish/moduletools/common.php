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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Understøttelse af GD-biblioteket: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Version af GD-biblioteket: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Deaktiveret</span> (Ingen miniaturer til rådighed)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Aktiveret</span> (Miniaturer til rådighed)');
$define('_CO_MTOOLS_IMAGEINFO', 'Serverstatus');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Maks. tilladt POST-størrelse (direktivet post_max_size i php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Maks. tilladt uploadstørrelse (direktivet upload_max_filesize i php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Hukommelsesgrænse (direktivet memory_limit i php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Metaversion for downloads:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>FRA</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>TIL</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Serverstien til XOOPS-roden: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Status for upload til serveren: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Oplysninger hentet fra PHP\'s ini-fil:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Bemærk. Uploadstien *SKAL* indeholde den fulde serversti til din uploadmappe.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Udskriv</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Opret PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Opdateringen mislykkedes - feltet \'%s\' kunne ikke omdøbes');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Opdateringen mislykkedes - nye felter kunne ikke tilføjes');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Opdateringen mislykkedes - tabellen \'%s\' kunne ikke omdøbes');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Kunne ikke oprette kolonnen i databasen: %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Dette modul kræver XOOPS %s+ (%s er installeret)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Dette modul kræver PHP version %s+ (%s er installeret)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Kunne ikke fjerne tags fra modulet Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Uploadmapperne er slettet');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Kunne ikke slette mappen %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Kunne ikke slette %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Kunne ikke indlæse plugin');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Tilbage til administration af ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Oversigt');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Ansvarsfraskrivelse');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licens');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Support');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Generér testdata');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Antal poster');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Sprog');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Seed (valgfrit)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Tilføj');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Erstat');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'ingen tekstgenerator til dette sprog');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Ugyldige indstillinger for generering.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Ugyldig eller udløbet formular. Åbn formularen igen.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Erstat sletter alle eksisterende rækker i disse tabeller.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Disse skrivninger kan ikke rulles tilbage.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Bekræft erstatning');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Genererede %d rækker med seed %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Ingen rækker blev ændret. Kunne ikke kopiere eksempeluploads til %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Kontrollér disse gennemførte filskrivninger mod din sikkerhedskopi fra før importen, og gendan dem om nødvendigt: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Datasæt');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'rækker');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Importér eksempeldata');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Eksportér tabeller til YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Eksporter gemmes i en offentlig mappe i modulet og bør kun indeholde eksempeldata.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Etiket til eksporten (valgfrit)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Slet dette datasæt');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Ugyldig eller udløbet formular. Åbn formularen igen.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Kun en lokal eksport kan slettes.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Slet %s og de tilhørende uploads?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Importér %s? Dette sletter ALLE modulets nuværende data. Ændringer i MyISAM kan ikke rulles tilbage.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Eksemplet bruger modulversion %s. Den installerede version er %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Dette sæt har ingen uploads. Refererede filer mangler måske.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Bekræft');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Datasættet er fjernet.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Prøv igen at slette');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Importér eksempeldata (sletter ALLE nuværende data)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Er du sikker på, at du vil importere eksempeldata? (ALLE nuværende data slettes)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Eksempeldata blev importeret');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Rækkerne med eksempeldata blev importeret, men disse mapper kunne ikke kopieres (kopiering af filer kræver en webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Eksportér tabeller til YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tabellerne blev eksporteret til YAML');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Ryd eksempeldata');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Eksempeldataene er ryddet');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Er du sikker på, at du vil rydde eksempeldata? (ALLE nuværende data slettes)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Eksportér databaseskema til YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Databaseskemaet blev eksporteret til YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'FEJL: Eksport af databaseskemaet til YAML mislykkedes');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Vis knappen til eksempeldata?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Hvis ja, er knappen "Tilføj eksempeldata" synlig for administratoren. Standard er Ja ved første installation.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Skjul importknapperne');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Vis importknapperne');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Import af eksempeldata mislykkedes');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Bekræft');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Gennemse emner alfabetisk</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Andet');
$define('_CO_MTOOLS_' . 'ALL', 'Alle');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Adgangsrettigheder');
$define('_CO_MTOOLS_' . 'ACTION', 'Handling');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Aktive rettigheder');
$define('_CO_MTOOLS_' . 'BADMIN', 'Administration af blokke');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Beskrivelse');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Centreret midt');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Centreret venstre');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Centreret højre');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Venstre');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Højre');
$define('_CO_MTOOLS_' . 'SIDE', 'Justering');
$define('_CO_MTOOLS_' . 'TITLE', 'Titel');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Synlig');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Synlig i');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Vægt');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Tilladelser');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Blokadministration');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Administration af blokke/grupper');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Administrér');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Tilføj en ny blok');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Redigér en blok');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Klon en blok');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Admingrupper');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Cachetid');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Blokadministration');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Opdateringen lykkedes');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Skabelonhåndtering');
$define('_CO_MTOOLS_' . 'GENERATE', 'Generér');
$define('_CO_MTOOLS_' . 'FILENAME', 'Filnavn');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrér');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Mappen "%s" findes');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Mappen "%s" findes ikke. Opret den angivne mappe med CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Vis knappen til udviklingsværktøjer?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Hvis ja, er fanen "Migrér" og andre udviklingsværktøjer synlige for administratoren.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Feedback');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Databasen er migreret til det aktuelle skema.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Advarsel! Dette er kun beregnet til udviklere. Bekræft, at skemafilen skal skrives ud fra den nuværende database.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Den aktuelle skemafil er skrevet');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Ny version: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Tilgængelig</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Ikke tilgængelig</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Bør have tilladelsen ( %d ), men har ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Opret mappe');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Angiv tilladelsen');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Mappen er oprettet');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Mappen kan ikke oprettes');
$define('_CO_MTOOLS_' . 'PERMSET', 'Tilladelsen er angivet');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Tilladelsen kan ikke angives');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Filen er kopieret');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Filen kan ikke kopieres');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Konfiguration af EKSTERNE billeder');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Visningsbredde for billede');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Bredden billedet vises i');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Visningshøjde for billede');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Højden billedet vises i');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Konfiguration af EKSTERNE billeder ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Uploadsti til billeder');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Sti til upload af billeder');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Billedfilens størrelse (i byte)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Den maksimale størrelse på billedfilen (i byte)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Modulstatistik');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Kategorier:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Emner');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Ikke publiceret');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Publiceret');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Afvist');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Indsendt');

$define('_CO_MTOOLS_ERROR403', 'Du har ikke tilladelse til at se denne side!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Antal tegn, det lange tekstfelt afkortes til');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Angiv det maksimale antal tegn, de lange tekstfelter afkortes til');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Er du sikker på, at du vil slette denne blok?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Klon');
$define('_CO_MTOOLS_CLONE_DSC', 'Det har aldrig været så nemt at klone et modul! Skriv blot det navn, du vil give det, og klik på send-knappen!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Klon %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Vælg et navn til det nye modul');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Brug ikke specialtegn! <br>Vælg ikke et eksisterende mappenavn for et modul eller et eksisterende tabelnavn i databasen!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'FEJL: Ugyldigt modulnavn, prøv et andet!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'FEJL: Modulnavnet er allerede i brug, prøv et andet!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Tillykke! %s blev oprettet!<br>Du vil måske foretage ændringer i sprogfilerne.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Bemærk, det lykkedes ikke at oprette det nye modullogo. Overvej at ændre assets/images/logo_module.png manuelt!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Beklager, det lykkedes ikke at oprette den nye klon. Måske skal du midlertidigt give skriverettigheder (CHMOD 777) til mappen \'modules\' og prøve igen.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Generér Schema-opmærkning via JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Opmærk dit modul med strukturerede data, så søgemaskiner bedre kan forstå indholdet af din webside');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Repository ikke fundet: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Udgivet version ikke fundet: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Kunne ikke omdøbe uploadmappen, omdøb den manuelt');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS er ikke installeret i /class/libraries/vendor/tecnickcom/tcpdf/ <br> Læs /docs/readme.txt, eller klik på fanen Hjælp for at se, hvordan du får det!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Eksporten mislykkedes, og intet blev eksporteret: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Eksport af databaseskemaet er ikke tilgængelig.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Blokkens tilladelser kunne ikke gemmes, og de tidligere tilladelser kunne ikke gendannes. Kontrollér blokkens tilladelser.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Blokkens tilladelser kunne ikke gemmes; de tidligere tilladelser er bevaret.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Gennemførte tabeller: %s. Gennemførte filskrivninger: %s. Prøv igen at kopiere de mislykkede mapper, eller gendan de anførte data og filer fra din sikkerhedskopi fra før importen. Fjern filer, der er blevet oprettet.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Modulet har ingen eksempelfil med tilladelser; dets tilladelser er ikke ændret.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Ugyldige tilladelsesrækker sprunget over: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Tabellerne blev ændret uden en transaktion, fordi %s: en fejl kunne ikke være rullet tilbage.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Eksempelfilen med tilladelser indeholder tildelinger for mere end ét modul, så den blev sprunget over; modulets tilladelser er ikke ændret.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'De fremmednøgler, der refererer til %s, kunne ikke læses fuldt ud. Kontrollér, om sletning af rækker har påvirket andre tabeller.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Eksempelfilen med tilladelser indeholder ingen gyldig tildeling, så den blev sprunget over; modulets tilladelser er ikke ændret.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Nogle bloktilladelser blev gemt, og andre kunne ikke gemmes; de blokke har beholdt deres tidligere tilladelser. Kontrollér blokkens tilladelser.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Blokken blev slettet, men dens tilladelser kunne ikke fjernes. Kontrollér blokkens tilladelser.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'En webmaster skal eksportere den refererede fil %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Filnavnet eller filtypen i %s er ikke tilladt. Ret referencen, før du eksporterer.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Filen mangler på %s. Læg filen der, eller slet den post, der henviser til den, og eksportér derefter igen.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Filen %s peger uden for modulets uploadmappe. Læg den inde i den mappe.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Filen eller uploadmappen for %s er et link. Brug en almindelig fil og mappe.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Eksportdestinationen for %s er usikker. Kontrollér eksempelmappen og dens links.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Kan ikke oprette eksportmappen for %s. Kontrollér mappens tilladelser og den ledige plads.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Kan ikke læse eller kopiere %s. Kontrollér filens tilladelser og den ledige plads.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Kontrolsummen for %s ændrede sig under eksporten. Vent, til filopdateringerne er færdige, og prøv igen.');
