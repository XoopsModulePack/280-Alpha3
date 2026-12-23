<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Pregătirea XOOPS pentru Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'Jetonul de securitate nu se potrivește — cererea a fost ignorată. Scanați din nou și încercați iar.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Nu a fost scanat niciun șablon — directorul sau extensia nu erau valide. Nu s-a înregistrat nimic; corectați și scanați din nou.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Pregătirea pentru Smarty 5 — rezultatele scanării');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Regulă');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Nivel');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Potrivire');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Fișier');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Număr de corecturi');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Nu se poate scrie — corectați permisiunile fișierului pentru reparare automată.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Compatibil cu viitorul — poate fi corectat automat (valid în Smarty 4 și 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Blocaj Smarty 4 — nu se va compila. Mutați logica PHP în controlerul modulului și transmiteți rezultatul cu assign(), sau înregistrați un plugin.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Posibil cod literal (de ex. JS/ASP inline) — verificați; nu se corectează automat.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Este necesară refacerea manuală înainte de Smarty 5 — nu se corectează automat.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Rezumatul pregătirii pentru Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Fișiere verificate');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Blocaje Smarty 4 (trebuie remediate)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Compatibile cu viitorul (corectabile automat)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Refacere manuală (planificați pentru Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Pregătirea pentru Smarty 5 — reparații aplicate');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Copie de siguranță');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Opțiuni de rescanare');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Pornește scanarea');
define('_XOOPS_SMARTY5_SCANNER_END', 'Încheie scanarea / continuă');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Mod de scanare');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (cerințe pentru 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Pregătirea pentru Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Ambele (recomandat)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Bifați „Da” și porniți scanarea pentru a aplica corecturile automate compatibile cu viitorul (moștenirea blocurilor și date_format). Șabloanele personalizate de utilizator sunt salvate mai întâi ca *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Rulați scanarea de pregătire pentru Smarty 5 înainte de a continua actualizarea.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Actualizarea nu poate începe cât timp șabloanele conțin etichete incompatibile cu Smarty 4 care nu vor fi randate.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Următoarele șabloane conțin etichete &lt;{php}&gt; / &lt;{include_php}&gt; eliminate în Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Mutați logica PHP în controlerul modulului și transmiteți rezultatul șablonului cu assign(), sau înregistrați un plugin Smarty. Apoi scanați din nou.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Scanează din nou');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Înțeleg că șabloanele enumerate mai sus conțin etichete incompatibile cu Smarty 4 care nu vor fi randate și aleg să continui oricum.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Continuă în ciuda blocajelor');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Nu au fost găsite blocaje — puteți continua actualizarea.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Pregătirea șabloanelor dumneavoastră pentru Smarty 5</h3>

<p>XOOPS 2.7.x rulează pe <strong>Smarty 4</strong>. Această scanare de pregătire menține site-ul funcțional pe Smarty 4 astăzi, pregătindu-l totodată pentru un viitor motor Smarty 5, fără surprize ulterioare:</p>
<ul>
<li><strong>Blocajele</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) sunt raportate cu roșu — trebuie eliminate înainte ca actualizarea să poată începe.</li>
<li>Elementele <strong>compatibile cu viitorul</strong> (moștenirea blocurilor, <code>date_format</code>) sunt corectate automat la cerere — cu copie de siguranță în prealabil, cu rezultat identic pe Smarty 4.</li>
<li>Elementele de <strong>refăcut manual</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, formate de dată locale, modificatori nativi) sunt raportate pentru a le planifica — niciodată rescrise pe tăcute.</li>
</ul>
EOT,
);
