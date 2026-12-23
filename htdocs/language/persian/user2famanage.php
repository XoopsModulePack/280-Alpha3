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

define('_US_2FAM_TITLE', 'احرازهویت دومرحله‌ای');
define('_US_2FAM_PASSWORD', 'گذرواژه فعلی شما');
define('_US_2FAM_ENABLE', 'تنظیم یک برنامه احرازهویت');
define('_US_2FAM_CONFIRM', 'تأیید برنامه احرازهویت');
define('_US_2FAM_CHOOSE', 'انتخاب کنید که چگونه می‌خواهید مرحله دوم را دریافت کنید: یک برنامه احرازهویت، یا کدی از طریق ایمیل.');
define('_US_2FAM_ENABLE_EMAIL', 'استفاده از کدهای ایمیل');
define('_US_2FAM_EMAIL_HELP', 'کدهای ایمیل: هر بار که وارد می‌شوید، کدی شش‌رقمی به %s ارسال می‌شود. امنیت آن کمتر از یک برنامه احرازهویت است، زیرا هر کسی که بتواند ایمیل شما را بخواند می‌تواند از این مرحله عبور کند.');
define('_US_2FAM_EMAIL_STEP', 'کدی شش‌رقمی به %s ارسال کردیم. برای تأیید آن را در زیر وارد کنید. تا ده دقیقه معتبر است.');
define('_US_2FAM_CONFIRM_EMAIL', 'تأیید کدهای ایمیل');
define('_US_2FAM_CODE_HELP_EMAIL', 'کد شش‌رقمی موجود در ایمیلی که همین الان برایتان ارسال کردیم.');
define('_US_2FAM_ENABLED_EMAIL', 'کدهای ایمیل ثبت شده‌اند. برای ایجاد تغییر، گذرواژه فعلی خود و کدی را که برایتان ایمیل می‌کنیم، یا یک کد بازیابی وارد کنید. برای درخواست کد از دکمه زیر استفاده کنید.');
define('_US_2FAM_SEND', 'برای من کدی ارسال کن');
define('_US_2FAM_MANUAL', 'کلید تنظیم دستی');
define('_US_2FAM_SCAN', 'کد QR برای برنامه احرازهویت شما');
define('_US_2FAM_STEP_APP', 'شما به یک برنامه احرازهویت نیاز دارید: هر برنامه یا مدیر گذرواژه‌ای که کدهای یک‌بارمصرف مبتنی بر زمان (TOTP) تولید کند، روی گوشی یا رایانه شما کار خواهد کرد. اگر هنوز یکی ندارید، ابتدا یکی از انتخاب خود را نصب کنید (مانند Google Authenticator، Microsoft Authenticator، Aegis یا FreeOTP).');
define('_US_2FAM_STEP_ADD', 'در برنامه، یک حساب اضافه کنید: این کد QR را اسکن کنید، یا ورود دستی را انتخاب کرده و کلید تنظیمی را که در زیر نشان داده شده تایپ کنید.');
define('_US_2FAM_STEP_CODE', 'برنامه اکنون کدی شش‌رقمی را نشان می‌دهد که هر ۳۰ ثانیه تغییر می‌کند. کدی را که هم‌اکنون نشان داده می‌شود در فیلد زیر تایپ کرده و تأیید کنید.');
define('_US_2FAM_CODE_HELP', 'کد شش‌رقمی که برنامه احرازهویت شما هم‌اکنون نشان می‌دهد.');
define('_US_2FAM_HTTP', 'این اتصال از HTTP ساده استفاده می‌کند. گذرواژه، نشست، کلید تنظیم برنامه احرازهویت و کدهای بازیابی شما ممکن است رهگیری شوند. هر زمان که ممکن است از HTTPS استفاده کنید.');
define('_US_2FAM_CODES', 'این کدهای بازیابی را همین الان ذخیره کنید');
define('_US_2FAM_CODES_HELP', 'هر کد فقط یک‌بار کار می‌کند. این کدها دوباره نمایش داده نخواهند شد. آن‌ها را در جایی امن و جدا از این حساب نگه دارید.');
define('_US_2FAM_DISABLE', 'غیرفعال‌کردن احرازهویت دومرحله‌ای');
define('_US_2FAM_REGENERATE', 'جایگزینی کدهای بازیابی');
define('_US_2FAM_ENABLED', 'یک برنامه احرازهویت ثبت شده است. برای ایجاد تغییر، گذرواژه فعلی خود و یک کد احرازهویت یا بازیابی را وارد کنید.');
define('_US_2FAM_DISABLED', 'احرازهویت دومرحله‌ای غیرفعال است.');
define('_US_2FAM_PAUSED', 'سایت چالش‌های دومرحله‌ای را متوقف کرده است. عامل شما حفظ می‌شود و «مرا به خاطر بسپار» همچنان برای حساب‌های ثبت‌شده در دسترس نیست.');
define('_US_2FAM_UNAVAILABLE', 'راه‌اندازی یا مدیریت دومرحله‌ای در دسترس نیست. لطفاً با مدیر سایت تماس بگیرید.');
define('_US_2FAM_STARTAGAIN', 'راه‌اندازی منقضی شده یا حساب تغییر کرده است. برای شروع دوباره راه‌اندازی، گذرواژه خود را وارد کنید.');
define('_US_2FAM_BADPASSWORD', 'گذرواژه فعلی شما پذیرفته نشد.');
define('_US_2FAM_RESET', 'بازنشانی احرازهویت دومرحله‌ای این کاربر');
define('_US_2FAM_STATUS_NONE', 'ثبت‌نشده');
define('_US_2FAM_STATUS_TOTP', 'برنامه احرازهویت ثبت شده');
define('_US_2FAM_STATUS_EMAIL', 'کدهای ایمیل ثبت شده');
define('_US_2FAM_STATUS_UNAVAILABLE', 'وضعیت در دسترس نیست');
define('_US_2FAM_RESET_HELP', 'این کار عامل دوم کاربر را، صرف‌نظر از روش ثبت‌شده، غیرفعال کرده و کدهای بازیابی و کوکی‌های «مرا به خاطر بسپار» او را لغو می‌کند. نشست‌های وارد شده موجود فعال باقی می‌مانند. برای تأیید، گذرواژه مدیریت خود را وارد کنید.');
define('_US_2FAM_RESET_DONE', 'احرازهویت دومرحله‌ای کاربر بازنشانی شد.');
define('_US_2FAM_BACK', 'بازگشت به حساب');
define('_US_2FAM_DONE', 'احرازهویت دومرحله‌ای فعال است.');
define('_US_2FAM_REPLACED', 'کدهای بازیابی قبلی لغو شده‌اند.');
define('_US_2FAM_NOTICE_SUBJECT', '%s: احرازهویت دومرحله‌ای تغییر کرد');
define('_US_2FAM_NOTICE_BODY', 'احرازهویت دومرحله‌ای یا کدهای بازیابی حساب شما در %s از %s تغییر کرد. اگر این شما نبودید، با مدیر سایت تماس بگیرید.');
define('_US_2FAM_RESET_SUBJECT', '%s: مدیری احرازهویت دومرحله‌ای شما را بازنشانی کرد');
define('_US_2FAM_RESET_BODY', 'مدیری عامل دوم شما را در %s از %s غیرفعال کرده و کدهای بازیابی آن را لغو کرده است. نشست‌های وارد شده موجود فعال باقی می‌مانند. وارد شوید و دوباره احرازهویت دومرحله‌ای را راه‌اندازی کنید. اگر این اتفاق غیرمنتظره بود، با مدیر سایت تماس بگیرید.');
