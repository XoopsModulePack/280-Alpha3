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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Ondersteuning voor de GD-bibliotheek: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Versie van de GD-bibliotheek: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Uitgeschakeld</span> (Geen miniaturen beschikbaar)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Ingeschakeld</span> (Miniaturen beschikbaar)');
$define('_CO_MTOOLS_IMAGEINFO', 'Serverstatus');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Maximaal toegestane POST-grootte (richtlijn post_max_size in php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Maximaal toegestane uploadgrootte (richtlijn upload_max_filesize in php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Geheugenlimiet (richtlijn memory_limit in php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Metaversie van downloads:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>UIT</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>AAN</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Serverpad naar de XOOPS-hoofdmap: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Status van uploads naar de server: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Informatie uit het PHP ini-bestand:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Let op. Het uploadpad *MOET* het volledige serverpad van uw uploadmap bevatten.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Afdrukken</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>PDF maken</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Bijwerken mislukt - veld \'%s\' kon niet worden hernoemd');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Bijwerken mislukt - nieuwe velden konden niet worden toegevoegd');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Bijwerken mislukt - tabel \'%s\' kon niet worden hernoemd');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Kan geen kolom in de database aanmaken: %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Deze module vereist XOOPS %s+ (%s geïnstalleerd)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Deze module vereist PHP-versie %s+ (%s geïnstalleerd)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Kan de tags niet uit de Tag-module verwijderen');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'De uploadmappen zijn verwijderd');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Kan de map %s niet verwijderen');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Kan %s niet verwijderen');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Kan de plug-in niet laden');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Terug naar het beheer van ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Overzicht');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Disclaimer');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licentie');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Ondersteuning');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Testgegevens genereren');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Aantal records');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Taal');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Seed (optioneel)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Toevoegen');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Vervangen');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'geen tekstgenerator voor deze taal');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Ongeldige generatieopties.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Ongeldig of verlopen formulier. Open het formulier opnieuw.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Vervangen verwijdert alle bestaande rijen in deze tabellen.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Deze schrijfacties kunnen niet worden teruggedraaid.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Vervanging bevestigen');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '%d rijen gegenereerd met seed %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Er zijn geen rijen gewijzigd. Kan de voorbeelduploads niet naar %s kopiëren.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Vergelijk deze voltooide bestandsschrijfacties met uw back-up van vóór de import en herstel ze zo nodig: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Gegevensset');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'rijen');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Voorbeeldgegevens importeren');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Tabellen naar YAML exporteren');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Exports worden opgeslagen in een openbare map van de module en mogen alleen voorbeeldgegevens bevatten.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Label van de export (optioneel)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Deze gegevensset verwijderen');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Ongeldig of verlopen formulier. Open het formulier opnieuw.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Alleen een lokale export kan worden verwijderd.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', '%s en de bijbehorende uploads verwijderen?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', '%s importeren? Hierdoor worden ALLE huidige modulegegevens verwijderd. Wijzigingen in MyISAM kunnen niet worden teruggedraaid.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Het voorbeeld gebruikt moduleversie %s. De geïnstalleerde versie is %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Deze set heeft geen uploads. Mogelijk ontbreken bestanden waarnaar wordt verwezen.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Bevestigen');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Gegevensset verwijderd.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Verwijderen opnieuw proberen van');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Voorbeeldgegevens importeren (verwijdert ALLE huidige gegevens)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Weet u zeker dat u de voorbeeldgegevens wilt importeren? (ALLE huidige gegevens worden verwijderd)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Voorbeeldgegevens zijn geïmporteerd');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'De rijen met voorbeeldgegevens zijn geïmporteerd, maar deze mappen konden niet worden gekopieerd (voor het kopiëren van bestanden is een webmaster nodig): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Tabellen naar YAML exporteren');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tabellen zijn naar YAML geëxporteerd');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Voorbeeldgegevens wissen');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'De voorbeeldgegevens zijn gewist');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Weet u zeker dat u de voorbeeldgegevens wilt wissen? (ALLE huidige gegevens worden verwijderd)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Databaseschema naar YAML exporteren');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Het databaseschema is naar YAML geëxporteerd');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'FOUT: exporteren van het databaseschema naar YAML is mislukt');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Knop voor voorbeeldgegevens tonen?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Indien ja, is de knop "Voorbeeldgegevens toevoegen" zichtbaar voor de beheerder. Bij de eerste installatie is de standaardwaarde Ja.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Importknoppen verbergen');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Importknoppen tonen');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Importeren van voorbeeldgegevens is mislukt');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Bevestigen');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Items alfabetisch doorbladeren</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Overige');
$define('_CO_MTOOLS_' . 'ALL', 'Alles');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Toegangsrechten');
$define('_CO_MTOOLS_' . 'ACTION', 'Actie');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Actieve rechten');
$define('_CO_MTOOLS_' . 'BADMIN', 'Blokbeheer');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Beschrijving');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Midden midden');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Midden links');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Midden rechts');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Links');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Rechts');
$define('_CO_MTOOLS_' . 'SIDE', 'Uitlijning');
$define('_CO_MTOOLS_' . 'TITLE', 'Titel');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Zichtbaar');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Zichtbaar in');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Gewicht');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Machtigingen');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Blokkenbeheer');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Beheer van blokken/groepen');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Beheren');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Nieuw blok toevoegen');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Een blok bewerken');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Een blok klonen');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Beheerdersgroepen');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Cachetijd');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Blokkenbeheer');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Bijwerken geslaagd');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Sjabloonbeheer');
$define('_CO_MTOOLS_' . 'GENERATE', 'Genereren');
$define('_CO_MTOOLS_' . 'FILENAME', 'Bestandsnaam');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migreren');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Map "%s" bestaat');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Map "%s" bestaat niet. Maak de opgegeven map aan met CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Knop voor ontwikkelhulpmiddelen tonen?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Indien ja, zijn het tabblad "Migreren" en andere ontwikkelhulpmiddelen zichtbaar voor de beheerder.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Feedback');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Database naar het huidige schema gemigreerd.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Waarschuwing! Dit is alleen bedoeld voor ontwikkelaars. Bevestig dat het schemabestand op basis van de huidige database moet worden geschreven.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Huidig schemabestand geschreven');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Nieuwe versie: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Beschikbaar</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Niet beschikbaar</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Zou de machtiging ( %d ) moeten hebben, maar heeft ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Map maken');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Machtiging instellen');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'De map is aangemaakt');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'De map kan niet worden aangemaakt');
$define('_CO_MTOOLS_' . 'PERMSET', 'De machtiging is ingesteld');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'De machtiging kan niet worden ingesteld');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Het bestand is gekopieerd');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Het bestand kan niet worden gekopieerd');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Configuratie van EXTERNE afbeeldingen');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Weergavebreedte van afbeelding');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Weergavebreedte voor de afbeelding');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Weergavehoogte van afbeelding');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Weergavehoogte voor de afbeelding');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Configuratie van EXTERNE afbeeldingen ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Uploadpad voor afbeeldingen');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Pad voor het uploaden van afbeeldingen');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Bestandsgrootte van afbeelding (in bytes)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','De maximale bestandsgrootte van de afbeelding (in bytes)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Modulestatistieken');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Categorieën:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Items');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Niet geplaatst');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Geplaatst');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Afgewezen');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Ingezonden');

