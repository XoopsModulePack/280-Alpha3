<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.
*/

/**
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    XOOPS Development Team
 */

$define = static function (string $name, mixed $value): void {
    if (!\defined($name)) {
        \define($name, $value);
    }
};

$define('_CO_MTOOLS_GDLIBSTATUS', 'GD 라이브러리 지원: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'GD 라이브러리 버전: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>사용 안 함</span> (썸네일을 사용할 수 없음)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>사용</span> (썸네일 사용 가능)');
$define('_CO_MTOOLS_IMAGEINFO', '서버 상태');
$define('_CO_MTOOLS_MAXPOSTSIZE', '허용되는 최대 게시물 크기 (php.ini의 post_max_size 지시어): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', '허용되는 최대 업로드 크기 (php.ini의 upload_max_filesize 지시어): ');
$define('_CO_MTOOLS_MEMORYLIMIT', '메모리 제한 (php.ini의 memory_limit 지시어): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>다운로드 메타 버전:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>꺼짐</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>켜짐</span>');
$define('_CO_MTOOLS_SERVERPATH', 'XOOPS 루트까지의 서버 경로: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', '서버 업로드 상태: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>PHP ini 파일에서 가져온 정보:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', '참고: 업로드 경로에는 *반드시* 업로드 폴더의 전체 서버 경로가 포함되어야 합니다.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>인쇄</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>PDF 만들기</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', '업데이트 실패 - \'%s\' 필드의 이름을 바꿀 수 없습니다');
$define('_CO_MTOOLS_UPGRADEFAILED1', '업데이트 실패 - 새 필드를 추가할 수 없습니다');
$define('_CO_MTOOLS_UPGRADEFAILED2', '업데이트 실패 - \'%s\' 테이블의 이름을 바꿀 수 없습니다');
$define('_CO_MTOOLS_ERROR_COLUMN', '데이터베이스에 열을 만들 수 없습니다: %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', '이 모듈에는 XOOPS %s 이상이 필요합니다 (설치된 버전: %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', '이 모듈에는 PHP %s 이상이 필요합니다 (설치된 버전: %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Tag 모듈에서 태그를 제거할 수 없습니다');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', '업로드 폴더가 삭제되었습니다');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', '%s 디렉터리를 삭제할 수 없습니다');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', '%s을(를) 삭제할 수 없습니다');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', '플러그인을 불러올 수 없습니다');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', '다음 관리 화면으로 돌아가기: ');
$define('_CO_MTOOLS_' . 'OVERVIEW', '개요');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', '면책 조항');
$define('_CO_MTOOLS_' . 'LICENSE', '라이선스');
$define('_CO_MTOOLS_' . 'SUPPORT', '지원');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', '테스트 데이터 생성');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', '레코드 수');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', '언어');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', '시드 (선택 사항)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', '추가');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', '교체');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', '이 언어용 텍스트 생성기가 없습니다');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', '생성 옵션이 올바르지 않습니다.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', '양식이 올바르지 않거나 만료되었습니다. 양식을 다시 여세요.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', '교체하면 이 테이블의 기존 행이 모두 삭제됩니다.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', '이 쓰기 작업은 되돌릴 수 없습니다.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', '교체 확인');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '%d개 행을 생성했습니다 (시드: %d).');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', '변경된 행이 없습니다. 샘플 업로드 파일을 %s에 복사할 수 없습니다.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', '완료된 다음 파일 쓰기를 가져오기 전 백업과 비교하고, 필요하면 복원하세요: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', '데이터 세트');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', '행');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', '샘플 데이터 가져오기');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', '테이블을 YAML로 내보내기');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', '내보낸 파일은 모듈의 공개 폴더에 저장되므로 샘플 데이터만 포함해야 합니다.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', '내보내기 라벨 (선택 사항)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', '이 데이터 세트 삭제');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', '양식이 올바르지 않거나 만료되었습니다. 양식을 다시 여세요.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', '로컬에서 내보낸 항목만 삭제할 수 있습니다.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', '%s 및 여기에 포함된 업로드 파일을 삭제하시겠습니까?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', '%s을(를) 가져오시겠습니까? 현재 모듈 데이터가 모두 삭제됩니다. MyISAM 변경 사항은 되돌릴 수 없습니다.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', '샘플은 모듈 버전 %s을(를) 사용합니다. 설치된 버전은 %s입니다.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', '이 세트에는 업로드 파일이 없습니다. 참조된 파일이 없을 수 있습니다.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', '확인');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', '데이터 세트가 삭제되었습니다.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', '다시 삭제 시도:');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', '샘플 데이터 가져오기 (현재 데이터가 모두 삭제됩니다)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', '샘플 데이터를 가져오시겠습니까? (현재 데이터가 모두 삭제됩니다)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', '샘플 데이터를 가져왔습니다');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', '샘플 데이터 행은 가져왔지만 다음 폴더를 복사할 수 없었습니다 (파일 복사는 웹마스터만 가능): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', '테이블을 YAML로 내보내기');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', '테이블을 YAML로 내보냈습니다');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', '샘플 데이터 지우기');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', '샘플 데이터를 지웠습니다');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', '샘플 데이터를 지우시겠습니까? (현재 데이터가 모두 삭제됩니다)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'DB 스키마를 YAML로 내보내기');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'DB 스키마를 YAML로 내보냈습니다');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', '오류: DB 스키마를 YAML로 내보내지 못했습니다');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', '샘플 버튼을 표시하시겠습니까?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', '예를 선택하면 관리자에게 "샘플 데이터 추가" 버튼이 표시됩니다. 처음 설치할 때의 기본값은 예입니다.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', '가져오기 버튼 숨기기');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', '가져오기 버튼 표시');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', '샘플 데이터를 가져오지 못했습니다');

