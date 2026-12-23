<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'מוכנות XOOPS ל-Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'אי-התאמה באסימון האבטחה — הבקשה לא טופלה. נא לסרוק מחדש ולנסות שוב.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'לא נסרקו תבניות — התיקייה או הסיומת לא היו תקינות. דבר לא נרשם; נא לתקן ולסרוק מחדש.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'מוכנות ל-Smarty 5 — תוצאות הסריקה');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'כלל');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'רמה');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'התאמה');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'קובץ');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'מספר תיקונים');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'אין הרשאת כתיבה — תקן את הרשאות הקובץ כדי לאפשר תיקון אוטומטי.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'תואם קדימה — ניתן לתקן אוטומטית (תקף ב-Smarty 4 וב-5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'חוסם של Smarty 4 — לא יעבור קומפילציה. העבר את לוגיקת ה-PHP לבקר המודול והשתמש ב-assign() להעברת התוצאה, או רשום תוסף.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'ייתכן שמדובר בסימון מילולי (למשל JS/ASP מוטבע) — יש לבדוק; לא מתוקן אוטומטית.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'נדרש שכתוב ידני לפני Smarty 5 — לא מתוקן אוטומטית.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'סיכום מוכנות ל-Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'קבצים שנבדקו');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'חוסמים של Smarty 4 (חובה לתקן)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'תואם קדימה (ניתן לתיקון אוטומטי)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'שכתוב ידני (תכנן ל-Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'מוכנות ל-Smarty 5 — תיקונים שבוצעו');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'גיבוי');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'אפשרויות סריקה חוזרת');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'הפעל סריקה');
define('_XOOPS_SMARTY5_SCANNER_END', 'סיים סריקה / המשך');
define('_XOOPS_SMARTY5_SCAN_MODE', 'מצב סריקה');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (דרישות מקדימות 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'מוכנות ל-Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'שניהם (מומלץ)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'סמן ״כן״ והפעל סריקה כדי להחיל את התיקונים האוטומטיים התואמים קדימה (ירושת בלוקים ו-date_format). תבניות שהותאמו על ידי המשתמש מגובות קודם אל *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'הפעל את סריקת המוכנות ל-Smarty 5 לפני שתמשיך בשדרוג.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'אי אפשר להתחיל בשדרוג כל עוד התבניות מכילות תגיות שאינן תואמות ל-Smarty 4 ולא יוצגו.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'התבניות הבאות מכילות תגיות &lt;{php}&gt; / &lt;{include_php}&gt; שהוסרו ב-Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'העבר את לוגיקת ה-PHP אל בקר המודול והשתמש ב-assign() להעברת התוצאה לתבנית, או רשום תוסף Smarty. לאחר מכן סרוק שוב.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'סרוק שוב');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'אני מבין שהתבניות שהוצגו לעיל מכילות תגיות שאינן תואמות ל-Smarty 4 ולא יוצגו, ואני בוחר להמשיך בכל זאת.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'המשך למרות החוסמים');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'לא נמצאו חוסמים — אפשר להמשיך בשדרוג.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>הכנת התבניות שלך ל-Smarty 5</h3>

<p>XOOPS 2.7.x פועל על <strong>Smarty 4</strong>. סריקת המוכנות הזו שומרת על תפקוד האתר שלך עם Smarty 4 כבר היום, ומכינה אותו למנוע Smarty 5 עתידי, בלי הפתעות בהמשך:</p>
<ul>
<li><strong>חוסמים</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) מדווחים באדום — יש להסיר אותם לפני שאפשר להתחיל בשדרוג.</li>
<li>פריטים <strong>תואמי קדימה</strong> (ירושת בלוקים, <code>date_format</code>) מתוקנים אוטומטית לפי בקשה — לאחר גיבוי, עם פלט זהה ב-Smarty 4.</li>
<li>פריטים הדורשים <strong>שכתוב ידני</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, פורמטי תאריך לפי אזור, מקדמים מובנים) מדווחים כדי שתתכנן אותם — לעולם לא נכתבים מחדש בשקט.</li>
</ul>
EOT,
);
