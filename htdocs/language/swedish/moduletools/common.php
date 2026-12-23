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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Stöd för GD-biblioteket: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'GD-bibliotekets version: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Inaktiverat</span> (inga miniatyrbilder tillgängliga)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Aktiverat</span> (miniatyrbilder tillgängliga)');
$define('_CO_MTOOLS_IMAGEINFO', 'Serverstatus');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Största tillåtna POST-storlek (direktivet post_max_size i php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Största tillåtna uppladdningsstorlek (direktivet upload_max_filesize i php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Minnesgräns (direktivet memory_limit i php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Downloads metaversion:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>AV</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>PÅ</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Serversökväg till XOOPS rotkatalog: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Status för uppladdningar till servern: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Information hämtad från PHP:s ini-fil:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Obs. Uppladdningssökvägen *MÅSTE* innehålla den fullständiga serversökvägen till din uppladdningsmapp.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Skriv ut</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Skapa PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Uppdateringen misslyckades - kunde inte byta namn på fältet \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Uppdateringen misslyckades - kunde inte lägga till nya fält');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Uppdateringen misslyckades - kunde inte byta namn på tabellen \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Kunde inte skapa kolumnen i databasen : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Den här modulen kräver XOOPS %s+ (%s är installerad)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Den här modulen kräver PHP version %s+ (%s är installerad)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Kunde inte ta bort taggar från modulen Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Uppladdningsmapparna har raderats');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Kunde inte radera katalogen %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Kunde inte radera %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Kunde inte läsa in insticksprogrammet');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Tillbaka till administrationen av ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Översikt');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Ansvarsfriskrivning');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licens');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Support');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Generera testdata');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Antal poster');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Språk');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Slumpfrö (valfritt)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Lägg till');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Ersätt');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'ingen textgenerator för det här språket');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Ogiltiga genereringsalternativ.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Ogiltigt eller utgånget formulär. Öppna formuläret igen.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Ersätt raderar alla befintliga rader i dessa tabeller.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Dessa skrivningar kan inte ångras.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Bekräfta ersättning');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Genererade %d rader med slumpfröet %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Inga rader ändrades. Kunde inte kopiera exempeluppladdningarna till %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Kontrollera dessa slutförda filskrivningar mot säkerhetskopian från före importen och återställ dem vid behov: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Datauppsättning');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'rader');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Importera exempeldata');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Exportera tabeller till YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Exporter sparas i en offentlig mapp i modulen och bör endast innehålla exempeldata.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Exportetikett (valfritt)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Radera den här datauppsättningen');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Ogiltigt eller utgånget formulär. Öppna formuläret igen.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Endast en lokal export kan raderas.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Radera %s och dess egna uppladdningar?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Importera %s? Detta raderar ALL aktuell moduldata. Ändringar i MyISAM kan inte ångras.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Exemplet använder modulversion %s. Den installerade versionen är %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Den här uppsättningen har inga uppladdningar. Refererade filer kan saknas.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Bekräfta');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Datauppsättningen har tagits bort.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Försök igen att radera');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Importera exempeldata (raderar ALL aktuell data)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Är du säker på att du vill importera exempeldata? (ALL aktuell data raderas)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Exempeldata har importerats');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Raderna med exempeldata importerades, men dessa mappar kunde inte kopieras (kopiering av filer kräver en webbmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Exportera tabeller till YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tabellerna har exporterats till YAML');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Rensa exempeldata');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Exempeldata har rensats');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Är du säker på att du vill rensa exempeldata? (ALL aktuell data raderas)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Exportera databasschemat till YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Databasschemat har exporterats till YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'FEL: Exporten av databasschemat till YAML misslyckades');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Visa knappen för exempeldata?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Om du väljer Ja visas knappen "Lägg till exempeldata" för administratören. Standardvärdet är Ja vid första installationen.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Dölj importknapparna');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Visa importknapparna');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Importen av exempeldata misslyckades');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Bekräfta');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Bläddra bland objekt i bokstavsordning</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Övrigt');
$define('_CO_MTOOLS_' . 'ALL', 'Alla');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Åtkomsträttigheter');
$define('_CO_MTOOLS_' . 'ACTION', 'Åtgärd');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Aktiva rättigheter');
$define('_CO_MTOOLS_' . 'BADMIN', 'Blockadministration');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Beskrivning');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Mitten i centrum');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Mitten till vänster');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Mitten till höger');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Vänster');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Höger');
$define('_CO_MTOOLS_' . 'SIDE', 'Justering');
$define('_CO_MTOOLS_' . 'TITLE', 'Titel');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Synlig');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Synlig i');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Vikt');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Behörigheter');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Blockadministration');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Administration av block och grupper');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Hantera');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Lägg till ett nytt block');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Redigera ett block');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Klona ett block');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Administratörsgrupper');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Cachetid');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Blockadministration');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Uppdateringen lyckades');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Mallhantering');
$define('_CO_MTOOLS_' . 'GENERATE', 'Generera');
$define('_CO_MTOOLS_' . 'FILENAME', 'Filnamn');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrera');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Mappen "%s" finns');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Mappen "%s" finns inte. Skapa den angivna mappen med CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Visa knappen för utvecklingsverktyg?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Om du väljer Ja visas fliken "Migrera" och andra utvecklingsverktyg för administratören.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Återkoppling');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Databasen har migrerats till det aktuella schemat.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Varning! Detta är endast avsett för utvecklare. Bekräfta att schemafilen ska skrivas från den aktuella databasen.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Den aktuella schemafilen har skrivits');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Ny version: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Tillgänglig</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Inte tillgänglig</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Bör ha behörigheten ( %d ), men har ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Skapa mapp');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Ange behörigheten');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Katalogen har skapats');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Katalogen kan inte skapas');
$define('_CO_MTOOLS_' . 'PERMSET', 'Behörigheten har angetts');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Behörigheten kan inte anges');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Filen har kopierats');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Filen kan inte kopieras');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Konfiguration av EXTERNA bilder');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Bildens visningsbredd');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Visningsbredd för bilden');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Bildens visningshöjd');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Visningshöjd för bilden');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Konfiguration av EXTERNA bilder ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Sökväg för bilduppladdning');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Sökväg för uppladdning av bilder');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Bildfilens storlek (i byte)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Största tillåtna storlek för bildfilen (i byte)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Modulstatistik');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Kategorier:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Objekt');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Ej publicerade');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Publicerade');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Avvisade');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Väntar på granskning');