$define('_CO_MTOOLS_' . 'CONFIRM', '확인');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>가나다순으로 항목 보기</span>');
$define('_CO_MTOOLS_' . 'OTHER', '기타');
$define('_CO_MTOOLS_' . 'ALL', '전체');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', '접근 권한');
$define('_CO_MTOOLS_' . 'ACTION', '작업');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', '활성 권한');
$define('_CO_MTOOLS_' . 'BADMIN', '블록 관리');
$define('_CO_MTOOLS_' . 'BLKDESC', '설명');
$define('_CO_MTOOLS_' . 'CBCENTER', '가운데 중앙');
$define('_CO_MTOOLS_' . 'CBLEFT', '가운데 왼쪽');
$define('_CO_MTOOLS_' . 'CBRIGHT', '가운데 오른쪽');
$define('_CO_MTOOLS_' . 'SBLEFT', '왼쪽');
$define('_CO_MTOOLS_' . 'SBRIGHT', '오른쪽');
$define('_CO_MTOOLS_' . 'SIDE', '정렬');
$define('_CO_MTOOLS_' . 'TITLE', '제목');
$define('_CO_MTOOLS_' . 'VISIBLE', '표시');
$define('_CO_MTOOLS_' . 'VISIBLEIN', '표시 위치');
$define('_CO_MTOOLS_' . 'WEIGHT', '표시순');

