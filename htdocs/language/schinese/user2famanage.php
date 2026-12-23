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

define('_US_2FAM_TITLE', '双因素身份验证');
define('_US_2FAM_PASSWORD', '您当前的密码');
define('_US_2FAM_ENABLE', '设置身份验证器');
define('_US_2FAM_CONFIRM', '确认身份验证器');
define('_US_2FAM_CHOOSE', '选择您希望如何接收第二步验证：身份验证器应用，或通过邮件接收代码。');
define('_US_2FAM_ENABLE_EMAIL', '使用邮件代码');
define('_US_2FAM_EMAIL_HELP', '邮件代码：每次登录时都会向 %s 发送一个六位数代码。安全性低于身份验证器应用，因为任何能读取您邮件的人都可以通过此步骤。');
define('_US_2FAM_EMAIL_STEP', '我们已向 %s 发送了一个六位数代码。请在下方输入以确认。十分钟内有效。');
define('_US_2FAM_CONFIRM_EMAIL', '确认邮件代码');
define('_US_2FAM_CODE_HELP_EMAIL', '我们刚刚发送给您的邮件中的六位数代码。');
define('_US_2FAM_ENABLED_EMAIL', '已注册邮件代码。要进行更改，请输入您当前的密码以及我们通过邮件发送的代码，或恢复代码。使用下方按钮可请求代码。');
define('_US_2FAM_SEND', '发送代码给我');
define('_US_2FAM_MANUAL', '手动设置密钥');
define('_US_2FAM_SCAN', '身份验证器应用的二维码');
define('_US_2FAM_STEP_APP', '您需要一个身份验证器：任何能生成基于时间的一次性密码（TOTP）的应用或密码管理器均可，无论是在手机还是电脑上。如果您还没有，请先安装您选择的一款（例如 Google Authenticator、Microsoft Authenticator、Aegis 或 FreeOTP）。');
define('_US_2FAM_STEP_ADD', '在应用中添加一个账户：扫描此二维码，或选择手动输入并键入下方显示的设置密钥。');
define('_US_2FAM_STEP_CODE', '应用现在会显示一个每 30 秒变化一次的六位数代码。请将当前显示的代码输入下方字段并确认。');
define('_US_2FAM_CODE_HELP', '您的身份验证器应用当前显示的六位数代码。');
define('_US_2FAM_HTTP', '此连接使用未加密的 HTTP。您的密码、会话、身份验证器设置密钥和恢复代码都可能被截获。请尽可能使用 HTTPS。');
define('_US_2FAM_CODES', '现在请保存这些恢复代码');
define('_US_2FAM_CODES_HELP', '每个代码只能使用一次。这些代码不会再次显示。请将它们妥善保存在与此账户分开的安全位置。');
define('_US_2FAM_DISABLE', '禁用双因素身份验证');
define('_US_2FAM_REGENERATE', '更换恢复代码');
define('_US_2FAM_ENABLED', '已注册身份验证器。要进行更改，请输入您当前的密码以及身份验证码或恢复代码。');
define('_US_2FAM_DISABLED', '双因素身份验证已禁用。');
define('_US_2FAM_PAUSED', '网站已暂停双因素验证质询。您的验证因素仍会保留，且已注册账户仍无法使用“记住我”功能。');
define('_US_2FAM_UNAVAILABLE', '双因素设置或管理当前不可用。请联系网站管理员。');
define('_US_2FAM_STARTAGAIN', '设置已过期，或账户已变更。请输入密码以重新开始设置。');
define('_US_2FAM_BADPASSWORD', '您当前的密码未被接受。');
define('_US_2FAM_RESET', '重置该用户的双因素身份验证');
define('_US_2FAM_STATUS_NONE', '未注册');
define('_US_2FAM_STATUS_TOTP', '已注册身份验证器应用');
define('_US_2FAM_STATUS_EMAIL', '已注册邮件代码');
define('_US_2FAM_STATUS_UNAVAILABLE', '状态不可用');
define('_US_2FAM_RESET_HELP', '这将禁用该用户的第二身份验证因素（无论其注册的是哪种方式），并撤销其恢复代码和“记住我”Cookie。已登录的现有会话仍将保持有效。请输入您自己的管理员密码以确认。');
define('_US_2FAM_RESET_DONE', '该用户的双因素身份验证已重置。');
define('_US_2FAM_BACK', '返回账户');
define('_US_2FAM_DONE', '双因素身份验证已启用。');
define('_US_2FAM_REPLACED', '此前的恢复代码已被撤销。');
define('_US_2FAM_NOTICE_SUBJECT', '%s：双因素身份验证已更改');
define('_US_2FAM_NOTICE_BODY', '您在 %s 的账户的双因素身份验证或恢复代码已从 %s 更改。如果不是您本人操作，请联系网站管理员。');
define('_US_2FAM_RESET_SUBJECT', '%s：管理员已重置您的双因素身份验证');
define('_US_2FAM_RESET_BODY', '管理员已在 %s 从 %s 禁用了您的第二身份验证因素并撤销了其恢复代码。已登录的现有会话仍将保持有效。请登录并重新设置双因素身份验证。如果这并非您所预期，请联系网站管理员。');
