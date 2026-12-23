<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS Smarty 5-gereedheid');
define('_XOOPS_SMARTY5_BADTOKEN', 'Beveiligingstoken komt niet overeen — het verzoek is genegeerd. Scan opnieuw en probeer het nog eens.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Er zijn geen templates gescand — de map of extensie was ongeldig. Er is niets vastgelegd; corrigeer dit en scan opnieuw.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Smarty 5-gereedheid — Scanresultaten');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Regel');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Niveau');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Overeenkomst');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Bestand');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Aantal reparaties');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Niet schrijfbaar — herstel de bestandsrechten voor automatische reparatie.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Toekomstbestendig — kan automatisch worden hersteld (geldig in Smarty 4 en 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4-blokkade — wordt niet gecompileerd. Verplaats de PHP-logica naar de modulecontroller en geef het resultaat door met assign(), of registreer een plug-in.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Mogelijk letterlijke opmaak (bijv. inline JS/ASP) — controleer; niet automatisch hersteld.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Handmatige aanpassing vereist vóór Smarty 5 — niet automatisch hersteld.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Samenvatting Smarty 5-gereedheid');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Gecontroleerde bestanden');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4-blokkades (moeten worden opgelost)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Toekomstbestendig (automatisch te herstellen)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Handmatige aanpassing (inplannen voor Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Smarty 5-gereedheid — Toegepaste reparaties');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Back-up');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Opties voor opnieuw scannen');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Scan uitvoeren');
define('_XOOPS_SMARTY5_SCANNER_END', 'Scan beëindigen / doorgaan');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Scanmodus');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (vereisten 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Smarty 5-gereedheid');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Beide (aanbevolen)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Vink «Ja» aan en voer de scan uit om de toekomstbestendige automatische reparaties toe te passen (blokovererving en date_format). Door de gebruiker aangepaste templates worden eerst opgeslagen als *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Voer de Smarty 5-gereedheidsscan uit voordat u doorgaat met de upgrade.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'De upgrade kan niet starten zolang templates tags bevatten die niet met Smarty 4 compatibel zijn en niet worden weergegeven.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'De volgende templates bevatten &lt;{php}&gt; / &lt;{include_php}&gt;-tags die in Smarty 4 zijn verwijderd:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Verplaats de PHP-logica naar de modulecontroller en geef het resultaat met assign() door aan de template, of registreer een Smarty-plug-in. Scan daarna opnieuw.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Opnieuw scannen');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Ik begrijp dat de hierboven vermelde templates tags bevatten die niet met Smarty 4 compatibel zijn en niet worden weergegeven, en ik kies ervoor toch door te gaan.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Toch doorgaan ondanks blokkades');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Geen blokkades gevonden — u kunt doorgaan met de upgrade.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Uw templates voorbereiden op Smarty 5</h3>

<p>XOOPS 2.7.x draait op <strong>Smarty 4</strong>. Deze gereedheidsscan houdt uw site vandaag werkend op Smarty 4 en bereidt hem tegelijk voor op een toekomstige Smarty 5-engine, zonder onaangename verrassingen later:</p>
<ul>
<li><strong>Blokkades</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) worden in rood gemeld — ze moeten worden verwijderd voordat de upgrade kan starten.</li>
<li><strong>Toekomstbestendige</strong> items (blokovererving, <code>date_format</code>) worden op verzoek automatisch hersteld — eerst met een back-up, met identieke uitvoer onder Smarty 4.</li>
<li>Items die <strong>handmatige aanpassing</strong> vereisen (<code>{insert}</code>, <code>{make_nocache}</code>, lokale datumnotaties, native modifiers) worden gemeld zodat u ze kunt inplannen — nooit stilzwijgend herschreven.</li>
</ul>
EOT,
);