$define('_CO_MTOOLS_' . 'PERMISSIONS', '권한');
$define('_CO_MTOOLS_' . 'BLOCKS', '블록 관리');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', '블록/그룹 관리');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', '관리');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', '새 블록 추가');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', '블록 편집');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', '블록 복제');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', '관리자 그룹');
$define('_CO_MTOOLS_' . 'BCACHETIME', '캐시 시간');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', '블록 관리');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', '업데이트했습니다');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', '템플릿 관리');
$define('_CO_MTOOLS_' . 'GENERATE', '생성');
$define('_CO_MTOOLS_' . 'FILENAME', '파일 이름');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', '마이그레이션');
$define('_CO_MTOOLS_' . 'FOLDER_YES', '"%s" 폴더가 있습니다');
$define('_CO_MTOOLS_' . 'FOLDER_NO', '"%s" 폴더가 없습니다. CHMOD 777 권한으로 지정된 폴더를 만드세요.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', '개발 도구 버튼을 표시하시겠습니까?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', '예를 선택하면 관리자에게 "마이그레이션" 탭과 기타 개발 도구가 표시됩니다.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', '피드백');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', '데이터베이스를 현재 스키마로 마이그레이션했습니다.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', '경고! 개발자 전용 기능입니다. 현재 데이터베이스에서 스키마 파일을 작성할지 확인하세요.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', '현재 스키마 파일을 작성했습니다');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', '새 버전: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>사용 가능</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>사용 불가</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>필요한 권한은 ( %d )이지만 현재 권한은 ( %d )입니다</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', '폴더 만들기');
$define('_CO_MTOOLS_' . 'SETMPERM', '권한 설정');
$define('_CO_MTOOLS_' . 'DIRCREATED', '디렉터리를 만들었습니다');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', '디렉터리를 만들 수 없습니다');
$define('_CO_MTOOLS_' . 'PERMSET', '권한을 설정했습니다');
$define('_CO_MTOOLS_' . 'PERMNOTSET', '권한을 설정할 수 없습니다');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', '파일을 복사했습니다');
$define('_CO_MTOOLS_FILENOTCOPIED', '파일을 복사할 수 없습니다');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', '외부 이미지 설정');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', '이미지 표시 너비');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', '이미지를 표시할 너비');
$define('_CO_MTOOLS_IMAGE_HEIGHT', '이미지 표시 높이');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', '이미지를 표시할 높이');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- 외부 이미지 설정 ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', '이미지 업로드 경로');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', '이미지를 업로드할 경로');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', '이미지 파일 크기 (바이트)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','이미지 파일의 최대 크기 (바이트)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', '모듈 통계');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', '카테고리:');
$define('_CO_MTOOLS_TOTAL_ITEMS', '항목');
$define('_CO_MTOOLS_TOTAL_OFFLINE', '미게시');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', '게시됨');
$define('_CO_MTOOLS_TOTAL_REJECTED', '거부됨');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', '검토 대기');

$define('_CO_MTOOLS_ERROR403', '이 페이지를 볼 권한이 없습니다!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', '긴 텍스트 필드를 자를 글자 수');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', '긴 텍스트 필드를 자를 때의 최대 글자 수를 설정합니다');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', '이 블록을 삭제하시겠습니까?');

