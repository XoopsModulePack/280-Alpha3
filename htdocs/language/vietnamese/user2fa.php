<?php
/**
 * Second-factor challenge strings.
 *
 * A file of their own, apart from user.php: xoops_loadLanguage() falls back
 * to English for a missing file but never fills gaps in a present one, so
 * a language pack that predates the challenge renders it in English rather
 * than failing on an undefined constant.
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

// XOOPS 2.7.4: two-factor challenge
define('_US_2FA_TITLE', 'Bước thứ hai');
define('_US_2FA_PROMPT', 'Nhập mã từ ứng dụng xác thực của bạn');
define('_US_2FA_CODE', 'Mã xác thực');
define('_US_2FA_PROMPT_EMAIL', 'Chúng tôi đã gửi mã sáu chữ số đến %s. Nhập mã đó bên dưới.');
define('_US_2FA_CODE_EMAIL', 'Mã từ email của bạn');
define('_US_2FA_SEND', 'Gửi mã mới');
define('_US_2FA_SENT', 'Đã gửi mã mới đến %s. Mã có hiệu lực trong mười phút.');
define('_US_2FA_SEND_WAIT', 'Một mã đã được gửi cách đây chưa đầy một phút. Hãy kiểm tra hộp thư đến và thư mục spam trước khi yêu cầu mã khác.');
define('_US_2FA_SEND_FAILED', 'Không thể gửi mã ngay lúc này. Hãy thử lại sau một lát, hoặc sử dụng mã khôi phục.');
define('_US_2FA_EMAIL_SUBJECT', '%s: mã đăng nhập của bạn');
define('_US_2FA_EMAIL_BODY', 'Mã đăng nhập của bạn cho %s là:

%s

Mã có hiệu lực trong %d phút và chỉ dùng được một lần. Nếu bạn không yêu cầu mã này, hãy bỏ qua tin nhắn này và cân nhắc đổi mật khẩu.');
define('_US_2FA_RECOVERY', 'Sử dụng mã khôi phục thay thế');
define('_US_2FA_RECOVERY_HINT', 'Mỗi mã khôi phục chỉ dùng được một lần. Sử dụng một mã sẽ gửi email cho bạn.');
define('_US_2FA_SUBMIT', 'Tiếp tục');
define('_US_2FA_STARTAGAIN', 'Lượt đăng nhập này đã hết hạn hoặc bị gián đoạn. Vui lòng bắt đầu lại.');
define('_US_2FA_BACKTOLOGIN', 'Quay lại biểu mẫu đăng nhập');
define('_US_2FA_BADCODE', 'Mã đó không được chấp nhận.');
define('_US_2FA_LOCKED', 'Quá nhiều lần thử. Bước thứ hai bị khóa trong mười lăm phút; mã khôi phục vẫn hoạt động.');
define('_US_2FA_UNAVAILABLE', 'Bước thứ hai hiện không khả dụng. Mã khôi phục vẫn hoạt động, hoặc hãy liên hệ với quản trị viên trang web.');
define('_US_2FA_REQUIRED', 'Tài khoản này đã bật xác thực hai yếu tố. Vui lòng đăng nhập qua trang đăng nhập của trang web.');
define('_US_2FA_HTTP_LOGIN', 'Cửa sổ bật lên này không thể hoàn tất đăng nhập hai yếu tố qua HTTP vì mật khẩu của bạn sẽ được gửi mà không mã hóa. Hãy sử dụng đăng nhập của trang web thay thế, hoặc yêu cầu quản trị viên bật HTTPS cho trang web.');
define('_US_2FA_LOCKED_MAIL_SUBJECT', '%s: bước thứ hai đã bị khóa');
define('_US_2FA_LOCKED_MAIL_BODY', 'Đã có năm mã bước thứ hai sai được nhập cho tài khoản của bạn tại %s từ %s. Bước thứ hai bị khóa trong mười lăm phút. Nếu không phải bạn, hãy đổi mật khẩu.');
define('_US_2FA_RECOVERY_MAIL_SUBJECT', '%s: một mã khôi phục đã được sử dụng');
define('_US_2FA_RECOVERY_MAIL_BODY', 'Một mã khôi phục đã được sử dụng để đăng nhập vào tài khoản của bạn tại %s từ %s. Mã đó không còn hoạt động nữa. Nếu không phải bạn, hãy đổi mật khẩu và đặt lại các mã khôi phục của bạn.');
