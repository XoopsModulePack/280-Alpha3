<?php
/**
 * Two-factor management strings.
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @package             core
 * @since               2.7.4
 */

define('_US_2FAM_TITLE', 'Xác thực hai yếu tố');
define('_US_2FAM_PASSWORD', 'Mật khẩu hiện tại của bạn');
define('_US_2FAM_ENABLE', 'Thiết lập trình xác thực');
define('_US_2FAM_CONFIRM', 'Xác nhận trình xác thực');
define('_US_2FAM_CHOOSE', 'Chọn cách bạn muốn nhận bước thứ hai: một ứng dụng xác thực, hoặc mã qua email.');
define('_US_2FAM_ENABLE_EMAIL', 'Sử dụng mã qua email');
define('_US_2FAM_EMAIL_HELP', 'Mã qua email: mỗi khi bạn đăng nhập, một mã sáu chữ số sẽ được gửi đến %s. Kém an toàn hơn ứng dụng xác thực, vì bất kỳ ai đọc được email của bạn cũng có thể vượt qua bước này.');
define('_US_2FAM_EMAIL_STEP', 'Chúng tôi đã gửi mã sáu chữ số đến %s. Nhập mã đó bên dưới để xác nhận. Mã có hiệu lực trong mười phút.');
define('_US_2FAM_CONFIRM_EMAIL', 'Xác nhận mã qua email');
define('_US_2FAM_CODE_HELP_EMAIL', 'Mã sáu chữ số trong email chúng tôi vừa gửi cho bạn.');
define('_US_2FAM_ENABLED_EMAIL', 'Mã qua email đã được đăng ký. Để thực hiện thay đổi, hãy nhập mật khẩu hiện tại của bạn và mã chúng tôi gửi qua email, hoặc một mã khôi phục. Sử dụng nút bên dưới để yêu cầu mã.');
define('_US_2FAM_SEND', 'Gửi mã cho tôi');
define('_US_2FAM_MANUAL', 'Khóa thiết lập thủ công');
define('_US_2FAM_SCAN', 'Mã QR cho ứng dụng xác thực của bạn');
define('_US_2FAM_STEP_APP', 'Bạn cần một trình xác thực: bất kỳ ứng dụng hoặc trình quản lý mật khẩu nào tạo mã dùng một lần dựa trên thời gian (TOTP) đều được, trên điện thoại hoặc máy tính của bạn. Nếu bạn chưa có, hãy cài đặt một ứng dụng bạn chọn trước (ví dụ: Google Authenticator, Microsoft Authenticator, Aegis hoặc FreeOTP).');
define('_US_2FAM_STEP_ADD', 'Trong ứng dụng, thêm một tài khoản: quét mã QR này, hoặc chọn nhập thủ công và gõ khóa thiết lập được hiển thị bên dưới.');
define('_US_2FAM_STEP_CODE', 'Ứng dụng giờ đây hiển thị mã sáu chữ số thay đổi mỗi 30 giây. Gõ mã đang hiển thị ngay lúc này vào ô bên dưới và xác nhận.');
define('_US_2FAM_CODE_HELP', 'Mã sáu chữ số mà ứng dụng xác thực của bạn đang hiển thị ngay lúc này.');
define('_US_2FAM_HTTP', 'Kết nối này sử dụng HTTP thông thường. Mật khẩu, phiên làm việc, khóa thiết lập trình xác thực và các mã khôi phục của bạn có thể bị chặn. Hãy sử dụng HTTPS bất cứ khi nào có thể.');
define('_US_2FAM_CODES', 'Hãy lưu các mã khôi phục này ngay bây giờ');
define('_US_2FAM_CODES_HELP', 'Mỗi mã chỉ dùng được một lần. Các mã này sẽ không được hiển thị lại. Hãy giữ chúng ở nơi an toàn, tách biệt với tài khoản này.');
define('_US_2FAM_DISABLE', 'Tắt xác thực hai yếu tố');
define('_US_2FAM_REGENERATE', 'Thay thế mã khôi phục');
define('_US_2FAM_ENABLED', 'Một trình xác thực đã được đăng ký. Nhập mật khẩu hiện tại của bạn và một mã xác thực hoặc mã khôi phục để thực hiện thay đổi.');
define('_US_2FAM_DISABLED', 'Xác thực hai yếu tố đang bị tắt.');
define('_US_2FAM_PAUSED', 'Trang web đã tạm dừng các thử thách hai yếu tố. Yếu tố của bạn vẫn được giữ lại, và tùy chọn "ghi nhớ tôi" vẫn không khả dụng đối với các tài khoản đã đăng ký.');
define('_US_2FAM_UNAVAILABLE', 'Việc thiết lập hoặc quản lý hai yếu tố không khả dụng. Vui lòng liên hệ với quản trị viên trang web.');
define('_US_2FAM_STARTAGAIN', 'Thiết lập đã hết hạn hoặc tài khoản đã thay đổi. Nhập mật khẩu của bạn để bắt đầu lại việc thiết lập.');
define('_US_2FAM_BADPASSWORD', 'Mật khẩu hiện tại của bạn không được chấp nhận.');
define('_US_2FAM_RESET', 'Đặt lại xác thực hai yếu tố của người dùng này');
define('_US_2FAM_STATUS_NONE', 'Chưa đăng ký');
define('_US_2FAM_STATUS_TOTP', 'Đã đăng ký ứng dụng xác thực');
define('_US_2FAM_STATUS_EMAIL', 'Đã đăng ký mã qua email');
define('_US_2FAM_STATUS_UNAVAILABLE', 'Không có trạng thái');
define('_US_2FAM_RESET_HELP', 'Thao tác này sẽ tắt yếu tố thứ hai của người dùng, bất kể phương thức đã đăng ký, và thu hồi các mã khôi phục cùng cookie "ghi nhớ tôi" của họ. Các phiên đã đăng nhập hiện có vẫn hoạt động. Nhập mật khẩu quản trị viên của chính bạn để xác nhận.');
define('_US_2FAM_RESET_DONE', 'Xác thực hai yếu tố của người dùng đã được đặt lại.');
define('_US_2FAM_BACK', 'Quay lại tài khoản');
define('_US_2FAM_DONE', 'Xác thực hai yếu tố đã được bật.');
define('_US_2FAM_REPLACED', 'Các mã khôi phục trước đó đã bị thu hồi.');
define('_US_2FAM_NOTICE_SUBJECT', '%s: xác thực hai yếu tố đã thay đổi');
define('_US_2FAM_NOTICE_BODY', 'Xác thực hai yếu tố hoặc mã khôi phục cho tài khoản của bạn tại %s đã được thay đổi từ %s. Nếu không phải bạn, hãy liên hệ với quản trị viên trang web.');
define('_US_2FAM_RESET_SUBJECT', '%s: một quản trị viên đã đặt lại xác thực hai yếu tố của bạn');
define('_US_2FAM_RESET_BODY', 'Một quản trị viên đã tắt yếu tố thứ hai của bạn và thu hồi các mã khôi phục của nó tại %s từ %s. Các phiên đã đăng nhập hiện có vẫn hoạt động. Hãy đăng nhập và thiết lập lại xác thực hai yếu tố. Liên hệ với quản trị viên trang web nếu điều này ngoài dự kiến.');
