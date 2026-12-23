<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s 파일을 업데이트하여 Apache 2.4에서도 Apache 2.2와 동일하게 접근이 거부되도록 했습니다');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '%s 파일을 쓸 수 없습니다. 이 파일은 아직 Apache 2.2 구문을 사용하고 있어, Apache 2.4에서는 접근을 거부하는 대신 서버 오류를 반환합니다. 이번 릴리스의 xoops_data/.htaccess로 교체하십시오.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', '더 이상 사용하지 않는 에셋 %s을(를) 삭제할 수 없습니다. 직접 삭제하거나 디렉터리 권한을 수정한 후 다시 시도하십시오.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', '%s을(를) 검사할 수 없습니다. 파일 및 디렉터리 권한을 확인한 후 다시 시도하십시오.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', '사용하지 않는 테마 Bootstrap 파일 보관');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'xBootstrap5 및 xSwatch5에 대한 선택적 정리입니다. 템플릿과 사용자 지정 페이지가 더 이상 테마 폴더에서 Bootstrap을 불러오지 않는 경우에만 선택하십시오. 인식된 기본 파일은 xoops_data 아래의 복구 폴더로 이동됩니다. 그대로 유지하려면 계속을 선택하십시오.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', '복구 폴더: %s. 보관된 파일을 복원하려면 해당 테마 경로로 다시 복사하십시오.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '%s을(를) 안전하게 보관할 수 없습니다. xoops_data와 테마 디렉터리에 쓸 수 있고 같은 파일 시스템에서 하드 링크가 지원되는지 확인하십시오.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', '%s 정리를 완료할 수 없습니다. 수동으로 복원하기 전에 %s에 보존된 항목을 검토하십시오.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'information_schema에서 %1$s의 인덱스를 읽을 수 없어, 만료된 로그인 토큰을 삭제하기 위한 인덱스를 확인하거나 추가할 수 없습니다. 데이터베이스 오류 로그와 데이터베이스 사용자가 해당 테이블에 대한 권한을 가지고 있는지 확인한 후 다시 시도하십시오. 인덱스를 직접 추가했더라도 인덱스를 읽을 수 있을 때까지 업그레이드를 완료할 수 없습니다 (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', '만료된 로그인 토큰을 삭제하기 위한 인덱스를 %1$s에 추가할 수 없습니다. 직접 추가한 후 다시 시도하십시오: %2$s');
