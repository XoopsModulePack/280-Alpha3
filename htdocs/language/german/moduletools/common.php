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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Unterstützung der GD-Bibliothek: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Version der GD-Bibliothek: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Deaktiviert</span> (Keine Vorschaubilder verfügbar)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Aktiviert</span> (Vorschaubilder verfügbar)');
$define('_CO_MTOOLS_IMAGEINFO', 'Serverstatus');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Maximal zulässige POST-Größe (Direktive post_max_size in php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Maximal zulässige Upload-Größe (Direktive upload_max_filesize in php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Speicherlimit (Direktive memory_limit in php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Metaversion der Downloads:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>AUS</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>EIN</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Serverpfad zum XOOPS-Stammverzeichnis: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Status der Uploads auf den Server: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Angaben aus der PHP-ini-Datei:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Hinweis. Der Upload-Pfad *MUSS* den vollständigen Serverpfad Ihres Upload-Ordners enthalten.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Drucken</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>PDF erstellen</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Aktualisierung fehlgeschlagen - Feld \'%s\' konnte nicht umbenannt werden');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Aktualisierung fehlgeschlagen - neue Felder konnten nicht hinzugefügt werden');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Aktualisierung fehlgeschlagen - Tabelle \'%s\' konnte nicht umbenannt werden');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Spalte konnte in der Datenbank nicht angelegt werden: %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Dieses Modul benötigt XOOPS %s+ (%s installiert)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Dieses Modul benötigt die PHP-Version %s+ (%s installiert)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Die Schlagwörter konnten nicht aus dem Modul Tag entfernt werden');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Die Upload-Ordner wurden gelöscht');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Verzeichnis %s konnte nicht gelöscht werden');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', '%s konnte nicht gelöscht werden');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Plugin konnte nicht geladen werden');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Zurück zur Administration von ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Übersicht');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Haftungsausschluss');
$define('_CO_MTOOLS_' . 'LICENSE', 'Lizenz');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Support');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Testdaten erzeugen');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Anzahl der Datensätze');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Sprache');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Seed (optional)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Hinzufügen');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Ersetzen');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'kein Textgenerator für diese Sprache');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Ungültige Optionen für die Erzeugung.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Ungültiges oder abgelaufenes Formular. Öffnen Sie das Formular erneut.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Ersetzen löscht alle vorhandenen Zeilen in diesen Tabellen.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Diese Schreibvorgänge können nicht rückgängig gemacht werden.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Ersetzen bestätigen');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '%d Zeilen mit dem Seed %d erzeugt.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Es wurden keine Zeilen geändert. Die Beispiel-Uploads konnten nicht nach %s kopiert werden.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Vergleichen Sie diese abgeschlossenen Dateischreibvorgänge mit Ihrer Sicherung von vor dem Import und stellen Sie sie bei Bedarf wieder her: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Datensatzpaket');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'Zeilen');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Beispieldaten importieren');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Tabellen nach YAML exportieren');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Exporte werden in einem öffentlichen Ordner des Moduls gespeichert und sollten nur Beispieldaten enthalten.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Bezeichnung des Exports (optional)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Dieses Datensatzpaket löschen');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Ungültiges oder abgelaufenes Formular. Öffnen Sie das Formular erneut.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Nur ein lokaler Export kann gelöscht werden.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', '%s und die zugehörigen Uploads löschen?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', '%s importieren? Dadurch werden ALLE aktuellen Moduldaten gelöscht. Änderungen an MyISAM können nicht rückgängig gemacht werden.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Das Beispiel verwendet die Modulversion %s. Installiert ist Version %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Dieses Paket enthält keine Uploads. Referenzierte Dateien fehlen möglicherweise.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Bestätigen');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Datensatzpaket entfernt.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Löschen erneut versuchen für');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Beispieldaten importieren (löscht ALLE aktuellen Daten)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Sind Sie sicher, dass Sie die Beispieldaten importieren möchten? (ALLE aktuellen Daten werden gelöscht)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Beispieldaten wurden erfolgreich importiert');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Die Zeilen der Beispieldaten wurden importiert, aber diese Ordner konnten nicht kopiert werden (das Kopieren von Dateien erfordert einen Webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Tabellen nach YAML exportieren');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tabellen wurden erfolgreich nach YAML exportiert');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Beispieldaten leeren');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Die Beispieldaten wurden geleert');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Sind Sie sicher, dass Sie die Beispieldaten leeren möchten? (ALLE aktuellen Daten werden gelöscht)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Datenbankschema nach YAML exportieren');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Das Datenbankschema wurde erfolgreich nach YAML exportiert');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'FEHLER: Der Export des Datenbankschemas nach YAML ist fehlgeschlagen');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Schaltfläche für Beispieldaten anzeigen?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Bei Ja ist die Schaltfläche „Beispieldaten hinzufügen“ für den Administrator sichtbar. Bei der ersten Installation ist Ja voreingestellt.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Import-Schaltflächen ausblenden');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Import-Schaltflächen anzeigen');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Import der Beispieldaten fehlgeschlagen');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Bestätigen');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Einträge alphabetisch durchsuchen</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Sonstiges');
$define('_CO_MTOOLS_' . 'ALL', 'Alle');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Zugriffsrechte');
$define('_CO_MTOOLS_' . 'ACTION', 'Aktion');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Aktive Rechte');
$define('_CO_MTOOLS_' . 'BADMIN', 'Blockverwaltung');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Beschreibung');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Mitte Mitte');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Mitte links');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Mitte rechts');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Links');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Rechts');
$define('_CO_MTOOLS_' . 'SIDE', 'Ausrichtung');
$define('_CO_MTOOLS_' . 'TITLE', 'Titel');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Sichtbar');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Sichtbar in');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Gewichtung');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Berechtigungen');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Blöcke verwalten');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Verwaltung von Blöcken und Gruppen');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Verwalten');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Neuen Block hinzufügen');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Block bearbeiten');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Block klonen');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Admin-Gruppen');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Cache-Dauer');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Blöcke verwalten');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Aktualisierung erfolgreich');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Vorlagenverwaltung');
$define('_CO_MTOOLS_' . 'GENERATE', 'Erzeugen');
$define('_CO_MTOOLS_' . 'FILENAME', 'Dateiname');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrieren');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Ordner „%s“ ist vorhanden');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Ordner „%s“ ist nicht vorhanden. Legen Sie den angegebenen Ordner mit CHMOD 777 an.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Schaltfläche für Entwicklerwerkzeuge anzeigen?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Bei Ja sind der Reiter „Migrieren“ und andere Entwicklerwerkzeuge für den Administrator sichtbar.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Feedback');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Datenbank auf das aktuelle Schema migriert.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Warnung! Dies ist nur für Entwickler gedacht. Bestätigen Sie, dass die Schemadatei aus der aktuellen Datenbank geschrieben werden soll.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Aktuelle Schemadatei geschrieben');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Neue Version: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Verfügbar</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Nicht verfügbar</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Sollte die Berechtigung ( %d ) haben, hat aber ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Ordner anlegen');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Berechtigung setzen');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Das Verzeichnis wurde angelegt');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Das Verzeichnis kann nicht angelegt werden');
$define('_CO_MTOOLS_' . 'PERMSET', 'Die Berechtigung wurde gesetzt');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Die Berechtigung kann nicht gesetzt werden');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Die Datei wurde kopiert');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Die Datei kann nicht kopiert werden');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Konfiguration EXTERNER Bilder');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Anzeigebreite des Bildes');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Breite, in der das Bild angezeigt wird');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Anzeigehöhe des Bildes');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Höhe, in der das Bild angezeigt wird');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Konfiguration EXTERNER Bilder ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Upload-Pfad für Bilder');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Pfad zum Hochladen von Bildern');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Dateigröße des Bildes (in Byte)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Maximale Dateigröße der Bilddatei (in Byte)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Modulstatistik');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Kategorien:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Einträge');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Nicht veröffentlicht');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Veröffentlicht');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Abgelehnt');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Eingereicht');

