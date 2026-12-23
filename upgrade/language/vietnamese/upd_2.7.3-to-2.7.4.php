<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Không thể đọc information_schema để kiểm tra bảng user_2fa');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Không thể đọc information_schema; bảng user_2fa chưa được tạo');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Không thể đọc bảng config để kiểm tra tùy chọn twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Không thể đọc bảng configoption để kiểm tra các lựa chọn của twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Không thể đọc bảng config; tùy chọn twofactor_mode chưa được thêm');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'Không tìm thấy dòng tùy chọn twofactor_mode sau khi thêm');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Không thể đọc bảng configoption; các lựa chọn của twofactor_mode chưa được thêm');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Không thể đọc bảng smiles để kiểm tra biểu tượng cảm xúc của SCEditor');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Không thể kiểm tra các tùy chọn Trình soạn thảo');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Các tùy chọn Trình soạn thảo chưa được thêm');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Không tìm thấy tùy chọn %s cho các lựa chọn của nó');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'Danh mục tùy chọn %d đã được một danh mục khác sử dụng; các tùy chọn Trình soạn thảo cần ID đó');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Không thể giành khóa di chuyển %s; hãy thử nâng cấp lại');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Không thể nhả khóa di chuyển %s');
