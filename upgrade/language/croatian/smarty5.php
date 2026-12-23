<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Spremnost XOOPS-a za Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'Sigurnosni token se ne podudara — zahtjev je zanemaren. Ponovno skenirajte i pokušajte opet.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Nijedan predložak nije skeniran — direktorij ili ekstenzija nisu bili valjani. Ništa nije zabilježeno; ispravite i ponovno skenirajte.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Spremnost za Smarty 5 — rezultati skeniranja');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Pravilo');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Razina');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Podudaranje');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Datoteka');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Broj ispravaka');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Nije moguće pisati — ispravite dopuštenja datoteke za automatski popravak.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Kompatibilno unaprijed — može se automatski popraviti (valjano u Smartyju 4 i 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Prepreka za Smarty 4 — neće se kompajlirati. Premjestite PHP logiku u kontroler modula i proslijedite rezultat pomoću assign() ili registrirajte dodatak.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Mogući doslovni kod (npr. ugrađeni JS/ASP) — provjerite; ne popravlja se automatski.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Prije Smartyja 5 potrebna je ručna prerada — ne popravlja se automatski.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Sažetak spremnosti za Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Provjerene datoteke');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Prepreke za Smarty 4 (obavezno popraviti)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Kompatibilno unaprijed (automatski popravljivo)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Ručna prerada (planirajte za Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Spremnost za Smarty 5 — primijenjeni popravci');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Sigurnosna kopija');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Mogućnosti ponovnog skeniranja');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Pokreni skeniranje');
define('_XOOPS_SMARTY5_SCANNER_END', 'Završi skeniranje / nastavi');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Način skeniranja');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (preduvjeti 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Spremnost za Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Oboje (preporučeno)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Označite „Da” i pokrenite skeniranje kako biste primijenili automatske ispravke kompatibilne unaprijed (nasljeđivanje blokova i date_format). Predlošci koje je korisnik prilagodio prvo se kopiraju u *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Prije nastavka nadogradnje pokrenite skeniranje spremnosti za Smarty 5.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Nadogradnja se ne može pokrenuti dok predlošci sadrže oznake nekompatibilne sa Smartyjem 4 koje se neće prikazati.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Sljedeći predlošci sadrže oznake &lt;{php}&gt; / &lt;{include_php}&gt; uklonjene u Smartyju 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Premjestite PHP logiku u kontroler modula i proslijedite rezultat predlošku pomoću assign() ili registrirajte Smarty dodatak. Zatim ponovno skenirajte.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Ponovno skeniraj');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Razumijem da gore navedeni predlošci sadrže oznake nekompatibilne sa Smartyjem 4 koje se neće prikazati i svejedno želim nastaviti.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Nastavi unatoč preprekama');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Nisu pronađene prepreke — možete nastaviti s nadogradnjom.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Priprema predložaka za Smarty 5</h3>

<p>XOOPS 2.7.x radi na <strong>Smartyju 4</strong>. Ovo skeniranje spremnosti održava vaše web-mjesto ispravnim na Smartyju 4 već danas, a istodobno ga priprema za budući Smarty 5 mehanizam, bez kasnijih iznenađenja:</p>
<ul>
<li><strong>Prepreke</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) prijavljuju se crvenom bojom — moraju se ukloniti prije nego nadogradnja može započeti.</li>
<li>Stavke <strong>kompatibilne unaprijed</strong> (nasljeđivanje blokova, <code>date_format</code>) automatski se popravljaju na zahtjev — prvo uz sigurnosnu kopiju, uz identičan izlaz na Smartyju 4.</li>
<li>Stavke koje zahtijevaju <strong>ručnu preradu</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, formati datuma ovisni o lokalizaciji, izvorni modifikatori) prijavljuju se kako biste ih mogli planirati — nikada se ne prepisuju neprimjetno.</li>
</ul>
EOT,
);
