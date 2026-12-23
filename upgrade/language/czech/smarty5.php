<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Připravenost XOOPS na Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'Neshoda bezpečnostního tokenu — požadavek byl ignorován. Proveďte prosím nové skenování a zkuste to znovu.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Nebyly skenovány žádné šablony — adresář nebo přípona nebyly platné. Nic nebylo zaznamenáno; opravte to prosím a skenujte znovu.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Připravenost na Smarty 5 — výsledky skenování');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Pravidlo');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Úroveň');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Shoda');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Soubor');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Počet oprav');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Nelze zapisovat — pro automatickou opravu upravte oprávnění souboru.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Dopředně kompatibilní — lze opravit automaticky (platné ve Smarty 4 i 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Překážka pro Smarty 4 — nebude zkompilováno. Přesuňte logiku PHP do kontroleru modulu a výsledek předejte pomocí assign(), nebo zaregistrujte plugin.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Možný doslovný kód (např. vložený JS/ASP) — zkontrolujte; automaticky se neopravuje.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Před přechodem na Smarty 5 je nutná ruční úprava — automaticky se neopravuje.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Souhrn připravenosti na Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Zkontrolované soubory');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Překážky pro Smarty 4 (nutno opravit)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Dopředně kompatibilní (lze opravit automaticky)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Ruční úprava (naplánujte pro Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Připravenost na Smarty 5 — provedené opravy');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Záloha');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Možnosti opakovaného skenování');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Spustit skenování');
define('_XOOPS_SMARTY5_SCANNER_END', 'Ukončit skenování / pokračovat');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Režim skenování');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (předpoklady 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Připravenost na Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Obojí (doporučeno)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Zaškrtněte „Ano“ a spusťte skenování, aby se použily dopředně kompatibilní automatické opravy (dědičnost bloků a date_format). Uživatelsky upravené šablony se předtím zálohují do *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Před pokračováním v aktualizaci spusťte skenování připravenosti na Smarty 5.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Aktualizaci nelze zahájit, dokud šablony obsahují značky nekompatibilní se Smarty 4, které se nevykreslí.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Následující šablony obsahují značky &lt;{php}&gt; / &lt;{include_php}&gt;, které byly ve Smarty 4 odstraněny:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Přesuňte logiku PHP do kontroleru modulu a výsledek předejte šabloně pomocí assign(), nebo zaregistrujte plugin Smarty. Poté skenujte znovu.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Skenovat znovu');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Beru na vědomí, že výše uvedené šablony obsahují značky nekompatibilní se Smarty 4, které se nevykreslí, a přesto chci pokračovat.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Pokračovat i přes překážky');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Nebyly nalezeny žádné překážky — v aktualizaci můžete pokračovat.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Příprava šablon na Smarty 5</h3>

<p>XOOPS 2.7.x běží na <strong>Smarty 4</strong>. Toto skenování připravenosti zajistí, že váš web bude dnes dál fungovat na Smarty 4, a zároveň jej připraví na budoucí engine Smarty 5, bez pozdějších překvapení:</p>
<ul>
<li><strong>Překážky</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) jsou hlášeny červeně — musí být odstraněny, než bude možné zahájit aktualizaci.</li>
<li>Položky <strong>dopředně kompatibilní</strong> (dědičnost bloků, <code>date_format</code>) se na požádání opravují automaticky — nejprve se zálohují, výstup je na Smarty 4 totožný.</li>
<li>Položky vyžadující <strong>ruční úpravu</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, formáty data podle národního prostředí, nativní modifikátory) se hlásí, abyste je mohli naplánovat — nikdy se nepřepisují potichu.</li>
</ul>
EOT,
);
