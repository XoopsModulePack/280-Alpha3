<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Preparació de XOOPS per a Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'El testimoni de seguretat no coincideix — s\'ha ignorat la sol·licitud. Torneu a escanejar i torneu-ho a provar.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'No s\'ha escanejat cap plantilla — el directori o l\'extensió no eren vàlids. No s\'ha registrat res; corregiu-ho i torneu a escanejar.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Preparació per a Smarty 5 — Resultats de l\'escaneig');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Regla');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Nivell');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Coincidència');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Fitxer');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Nombre de correccions');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'No es pot escriure — corregiu els permisos del fitxer per reparar-lo automàticament.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Compatible cap endavant — es pot corregir automàticament (vàlid a Smarty 4 i 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Bloqueig de Smarty 4 — no es compilarà. Moveu la lògica PHP al controlador del mòdul i assigneu el resultat amb assign(), o registreu un connector.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Possible marcatge literal (p. ex. JS/ASP en línia) — reviseu-lo; no es corregeix automàticament.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Cal una revisió manual abans de Smarty 5 — no es corregeix automàticament.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Resum de preparació per a Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Fitxers comprovats');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Bloquejos de Smarty 4 (cal corregir-los)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Compatible cap endavant (corregible automàticament)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Revisió manual (planifiqueu-la per a Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Preparació per a Smarty 5 — Reparacions aplicades');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Còpia de seguretat');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Opcions de reescaneig');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Executa l\'escaneig');
define('_XOOPS_SMARTY5_SCANNER_END', 'Finalitza l\'escaneig / continua');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Mode d\'escaneig');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (requisits previs 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Preparació per a Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Tots dos (recomanat)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Marqueu «Sí» i executeu l\'escaneig per aplicar les correccions automàtiques compatibles cap endavant (herència de blocs i date_format). Les plantilles personalitzades per l\'usuari es copien primer a *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Executeu l\'escaneig de preparació per a Smarty 5 abans de continuar amb l\'actualització.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'L\'actualització no pot començar mentre les plantilles continguin etiquetes incompatibles amb Smarty 4 que no es mostraran.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Les plantilles següents contenen etiquetes &lt;{php}&gt; / &lt;{include_php}&gt; eliminades a Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Moveu la lògica PHP al controlador del mòdul i assigneu el resultat a la plantilla amb assign(), o registreu un connector de Smarty. Després torneu a escanejar.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Torna a escanejar');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Entenc que les plantilles llistades més amunt contenen etiquetes incompatibles amb Smarty 4 que no es mostraran, i trio continuar igualment.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Continua malgrat els bloquejos');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'No s\'ha trobat cap bloqueig — podeu continuar amb l\'actualització.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Preparació de les plantilles per a Smarty 5</h3>

<p>XOOPS 2.7.x funciona amb <strong>Smarty 4</strong>. Aquest escaneig de preparació manté el vostre lloc funcionant amb Smarty 4 avui alhora que el prepara per a un futur motor Smarty 5, sense sorpreses més endavant:</p>
<ul>
<li>Els <strong>bloquejos</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) s'informen en vermell — cal eliminar-los abans de poder començar l'actualització.</li>
<li>Els elements <strong>compatibles cap endavant</strong> (herència de blocs, <code>date_format</code>) es corregeixen automàticament a petició — amb còpia de seguretat prèvia i una sortida idèntica a Smarty 4.</li>
<li>Els elements que requereixen <strong>revisió manual</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, formats de data segons la configuració regional, modificadors natius) s'informen perquè els planifiqueu — mai es reescriuen en silenci.</li>
</ul>
EOT,
);
