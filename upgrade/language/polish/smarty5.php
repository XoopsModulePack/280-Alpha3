<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Gotowość XOOPS na Smarty 5');
define('_XOOPS_SMARTY5_BADTOKEN', 'Niezgodność tokenu bezpieczeństwa — żądanie zostało zignorowane. Przeskanuj ponownie i spróbuj jeszcze raz.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Nie zeskanowano żadnych szablonów — katalog lub rozszerzenie było nieprawidłowe. Nic nie zapisano; popraw dane i przeskanuj ponownie.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Gotowość na Smarty 5 — wyniki skanowania');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Reguła');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Poziom');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Dopasowanie');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Plik');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Liczba poprawek');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Brak możliwości zapisu — popraw uprawnienia pliku, aby umożliwić automatyczną naprawę.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Zgodne w przód — można naprawić automatycznie (poprawne w Smarty 4 i 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Bloker Smarty 4 — nie zostanie skompilowane. Przenieś logikę PHP do kontrolera modułu i przekaż wynik przez assign() albo zarejestruj wtyczkę.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Możliwy dosłowny kod (np. wbudowany JS/ASP) — sprawdź; nie zostanie naprawiony automatycznie.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Wymagana ręczna przebudowa przed Smarty 5 — nie zostanie naprawione automatycznie.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Podsumowanie gotowości na Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Sprawdzone pliki');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Blokery Smarty 4 (trzeba naprawić)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Zgodne w przód (możliwa automatyczna naprawa)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Ręczna przebudowa (zaplanuj pod Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Gotowość na Smarty 5 — zastosowane naprawy');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Kopia zapasowa');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Opcje ponownego skanowania');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Uruchom skanowanie');
define('_XOOPS_SMARTY5_SCANNER_END', 'Zakończ skanowanie / kontynuuj');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Tryb skanowania');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (wymagania wstępne 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Gotowość na Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Oba (zalecane)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Zaznacz „Tak” i uruchom skanowanie, aby zastosować automatyczne poprawki zgodne w przód (dziedziczenie bloków i date_format). Szablony zmodyfikowane przez użytkownika są najpierw kopiowane do *.preflight-bak.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Przed kontynuowaniem aktualizacji uruchom skanowanie gotowości na Smarty 5.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Aktualizacja nie może się rozpocząć, dopóki szablony zawierają znaczniki niezgodne ze Smarty 4, które nie zostaną wyświetlone.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Następujące szablony zawierają znaczniki &lt;{php}&gt; / &lt;{include_php}&gt;, usunięte w Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Przenieś logikę PHP do kontrolera modułu i przekaż wynik do szablonu przez assign() albo zarejestruj wtyczkę Smarty. Następnie przeskanuj ponownie.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Przeskanuj ponownie');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Rozumiem, że wymienione powyżej szablony zawierają znaczniki niezgodne ze Smarty 4, które nie zostaną wyświetlone, i mimo to chcę kontynuować.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Kontynuuj mimo blokerów');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Nie znaleziono blokerów — możesz kontynuować aktualizację.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Przygotowanie szablonów do Smarty 5</h3>

<p>XOOPS 2.7.x działa na <strong>Smarty 4</strong>. To skanowanie gotowości sprawia, że Twoja witryna działa dziś na Smarty 4, a jednocześnie przygotowuje ją na przyszły silnik Smarty 5, bez niespodzianek w przyszłości:</p>
<ul>
<li><strong>Blokery</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) są raportowane na czerwono — należy je usunąć, zanim będzie można rozpocząć aktualizację.</li>
<li>Elementy <strong>zgodne w przód</strong> (dziedziczenie bloków, <code>date_format</code>) są naprawiane automatycznie na żądanie — najpierw z kopią zapasową, z identycznym wynikiem na Smarty 4.</li>
<li>Elementy wymagające <strong>ręcznej przebudowy</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, formaty dat zależne od ustawień regionalnych, natywne modyfikatory) są raportowane, abyś mógł je zaplanować — nigdy nie są po cichu przepisywane.</li>
</ul>
EOT,
);
