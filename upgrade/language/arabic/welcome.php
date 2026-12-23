<?php

// _LANGCODE: ar
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS المطور</h2>

<p>
<em>يرقي</em> سوف يقوم بفحص تثبيت XOOPS هذا وتطبيق أي تصحيحات مطلوبة لجعله متوافقًا 
بالكود الجديد XOOPS. قد تتضمن التصحيحات تغييرات في قاعدة البيانات، وإضافة الإعدادات الافتراضية لملفات جديدة
عناصر التكوين وتحديثات الملفات والبيانات والمزيد.
يفحص المعالج كل خطوة بالنظر إلى الحالة الحالية لموقعك، لذا قد تظل خطوة من إصدار سابق تتطلب عملاً.
<p>
بعد كل تصحيح، سيقوم المُرقي بالإبلاغ عن الحالة، وينتظر حتى تستمر إدخالاتك. في
في نهاية الترقية، سيتم تمرير التحكم إلى وظيفة تحديث وحدة النظام.

<div class="alert alert-warning">
بعد اكتمال الترقية، لا تنسَ:
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> احذف مجلد الترقية</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> قم بتحديث أي وحدات تم تغييرها</li>
</div>

EOT,
);

// ---- scaffolded for [arabic] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'لدي نسخة احتياطية حديثة من قاعدة البيانات وmainfile.php ومجلد xoops_data، وأعرف كيف أستعيدها.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'تغيّر التصحيحات قاعدة البيانات والملفات في مكانها ولا يمكن التراجع عنها من هنا. أنشئ نسخة احتياطية أولاً، ثم حدّد المربع أدناه للمتابعة.');
