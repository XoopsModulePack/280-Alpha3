<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Preparação do XOOPS para o Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'O token de segurança não confere — a solicitação foi ignorada. Faça uma nova varredura e tente novamente.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Nenhum template foi verificado — o diretório ou a extensão era inválido. Nada foi registrado; corrija e faça uma nova varredura.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Preparação para o Smarty 5 — Resultados da varredura');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Regra');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Nível');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Ocorrência');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Arquivo');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Número de correções');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Sem permissão de gravação — corrija as permissões do arquivo para o reparo automático.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Compatível com versões futuras — pode ser corrigido automaticamente (válido no Smarty 4 e 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Bloqueio do Smarty 4 — não será compilado. Mova a lógica PHP para o controlador do módulo e passe o resultado com assign(), ou registre um plugin.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Possível marcação literal (por ex., JS/ASP inline) — revise; não é corrigido automaticamente.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Requer retrabalho manual antes do Smarty 5 — não é corrigido automaticamente.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Resumo da preparação para o Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Arquivos verificados');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Bloqueios do Smarty 4 (devem ser corrigidos)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Compatíveis com versões futuras (corrigíveis automaticamente)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Retrabalho manual (planeje para o Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Preparação para o Smarty 5 — Reparos aplicados');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Backup');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Opções de nova varredura');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Executar varredura');
define('_XOOPS_SMARTY5_SCANNER_END', 'Encerrar varredura / prosseguir');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Modo de varredura');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (pré-requisitos 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Preparação para o Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Ambos (recomendado)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Marque «Sim» e execute a varredura para aplicar as correções automáticas compatíveis com versões futuras (herança de blocos e date_format). Os templates personalizados pelo usuário são copiados antes para *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Execute a varredura de preparação para o Smarty 5 antes de prosseguir com a atualização.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'A atualização não pode começar enquanto houver templates com tags incompatíveis com o Smarty 4 que não serão renderizadas.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Os seguintes templates contêm tags &lt;{php}&gt; / &lt;{include_php}&gt; removidas no Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Mova a lógica PHP para o controlador do módulo e passe o resultado ao template com assign(), ou registre um plugin do Smarty. Depois, faça uma nova varredura.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Verificar novamente');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Entendo que os templates listados acima contêm tags incompatíveis com o Smarty 4 que não serão renderizadas, e escolho prosseguir mesmo assim.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Prosseguir apesar dos bloqueios');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Nenhum bloqueio encontrado — você pode prosseguir com a atualização.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Preparando seus templates para o Smarty 5</h3>

<p>O XOOPS 2.7.x roda no <strong>Smarty 4</strong>. Esta varredura de preparação mantém o seu site funcionando hoje no Smarty 4 e, ao mesmo tempo, o prepara para um futuro mecanismo Smarty 5, sem surpresas mais tarde:</p>
<ul>
<li>Os <strong>bloqueios</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) são indicados em vermelho — eles precisam ser removidos antes que a atualização possa começar.</li>
<li>Os itens <strong>compatíveis com versões futuras</strong> (herança de blocos, <code>date_format</code>) são corrigidos automaticamente sob demanda — com backup prévio e saída idêntica no Smarty 4.</li>
<li>Os itens de <strong>retrabalho manual</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, formatos de data locais, modificadores nativos) são indicados para que você os planeje — nunca reescritos silenciosamente.</li>
</ul>
EOT,
);