$define('_CO_MTOOLS_ERROR403', 'U mag deze pagina niet bekijken!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Aantal tekens waarop het lange tekstveld wordt ingekort');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Stel het maximale aantal tekens in waarop de lange tekstvelden worden ingekort');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Weet u zeker dat u dit blok wilt verwijderen?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Klonen');
$define('_CO_MTOOLS_CLONE_DSC', 'Een module klonen was nog nooit zo eenvoudig! Typ gewoon de gewenste naam in en klik op de verzendknop!');
$define('_CO_MTOOLS_CLONE_TITLE', '%s klonen');
$define('_CO_MTOOLS_CLONE_NAME', 'Kies een naam voor de nieuwe module');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Gebruik geen speciale tekens! <br>Kies geen bestaande mapnaam van een module of bestaande tabelnaam in de database!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'FOUT: ongeldige modulenaam, probeer een andere!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'FOUT: modulenaam is al in gebruik, probeer een andere!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Gefeliciteerd! %s is aangemaakt!<br>Mogelijk wilt u nog wijzigingen aanbrengen in de taalbestanden.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Let op, het nieuwe modulelogo kon niet worden aangemaakt. Overweeg assets/images/logo_module.png handmatig aan te passen!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Sorry, het maken van de nieuwe kloon is mislukt. Mogelijk moet u tijdelijk schrijfrechten (CHMOD 777) instellen voor de map \'modules\' en het opnieuw proberen.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Schema-markup genereren met JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Voorzie uw module van gestructureerde gegevens, zodat zoekmachines de inhoud van uw webpagina beter begrijpen');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Repository niet gevonden: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Uitgebrachte versie niet gevonden: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Kan de uploadmap niet hernoemen, hernoem deze handmatig');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF voor XOOPS is niet geïnstalleerd in /class/libraries/vendor/tecnickcom/tcpdf/ <br> Lees /docs/readme.txt of klik op het tabblad Hulp om te zien hoe u het kunt verkrijgen!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'De export is mislukt en er is niets geëxporteerd: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Het exporteren van het databaseschema is niet beschikbaar.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'De blokmachtigingen konden niet worden opgeslagen en de vorige machtigingen konden niet worden hersteld. Controleer de blokmachtigingen.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'De blokmachtigingen konden niet worden opgeslagen; de vorige machtigingen zijn behouden.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Doorgevoerde tabellen: %s. Voltooide bestandsschrijfacties: %s. Probeer de mislukte mappen opnieuw te kopiëren, of herstel de vermelde gegevens en bestanden uit uw back-up van vóór de import. Verwijder de bestanden die nieuw zijn aangemaakt.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'De module heeft geen voorbeeldbestand met machtigingen; haar machtigingen zijn ongewijzigd gelaten.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Ongeldige machtigingsrijen overgeslagen: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'De tabellen zijn zonder transactie gewijzigd, omdat %s: een fout had niet kunnen worden teruggedraaid.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Het voorbeeldbestand met machtigingen bevat toekenningen van meer dan één module en is daarom overgeslagen; de machtigingen van de module zijn ongewijzigd gelaten.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'De refererende sleutels die naar %s verwijzen, konden niet volledig worden gelezen. Controleer of het verwijderen van rijen gevolgen heeft gehad voor andere tabellen.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Het voorbeeldbestand met machtigingen bevat geen geldige toekenning en is daarom overgeslagen; de machtigingen van de module zijn ongewijzigd gelaten.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Sommige blokmachtigingen zijn opgeslagen en andere konden niet worden opgeslagen; die blokken hebben hun vorige machtigingen behouden. Controleer de blokmachtigingen.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Het blok is verwijderd, maar de machtigingen ervan konden niet worden verwijderd. Controleer de blokmachtigingen.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Een webmaster moet het bestand waarnaar wordt verwezen exporteren: %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'De bestandsnaam of extensie in %s is niet toegestaan. Corrigeer de verwijzing voordat u exporteert.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Bestand ontbreekt op %s. Plaats het bestand daar of verwijder het record dat ernaar verwijst en exporteer opnieuw.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Het bestand %s verwijst naar een locatie buiten de uploadmap van de module. Plaats het in die map.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Het bestand of de uploadmap voor %s is een koppeling. Gebruik een gewoon bestand en een gewone map.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'De exportbestemming voor %s is niet veilig. Controleer de voorbeeldmap en de koppelingen daarin.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Kan de exportmap voor %s niet aanmaken. Controleer de mapmachtigingen en de beschikbare ruimte.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Kan %s niet lezen of kopiëren. Controleer de bestandsmachtigingen en de beschikbare ruimte.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'De controlesom van %s is tijdens het exporteren gewijzigd. Wacht tot de bestandsupdates zijn voltooid en probeer het opnieuw.');