$define('_CO_MTOOLS_ERROR403', 'Du har inte behörighet att visa den här sidan!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Antal tecken som det långa textfältet kortas till');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Ange det största antal tecken som långa textfält kortas till');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Är du säker på att du vill radera det här blocket?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Klona');
$define('_CO_MTOOLS_CLONE_DSC', 'Det har aldrig varit så enkelt att klona en modul! Skriv bara in det namn du vill ha och tryck på skicka-knappen!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Klona %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Välj ett namn för den nya modulen');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Använd inte specialtecken! <br>Välj inte ett modulkatalognamn eller ett databastabellnamn som redan finns!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'FEL: Ogiltigt modulnamn, försök med ett annat!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'FEL: Modulnamnet är redan upptaget, försök med ett annat!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Grattis! %s har skapats!<br>Du kanske vill göra ändringar i språkfilerna.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Observera att den nya modulens logotyp inte kunde skapas. Överväg att ändra assets/images/logo_module.png manuellt!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Tyvärr kunde den nya klonen inte skapas. Du kan behöva ge mappen \'modules\' tillfälliga skrivrättigheter (CHMOD 777) och försöka igen.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Generera Schema-märkning med JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Märk upp din modul med strukturerade data så att sökmotorer lättare förstår innehållet på din webbsida');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Kodförrådet hittades inte: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Den släppta versionen hittades inte: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Kunde inte byta namn på uppladdningsmappen, byt namn manuellt');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF för XOOPS är inte installerat i /class/libraries/vendor/tecnickcom/tcpdf/ <br> Läs /docs/readme.txt eller klicka på fliken Hjälp för att se hur du skaffar det!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Exporten misslyckades och ingenting exporterades: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Export av databasschemat är inte tillgänglig.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Blockbehörigheterna kunde inte sparas och de tidigare behörigheterna kunde inte återställas. Kontrollera blockbehörigheterna.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Blockbehörigheterna kunde inte sparas; de tidigare behörigheterna behölls.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Genomförda tabeller: %s. Slutförda filskrivningar: %s. Försök kopiera de misslyckade mapparna igen, eller återställ angivna data och filer från säkerhetskopian från före importen. Ta bort nyskapade filer.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Modulen har ingen exempelfil för behörigheter; dess behörigheter lämnades oförändrade.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Ogiltiga behörighetsrader som hoppades över: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Tabellerna ändrades utan transaktion, eftersom %s: ett fel hade inte kunnat ångras.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Exempelfilen för behörigheter innehåller tilldelningar för mer än en modul och hoppades därför över; modulens behörigheter lämnades oförändrade.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'De främmande nycklar som refererar till %s kunde inte läsas i sin helhet. Kontrollera om radering av rader påverkade andra tabeller.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Exempelfilen för behörigheter innehåller ingen giltig tilldelning och hoppades därför över; modulens behörigheter lämnades oförändrade.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Vissa blockbehörigheter sparades och andra kunde inte sparas; de blocken behöll sina tidigare behörigheter. Kontrollera blockbehörigheterna.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Blocket raderades, men dess behörigheter kunde inte tas bort. Kontrollera blockbehörigheterna.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'En webbmaster måste exportera den refererade filen %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Filnamnet eller filändelsen i %s är inte tillåten. Rätta referensen före export.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Fil saknas på %s. Lägg filen där eller radera posten som refererar till den, och exportera sedan igen.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Filen %s pekar utanför modulens uppladdningsmapp. Lägg den i den mappen.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Filen eller uppladdningsmappen för %s är en länk. Använd en vanlig fil och mapp.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Exportmålet för %s är inte säkert. Kontrollera exempelkatalogen och dess länkar.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Kan inte skapa exportmappen för %s. Kontrollera katalogbehörigheterna och det lediga utrymmet.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Kan inte läsa eller kopiera %s. Kontrollera filbehörigheterna och det lediga utrymmet.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Kontrollsumman för %s ändrades under exporten. Vänta tills filuppdateringarna är klara och försök igen.');
