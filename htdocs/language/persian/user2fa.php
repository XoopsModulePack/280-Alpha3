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
define('_US_2FA_TITLE', 'مرحله دوم');
define('_US_2FA_PROMPT', 'کد برنامه احرازهویت خود را وارد کنید');
define('_US_2FA_CODE', 'کد احرازهویت');
define('_US_2FA_PROMPT_EMAIL', 'کدی شش‌رقمی به %s ارسال کردیم. آن را در زیر وارد کنید.');
define('_US_2FA_CODE_EMAIL', 'کد موجود در ایمیل شما');
define('_US_2FA_SEND', 'ارسال کد جدید');
define('_US_2FA_SENT', 'کد جدیدی به %s ارسال شد. تا ده دقیقه معتبر است.');
define('_US_2FA_SEND_WAIT', 'کمتر از یک دقیقه پیش کدی ارسال شد. پیش از درخواست کد دیگر، پوشه ورودی و پوشه هرزنامه را بررسی کنید.');
define('_US_2FA_SEND_FAILED', 'در حال حاضر امکان ارسال کد وجود ندارد. کمی بعد دوباره امتحان کنید یا از یک کد بازیابی استفاده کنید.');
define('_US_2FA_EMAIL_SUBJECT', '%s: کد ورود شما');
define('_US_2FA_EMAIL_BODY', 'کد ورود شما برای %s این است:

%s

این کد تا %d دقیقه معتبر است و فقط یک‌بار کار می‌کند. اگر آن را درخواست نکرده‌اید، این پیام را نادیده بگیرید و تغییر گذرواژه را در نظر بگیرید.');
define('_US_2FA_RECOVERY', 'در عوض از یک کد بازیابی استفاده کنید');
define('_US_2FA_RECOVERY_HINT', 'هر کد بازیابی فقط یک‌بار کار می‌کند. استفاده از یکی از آن‌ها یک ایمیل برای شما ارسال می‌کند.');
define('_US_2FA_SUBMIT', 'ادامه');
define('_US_2FA_STARTAGAIN', 'این ورود منقضی شده یا قطع شده است. لطفاً دوباره شروع کنید.');
define('_US_2FA_BACKTOLOGIN', 'بازگشت به فرم ورود');
define('_US_2FA_BADCODE', 'آن کد پذیرفته نشد.');
define('_US_2FA_LOCKED', 'تلاش‌های بیش از حد. مرحله دوم برای پانزده دقیقه قفل شده است؛ کد بازیابی همچنان کار می‌کند.');
define('_US_2FA_UNAVAILABLE', 'مرحله دوم در حال حاضر در دسترس نیست. کد بازیابی همچنان کار می‌کند، یا با مدیر سایت تماس بگیرید.');
define('_US_2FA_REQUIRED', 'احرازهویت دومرحله‌ای برای این حساب فعال است. لطفاً از طریق صفحه ورود سایت وارد شوید.');
define('_US_2FA_HTTP_LOGIN', 'این پنجره بازشو نمی‌تواند ورود دومرحله‌ای را از طریق HTTP کامل کند زیرا گذرواژه شما بدون رمزگذاری ارسال می‌شود. در عوض از ورود سایت استفاده کنید، یا از مدیر بخواهید HTTPS را برای سایت فعال کند.');
define('_US_2FA_LOCKED_MAIL_SUBJECT', '%s: مرحله دوم قفل شد');
define('_US_2FA_LOCKED_MAIL_BODY', 'پنج کد نادرست مرحله دوم برای حساب شما در %s از %s وارد شده است. مرحله دوم برای پانزده دقیقه قفل شده است. اگر این شما نبودید، گذرواژه خود را تغییر دهید.');
define('_US_2FA_RECOVERY_MAIL_SUBJECT', '%s: یک کد بازیابی استفاده شد');
define('_US_2FA_RECOVERY_MAIL_BODY', 'یک کد بازیابی برای ورود به حساب شما در %s از %s استفاده شد. آن کد دیگر کار نمی‌کند. اگر این شما نبودید، گذرواژه خود را تغییر دهید و کدهای بازیابی خود را بازنشانی کنید.');
