<?php

// _LANGCODE: fa
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY4_MIGRATION', 'مهاجرت به Smarty 4 در XOOPS');

define('_XOOPS_SMARTY4_SCANNER_RESULTS', 'نتایج اسکن');
define('_XOOPS_SMARTY4_SCANNER_RUN', 'اجرای اسکن');
define('_XOOPS_SMARTY4_SCANNER_END', 'خروج از اسکنر');
define('_XOOPS_SMARTY4_SCANNER_RULE', 'قانون');
define('_XOOPS_SMARTY4_SCANNER_MATCH', 'تطابق');
define('_XOOPS_SMARTY4_SCANNER_FILE', 'فایل');
define('_XOOPS_SMARTY4_SCANNER_FIXED', 'تعداد رفعشده');
define('_XOOPS_SMARTY4_SCANNER_MANUAL_REVIEW', 'نیاز به بررسی دستی');
define('_XOOPS_SMARTY4_SCANNER_AUTOFIX', 'می‌تواند به‌طور خودکار برطرف شود: متغیر fore هر مورد با اضافه کردن "_item" تغییر نام می‌دهد (به عنوان مثال، "foo" به "foo_item" تبدیل می‌شود).');
define('_XOOPS_SMARTY4_SCANNER_NOT_WRITABLE', 'غیر قابل نوشتن');

define('_XOOPS_SMARTY4_RESCAN_OPTIONS', 'گزینههای اسکن مجدد');

define('_XOOPS_SMARTY4_FIX_BUTTON', 'کادر "بله" را در زیر علامت بزنید و سپس دکمه اجرای اسکن را کلیک کنید تا به طور خودکار مشکلات یافتشده رفع شوند.');
define('_XOOPS_SMARTY4_SCANNER_MARK_COMPLETE', 'علامتگذاری به عنوان تکمیلشده');

define('_XOOPS_SMARTY4_TEMPLATE_DIR', 'پوشه قالب (اختیاری)');
define('_XOOPS_SMARTY4_TEMPLATE_EXT', 'پسوند قالب (اختیاری)');

define(
    '_XOOPS_SMARTY4_SCANNER_OFFER',
    <<<'EOT'
<h3>XOOPS 2.7.0 یک تغییر قابل توجه را معرفی می کند: Smarty 4</h3>

<p>متأسفانه، این تغییر ممکن است به طور بالقوه برخی از موضوعات قدیمی را مختل کند. بنابراین، قبل از ادامه به‌روزرسانی، لطفاً مطمئن شوید که این مراحل را دنبال کرده‌اید:

<li>preflight.php را اجرا کنید تا تم ها یا قالب های ماژول قدیمی را بررسی کنید.</li>
<li>در صورت شناسایی هر گونه مشکل، قبل از ادامه ارتقا، با این سند مشورت کنید تا تغییرات لازم را درک کنید.</li>
<li>پس از انجام تغییرات لازم، preflight.php را دوباره اجرا کنید.</li>
<li>اگر مشکل دیگری وجود ندارد، می توانید فرآیند ارتقا را شروع کنید.</li>
</p>
EOT,
);
