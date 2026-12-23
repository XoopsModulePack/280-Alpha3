<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS spremnost za Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'Sigurnosni token se ne podudara — zahtjev je zanemaren. Ponovo skenirajte i pokušajte opet.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Nijedan šablon nije skeniran — direktorij ili ekstenzija nisu ispravni. Ništa nije zabilježeno; ispravite unos i ponovo skenirajte.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Spremnost za Smarty 5 — rezultati skeniranja');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Pravilo');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Razina');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Podudaranje');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Datoteka');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Broj ispravki');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Nije moguće pisati — ispravite dozvole datoteke za automatsku popravku.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Kompatibilno unaprijed — može se automatski ispraviti (važi u Smarty 4 i 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4 blokada — neće se kompajlirati. Premjestite PHP logiku u kontroler modula i proslijedite rezultat pomoću assign(), ili registrirajte dodatak.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Moguće doslovni kod (npr. umetnuti JS/ASP) — provjerite; ne ispravlja se automatski.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Prije Smarty 5 potrebna je ručna prerada — ne ispravlja se automatski.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Sažetak spremnosti za Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Provjerene datoteke');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4 blokade (moraju se riješiti)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Kompatibilno unaprijed (automatski ispravljivo)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Ručna prerada (planirajte za Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Spremnost za Smarty 5 — primijenjene popravke');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Sigurnosna kopija');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Opcije ponovnog skeniranja');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Pokreni skeniranje');
define('_XOOPS_SMARTY5_SCANNER_END', 'Završi skeniranje / nastavi');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Način skeniranja');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (preduvjeti za 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Spremnost za Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Oboje (preporučeno)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Označite „Da“ i pokrenite skeniranje da primijenite unaprijed kompatibilne automatske ispravke (nasljeđivanje blokova i date_format). Šabloni koje je korisnik prilagodio prethodno se sačuvaju kao *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Pokrenite skeniranje spremnosti za Smarty 5 prije nastavka nadogradnje.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Nadogradnja ne može početi dok šabloni sadrže oznake nekompatibilne sa Smarty 4 koje se neće prikazati.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Sljedeći šabloni sadrže oznake &lt;{php}&gt; / &lt;{include_php}&gt; uklonjene u Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Premjestite PHP logiku u kontroler modula i proslijedite rezultat šablonu pomoću assign(), ili registrirajte Smarty dodatak. Zatim ponovo skenirajte.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Ponovo skeniraj');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Razumijem da gore navedeni šabloni sadrže oznake nekompatibilne sa Smarty 4 koje se neće prikazati, i svejedno želim nastaviti.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Nastavi uprkos blokadama');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Nisu pronađene blokade — možete nastaviti s nadogradnjom.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Priprema vaših šablona za Smarty 5</h3>

<p>XOOPS 2.7.x radi na <strong>Smarty 4</strong>. Ovo skeniranje spremnosti održava vašu stranicu u funkciji na Smarty 4 danas, a istovremeno je priprema za budući Smarty 5 pogon, bez kasnijih iznenađenja:</p>
<ul>
<li><strong>Blokade</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) prijavljuju se crvenom bojom — moraju se ukloniti prije nego nadogradnja može početi.</li>
<li><strong>Unaprijed kompatibilne</strong> stavke (nasljeđivanje blokova, <code>date_format</code>) automatski se ispravljaju na zahtjev — prethodno uz sigurnosnu kopiju, s identičnim izlazom na Smarty 4.</li>
<li>Stavke za <strong>ručnu preradu</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, lokalni formati datuma, izvorni modifikatori) prijavljuju se radi vašeg planiranja — nikada se tiho ne prepisuju.</li>
</ul>
EOT,
);
