<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Preparación de XOOPS para Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'O token de seguridade non coincide — ignorouse a solicitude. Volva analizar e ténteo de novo.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Non se analizou ningún modelo — o directorio ou a extensión non eran válidos. Non se rexistrou nada; corríxao e volva analizar.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Preparación para Smarty 5 — Resultados da análise');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Regra');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Nivel');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Coincidencia');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Ficheiro');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Número de correccións');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Sen permiso de escritura — corrixa os permisos do ficheiro para reparalo automaticamente.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Compatible cara adiante — pódese corrixir automaticamente (válido en Smarty 4 e 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Bloqueo de Smarty 4 — non se compilará. Mova a lóxica PHP ao controlador do módulo e use assign() co resultado, ou rexistre un complemento.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Posible marcado literal (p. ex. JS/ASP en liña) — revise; non se corrixe automaticamente.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Require traballo manual antes de Smarty 5 — non se corrixe automaticamente.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Resumo da preparación para Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Ficheiros comprobados');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Bloqueos de Smarty 4 (hai que corrixilos)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Compatible cara adiante (corrixible automaticamente)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Traballo manual (planifique para Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Preparación para Smarty 5 — Reparacións aplicadas');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Copia de seguranza');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Opcións de nova análise');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Executar análise');
define('_XOOPS_SMARTY5_SCANNER_END', 'Rematar a análise / continuar');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Modo de análise');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (requisitos previos 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Preparación para Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Ambos (recomendado)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Marque «Si» e prema Executar análise para aplicar as correccións automáticas compatibles cara adiante (herdanza de bloques e date_format). Os modelos personalizados polo usuario cópianse antes en *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Execute a análise de preparación para Smarty 5 antes de continuar coa actualización.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'A actualización non pode comezar mentres os modelos conteñan etiquetas incompatibles con Smarty 4 que non se mostrarán.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Os seguintes modelos conteñen etiquetas &lt;{php}&gt; / &lt;{include_php}&gt; eliminadas en Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Mova a lóxica PHP ao controlador do módulo e use assign() co resultado no modelo, ou rexistre un complemento de Smarty. Despois volva analizar.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Volver analizar');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Entendo que os modelos indicados arriba conteñen etiquetas incompatibles con Smarty 4 que non se mostrarán, e opto por continuar igualmente.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Continuar a pesar dos bloqueos');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Non se atoparon bloqueos — pode continuar coa actualización.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Preparando os seus modelos para Smarty 5</h3>

<p>XOOPS 2.7.x funciona con <strong>Smarty 4</strong>. Esta análise de preparación mantén o seu sitio funcionando en Smarty 4 hoxe e prepárao para un futuro motor Smarty 5, sen sorpresas máis tarde:</p>
<ul>
<li>Os <strong>bloqueos</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) infórmanse en vermello — hai que eliminalos antes de que poida comezar a actualización.</li>
<li>Os elementos <strong>compatibles cara adiante</strong> (herdanza de bloques, <code>date_format</code>) corríxense automaticamente cando se solicita — con copia de seguranza previa e a mesma saída en Smarty 4.</li>
<li>Os elementos de <strong>traballo manual</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, formatos de data locais, modificadores nativos) infórmanse para que os planifique — nunca se reescriben en silencio.</li>
</ul>
EOT,
);
