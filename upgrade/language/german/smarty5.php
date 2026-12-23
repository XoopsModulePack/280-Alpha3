<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS Smarty-5-Bereitschaft');
define('_XOOPS_SMARTY5_BADTOKEN', 'Sicherheits-Token stimmt nicht überein – die Anfrage wurde ignoriert. Bitte erneut scannen und noch einmal versuchen.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Es wurden keine Templates gescannt – das Verzeichnis oder die Erweiterung war ungültig. Nichts wurde aufgezeichnet; bitte korrigieren Sie die Angabe und scannen Sie erneut.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Smarty-5-Bereitschaft – Scan-Ergebnisse');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Regel');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Stufe');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Treffer');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Datei');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Anzahl Korrekturen');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Nicht beschreibbar – korrigieren Sie die Dateiberechtigungen für die automatische Reparatur.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Vorwärtskompatibel – kann automatisch korrigiert werden (gültig in Smarty 4 und 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty-4-Blocker – lässt sich nicht kompilieren. Verlagern Sie die PHP-Logik in den Modul-Controller und übergeben Sie das Ergebnis mit assign(), oder registrieren Sie ein Plugin.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Möglicherweise wörtliches Markup (z. B. Inline-JS/ASP) – prüfen; wird nicht automatisch korrigiert.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Manuelle Überarbeitung vor Smarty 5 erforderlich – wird nicht automatisch korrigiert.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Zusammenfassung der Smarty-5-Bereitschaft');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Geprüfte Dateien');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty-4-Blocker (müssen behoben werden)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Vorwärtskompatibel (automatisch korrigierbar)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Manuelle Überarbeitung (für Smarty 5 einplanen)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Smarty-5-Bereitschaft – Durchgeführte Reparaturen');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Sicherung');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Optionen für erneutes Scannen');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Scan starten');
define('_XOOPS_SMARTY5_SCANNER_END', 'Scan beenden / fortfahren');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Scan-Modus');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (Voraussetzungen für 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Smarty-5-Bereitschaft');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Beides (empfohlen)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Wählen Sie „Ja“ und starten Sie den Scan, um die vorwärtskompatiblen automatischen Korrekturen (Block-Vererbung und date_format) anzuwenden. Vom Benutzer angepasste Templates werden zuvor als *.preflight-bak gesichert.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Führen Sie den Smarty-5-Bereitschaftsscan aus, bevor Sie mit dem Upgrade fortfahren.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Das Upgrade kann nicht starten, solange Templates mit Smarty-4-inkompatiblen Tags enthalten sind, die nicht gerendert werden.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Die folgenden Templates enthalten &lt;{php}&gt;- / &lt;{include_php}&gt;-Tags, die in Smarty 4 entfernt wurden:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Verlagern Sie die PHP-Logik in den Modul-Controller und übergeben Sie das Ergebnis mit assign() an das Template, oder registrieren Sie ein Smarty-Plugin. Scannen Sie anschließend erneut.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Erneut scannen');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Mir ist bewusst, dass die oben aufgeführten Templates Smarty-4-inkompatible Tags enthalten, die nicht gerendert werden, und ich möchte trotzdem fortfahren.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Trotz Blockern fortfahren');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Keine Blocker gefunden – Sie können mit dem Upgrade fortfahren.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Ihre Templates auf Smarty 5 vorbereiten</h3>

<p>XOOPS 2.7.x läuft auf <strong>Smarty 4</strong>. Dieser Bereitschaftsscan hält Ihre Website heute unter Smarty 4 lauffähig und bereitet sie zugleich auf eine künftige Smarty-5-Engine vor – ohne spätere Überraschungen:</p>
<ul>
<li><strong>Blocker</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) werden rot gemeldet – sie müssen entfernt werden, bevor das Upgrade starten kann.</li>
<li><strong>Vorwärtskompatible</strong> Punkte (Block-Vererbung, <code>date_format</code>) werden auf Wunsch automatisch korrigiert – zuvor gesichert, identische Ausgabe unter Smarty 4.</li>
<li><strong>Manuell zu überarbeitende</strong> Punkte (<code>{insert}</code>, <code>{make_nocache}</code>, länderspezifische Datumsformate, native Modifikatoren) werden zur Planung gemeldet – niemals stillschweigend umgeschrieben.</li>
</ul>
EOT,
);
