<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Pripravljenost XOOPS na Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'Varnostni žeton se ne ujema — zahteva je bila prezrta. Znova skenirajte in poskusite znova.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Nobena predloga ni bila skenirana — imenik ali pripona nista bila veljavna. Nič ni bilo zabeleženo; popravite in znova skenirajte.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Pripravljenost na Smarty 5 — rezultati skeniranja');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Pravilo');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Raven');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Zadetek');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Datoteka');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Število popravkov');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Ni zapisljivo — popravite dovoljenja datoteke za samodejni popravek.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Združljivo za naprej — lahko se popravi samodejno (veljavno v Smarty 4 in 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Ovira za Smarty 4 — ne bo prevedeno. Logiko PHP premaknite v krmilnik modula in rezultat posredujte z assign() ali registrirajte vtičnik.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Možna dobesedna koda (npr. vgrajen JS/ASP) — preverite; ni samodejno popravljeno.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Pred Smarty 5 je potrebna ročna predelava — ni samodejno popravljeno.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Povzetek pripravljenosti na Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Preverjene datoteke');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Ovire za Smarty 4 (nujno popraviti)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Združljivo za naprej (samodejno popravljivo)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Ročna predelava (načrtujte za Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Pripravljenost na Smarty 5 — uporabljeni popravki');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Varnostna kopija');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Možnosti ponovnega skeniranja');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Zaženi skeniranje');
define('_XOOPS_SMARTY5_SCANNER_END', 'Končaj skeniranje / nadaljuj');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Način skeniranja');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (predpogoji 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Pripravljenost na Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Oboje (priporočeno)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Označite »Da« in zaženite skeniranje, da uporabite samodejne popravke, združljive za naprej (dedovanje blokov in date_format). Uporabniško prilagojene predloge se prej varnostno kopirajo v *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Pred nadaljevanjem nadgradnje zaženite skeniranje pripravljenosti na Smarty 5.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Nadgradnje ni mogoče začeti, dokler predloge vsebujejo oznake, nezdružljive s Smarty 4, ki se ne bodo prikazale.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Naslednje predloge vsebujejo oznake &lt;{php}&gt; / &lt;{include_php}&gt;, odstranjene v Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Logiko PHP premaknite v krmilnik modula in rezultat predajte predlogi z assign() ali registrirajte vtičnik Smarty. Nato znova skenirajte.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Znova skeniraj');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Razumem, da zgoraj navedene predloge vsebujejo oznake, nezdružljive s Smarty 4, ki se ne bodo prikazale, in kljub temu želim nadaljevati.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Nadaljuj kljub oviram');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Ovir ni bilo najdenih — z nadgradnjo lahko nadaljujete.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Priprava predlog na Smarty 5</h3>

<p>XOOPS 2.7.x deluje na <strong>Smarty 4</strong>. To skeniranje pripravljenosti zagotavlja, da vaše spletno mesto danes še naprej deluje na Smarty 4, hkrati pa ga pripravlja na prihodnji pogon Smarty 5, brez poznejših presenečenj:</p>
<ul>
<li><strong>Ovire</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) so prikazane rdeče — odstraniti jih je treba, preden se nadgradnja lahko začne.</li>
<li>Elementi, <strong>združljivi za naprej</strong> (dedovanje blokov, <code>date_format</code>), se na zahtevo popravijo samodejno — najprej se varnostno kopirajo, izpis je na Smarty 4 enak.</li>
<li>Elementi, ki zahtevajo <strong>ročno predelavo</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, oblike datuma po jezikovnih nastavitvah, izvorni modifikatorji), so navedeni, da jih lahko načrtujete — nikoli se ne prepišejo brez vednosti.</li>
</ul>
EOT,
);