$define('_CO_MTOOLS_ERROR403', 'Sie dürfen diese Seite nicht ansehen!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Zeichenzahl, auf die das lange Textfeld gekürzt wird');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Legen Sie die maximale Zeichenzahl fest, auf die die langen Textfelder gekürzt werden');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Sind Sie sicher, dass Sie diesen Block löschen möchten?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Klonen');
$define('_CO_MTOOLS_CLONE_DSC', 'Ein Modul zu klonen war noch nie so einfach! Geben Sie einfach den gewünschten Namen ein und klicken Sie auf die Schaltfläche zum Absenden!');
$define('_CO_MTOOLS_CLONE_TITLE', '%s klonen');
$define('_CO_MTOOLS_CLONE_NAME', 'Wählen Sie einen Namen für das neue Modul');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Verwenden Sie keine Sonderzeichen! <br>Wählen Sie keinen bereits vorhandenen Verzeichnisnamen eines Moduls oder Tabellennamen der Datenbank!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'FEHLER: Ungültiger Modulname, bitte versuchen Sie einen anderen!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'FEHLER: Der Modulname ist bereits vergeben, bitte versuchen Sie einen anderen!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Herzlichen Glückwunsch! %s wurde erfolgreich erstellt!<br>Vielleicht möchten Sie noch Änderungen an den Sprachdateien vornehmen.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Achtung, das neue Modullogo konnte nicht erstellt werden. Bitte passen Sie assets/images/logo_module.png gegebenenfalls manuell an!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Leider konnte der neue Klon nicht erstellt werden. Eventuell müssen Sie dem Ordner \'modules\' vorübergehend Schreibrechte (CHMOD 777) geben und es erneut versuchen.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Schema-Markup über JSON LD erzeugen');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Zeichnen Sie Ihr Modul mit strukturierten Daten aus, damit Suchmaschinen den Inhalt Ihrer Webseite besser verstehen');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Repository nicht gefunden: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Veröffentlichte Version nicht gefunden: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Upload-Ordner konnte nicht umbenannt werden, bitte benennen Sie ihn manuell um');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS ist nicht in /class/libraries/vendor/tecnickcom/tcpdf/ installiert <br> Bitte lesen Sie /docs/readme.txt oder klicken Sie auf den Reiter Hilfe, um zu erfahren, wie Sie es bekommen!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Der Export ist fehlgeschlagen und es wurde nichts exportiert: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Der Export des Datenbankschemas ist nicht verfügbar.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Die Blockberechtigungen konnten nicht gespeichert und die vorherigen Berechtigungen nicht wiederhergestellt werden. Prüfen Sie die Blockberechtigungen.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Die Blockberechtigungen konnten nicht gespeichert werden; die vorherigen Berechtigungen wurden beibehalten.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Übernommene Tabellen: %s. Abgeschlossene Dateischreibvorgänge: %s. Versuchen Sie erneut, die fehlgeschlagenen Ordner zu kopieren, oder stellen Sie die aufgeführten Daten und Dateien aus Ihrer Sicherung von vor dem Import wieder her. Entfernen Sie neu erstellte Dateien.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Das Modul hat keine Beispieldatei für Berechtigungen; seine Berechtigungen blieben unverändert.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Übersprungene ungültige Berechtigungszeilen: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Die Tabellen wurden ohne Transaktion geändert, weil %s: Ein Fehler hätte nicht rückgängig gemacht werden können.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Die Beispieldatei für Berechtigungen enthält Freigaben von mehr als einem Modul und wurde daher übersprungen; die Berechtigungen des Moduls blieben unverändert.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Die Fremdschlüssel, die auf %s verweisen, konnten nicht vollständig gelesen werden. Prüfen Sie, ob sich das Löschen von Zeilen auf andere Tabellen ausgewirkt hat.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Die Beispieldatei für Berechtigungen enthält keine gültige Freigabe und wurde daher übersprungen; die Berechtigungen des Moduls blieben unverändert.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Einige Blockberechtigungen wurden gespeichert, andere konnten nicht gespeichert werden; diese Blöcke haben ihre vorherigen Berechtigungen behalten. Prüfen Sie die Blockberechtigungen.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Der Block wurde gelöscht, aber seine Berechtigungen konnten nicht entfernt werden. Prüfen Sie die Blockberechtigungen.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Ein Webmaster muss die referenzierte Datei %s exportieren.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Der Dateiname oder die Dateiendung in %s ist nicht zulässig. Korrigieren Sie den Verweis vor dem Export.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Datei fehlt unter %s. Legen Sie die Datei dort ab oder löschen Sie den Datensatz, der darauf verweist, und exportieren Sie dann erneut.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Die Datei %s verweist auf einen Ort außerhalb des Upload-Ordners des Moduls. Legen Sie sie in diesen Ordner.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Die Datei oder der Upload-Ordner für %s ist eine Verknüpfung. Verwenden Sie eine normale Datei und einen normalen Ordner.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Das Exportziel für %s ist unsicher. Prüfen Sie das Beispielverzeichnis und seine Verknüpfungen.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Der Exportordner für %s kann nicht angelegt werden. Prüfen Sie die Verzeichnisberechtigungen und den verfügbaren Speicherplatz.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', '%s kann nicht gelesen oder kopiert werden. Prüfen Sie die Dateiberechtigungen und den verfügbaren Speicherplatz.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Die Prüfsumme von %s hat sich während des Exports geändert. Warten Sie, bis die Dateiaktualisierungen abgeschlossen sind, und versuchen Sie es erneut.');
