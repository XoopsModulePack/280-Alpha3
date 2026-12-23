<?php
/**
 * @copyright    2000-2026 XOOPS Project https://xoops.org/
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       XOOPS Development Team
 * _LANGCODE    en
 * _CHARSET     UTF-8
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

//2.7.0

// Navigation
define('_AM_SYSTEM_MENUS_NAV_MAIN', '메뉴 관리자');
define('_AM_SYSTEM_MENUS_NAV_BACK', '메뉴 목록으로 돌아가기');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', '카테고리 보기');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>팁:</strong><ul><li>제목에 언어 상수(예: MENUS_HOME)를 사용하면 번역할 수 있습니다.</li><li>언어 폴더에 사용자 지정 menus.php를 만들면 상수 값을 덮어쓸 수 있습니다.</li><li>항목을 끌어서 순서를 바꿀 수 있습니다. 중첩은 최대 3단계까지 지원합니다.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', '활성');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', '사용');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', '사용 안 함');
define('_AM_SYSTEM_MENUS_SAVED', '저장되었습니다');
define('_AM_SYSTEM_MENUS_DELETED', '삭제되었습니다');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', '순서가 저장되었습니다');
define('_AM_SYSTEM_MENUS_LISTCAT', '카테고리 목록');
define('_AM_SYSTEM_MENUS_LISTITEM', '항목 목록');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', '카테고리 추가');
define('_AM_SYSTEM_MENUS_EDITCAT', '카테고리 편집');
define('_AM_SYSTEM_MENUS_DELCAT', '카테고리 삭제');
define('_AM_SYSTEM_MENUS_CATTITLE', '카테고리 제목');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', '여기에 언어 상수 이름(예: MENUS_HOME)을 사용하면 레이블을 번역할 수 있습니다.');
define('_AM_SYSTEM_MENUS_CATPREFIX', '접두어 (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', '카테고리 제목 앞에 표시할 선택적 마크업입니다(예: Font Awesome 아이콘).');
define('_AM_SYSTEM_MENUS_CATSUFFIX', '접미어 (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', '카테고리 제목 뒤에 표시할 선택적 마크업입니다.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', '카테고리 자체의 링크입니다(예: “index.php” 또는 절대 URL).');
define('_AM_SYSTEM_MENUS_CATTARGET', '링크 대상');
define('_AM_SYSTEM_MENUS_CATPOSITION', '위치');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', '카테고리 “%s”와(과) 모든 항목을 삭제하시겠습니까?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', '항목 추가');
define('_AM_SYSTEM_MENUS_EDITITEM', '항목 편집');
define('_AM_SYSTEM_MENUS_DELITEM', '항목 삭제');
define('_AM_SYSTEM_MENUS_ITEMTITLE', '항목 제목');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', '여기에 언어 상수 이름을 사용하면 레이블을 번역할 수 있습니다.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', '접두어 (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', '항목 제목 앞에 표시할 선택적 마크업입니다(예: Font Awesome 아이콘).');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', '접미어 (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', '항목 제목 뒤에 표시할 선택적 마크업입니다. <{xoInboxCount}> 자리 표시자를 사용할 수 있습니다.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', '링크 대상');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', '위치');
define('_AM_SYSTEM_MENUS_ITEMPARENT', '상위 항목');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', '카테고리');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', '항목 “%s”와(과) 그 하위 항목을 삭제하시겠습니까?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', '현재 창');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', '새 창');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', '이 카테고리를 볼 수 있는 그룹');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', '카테고리의 항목이 표시되려면 먼저 카테고리에 대한 접근 권한이 있어야 합니다.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', '이 항목을 볼 수 있는 그룹');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', '항목 권한은 상위 카테고리 권한을 확인한 후에 검사됩니다.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', '메뉴 변경 사항은 저장되었지만 그룹 권한을 저장할 수 없었습니다. 어떤 그룹이 접근할 수 있는지 확인하세요.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', '카테고리를 찾을 수 없습니다');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', '보호된 카테고리는 삭제할 수 없습니다');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', '활성화할 수 없습니다: 카테고리가 비활성 상태입니다');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', '항목을 찾을 수 없습니다');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', '보호된 항목은 삭제할 수 없습니다');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', '잘못된 상위 항목이 선택되었습니다');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', '상위 항목을 설정할 수 없습니다: 순환 참조가 생깁니다');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', '최대 중첩 깊이(3단계)를 초과했습니다');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', '활성화할 수 없습니다: 상위 항목이 비활성 상태입니다');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', '이 카테고리에는 하위 메뉴 항목이 없습니다.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', '편집하기 전에 이 항목을 활성화하세요');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', '삭제하기 전에 이 항목을 활성화하세요');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
