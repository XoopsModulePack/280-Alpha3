<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s đã được cập nhật để Apache 2.4 từ chối truy cập vào tệp này giống như Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'Không thể ghi %s. Tệp vẫn dùng cú pháp Apache 2.2, mà Apache 2.4 sẽ phản hồi bằng lỗi máy chủ thay vì từ chối truy cập. Hãy thay thế bằng xoops_data/.htaccess từ bản phát hành này.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Không thể xóa tài nguyên lỗi thời %s. Hãy xóa thủ công hoặc sửa quyền của thư mục chứa nó rồi thử lại.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Không thể kiểm tra %s. Hãy kiểm tra quyền của tệp và thư mục rồi thử lại.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Lưu trữ các tệp Bootstrap không dùng của giao diện');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Dọn dẹp tùy chọn cho xBootstrap5 và xSwatch5. Chỉ chọn mục này nếu các mẫu giao diện và trang tùy chỉnh của bạn không còn tải Bootstrap từ thư mục giao diện của chúng. Các tệp gốc được nhận diện sẽ được chuyển vào một thư mục khôi phục trong xoops_data. Chọn Tiếp tục để giữ nguyên chúng.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Thư mục khôi phục: %s. Để khôi phục một tệp đã lưu trữ, hãy chép nó trở lại đường dẫn giao diện tương ứng.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Không thể lưu trữ %s một cách an toàn. Hãy kiểm tra xoops_data và thư mục giao diện có thể ghi được và hỗ trợ liên kết cứng trên cùng một hệ thống tệp.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Không thể hoàn tất việc dọn dẹp %s. Hãy xem lại mục được giữ lại tại %s trước khi khôi phục thủ công.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Không thể đọc các chỉ mục của %1$s từ information_schema, nên không thể kiểm tra hoặc thêm chỉ mục dùng để xóa các mã đăng nhập đã hết hạn. Hãy kiểm tra nhật ký lỗi cơ sở dữ liệu và xem người dùng cơ sở dữ liệu có quyền trên bảng đó không, rồi thử lại; quá trình nâng cấp không thể hoàn tất cho đến khi đọc được các chỉ mục, kể cả khi bạn tự thêm chỉ mục (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Không thể thêm chỉ mục dùng để xóa các mã đăng nhập đã hết hạn vào %1$s. Hãy tự thêm và thử lại: %2$s');
