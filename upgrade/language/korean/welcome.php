<?php

// _LANGCODE: ko
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS 업그레이드 프로그램</h2>

<p>
<em>치받이</em> 이 XOOPS 설치를 검사하고 호환 가능하도록 필요한 패치를 적용합니다. 
새로운 XOOPS 코드로. 패치에는 데이터베이스 변경 사항, 새로운 데이터베이스에 대한 기본 설정 추가가 포함될 수 있습니다.
구성 항목, 파일 및 데이터 업데이트 등.
마법사는 각 단계를 사이트의 현재 상태와 대조해 확인하므로, 이전 버전의 단계에도 아직 처리할 작업이 남아 있을 수 있습니다.
<p>
각 패치 후에 업그레이드 프로그램은 상태를 보고하고 입력이 계속될 때까지 기다립니다. 에서
업그레이드가 끝나면 제어권이 시스템 모듈 업데이트 기능으로 전달됩니다.

<div class="alert alert-warning">
업그레이드가 완료되면 다음을 잊지 마세요.
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> 업그레이드 폴더 삭제</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> 변경된 모듈을 업데이트하십시오.</li>
</div>

EOT,
);

// ---- scaffolded for [korean] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', '데이터베이스, mainfile.php, xoops_data 폴더의 최신 백업이 있으며 복원하는 방법을 알고 있습니다.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', '패치는 데이터베이스와 파일을 직접 변경하며 여기서는 되돌릴 수 없습니다. 먼저 백업한 다음 아래 상자를 선택하여 계속하세요.');
