<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS Smarty 5 준비 상태');
define('_XOOPS_SMARTY5_BADTOKEN', '보안 토큰이 일치하지 않아 요청이 무시되었습니다. 다시 검사한 후 시도해 주세요.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', '템플릿을 검사하지 않았습니다 — 디렉터리 또는 확장자가 올바르지 않습니다. 아무것도 기록되지 않았습니다. 수정한 후 다시 검사하세요.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Smarty 5 준비 상태 — 검사 결과');
define('_XOOPS_SMARTY5_SCANNER_RULE', '규칙');
define('_XOOPS_SMARTY5_SCANNER_TIER', '등급');
define('_XOOPS_SMARTY5_SCANNER_MATCH', '일치 항목');
define('_XOOPS_SMARTY5_SCANNER_FILE', '파일');
define('_XOOPS_SMARTY5_SCANNER_FIXED', '수정 횟수');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', '쓰기 불가 — 자동 수정하려면 파일 권한을 고치세요.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', '상위 호환 — 자동으로 수정할 수 있습니다(Smarty 4와 5 모두에서 유효).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4 차단 요소 — 컴파일되지 않습니다. PHP 로직을 모듈 컨트롤러로 옮기고 결과를 assign()하거나 플러그인을 등록하세요.');
define('_XOOPS_SMARTY5_NOTE_WARN', '리터럴 마크업일 수 있습니다(예: 인라인 JS/ASP) — 검토하세요. 자동으로 수정되지 않습니다.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Smarty 5 이전에 수동 작업이 필요합니다 — 자동으로 수정되지 않습니다.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Smarty 5 준비 상태 요약');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', '검사한 파일');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4 차단 요소(반드시 수정)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', '상위 호환(자동 수정 가능)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', '수동 작업(Smarty 5를 위해 계획)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Smarty 5 준비 상태 — 적용된 수정');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', '백업');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', '다시 검사 옵션');
define('_XOOPS_SMARTY5_SCANNER_RUN', '검사 실행');
define('_XOOPS_SMARTY5_SCANNER_END', '검사 종료 / 계속');
define('_XOOPS_SMARTY5_SCAN_MODE', '검사 모드');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (3→4 사전 요건)');
define('_XOOPS_SMARTY5_MODE_S5', 'Smarty 5 준비 상태');
define('_XOOPS_SMARTY5_MODE_BOTH', '둘 다 (권장)');
define('_XOOPS_SMARTY5_FIX_BUTTON', '“예”를 선택하고 검사 실행을 누르면 상위 호환 자동 수정(블록 상속과 date_format)이 적용됩니다. 사용자가 수정한 템플릿은 먼저 *.preflight-bak으로 백업됩니다.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', '업그레이드를 진행하기 전에 Smarty 5 준비 상태 검사를 실행하세요.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', '렌더링되지 않는 Smarty 4 비호환 태그가 템플릿에 있는 동안에는 업그레이드를 시작할 수 없습니다.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', '다음 템플릿에 Smarty 4에서 제거된 &lt;{php}&gt; / &lt;{include_php}&gt; 태그가 있습니다:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'PHP 로직을 모듈 컨트롤러로 옮기고 결과를 템플릿에 assign()하거나, Smarty 플러그인을 등록하세요. 그런 다음 다시 검사하세요.');
define('_XOOPS_SMARTY5_GATE_RESCAN', '다시 검사');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', '위에 나열된 템플릿에 렌더링되지 않는 Smarty 4 비호환 태그가 있음을 이해하며, 그래도 계속 진행하겠습니다.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', '차단 요소가 있어도 계속');
define('_XOOPS_SMARTY5_GATE_PROCEED', '차단 요소가 없습니다 — 업그레이드를 진행할 수 있습니다.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Smarty 5를 위한 템플릿 준비</h3>

<p>XOOPS 2.7.x는 <strong>Smarty 4</strong>에서 실행됩니다. 이 준비 상태 검사는 지금은 사이트가 Smarty 4에서 계속 잘 동작하도록 유지하면서, 나중에 예상치 못한 문제가 없도록 향후 Smarty 5 엔진에 대비합니다:</p>
<ul>
<li><strong>차단 요소</strong>(<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>)는 빨간색으로 표시되며, 업그레이드를 시작하기 전에 반드시 제거해야 합니다.</li>
<li><strong>상위 호환</strong> 항목(블록 상속, <code>date_format</code>)은 요청 시 자동으로 수정됩니다. 먼저 백업하며, Smarty 4에서의 출력은 동일합니다.</li>
<li><strong>수동 작업</strong> 항목(<code>{insert}</code>, <code>{make_nocache}</code>, 로케일 날짜 형식, 네이티브 수정자)은 계획을 세울 수 있도록 보고만 하며, 조용히 다시 쓰지 않습니다.</li>
</ul>
EOT,
);
