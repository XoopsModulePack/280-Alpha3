<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS Smarty 5-beredskap');
define('_XOOPS_SMARTY5_BADTOKEN', 'Sikkerhetstokenet samsvarer ikke — forespørselen ble ignorert. Skann på nytt og prøv igjen.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Ingen maler ble skannet — mappen eller filtypen var ikke gyldig. Ingenting ble registrert; rett opp dette og skann på nytt.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Smarty 5-beredskap — skanneresultater');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Regel');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Nivå');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Treff');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Fil');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Antall rettinger');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Ikke skrivbar — rett opp filtillatelsene for å reparere automatisk.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Foroverkompatibel — kan rettes automatisk (gyldig i Smarty 4 og 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4-blokkering — kan ikke kompileres. Flytt PHP-logikken til modulens kontroller og bruk assign() på resultatet, eller registrer et programtillegg.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Mulig bokstavelig markup (f.eks. inline JS/ASP) — gjennomgå; rettes ikke automatisk.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Manuelt omarbeid kreves før Smarty 5 — rettes ikke automatisk.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Oppsummering av Smarty 5-beredskap');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Filer sjekket');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4-blokkeringer (må rettes)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Foroverkompatible (kan rettes automatisk)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Manuelt omarbeid (planlegg for Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Smarty 5-beredskap — utførte reparasjoner');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Sikkerhetskopi');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Alternativer for ny skanning');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Kjør skanning');
define('_XOOPS_SMARTY5_SCANNER_END', 'Avslutt skanning / fortsett');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Skannemodus');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (forutsetninger for 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Smarty 5-beredskap');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Begge (anbefalt)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Velg «Ja» og Kjør skanning for å bruke de foroverkompatible automatiske rettingene (blokkarv og date_format). Brukertilpassede maler sikkerhetskopieres først til *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Kjør Smarty 5-beredskapsskanningen før du fortsetter med oppgraderingen.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Oppgraderingen kan ikke starte så lenge maler inneholder Smarty 4-inkompatible tagger som ikke vil vises.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Følgende mal(er) inneholder taggene &lt;{php}&gt; / &lt;{include_php}&gt;, som er fjernet i Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Flytt PHP-logikken til modulens kontroller og bruk assign() på resultatet til malen, eller registrer et Smarty-programtillegg. Skann deretter på nytt.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Skann på nytt');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Jeg forstår at malen(e) oppført ovenfor inneholder Smarty 4-inkompatible tagger som ikke vil vises, og jeg velger å fortsette likevel.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Fortsett til tross for blokkeringer');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Ingen blokkeringer funnet — du kan fortsette med oppgraderingen.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Gjør malene dine klare for Smarty 5</h3>

<p>XOOPS 2.7.x kjører på <strong>Smarty 4</strong>. Denne beredskapsskanningen holder nettstedet ditt i gang på Smarty 4 i dag, samtidig som det forberedes for en fremtidig Smarty 5-motor, uten overraskelser senere:</p>
<ul>
<li><strong>Blokkeringer</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) vises i rødt — de må fjernes før oppgraderingen kan starte.</li>
<li><strong>Foroverkompatible</strong> elementer (blokkarv, <code>date_format</code>) rettes automatisk på forespørsel — med sikkerhetskopi først og identisk resultat på Smarty 4.</li>
<li><strong>Manuelt omarbeid</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, lokale datoformater, native modifikatorer) rapporteres slik at du kan planlegge det — aldri skrevet om i det stille.</li>
</ul>
EOT,
);
