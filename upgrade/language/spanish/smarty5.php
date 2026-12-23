<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Preparación de XOOPS para Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'El token de seguridad no coincide: se ignoró la solicitud. Vuelva a analizar e inténtelo de nuevo.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'No se analizó ninguna plantilla: el directorio o la extensión no eran válidos. No se registró nada; corríjalo y vuelva a analizar.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Preparación para Smarty 5 — Resultados del análisis');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Regla');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Nivel');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Coincidencia');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Archivo');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Número de correcciones');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'No se puede escribir: corrija los permisos del archivo para la reparación automática.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Compatible con versiones futuras: se puede corregir automáticamente (válido en Smarty 4 y 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Bloqueo de Smarty 4: no se compilará. Mueva la lógica PHP al controlador del módulo y pase el resultado con assign(), o registre un plugin.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Posible marcado literal (p. ej., JS/ASP en línea): revíselo; no se corrige automáticamente.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Requiere retoque manual antes de Smarty 5: no se corrige automáticamente.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Resumen de preparación para Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Archivos comprobados');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Bloqueos de Smarty 4 (deben corregirse)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Compatibles con versiones futuras (corregibles automáticamente)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Retoque manual (planifíquelo para Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Preparación para Smarty 5 — Reparaciones aplicadas');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Copia de seguridad');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Opciones de nuevo análisis');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Ejecutar análisis');
define('_XOOPS_SMARTY5_SCANNER_END', 'Finalizar análisis / continuar');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Modo de análisis');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (requisitos previos 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Preparación para Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Ambos (recomendado)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Marque «Sí» y ejecute el análisis para aplicar las correcciones automáticas compatibles con versiones futuras (herencia de bloques y date_format). Las plantillas personalizadas por el usuario se guardan antes en *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Ejecute el análisis de preparación para Smarty 5 antes de continuar con la actualización.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'La actualización no puede comenzar mientras haya plantillas con etiquetas incompatibles con Smarty 4 que no se mostrarán.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Las siguientes plantillas contienen etiquetas &lt;{php}&gt; / &lt;{include_php}&gt; eliminadas en Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Mueva la lógica PHP al controlador del módulo y pase el resultado a la plantilla con assign(), o registre un plugin de Smarty. Después vuelva a analizar.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Volver a analizar');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Entiendo que las plantillas indicadas arriba contienen etiquetas incompatibles con Smarty 4 que no se mostrarán, y elijo continuar de todos modos.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Continuar a pesar de los bloqueos');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'No se encontraron bloqueos: puede continuar con la actualización.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Preparar sus plantillas para Smarty 5</h3>

<p>XOOPS 2.7.x funciona con <strong>Smarty 4</strong>. Este análisis de preparación mantiene su sitio funcionando hoy en Smarty 4 mientras lo prepara para un futuro motor Smarty 5, sin sorpresas más adelante:</p>
<ul>
<li>Los <strong>bloqueos</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) se muestran en rojo: deben eliminarse antes de que pueda comenzar la actualización.</li>
<li>Los elementos <strong>compatibles con versiones futuras</strong> (herencia de bloques, <code>date_format</code>) se corrigen automáticamente si se solicita, con copia de seguridad previa y salida idéntica en Smarty 4.</li>
<li>Los elementos de <strong>retoque manual</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, formatos de fecha regionales, modificadores nativos) se indican para que los planifique; nunca se reescriben en silencio.</li>
</ul>
EOT,
);
