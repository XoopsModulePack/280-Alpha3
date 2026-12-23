<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS Smarty 5-parathed');
define('_XOOPS_SMARTY5_BADTOKEN', 'Sikkerhedstoken stemmer ikke overens — anmodningen blev ignoreret. Scan igen, og prøv igen.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Ingen skabeloner blev scannet — mappen eller filtypen var ikke gyldig. Intet blev registreret; ret det, og scan igen.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Smarty 5-parathed — scanningsresultater');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Regel');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Niveau');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Match');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Fil');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Antal rettelser');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Ikke skrivbar — ret filrettighederne for at reparere automatisk.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Fremadkompatibel — kan rettes automatisk (gyldig i Smarty 4 og 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4-blokering — kan ikke kompileres. Flyt PHP-logikken til modulets controller og brug assign() på resultatet, eller registrer et plugin.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Mulig bogstavelig markup (f.eks. inline JS/ASP) — gennemgå; rettes ikke automatisk.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Manuelt omarbejde kræves før Smarty 5 — rettes ikke automatisk.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Oversigt over Smarty 5-parathed');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Kontrollerede filer');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4-blokeringer (skal rettes)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Fremadkompatible (kan rettes automatisk)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Manuelt omarbejde (planlæg til Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Smarty 5-parathed — udførte reparationer');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Sikkerhedskopi');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Indstillinger for ny scanning');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Kør scanning');
define('_XOOPS_SMARTY5_SCANNER_END', 'Afslut scanning / fortsæt');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Scanningstilstand');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (forudsætninger for 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Smarty 5-parathed');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Begge (anbefales)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Sæt kryds ved „Ja“, og vælg Kør scanning for at anvende de fremadkompatible automatiske rettelser (blokarv og date_format). Brugertilpassede skabeloner sikkerhedskopieres først til *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Kør Smarty 5-parathedsscanningen, før du fortsætter med opgraderingen.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Opgraderingen kan ikke starte, mens skabeloner indeholder Smarty 4-inkompatible tags, som ikke kan vises.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Følgende skabelon(er) indeholder tags af typen &lt;{php}&gt; / &lt;{include_php}&gt;, som er fjernet i Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Flyt PHP-logikken til modulets controller og brug assign() på resultatet i skabelonen, eller registrer et Smarty-plugin. Scan derefter igen.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Scan igen');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Jeg forstår, at de ovenfor anførte skabelon(er) indeholder Smarty 4-inkompatible tags, som ikke kan vises, og jeg vælger alligevel at fortsætte.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Fortsæt trods blokeringer');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Ingen blokeringer fundet — du kan fortsætte med opgraderingen.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Gør dine skabeloner klar til Smarty 5</h3>

<p>XOOPS 2.7.x kører på <strong>Smarty 4</strong>. Denne parathedsscanning holder dit websted kørende på Smarty 4 i dag og gør det samtidig klar til en kommende Smarty 5-motor, uden overraskelser senere:</p>
<ul>
<li><strong>Blokeringer</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) vises med rødt — de skal fjernes, før opgraderingen kan starte.</li>
<li><strong>Fremadkompatible</strong> punkter (blokarv, <code>date_format</code>) rettes automatisk på anmodning — med sikkerhedskopi først og identisk output på Smarty 4.</li>
<li><strong>Manuelt omarbejde</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, lokale datoformater, native modifikatorer) rapporteres, så du kan planlægge det — aldrig omskrevet i det skjulte.</li>
</ul>
EOT,
);
