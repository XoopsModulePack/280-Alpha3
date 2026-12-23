<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS Smarty 5 就绪检查');
define('_XOOPS_SMARTY5_BADTOKEN', '安全令牌不匹配 — 请求已被忽略。请重新扫描后再试。');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', '未扫描任何模板 — 目录或扩展名无效。未记录任何内容；请更正后重新扫描。');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Smarty 5 就绪检查 — 扫描结果');
define('_XOOPS_SMARTY5_SCANNER_RULE', '规则');
define('_XOOPS_SMARTY5_SCANNER_TIER', '级别');
define('_XOOPS_SMARTY5_SCANNER_MATCH', '匹配项');
define('_XOOPS_SMARTY5_SCANNER_FILE', '文件');
define('_XOOPS_SMARTY5_SCANNER_FIXED', '修复数量');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', '不可写 — 请修正文件权限以便自动修复。');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', '向前兼容 — 可自动修复（在 Smarty 4 和 5 上均有效）。');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4 阻断项 — 无法编译。请将 PHP 逻辑移到模块控制器中并用 assign() 传递结果，或注册一个插件。');
define('_XOOPS_SMARTY5_NOTE_WARN', '可能是字面标记（例如内联 JS/ASP）— 请检查；不会自动修复。');
define('_XOOPS_SMARTY5_NOTE_MANUAL', '在升级到 Smarty 5 之前需要手动处理 — 不会自动修复。');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Smarty 5 就绪检查摘要');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', '已检查的文件');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4 阻断项（必须修复）');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', '向前兼容（可自动修复）');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', '需手动处理（为 Smarty 5 做好规划）');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Smarty 5 就绪检查 — 已应用的修复');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', '备份');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', '重新扫描选项');
define('_XOOPS_SMARTY5_SCANNER_RUN', '运行扫描');
define('_XOOPS_SMARTY5_SCANNER_END', '结束扫描 / 继续');
define('_XOOPS_SMARTY5_SCAN_MODE', '扫描模式');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4（3→4 前置条件）');
define('_XOOPS_SMARTY5_MODE_S5', 'Smarty 5 就绪');
define('_XOOPS_SMARTY5_MODE_BOTH', '两者都检查（推荐）');
define('_XOOPS_SMARTY5_FIX_BUTTON', '勾选“是”并点击“运行扫描”，即可应用向前兼容的自动修复（块继承和 date_format）。用户自定义的模板会先备份为 *.preflight-bak。');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', '继续升级之前，请先运行 Smarty 5 就绪扫描。');
define('_XOOPS_SMARTY5_GATE_BLOCKED', '模板中含有与 Smarty 4 不兼容且无法渲染的标签，因此无法开始升级。');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', '以下模板包含在 Smarty 4 中已被移除的 &lt;{php}&gt; / &lt;{include_php}&gt; 标签：');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', '请将 PHP 逻辑移到模块控制器中，并用 assign() 把结果传给模板，或注册一个 Smarty 插件。然后重新扫描。');
define('_XOOPS_SMARTY5_GATE_RESCAN', '重新扫描');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', '我了解上面列出的模板含有与 Smarty 4 不兼容且无法渲染的标签，但我仍选择继续。');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', '忽略阻断项并继续');
define('_XOOPS_SMARTY5_GATE_PROCEED', '未发现阻断项 — 您可以继续升级。');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>为 Smarty 5 准备您的模板</h3>

<p>XOOPS 2.7.x 运行于 <strong>Smarty 4</strong> 之上。此就绪扫描让您的站点今天继续在 Smarty 4 上正常运行，同时为将来的 Smarty 5 引擎做好准备，以后不会再有意外：</p>
<ul>
<li><strong>阻断项</strong>（<code>&lt;{php}&gt;</code>、<code>&lt;{include_php}&gt;</code>）以红色报告 — 必须先移除它们，才能开始升级。</li>
<li><strong>向前兼容</strong>项（块继承、<code>date_format</code>）可按需自动修复 — 先备份，在 Smarty 4 上输出完全相同。</li>
<li><strong>需手动处理</strong>的项（<code>{insert}</code>、<code>{make_nocache}</code>、区域设置日期格式、原生修饰器）只做报告，供您规划 — 绝不会被悄悄改写。</li>
</ul>
EOT,
);
