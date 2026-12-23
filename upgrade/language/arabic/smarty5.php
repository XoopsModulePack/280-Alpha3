<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'جاهزية XOOPS لـ Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'عدم تطابق رمز الأمان — تم تجاهل الطلب. يرجى إعادة الفحص والمحاولة مرة أخرى.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'لم يتم فحص أي قوالب — المجلد أو الامتداد غير صالح. لم يتم تسجيل شيء؛ يرجى التصحيح وإعادة الفحص.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'الجاهزية لـ Smarty 5 — نتائج الفحص');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'القاعدة');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'المستوى');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'المطابقة');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'الملف');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'عدد الإصلاحات');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'غير قابل للكتابة — صحّح أذونات الملف للإصلاح التلقائي.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'متوافق مع المستقبل — يمكن إصلاحه تلقائياً (صالح في Smarty 4 و5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'عائق في Smarty 4 — لن يُترجم. انقل منطق PHP إلى متحكم الوحدة واستخدم assign() لتمرير النتيجة، أو سجّل إضافة.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'ربما يكون ترميزاً حرفياً (مثل JS/ASP مضمّن) — يلزم المراجعة؛ لا يُصلح تلقائياً.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'يلزم إعادة عمل يدوية قبل Smarty 5 — لا يُصلح تلقائياً.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'ملخص الجاهزية لـ Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'الملفات المفحوصة');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'عوائق Smarty 4 (يجب إصلاحها)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'متوافق مع المستقبل (قابل للإصلاح تلقائياً)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'إعادة عمل يدوية (خطط لـ Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'الجاهزية لـ Smarty 5 — الإصلاحات المطبّقة');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'نسخة احتياطية');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'خيارات إعادة الفحص');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'تشغيل الفحص');
define('_XOOPS_SMARTY5_SCANNER_END', 'إنهاء الفحص / متابعة');
define('_XOOPS_SMARTY5_SCAN_MODE', 'وضع الفحص');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (متطلبات الانتقال 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'الجاهزية لـ Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'كلاهما (موصى به)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'حدّد «نعم» وشغّل الفحص لتطبيق الإصلاحات التلقائية المتوافقة مع المستقبل (وراثة الكتل وdate_format). تُحفظ نسخة احتياطية من القوالب التي عدّلها المستخدم أولاً في *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'شغّل فحص الجاهزية لـ Smarty 5 قبل متابعة الترقية.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'لا يمكن بدء الترقية بينما تحتوي القوالب على وسوم غير متوافقة مع Smarty 4 لن تُعرض.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'تحتوي القوالب التالية على وسوم &lt;{php}&gt; / &lt;{include_php}&gt; التي أُزيلت في Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'انقل منطق PHP إلى متحكم الوحدة واستخدم assign() لتمرير النتيجة إلى القالب، أو سجّل إضافة Smarty. ثم أعد الفحص.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'إعادة الفحص');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'أفهم أن القوالب المدرجة أعلاه تحتوي على وسوم غير متوافقة مع Smarty 4 لن تُعرض، وأختار المتابعة على أي حال.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'المتابعة رغم العوائق');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'لم يتم العثور على عوائق — يمكنك متابعة الترقية.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>تجهيز قوالبك لـ Smarty 5</h3>

<p>يعمل XOOPS 2.7.x على <strong>Smarty 4</strong>. يُبقي فحص الجاهزية هذا موقعك يعمل على Smarty 4 اليوم ويجهّزه في الوقت نفسه لمحرك Smarty 5 مستقبلي، دون مفاجآت لاحقاً:</p>
<ul>
<li>تُعرض <strong>العوائق</strong> (<code>&lt;{php}&gt;</code> و<code>&lt;{include_php}&gt;</code>) باللون الأحمر — يجب إزالتها قبل أن تبدأ الترقية.</li>
<li>تُصلح العناصر <strong>المتوافقة مع المستقبل</strong> (وراثة الكتل، <code>date_format</code>) تلقائياً عند الطلب — بعد أخذ نسخة احتياطية، وبمخرجات مطابقة على Smarty 4.</li>
<li>تُعرض عناصر <strong>إعادة العمل اليدوية</strong> (<code>{insert}</code> و<code>{make_nocache}</code> وتنسيقات التاريخ حسب اللغة والمعدّلات الأصلية) لتخطط لها — ولا يُعاد كتابتها بصمت أبداً.</li>
</ul>
EOT,
);
