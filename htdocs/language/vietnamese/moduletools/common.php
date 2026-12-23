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

$define('_CO_MTOOLS_GDLIBSTATUS', 'Hỗ trợ thư viện GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Phiên bản thư viện GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Đã tắt</span> (Không có ảnh thu nhỏ)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Đã bật</span> (Có ảnh thu nhỏ)');
$define('_CO_MTOOLS_IMAGEINFO', 'Trạng thái máy chủ');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Kích thước dữ liệu gửi tối đa cho phép (chỉ thị post_max_size trong php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Kích thước tải lên tối đa cho phép (chỉ thị upload_max_filesize trong php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Giới hạn bộ nhớ (chỉ thị memory_limit trong php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Phiên bản siêu dữ liệu tải về:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>TẮT</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>BẬT</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Đường dẫn trên máy chủ đến thư mục gốc XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Trạng thái tải lên của máy chủ: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Thông tin lấy từ tệp ini của PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Lưu ý. Đường dẫn tải lên *PHẢI* chứa đường dẫn đầy đủ trên máy chủ đến thư mục tải lên của bạn.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>In</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Tạo PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Cập nhật thất bại - không thể đổi tên trường \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Cập nhật thất bại - không thể thêm trường mới');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Cập nhật thất bại - không thể đổi tên bảng \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Không thể tạo cột trong cơ sở dữ liệu : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Mô-đun này yêu cầu XOOPS %s+ (đang cài %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Mô-đun này yêu cầu PHP phiên bản %s+ (đang cài %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Không thể gỡ thẻ khỏi mô-đun Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Đã xóa các thư mục tải lên');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Không thể xóa thư mục %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Không thể xóa %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Không thể nạp plugin');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Quay lại trang quản trị của ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Tổng quan');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Tuyên bố miễn trừ trách nhiệm');
$define('_CO_MTOOLS_' . 'LICENSE', 'Giấy phép');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Hỗ trợ');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Tạo dữ liệu thử');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Số bản ghi');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Ngôn ngữ');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Hạt giống ngẫu nhiên (không bắt buộc)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Thêm');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Thay thế');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'không có trình tạo văn bản cho ngôn ngữ này');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Tùy chọn tạo dữ liệu không hợp lệ.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Biểu mẫu không hợp lệ hoặc đã hết hạn. Hãy mở lại biểu mẫu.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Thay thế sẽ xóa toàn bộ các dòng hiện có trong những bảng này.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Không thể hoàn tác các thao tác ghi này.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Xác nhận thay thế');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'Đã tạo %d dòng với hạt giống %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Không có dòng nào bị thay đổi. Không thể sao chép tệp tải lên mẫu vào %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Hãy đối chiếu các tệp đã ghi xong sau đây với bản sao lưu trước khi nhập và khôi phục nếu cần: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Bộ dữ liệu');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'dòng');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Nhập dữ liệu mẫu');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Xuất bảng ra YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Tệp xuất được lưu trong một thư mục công khai của mô-đun và chỉ nên chứa dữ liệu mẫu.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Nhãn bản xuất (không bắt buộc)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Xóa bộ dữ liệu này');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Biểu mẫu không hợp lệ hoặc đã hết hạn. Hãy mở lại biểu mẫu.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Chỉ có thể xóa bản xuất cục bộ.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Xóa %s và các tệp tải lên của riêng bộ này?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Nhập %s? Thao tác này xóa TOÀN BỘ dữ liệu hiện tại của mô-đun. Không thể hoàn tác thay đổi trên MyISAM.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Dữ liệu mẫu dùng mô-đun phiên bản %s. Phiên bản đang cài là %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Bộ này không có tệp tải lên. Các tệp được tham chiếu có thể bị thiếu.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Xác nhận');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Đã gỡ bộ dữ liệu.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Thử xóa lại');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Nhập dữ liệu mẫu (sẽ xóa TOÀN BỘ dữ liệu hiện tại)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Bạn có chắc muốn nhập dữ liệu mẫu? (Thao tác này sẽ xóa TOÀN BỘ dữ liệu hiện tại)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Đã nhập dữ liệu mẫu thành công');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Đã nhập các dòng dữ liệu mẫu nhưng không thể sao chép những thư mục sau (sao chép tệp cần quyền quản trị trang web): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Xuất bảng ra YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Đã xuất bảng ra YAML thành công');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Xóa sạch dữ liệu mẫu');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Đã xóa sạch dữ liệu mẫu');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Bạn có chắc muốn xóa sạch dữ liệu mẫu? (Thao tác này sẽ xóa TOÀN BỘ dữ liệu hiện tại)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Xuất lược đồ CSDL ra YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Đã xuất lược đồ CSDL ra YAML thành công');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'LỖI: Xuất lược đồ CSDL ra YAML thất bại');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Hiển thị nút dữ liệu mẫu?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Nếu chọn Có, quản trị viên sẽ thấy nút "Thêm dữ liệu mẫu". Mặc định là Có khi cài đặt lần đầu.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Ẩn các nút nhập');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Hiện các nút nhập');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Nhập dữ liệu mẫu thất bại');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Xác nhận');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Duyệt các mục theo thứ tự bảng chữ cái</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Khác');
$define('_CO_MTOOLS_' . 'ALL', 'Tất cả');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Quyền truy cập');
$define('_CO_MTOOLS_' . 'ACTION', 'Thao tác');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Quyền đang hoạt động');
$define('_CO_MTOOLS_' . 'BADMIN', 'Quản trị khối');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Mô tả');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Chính giữa');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Giữa bên trái');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Giữa bên phải');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Trái');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Phải');
$define('_CO_MTOOLS_' . 'SIDE', 'Căn chỉnh');
$define('_CO_MTOOLS_' . 'TITLE', 'Tiêu đề');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Hiển thị');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Hiển thị tại');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Thứ tự');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Quyền');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Quản trị khối');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Quản trị khối/nhóm');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Quản lý');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Thêm khối mới');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Sửa khối');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Nhân bản khối');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Nhóm quản trị');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Thời gian lưu đệm');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Quản trị khối');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Cập nhật thành công');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Quản lý mẫu giao diện');
$define('_CO_MTOOLS_' . 'GENERATE', 'Tạo');
$define('_CO_MTOOLS_' . 'FILENAME', 'Tên tệp');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Di trú');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Thư mục "%s" đã tồn tại');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Thư mục "%s" không tồn tại. Hãy tạo thư mục đã nêu với CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Hiển thị nút công cụ phát triển?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Nếu chọn Có, quản trị viên sẽ thấy thẻ "Di trú" và các công cụ phát triển khác.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Phản hồi');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Cơ sở dữ liệu đã được di trú sang lược đồ hiện tại.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Cảnh báo! Chức năng này chỉ dành cho nhà phát triển. Hãy xác nhận ghi tệp lược đồ từ cơ sở dữ liệu hiện tại.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Đã ghi tệp lược đồ hiện tại');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Phiên bản mới: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Có sẵn</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Không có sẵn</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Cần có quyền ( %d ), nhưng hiện là ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Tạo thư mục');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Đặt quyền');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Đã tạo thư mục');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Không thể tạo thư mục');
$define('_CO_MTOOLS_' . 'PERMSET', 'Đã đặt quyền');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Không thể đặt quyền');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Đã sao chép tệp');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Không thể sao chép tệp');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Cấu hình hình ảnh BÊN NGOÀI');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Chiều rộng hiển thị ảnh');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Chiều rộng dùng để hiển thị ảnh');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Chiều cao hiển thị ảnh');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Chiều cao dùng để hiển thị ảnh');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Cấu hình hình ảnh BÊN NGOÀI ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Đường dẫn tải ảnh lên');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Đường dẫn để tải ảnh lên');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Kích thước tệp ảnh (tính bằng byte)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Kích thước tối đa của tệp ảnh (tính bằng byte)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Thống kê mô-đun');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Chuyên mục:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Mục');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Không hiển thị');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Đã đăng');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Bị từ chối');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Chờ duyệt');

