<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Preparação do XOOPS para o Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'O token de segurança não corresponde — o pedido foi ignorado. Volte a analisar e tente novamente.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Nenhum template foi analisado — o diretório ou a extensão não eram válidos. Nada foi registado; corrija e volte a analisar.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Preparação para o Smarty 5 — Resultados da análise');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Regra');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Nível');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Correspondência');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Ficheiro');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Número de correções');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Sem permissão de escrita — corrija as permissões do ficheiro para a reparação automática.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Compatível com versões futuras — pode ser corrigido automaticamente (válido no Smarty 4 e 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Bloqueio do Smarty 4 — não será compilado. Mova a lógica PHP para o controlador do módulo e passe o resultado com assign(), ou registe um plugin.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Possível marcação literal (p. ex., JS/ASP em linha) — reveja; não é corrigido automaticamente.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Requer revisão manual antes do Smarty 5 — não é corrigido automaticamente.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Resumo da preparação para o Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Ficheiros verificados');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Bloqueios do Smarty 4 (têm de ser corrigidos)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Compatíveis com versões futuras (corrigíveis automaticamente)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Revisão manual (planeie para o Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Preparação para o Smarty 5 — Reparações aplicadas');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Cópia de segurança');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Opções de nova análise');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Executar análise');
define('_XOOPS_SMARTY5_SCANNER_END', 'Terminar análise / continuar');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Modo de análise');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (pré-requisitos 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Preparação para o Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Ambos (recomendado)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Assinale «Sim» e execute a análise para aplicar as correções automáticas compatíveis com versões futuras (herança de blocos e date_format). Os templates personalizados pelo utilizador são primeiro copiados para *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Execute a análise de preparação para o Smarty 5 antes de prosseguir com a atualização.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'A atualização não pode começar enquanto existirem templates com etiquetas incompatíveis com o Smarty 4 que não serão apresentadas.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Os seguintes templates contêm etiquetas &lt;{php}&gt; / &lt;{include_php}&gt; removidas no Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Mova a lógica PHP para o controlador do módulo e passe o resultado ao template com assign(), ou registe um plugin do Smarty. Depois volte a analisar.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Voltar a analisar');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Compreendo que os templates listados acima contêm etiquetas incompatíveis com o Smarty 4 que não serão apresentadas, e escolho prosseguir mesmo assim.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Prosseguir apesar dos bloqueios');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Nenhum bloqueio encontrado — pode prosseguir com a atualização.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Preparar os seus templates para o Smarty 5</h3>

<p>O XOOPS 2.7.x funciona com o <strong>Smarty 4</strong>. Esta análise de preparação mantém o seu site a funcionar hoje com o Smarty 4 e, ao mesmo tempo, prepara-o para um futuro motor Smarty 5, sem surpresas mais tarde:</p>
<ul>
<li>Os <strong>bloqueios</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) são assinalados a vermelho — têm de ser removidos antes de a atualização poder começar.</li>
<li>Os itens <strong>compatíveis com versões futuras</strong> (herança de blocos, <code>date_format</code>) são corrigidos automaticamente a pedido — com cópia de segurança prévia e resultado idêntico no Smarty 4.</li>
<li>Os itens de <strong>revisão manual</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, formatos de data locais, modificadores nativos) são assinalados para que os planeie — nunca reescritos em silêncio.</li>
</ul>
EOT,
);
