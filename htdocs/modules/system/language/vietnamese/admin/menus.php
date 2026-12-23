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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Quản lý menu');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Quay lại danh sách menu');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Xem theo danh mục');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Mẹo:</strong><ul><li>Dùng hằng số ngôn ngữ (ví dụ MENUS_HOME) làm tiêu đề để chúng có thể được dịch.</li><li>Tạo tệp menus.php tùy chỉnh trong thư mục ngôn ngữ của bạn để ghi đè giá trị của các hằng số.</li><li>Kéo các mục để sắp xếp lại. Hỗ trợ lồng tối đa 3 cấp.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Hoạt động');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Đã bật');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Đã tắt');
define('_AM_SYSTEM_MENUS_SAVED', 'Đã lưu thành công');
define('_AM_SYSTEM_MENUS_DELETED', 'Đã xóa thành công');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Đã lưu thứ tự');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Danh sách danh mục');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Danh sách mục');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Thêm danh mục');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Sửa danh mục');
define('_AM_SYSTEM_MENUS_DELCAT', 'Xóa danh mục');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Tiêu đề danh mục');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Có thể dùng tên một hằng số ngôn ngữ (ví dụ MENUS_HOME) ở đây để nhãn có thể dịch được.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Tiền tố (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Mã đánh dấu tùy chọn hiển thị trước tiêu đề danh mục, chẳng hạn biểu tượng Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Hậu tố (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Mã đánh dấu tùy chọn hiển thị sau tiêu đề danh mục.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Liên kết của chính danh mục, chẳng hạn “index.php” hoặc một URL tuyệt đối.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Đích liên kết');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Vị trí');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Bạn có chắc muốn xóa danh mục “%s” và tất cả các mục của nó không?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Thêm mục');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Sửa mục');
define('_AM_SYSTEM_MENUS_DELITEM', 'Xóa mục');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Tiêu đề mục');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Có thể dùng tên một hằng số ngôn ngữ ở đây để nhãn có thể dịch được.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Tiền tố (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Mã đánh dấu tùy chọn hiển thị trước tiêu đề mục, chẳng hạn biểu tượng Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Hậu tố (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Mã đánh dấu tùy chọn hiển thị sau tiêu đề mục. Hỗ trợ trình giữ chỗ <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Đích liên kết');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Vị trí');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Mục cha');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Danh mục');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Bạn có chắc muốn xóa mục “%s” và các mục con của nó không?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Cùng cửa sổ');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Cửa sổ mới');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Các nhóm có thể xem danh mục này');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Người dùng phải có quyền truy cập danh mục thì mới thấy bất kỳ mục nào của nó.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Các nhóm có thể xem mục này');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Quyền của mục được kiểm tra sau quyền của danh mục cha.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Các thay đổi của menu đã được lưu, nhưng không thể lưu quyền của nhóm. Hãy kiểm tra nhóm nào có quyền truy cập.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Không tìm thấy danh mục');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Không thể xóa danh mục được bảo vệ');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Không thể bật: danh mục đang tắt');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Không tìm thấy mục');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Không thể xóa mục được bảo vệ');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Đã chọn mục cha không hợp lệ');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Không thể đặt mục cha: sẽ tạo ra tham chiếu vòng');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Vượt quá độ sâu lồng nhau tối đa (3 cấp)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Không thể bật: mục cha đang tắt');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Danh mục này không có mục menu con nào.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Hãy bật mục này trước khi sửa');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Hãy bật mục này trước khi xóa');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