//Cloning
$define('_CO_MTOOLS_CLONE', '복제');
$define('_CO_MTOOLS_CLONE_DSC', '모듈 복제가 이렇게 쉬웠던 적은 없습니다! 원하는 이름을 입력하고 전송 버튼을 누르기만 하면 됩니다!');
$define('_CO_MTOOLS_CLONE_TITLE', '%s 복제');
$define('_CO_MTOOLS_CLONE_NAME', '새 모듈의 이름을 정하세요');
$define('_CO_MTOOLS_CLONE_NAME_DSC', '특수 문자를 사용하지 마세요! <br>기존 모듈의 디렉터리 이름이나 데이터베이스 테이블 이름을 선택하지 마세요!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', '오류: 모듈 이름이 올바르지 않습니다. 다른 이름을 사용해 보세요!');
$define('_CO_MTOOLS_CLONE_EXISTS', '오류: 이미 사용 중인 모듈 이름입니다. 다른 이름을 사용해 보세요!');
$define('_CO_MTOOLS_CLONE_CONGRAT', '축하합니다! %s을(를) 만들었습니다!<br>언어 파일을 수정해야 할 수도 있습니다.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', '주의: 새 모듈 로고를 만들지 못했습니다. assets/images/logo_module.png 파일을 직접 수정해 주세요!');
$define('_CO_MTOOLS_CLONE_FAIL', '죄송합니다. 새 복제본을 만들지 못했습니다. \'modules\' 폴더에 임시로 쓰기 권한(CHMOD 777)을 설정한 후 다시 시도해 보세요.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'JSON LD로 스키마 마크업 생성');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', '검색 엔진이 웹 페이지의 콘텐츠를 더 잘 이해할 수 있도록 모듈에 구조화된 데이터를 표시합니다');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', '저장소를 찾을 수 없음: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', '릴리스 버전을 찾을 수 없음: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', '업로드 폴더의 이름을 바꿀 수 없습니다. 직접 바꿔 주세요');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS가 /class/libraries/vendor/tecnickcom/tcpdf/에 설치되어 있지 않습니다 <br> 설치 방법은 /docs/readme.txt를 읽거나 도움말 탭을 클릭하여 확인하세요!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', '내보내기에 실패하여 아무것도 내보내지 않았습니다: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', '데이터베이스 스키마 내보내기를 사용할 수 없습니다.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', '블록 권한을 저장할 수 없었고 이전 권한도 복원할 수 없었습니다. 블록 권한을 확인하세요.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', '블록 권한을 저장할 수 없어 이전 권한을 유지했습니다.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', '커밋된 테이블: %s. 완료된 파일 쓰기: %s. 실패한 폴더를 다시 복사하거나, 나열된 데이터와 파일을 가져오기 전 백업에서 복원하세요. 새로 만들어진 파일은 삭제하세요.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', '이 모듈에는 권한 샘플 파일이 없어 권한을 변경하지 않았습니다.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', '건너뛴 잘못된 권한 행: %d개.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', '테이블이 트랜잭션 없이 변경되었습니다. 이유: %s. 실패했더라도 되돌릴 수 없었습니다.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', '권한 샘플 파일에 둘 이상의 모듈에 대한 권한 부여가 있어 건너뛰었습니다. 모듈의 권한은 변경하지 않았습니다.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', '%s을(를) 참조하는 외래 키를 모두 읽을 수 없었습니다. 행 삭제가 다른 테이블에 영향을 주었는지 확인하세요.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', '권한 샘플 파일에 유효한 권한 부여가 없어 건너뛰었습니다. 모듈의 권한은 변경하지 않았습니다.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', '일부 블록 권한은 저장되었지만 나머지는 저장할 수 없었습니다. 해당 블록은 이전 권한을 유지합니다. 블록 권한을 확인하세요.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', '블록은 삭제되었지만 해당 권한은 제거할 수 없었습니다. 블록 권한을 확인하세요.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', '참조된 파일 %s은(는) 웹마스터가 내보내야 합니다.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', '%s의 파일 이름 또는 확장자는 허용되지 않습니다. 내보내기 전에 참조를 수정하세요.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', '%s에 파일이 없습니다. 파일을 해당 위치에 넣거나 이 파일을 참조하는 레코드를 삭제한 후 다시 내보내세요.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', '파일 %s의 실제 위치가 모듈 업로드 폴더 밖입니다. 파일을 해당 폴더 안에 넣으세요.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', '%s의 파일 또는 업로드 폴더가 링크입니다. 일반 파일과 폴더를 사용하세요.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', '%s의 내보내기 대상이 안전하지 않습니다. 샘플 디렉터리와 그 안의 링크를 확인하세요.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', '%s의 내보내기 폴더를 만들 수 없습니다. 디렉터리 권한과 여유 공간을 확인하세요.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', '%s을(를) 읽거나 복사할 수 없습니다. 파일 권한과 여유 공간을 확인하세요.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', '내보내는 동안 %s의 체크섬이 변경되었습니다. 파일 업데이트가 끝난 후 다시 시도하세요.');
