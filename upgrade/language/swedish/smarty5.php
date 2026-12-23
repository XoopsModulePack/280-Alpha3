<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS beredskap för Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'Säkerhetstoken stämmer inte — begäran ignorerades. Skanna igen och försök på nytt.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Inga mallar skannades — katalogen eller filändelsen var ogiltig. Inget registrerades; rätta till det och skanna igen.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Beredskap för Smarty 5 — Skanningsresultat');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Regel');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Nivå');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Träff');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Fil');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Antal rättningar');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Inte skrivbar — rätta filbehörigheterna för automatisk reparation.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Framåtkompatibel — kan åtgärdas automatiskt (giltig i Smarty 4 och 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4-hinder — kompileras inte. Flytta PHP-logiken till modulens controller och skicka resultatet med assign(), eller registrera ett insticksprogram.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Möjlig bokstavlig kod (t.ex. inbäddad JS/ASP) — granska; åtgärdas inte automatiskt.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Manuell omarbetning krävs före Smarty 5 — åtgärdas inte automatiskt.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Sammanfattning av beredskap för Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Kontrollerade filer');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4-hinder (måste åtgärdas)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Framåtkompatibla (kan åtgärdas automatiskt)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Manuell omarbetning (planera för Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Beredskap för Smarty 5 — Utförda reparationer');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Säkerhetskopia');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Alternativ för ny skanning');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Kör skanning');
define('_XOOPS_SMARTY5_SCANNER_END', 'Avsluta skanning / fortsätt');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Skanningsläge');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (förutsättningar 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Beredskap för Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Båda (rekommenderas)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Bocka i ”Ja” och kör skanningen för att tillämpa de framåtkompatibla automatiska åtgärderna (blockarv och date_format). Användaranpassade mallar säkerhetskopieras först till *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Kör beredskapsskanningen för Smarty 5 innan du fortsätter med uppgraderingen.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Uppgraderingen kan inte starta så länge mallar innehåller taggar som är inkompatibla med Smarty 4 och inte kommer att renderas.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Följande mallar innehåller taggarna &lt;{php}&gt; / &lt;{include_php}&gt; som togs bort i Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Flytta PHP-logiken till modulens controller och skicka resultatet till mallen med assign(), eller registrera ett Smarty-insticksprogram. Skanna sedan igen.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Skanna igen');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Jag förstår att mallarna som listas ovan innehåller taggar som är inkompatibla med Smarty 4 och inte kommer att renderas, och jag väljer att fortsätta ändå.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Fortsätt trots hinder');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Inga hinder hittades — du kan fortsätta med uppgraderingen.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Förbereda dina mallar för Smarty 5</h3>

<p>XOOPS 2.7.x körs på <strong>Smarty 4</strong>. Den här beredskapsskanningen håller din webbplats igång på Smarty 4 i dag samtidigt som den förbereds för en framtida Smarty 5-motor, utan obehagliga överraskningar senare:</p>
<ul>
<li><strong>Hinder</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) rapporteras i rött — de måste tas bort innan uppgraderingen kan starta.</li>
<li><strong>Framåtkompatibla</strong> objekt (blockarv, <code>date_format</code>) åtgärdas automatiskt på begäran — med säkerhetskopia först och identisk utdata på Smarty 4.</li>
<li>Objekt som kräver <strong>manuell omarbetning</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, lokala datumformat, inbyggda modifierare) rapporteras så att du kan planera dem — de skrivs aldrig om i det tysta.</li>
</ul>
EOT,
);
