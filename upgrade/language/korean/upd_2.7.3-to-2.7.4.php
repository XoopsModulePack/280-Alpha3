<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'information_schema를 읽을 수 없어 user_2fa 테이블을 확인하지 못했습니다');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'information_schema를 읽을 수 없어 user_2fa 테이블이 생성되지 않았습니다');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'config 테이블을 읽을 수 없어 twofactor_mode 환경설정을 확인하지 못했습니다');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'configoption 테이블을 읽을 수 없어 twofactor_mode 옵션을 확인하지 못했습니다');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'config 테이블을 읽을 수 없어 twofactor_mode 환경설정이 삽입되지 않았습니다');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'twofactor_mode 환경설정 행이 삽입 후에 발견되지 않았습니다');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'configoption 테이블을 읽을 수 없어 twofactor_mode 옵션이 삽입되지 않았습니다');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'smiles 테이블을 읽을 수 없어 SCEditor 이모티콘을 확인하지 못했습니다');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', '편집기 환경설정을 확인할 수 없었습니다');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', '편집기 환경설정이 삽입되지 않았습니다');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', '옵션의 상위가 되는 %s 환경설정을 찾을 수 없었습니다');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', '환경설정 카테고리 %d은(는) 이미 다른 카테고리에서 사용 중입니다. 편집기 환경설정에는 이 ID가 필요합니다');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', '%s 마이그레이션 잠금을 얻을 수 없었습니다. 업그레이드를 다시 시도하세요');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', '%s 마이그레이션 잠금을 해제할 수 없었습니다');
