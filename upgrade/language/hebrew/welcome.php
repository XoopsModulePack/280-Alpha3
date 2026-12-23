<?php

// _LANGCODE: he
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS משדרג</h2>

<p>
<em>שדרוג</em> יבחן את התקנת XOOPS זו ויחיל את כל התיקונים הדרושים כדי להפוך אותה לתואמת 
עם הקוד XOOPS החדש. תיקונים עשויים לכלול שינויים במסד הנתונים, הוספת הגדרות ברירת מחדל עבור חדש
פריטי תצורה, עדכוני קבצים ונתונים ועוד.
האשף בודק כל שלב מול המצב הנוכחי של האתר שלך, ולכן ייתכן ששלב מגרסה קודמת עדיין צריך לבצע עבודה.
<p>
לאחר כל תיקון, המשדרג ידווח על הסטטוס, וימתין שהקלט שלך ימשיך. ב-
בסוף השדרוג, השליטה תעבור לפונקציית עדכון מודול המערכת.

<div class="alert alert-warning">
לאחר השלמת השדרוג, אל תשכח:
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> למחוק את תיקיית השדרוג</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> עדכן את כל המודולים שהשתנו</li>
</div>

EOT,
);

// ---- scaffolded for [hebrew] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'יש לי גיבוי עדכני של מסד הנתונים, של mainfile.php ושל תיקיית xoops_data, ואני יודע כיצד לשחזר אותו.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'התיקונים משנים את מסד הנתונים והקבצים במקום ואי אפשר לבטל אותם מכאן. בצע גיבוי תחילה, ואז סמן את התיבה שלהלן כדי להמשיך.');
