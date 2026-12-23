<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Готовність XOOPS до Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'Невідповідність маркера безпеки — запит проігноровано. Повторіть сканування та спробуйте ще раз.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Шаблони не скановано — каталог або розширення недійсні. Нічого не записано; виправте це та повторіть сканування.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Готовність до Smarty 5 — результати сканування');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Правило');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Рівень');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Збіг');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Файл');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Кількість виправлень');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Недоступний для запису — виправте права доступу до файлу для автоматичного виправлення.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Сумісне з майбутніми версіями — можна виправити автоматично (дійсне в Smarty 4 і 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Блокувальник Smarty 4 — не компілюватиметься. Перенесіть PHP-логіку в контролер модуля й передайте результат через assign() або зареєструйте плагін.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Можлива буквальна розмітка (наприклад, вбудований JS/ASP) — перевірте; не виправляється автоматично.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Потрібне ручне доопрацювання перед Smarty 5 — не виправляється автоматично.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Підсумок готовності до Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Перевірено файлів');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Блокувальники Smarty 4 (обов’язково виправити)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Сумісне з майбутніми версіями (виправляється автоматично)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Ручне доопрацювання (плануйте для Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Готовність до Smarty 5 — застосовані виправлення');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Резервна копія');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Параметри повторного сканування');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Запустити сканування');
define('_XOOPS_SMARTY5_SCANNER_END', 'Завершити сканування / продовжити');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Режим сканування');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (передумови переходу 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Готовність до Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Обидва (рекомендовано)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Позначте «Так» і запустіть сканування, щоб застосувати автоматичні виправлення, сумісні з майбутніми версіями (успадкування блоків і date_format). Шаблони, змінені користувачем, спершу копіюються в *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Перш ніж продовжити оновлення, запустіть сканування готовності до Smarty 5.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Оновлення не можна розпочати, поки шаблони містять несумісні зі Smarty 4 теги, які не відображатимуться.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Наведені нижче шаблони містять теги &lt;{php}&gt; / &lt;{include_php}&gt;, видалені в Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Перенесіть PHP-логіку в контролер модуля й передайте результат у шаблон через assign() або зареєструйте плагін Smarty. Потім повторіть сканування.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Повторити сканування');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Я розумію, що наведені вище шаблони містять несумісні зі Smarty 4 теги, які не відображатимуться, і все одно вирішую продовжити.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Продовжити попри блокувальники');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Блокувальників не знайдено — можна продовжувати оновлення.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Підготовка шаблонів до Smarty 5</h3>

<p>XOOPS 2.7.x працює на <strong>Smarty 4</strong>. Це сканування готовності зберігає працездатність вашого сайту на Smarty 4 уже сьогодні й водночас готує його до майбутнього рушія Smarty 5, без сюрпризів надалі:</p>
<ul>
<li><strong>Блокувальники</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) позначаються червоним — їх потрібно видалити, перш ніж можна буде розпочати оновлення.</li>
<li>Елементи, <strong>сумісні з майбутніми версіями</strong> (успадкування блоків, <code>date_format</code>), виправляються автоматично на вимогу — спершу створюється резервна копія, результат на Smarty 4 ідентичний.</li>
<li>Елементи, що потребують <strong>ручного доопрацювання</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, формати дати за локаллю, власні модифікатори), лише повідомляються для планування — їх ніколи не переписують непомітно.</li>
</ul>
EOT,
);
