<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s wurde aktualisiert, sodass Apache 2.4 den Zugriff darauf genauso verweigert wie Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '%s konnte nicht geschrieben werden. Die Datei verwendet noch die Syntax von Apache 2.2, auf die Apache 2.4 mit einem Serverfehler antwortet, anstatt den Zugriff zu verweigern. Ersetzen Sie sie durch xoops_data/.htaccess aus dieser Version.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Die veraltete Ressource %s konnte nicht entfernt werden. Entfernen Sie sie manuell oder korrigieren Sie die Verzeichnisberechtigungen und versuchen Sie es erneut.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', '%s konnte nicht überprüft werden. Prüfen Sie die Datei- und Verzeichnisberechtigungen und versuchen Sie es erneut.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Nicht verwendete Bootstrap-Dateien der Themes archivieren');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Optionale Bereinigung für xBootstrap5 und xSwatch5. Wählen Sie dies nur, wenn Ihre Templates und benutzerdefinierten Seiten Bootstrap nicht mehr aus den Theme-Ordnern laden. Erkannte Standarddateien werden in einen Wiederherstellungsordner unter xoops_data verschoben. Klicken Sie auf Weiter, um sie an ihrem Platz zu belassen.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Wiederherstellungsordner: %s. Um eine archivierte Datei wiederherzustellen, kopieren Sie sie zurück in den entsprechenden Theme-Pfad.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '%s konnte nicht sicher archiviert werden. Prüfen Sie, ob xoops_data und das Theme-Verzeichnis beschreibbar sind und Hardlinks im selben Dateisystem unterstützen.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Die Bereinigung von %s konnte nicht abgeschlossen werden. Prüfen Sie den erhaltenen Eintrag unter %s, bevor Sie ihn manuell wiederherstellen.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Die Indizes von %1$s konnten nicht aus information_schema gelesen werden, daher konnte der Index zum Entfernen abgelaufener Anmelde-Token weder geprüft noch hinzugefügt werden. Prüfen Sie das Datenbank-Fehlerprotokoll und ob der Datenbankbenutzer Rechte auf dieser Tabelle hat, und versuchen Sie es erneut; das Upgrade kann erst abgeschlossen werden, wenn die Indizes gelesen werden können, auch wenn Sie den Index selbst hinzufügen (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Der Index zum Entfernen abgelaufener Anmelde-Token konnte nicht zu %1$s hinzugefügt werden. Fügen Sie ihn selbst hinzu und versuchen Sie es erneut: %2$s');
