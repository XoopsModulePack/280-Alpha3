<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS Smarty 5 -valmius');
define('_XOOPS_SMARTY5_BADTOKEN', 'Suojaustunnus ei täsmää — pyyntö ohitettiin. Skannaa uudelleen ja yritä uudelleen.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Mitään malleja ei skannattu — hakemisto tai tiedostopääte ei kelvannut. Mitään ei tallennettu; korjaa asia ja skannaa uudelleen.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Smarty 5 -valmius — skannauksen tulokset');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Sääntö');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Taso');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Osuma');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Tiedosto');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Korjausten määrä');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Ei kirjoitettavissa — korjaa tiedoston oikeudet, jotta automaattinen korjaus onnistuu.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Eteenpäin yhteensopiva — voidaan korjata automaattisesti (kelvollinen Smarty 4:ssä ja 5:ssä).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4 -este — ei käänny. Siirrä PHP-logiikka moduulin kontrolleriin ja välitä tulos mallille assign()-funktiolla tai rekisteröi liitännäinen.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Mahdollinen kirjaimellinen merkintä (esim. inline JS/ASP) — tarkista; ei korjata automaattisesti.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Vaatii käsin tehtävää muokkausta ennen Smarty 5:tä — ei korjata automaattisesti.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Smarty 5 -valmiuden yhteenveto');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Tarkistetut tiedostot');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4 -esteet (pakko korjata)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Eteenpäin yhteensopivat (korjattavissa automaattisesti)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Käsin tehtävä muokkaus (suunnittele Smarty 5:tä varten)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Smarty 5 -valmius — tehdyt korjaukset');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Varmuuskopio');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Uudelleenskannauksen asetukset');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Suorita skannaus');
define('_XOOPS_SMARTY5_SCANNER_END', 'Lopeta skannaus / jatka');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Skannaustila');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (3→4-edellytykset)');
define('_XOOPS_SMARTY5_MODE_S5', 'Smarty 5 -valmius');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Molemmat (suositus)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Valitse ”Kyllä” ja Suorita skannaus ottaaksesi käyttöön eteenpäin yhteensopivat automaattiset korjaukset (lohkoperintä ja date_format). Käyttäjän mukauttamat mallit varmuuskopioidaan ensin tiedostoon *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Suorita Smarty 5 -valmiusskannaus ennen päivityksen jatkamista.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Päivitystä ei voi aloittaa, kun malleissa on Smarty 4:n kanssa yhteensopimattomia tunnisteita, jotka eivät tule näkymään.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Seuraavat mallit sisältävät Smarty 4:stä poistettuja &lt;{php}&gt; / &lt;{include_php}&gt; -tunnisteita:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Siirrä PHP-logiikka moduulin kontrolleriin ja välitä tulos mallille assign()-funktiolla tai rekisteröi Smarty-liitännäinen. Skannaa sitten uudelleen.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Skannaa uudelleen');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Ymmärrän, että yllä luetellut mallit sisältävät Smarty 4:n kanssa yhteensopimattomia tunnisteita, jotka eivät tule näkymään, ja haluan silti jatkaa.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Jatka esteistä huolimatta');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Esteitä ei löytynyt — voit jatkaa päivitystä.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Mallien valmistelu Smarty 5:tä varten</h3>

<p>XOOPS 2.7.x toimii <strong>Smarty 4:llä</strong>. Tämä valmiusskannaus pitää sivustosi toimivana Smarty 4:llä jo nyt ja valmistelee sen tulevaa Smarty 5 -moottoria varten, ilman yllätyksiä myöhemmin:</p>
<ul>
<li><strong>Esteet</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) raportoidaan punaisella — ne on poistettava, ennen kuin päivitys voi alkaa.</li>
<li><strong>Eteenpäin yhteensopivat</strong> kohteet (lohkoperintä, <code>date_format</code>) korjataan automaattisesti pyynnöstä — varmuuskopio tehdään ensin, ja tulos on sama Smarty 4:llä.</li>
<li><strong>Käsin tehtävä muokkaus</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, kielikohtaiset päivämäärämuodot, natiivit muokkaimet) raportoidaan, jotta voit suunnitella sen — mitään ei koskaan kirjoiteta hiljaa uusiksi.</li>
</ul>
EOT,
);
