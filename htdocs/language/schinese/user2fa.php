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
define('_US_2FA_TITLE', '第二步');
define('_US_2FA_PROMPT', '请输入身份验证器应用中的代码');
define('_US_2FA_CODE', '身份验证码');
define('_US_2FA_PROMPT_EMAIL', '我们已向 %s 发送了一个六位数代码。请在下方输入。');
define('_US_2FA_CODE_EMAIL', '来自您邮件的代码');
define('_US_2FA_SEND', '发送新代码');
define('_US_2FA_SENT', '新代码已发送至 %s，十分钟内有效。');
define('_US_2FA_SEND_WAIT', '一分钟内已发送过代码。请先检查收件箱和垃圾邮件文件夹，再请求新的代码。');
define('_US_2FA_SEND_FAILED', '当前无法发送代码。请稍后重试，或使用恢复代码。');
define('_US_2FA_EMAIL_SUBJECT', '%s：您的登录代码');
define('_US_2FA_EMAIL_BODY', '您用于 %s 的登录代码是：

%s

该代码 %d 分钟内有效，且仅可使用一次。如果不是您本人请求的，请忽略此邮件，并考虑更改密码。');
define('_US_2FA_RECOVERY', '改用恢复代码');
define('_US_2FA_RECOVERY_HINT', '每个恢复代码只能使用一次。使用后会向您发送一封邮件。');
define('_US_2FA_SUBMIT', '继续');
define('_US_2FA_STARTAGAIN', '此次登录已过期或被中断，请重新开始。');
define('_US_2FA_BACKTOLOGIN', '返回登录表单');
define('_US_2FA_BADCODE', '该代码未被接受。');
define('_US_2FA_LOCKED', '尝试次数过多。第二步已锁定十五分钟；恢复代码仍然有效。');
define('_US_2FA_UNAVAILABLE', '第二步目前不可用。恢复代码仍然有效，或请联系网站管理员。');
define('_US_2FA_REQUIRED', '此账户已启用双因素身份验证，请通过网站登录页面登录。');
define('_US_2FA_HTTP_LOGIN', '由于您的密码将以未加密方式发送，此弹出窗口无法通过 HTTP 完成双因素登录。请改用网站登录，或请管理员为网站启用 HTTPS。');
define('_US_2FA_LOCKED_MAIL_SUBJECT', '%s：第二步已锁定');
define('_US_2FA_LOCKED_MAIL_BODY', '您在 %s 的账户从 %s 收到了五次错误的第二步代码。第二步已锁定十五分钟。如果不是您本人操作，请更改密码。');
define('_US_2FA_RECOVERY_MAIL_SUBJECT', '%s：已使用恢复代码');
define('_US_2FA_RECOVERY_MAIL_BODY', '有人从 %s 使用恢复代码登录了您在 %s 的账户。该代码已失效。如果不是您本人操作，请更改密码并重置您的恢复代码。');
