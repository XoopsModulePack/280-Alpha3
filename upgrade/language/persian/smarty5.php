<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'آمادگی XOOPS برای Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'عدم تطابق توکن امنیتی — درخواست نادیده گرفته شد. لطفاً دوباره پویش کنید و دوباره تلاش کنید.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'هیچ قالبی پویش نشد — پوشه یا پسوند معتبر نبود. چیزی ثبت نشد؛ لطفاً آن را اصلاح کنید و دوباره پویش کنید.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'آمادگی برای Smarty 5 — نتایج پویش');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'قاعده');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'سطح');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'تطابق');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'فایل');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'تعداد اصلاحات');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'قابل نوشتن نیست — برای ترمیم خودکار، مجوزهای فایل را اصلاح کنید.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'سازگار با آینده — قابل ترمیم خودکار (در Smarty 4 و 5 معتبر است).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'مانع Smarty 4 — کامپایل نخواهد شد. منطق PHP را به کنترلر ماژول منتقل کنید و نتیجه را با assign() ارسال کنید، یا یک افزونه ثبت کنید.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'احتمالاً نشانه‌گذاری تحت‌اللفظی (مثلاً JS/ASP درون‌خطی) — بررسی شود؛ به‌صورت خودکار ترمیم نمی‌شود.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'پیش از Smarty 5 به بازنویسی دستی نیاز دارد — به‌صورت خودکار ترمیم نمی‌شود.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'خلاصهٔ آمادگی برای Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'فایل‌های بررسی‌شده');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'موانع Smarty 4 (باید رفع شوند)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'سازگار با آینده (قابل ترمیم خودکار)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'بازنویسی دستی (برای Smarty 5 برنامه‌ریزی کنید)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'آمادگی برای Smarty 5 — ترمیم‌های اعمال‌شده');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'پشتیبان');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'گزینه‌های پویش مجدد');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'اجرای پویش');
define('_XOOPS_SMARTY5_SCANNER_END', 'پایان پویش / ادامه');
define('_XOOPS_SMARTY5_SCAN_MODE', 'حالت پویش');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (پیش‌نیازهای ۳→۴)');
define('_XOOPS_SMARTY5_MODE_S5', 'آمادگی برای Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'هر دو (پیشنهادی)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'برای اعمال ترمیم‌های خودکار سازگار با آینده (وراثت بلوک و date_format)، «بله» را تیک بزنید و پویش را اجرا کنید. از قالب‌های سفارشی‌شده توسط کاربر ابتدا در *.preflight-bak پشتیبان گرفته می‌شود.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'پیش از ادامهٔ ارتقا، پویش آمادگی Smarty 5 را اجرا کنید.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'تا زمانی که قالب‌ها شامل برچسب‌های ناسازگار با Smarty 4 باشند که نمایش داده نخواهند شد، ارتقا شروع نمی‌شود.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'قالب‌های زیر شامل برچسب‌های &lt;{php}&gt; / &lt;{include_php}&gt; هستند که در Smarty 4 حذف شده‌اند:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'منطق PHP را به کنترلر ماژول منتقل کنید و نتیجه را با assign() به قالب بدهید، یا یک افزونهٔ Smarty ثبت کنید. سپس دوباره پویش کنید.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'پویش مجدد');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'می‌دانم که قالب‌های فهرست‌شده در بالا شامل برچسب‌های ناسازگار با Smarty 4 هستند که نمایش داده نخواهند شد و با این حال تصمیم می‌گیرم ادامه دهم.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'ادامه با وجود موانع');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'مانعی پیدا نشد — می‌توانید ارتقا را ادامه دهید.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>آماده‌سازی قالب‌های شما برای Smarty 5</h3>

<p>XOOPS 2.7.x روی <strong>Smarty 4</strong> اجرا می‌شود. این پویش آمادگی، سایت شما را از همین امروز روی Smarty 4 پایدار نگه می‌دارد و همزمان آن را برای موتور Smarty 5 آینده آماده می‌کند، بدون غافلگیری در آینده:</p>
<ul>
<li><strong>موانع</strong> (<code>&lt;{php}&gt;</code>، <code>&lt;{include_php}&gt;</code>) با رنگ قرمز گزارش می‌شوند — پیش از شروع ارتقا باید حذف شوند.</li>
<li>موارد <strong>سازگار با آینده</strong> (وراثت بلوک، <code>date_format</code>) بنا به درخواست خودکار ترمیم می‌شوند — ابتدا پشتیبان‌گیری می‌شود و خروجی در Smarty 4 یکسان است.</li>
<li>موارد <strong>بازنویسی دستی</strong> (<code>{insert}</code>، <code>{make_nocache}</code>، قالب‌های تاریخ محلی، تغییردهنده‌های بومی) برای برنامه‌ریزی شما گزارش می‌شوند — هرگز بی‌سروصدا بازنویسی نمی‌شوند.</li>
</ul>
EOT,
);
