<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS Smarty 5 対応チェック');
define('_XOOPS_SMARTY5_BADTOKEN', 'セキュリティトークンが一致しません — リクエストは無視されました。再スキャンして、もう一度お試しください。');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'テンプレートはスキャンされませんでした — ディレクトリまたは拡張子が無効です。何も記録されていません。修正してから再スキャンしてください。');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Smarty 5 対応チェック — スキャン結果');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'ルール');
define('_XOOPS_SMARTY5_SCANNER_TIER', '区分');
define('_XOOPS_SMARTY5_SCANNER_MATCH', '一致箇所');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'ファイル');
define('_XOOPS_SMARTY5_SCANNER_FIXED', '修正数');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', '書き込み不可 — 自動修復するにはファイルのパーミッションを修正してください。');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', '上位互換あり — 自動修正できます (Smarty 4 と 5 の両方で有効)。');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4 の阻害要因 — コンパイルできません。PHP ロジックをモジュールのコントローラに移し、結果を assign() で渡すか、プラグインを登録してください。');
define('_XOOPS_SMARTY5_NOTE_WARN', 'リテラルのマークアップの可能性があります (インライン JS/ASP など) — 確認してください。自動修正はされません。');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Smarty 5 の前に手動での修正が必要です — 自動修正はされません。');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Smarty 5 対応チェックの概要');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'チェックしたファイル');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4 の阻害要因 (要修正)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', '上位互換あり (自動修正可能)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', '手動での修正 (Smarty 5 に向けて計画)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Smarty 5 対応チェック — 適用した修復');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'バックアップ');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', '再スキャンのオプション');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'スキャンを実行');
define('_XOOPS_SMARTY5_SCANNER_END', 'スキャンを終了して続行');
define('_XOOPS_SMARTY5_SCAN_MODE', 'スキャンモード');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (3→4 の前提条件)');
define('_XOOPS_SMARTY5_MODE_S5', 'Smarty 5 対応');
define('_XOOPS_SMARTY5_MODE_BOTH', '両方 (推奨)');
define('_XOOPS_SMARTY5_FIX_BUTTON', '「はい」にチェックして「スキャンを実行」を押すと、上位互換のある自動修正 (ブロック継承と date_format) を適用します。ユーザーがカスタマイズしたテンプレートは、先に *.preflight-bak にバックアップされます。');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'アップグレードを続ける前に、Smarty 5 対応スキャンを実行してください。');
define('_XOOPS_SMARTY5_GATE_BLOCKED', '表示できない Smarty 4 非互換のタグがテンプレートに含まれているため、アップグレードを開始できません。');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', '次のテンプレートに、Smarty 4 で削除された &lt;{php}&gt; / &lt;{include_php}&gt; タグが含まれています:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'PHP ロジックをモジュールのコントローラに移して結果をテンプレートに assign() するか、Smarty プラグインを登録してください。その後、再スキャンしてください。');
define('_XOOPS_SMARTY5_GATE_RESCAN', '再スキャン');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', '上記のテンプレートに、表示できない Smarty 4 非互換のタグが含まれていることを理解したうえで、そのまま続行します。');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', '阻害要因があっても続行');
define('_XOOPS_SMARTY5_GATE_PROCEED', '阻害要因は見つかりませんでした — アップグレードを続行できます。');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>テンプレートを Smarty 5 に向けて準備する</h3>

<p>XOOPS 2.7.x は <strong>Smarty 4</strong> で動作します。この対応チェックは、今日は Smarty 4 でサイトを問題なく動作させたまま、将来の Smarty 5 エンジンに向けて準備を進め、後から思わぬ問題が起きないようにします:</p>
<ul>
<li><strong>阻害要因</strong> (<code>&lt;{php}&gt;</code>、<code>&lt;{include_php}&gt;</code>) は赤字で報告されます — アップグレードを開始する前に削除する必要があります。</li>
<li><strong>上位互換あり</strong>の項目 (ブロック継承、<code>date_format</code>) は、要求に応じて自動修正されます — 先にバックアップが作成され、Smarty 4 での出力は変わりません。</li>
<li><strong>手動での修正</strong>が必要な項目 (<code>{insert}</code>、<code>{make_nocache}</code>、ロケール依存の日付形式、ネイティブ修飾子) は、計画を立てられるよう報告されるだけで、黙って書き換えられることはありません。</li>
</ul>
EOT,
);