$define('_CO_MTOOLS_ERROR403', 'Bạn không được phép xem trang này!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Số ký tự để cắt ngắn trường văn bản dài');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Đặt số ký tự tối đa để cắt ngắn các trường văn bản dài');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Bạn có chắc muốn xóa khối này?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Nhân bản');
$define('_CO_MTOOLS_CLONE_DSC', 'Nhân bản mô-đun chưa bao giờ dễ đến thế! Chỉ cần nhập tên bạn muốn rồi bấm nút gửi!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Nhân bản %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Chọn tên cho mô-đun mới');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Không dùng ký tự đặc biệt! <br>Không chọn tên thư mục của mô-đun hoặc tên bảng cơ sở dữ liệu đã có!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'LỖI: Tên mô-đun không hợp lệ, vui lòng thử tên khác!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'LỖI: Tên mô-đun đã được dùng, vui lòng thử tên khác!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Chúc mừng! Đã tạo %s thành công!<br>Bạn có thể muốn chỉnh sửa các tệp ngôn ngữ.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Chú ý, không tạo được logo cho mô-đun mới. Hãy cân nhắc tự sửa assets/images/logo_module.png!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Rất tiếc, không tạo được bản nhân bản mới. Có thể bạn cần tạm thời cấp quyền ghi (CHMOD 777) cho thư mục \'modules\' rồi thử lại.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Tạo đánh dấu Schema bằng JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Đánh dấu mô-đun của bạn bằng dữ liệu có cấu trúc để giúp công cụ tìm kiếm hiểu rõ hơn nội dung trang web của bạn');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Không tìm thấy kho mã nguồn: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Không tìm thấy phiên bản đã phát hành: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Không thể đổi tên thư mục tải lên, vui lòng đổi tên thủ công');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS chưa được cài trong /class/libraries/vendor/tecnickcom/tcpdf/ <br> Vui lòng đọc /docs/readme.txt hoặc bấm thẻ Trợ giúp để biết cách lấy!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Xuất thất bại, không có gì được xuất: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Chức năng xuất lược đồ cơ sở dữ liệu không khả dụng.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Không thể lưu quyền của khối và không thể khôi phục quyền trước đó. Hãy kiểm tra quyền của khối.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Không thể lưu quyền của khối; các quyền trước đó được giữ nguyên.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Các bảng đã ghi nhận: %s. Các tệp đã ghi xong: %s. Hãy thử sao chép lại những thư mục bị lỗi, hoặc khôi phục dữ liệu và tệp đã liệt kê từ bản sao lưu trước khi nhập. Xóa các tệp mới được tạo.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Mô-đun không có tệp quyền mẫu; quyền của mô-đun được giữ nguyên.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Số dòng quyền không hợp lệ đã bỏ qua: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Các bảng đã được thay đổi mà không dùng giao dịch, vì %s: nếu có lỗi sẽ không thể hoàn tác.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Tệp quyền mẫu chứa quyền cấp của nhiều hơn một mô-đun nên đã bị bỏ qua; quyền của mô-đun được giữ nguyên.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Không thể đọc đầy đủ các khóa ngoại tham chiếu đến %s. Hãy kiểm tra xem việc xóa dòng có ảnh hưởng đến bảng khác không.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Tệp quyền mẫu không chứa quyền cấp hợp lệ nào nên đã bị bỏ qua; quyền của mô-đun được giữ nguyên.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Một số quyền của khối đã được lưu, số khác thì không; các khối đó giữ quyền trước đó. Hãy kiểm tra quyền của khối.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Khối đã bị xóa nhưng không thể gỡ quyền của khối. Hãy kiểm tra quyền của khối.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Quản trị trang web phải là người xuất tệp được tham chiếu %s.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Tên tệp hoặc phần mở rộng trong %s không được phép. Hãy sửa tham chiếu trước khi xuất.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Thiếu tệp tại %s. Hãy đặt tệp vào đó hoặc xóa bản ghi tham chiếu đến nó, rồi xuất lại.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Tệp %s trỏ ra ngoài thư mục tải lên của mô-đun. Hãy đặt tệp vào trong thư mục đó.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Tệp hoặc thư mục tải lên của %s là một liên kết. Hãy dùng tệp và thư mục thông thường.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Đích xuất cho %s không an toàn. Hãy kiểm tra thư mục mẫu và các liên kết trong đó.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Không thể tạo thư mục xuất cho %s. Hãy kiểm tra quyền thư mục và dung lượng còn trống.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Không thể đọc hoặc sao chép %s. Hãy kiểm tra quyền tệp và dung lượng còn trống.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Mã kiểm tra của %s đã thay đổi trong khi xuất. Hãy đợi các cập nhật tệp hoàn tất rồi thử lại.');
