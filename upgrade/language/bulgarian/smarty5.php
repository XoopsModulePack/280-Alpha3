<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Готовност на XOOPS за Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'Несъответствие на токена за сигурност — заявката беше игнорирана. Моля, сканирайте отново и опитайте пак.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Не бяха сканирани шаблони — директорията или разширението бяха невалидни. Нищо не беше записано; коригирайте и сканирайте отново.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Готовност за Smarty 5 — резултати от сканирането');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Правило');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Ниво');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Съвпадение');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Файл');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Брой корекции');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Не е записваем — коригирайте правата на файла за автоматична поправка.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Съвместимо напред — може да се поправи автоматично (валидно в Smarty 4 и 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Блокер за Smarty 4 — няма да се компилира. Преместете PHP логиката в контролера на модула и предайте резултата с assign(), или регистрирайте плъгин.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Възможен буквален код (напр. вграден JS/ASP) — проверете; не се поправя автоматично.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Необходима е ръчна преработка преди Smarty 5 — не се поправя автоматично.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Обобщение на готовността за Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Проверени файлове');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Блокери за Smarty 4 (трябва да се поправят)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Съвместими напред (автоматично поправими)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Ръчна преработка (планирайте за Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Готовност за Smarty 5 — приложени поправки');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Резервно копие');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Опции за повторно сканиране');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Стартиране на сканирането');
define('_XOOPS_SMARTY5_SCANNER_END', 'Край на сканирането / продължаване');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Режим на сканиране');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (предпоставки за 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Готовност за Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'И двете (препоръчително)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Изберете „Да“ и стартирайте сканирането, за да приложите съвместимите напред автоматични поправки (наследяване на блокове и date_format). Шаблоните, променени от потребителя, първо се запазват като *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Стартирайте сканирането за готовност за Smarty 5, преди да продължите с надграждането.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Надграждането не може да започне, докато шаблоните съдържат тагове, несъвместими със Smarty 4, които няма да се визуализират.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Следните шаблони съдържат тагове &lt;{php}&gt; / &lt;{include_php}&gt;, премахнати в Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Преместете PHP логиката в контролера на модула и предайте резултата на шаблона с assign(), или регистрирайте плъгин за Smarty. След това сканирайте отново.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Сканиране отново');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Разбирам, че изброените по-горе шаблони съдържат тагове, несъвместими със Smarty 4, които няма да се визуализират, и въпреки това избирам да продължа.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Продължаване въпреки блокерите');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Не са намерени блокери — можете да продължите с надграждането.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Подготовка на шаблоните ви за Smarty 5</h3>

<p>XOOPS 2.7.x работи на <strong>Smarty 4</strong>. Това сканиране за готовност поддържа сайта ви работещ на Smarty 4 днес, като същевременно го подготвя за бъдещ двигател Smarty 5, без неприятни изненади по-късно:</p>
<ul>
<li><strong>Блокерите</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) се отчитат в червено — трябва да бъдат премахнати, преди надграждането да може да започне.</li>
<li><strong>Съвместимите напред</strong> елементи (наследяване на блокове, <code>date_format</code>) се поправят автоматично при поискване — с предварително резервно копие и идентичен резултат на Smarty 4.</li>
<li>Елементите за <strong>ръчна преработка</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, локални формати на датата, вградени модификатори) се отчитат, за да ги планирате — никога не се пренаписват тихомълком.</li>
</ul>
EOT,
);
