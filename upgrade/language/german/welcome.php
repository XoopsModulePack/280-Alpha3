<?php

// _LANGCODE: de
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS Upgrader</h2>

<p>
<em>Upgrade</em> wird diese XOOPS-Installation untersuchen und alle erforderlichen Patches anwenden, um sie kompatibel zu machen 
mit dem neuen XOOPS-Code. Patches können Datenbankänderungen umfassen und Standardeinstellungen für neue hinzufügen
Konfigurationselemente, Datei- und Datenaktualisierungen und mehr.
Der Assistent prüft jeden Schritt anhand des aktuellen Zustands Ihrer Website, sodass bei einem Schritt einer früheren Version möglicherweise noch Arbeit anfällt.
<p>
Nach jedem Patch meldet der Upgrader den Status und wartet darauf, dass Ihre Eingaben fortgesetzt werden. Am
Am Ende des Upgrades geht die Kontrolle an die Systemmodul-Update-Funktion über.

<div class="alert alert-warning">
Vergessen Sie nach Abschluss des Upgrades nicht Folgendes:
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> Löschen Sie den Upgrade-Ordner</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> Aktualisieren Sie alle geänderten Module</li>
</div>

EOT,
);

// ---- scaffolded for [german] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'Ich habe eine aktuelle Sicherung der Datenbank, der mainfile.php und des Ordners xoops_data und weiß, wie ich sie wiederherstelle.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'Die Patches verändern die Datenbank und die Dateien direkt und können von hier aus nicht rückgängig gemacht werden. Erstellen Sie zuerst eine Sicherung und setzen Sie dann das Häkchen unten, um fortzufahren.');
