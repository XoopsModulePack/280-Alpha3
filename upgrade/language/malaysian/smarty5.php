<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Kesediaan Smarty 5 XOOPS');
define('_XOOPS_SMARTY5_BADTOKEN', 'Token keselamatan tidak sepadan — permintaan diabaikan. Sila imbas semula dan cuba lagi.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Tiada templat diimbas — direktori atau sambungan tidak sah. Tiada apa-apa dirakam; sila betulkannya dan imbas semula.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Kesediaan Smarty 5 — Keputusan Imbasan');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Peraturan');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Peringkat');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Padanan');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Fail');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Bilangan Pembetulan');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Tidak boleh ditulis — betulkan kebenaran fail untuk pembaikan automatik.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Serasi ke hadapan — boleh dibetulkan secara automatik (sah pada Smarty 4 dan 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Penghalang Smarty 4 — tidak akan dikompil. Alihkan logik PHP ke pengawal modul dan assign() hasilnya, atau daftarkan pemalam.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Mungkin penanda literal (cth. JS/ASP sebaris) — semak; tidak dibetulkan secara automatik.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Kerja semula manual diperlukan sebelum Smarty 5 — tidak dibetulkan secara automatik.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Ringkasan Kesediaan Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Fail disemak');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Penghalang Smarty 4 (mesti dibetulkan)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Serasi ke hadapan (boleh dibetulkan secara automatik)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Kerja semula manual (rancang untuk Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Kesediaan Smarty 5 — Pembaikan Dilaksanakan');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Sandaran');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Pilihan Imbas Semula');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Jalankan Imbasan');
define('_XOOPS_SMARTY5_SCANNER_END', 'Tamatkan imbasan / teruskan');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Mod imbasan');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (prasyarat 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Kesediaan Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Kedua-duanya (disyorkan)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Tandakan “Ya” dan Jalankan Imbasan untuk melaksanakan pembetulan automatik yang serasi ke hadapan (pewarisan blok dan date_format). Templat yang disesuaikan pengguna disandarkan ke *.preflight-bak terlebih dahulu.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Jalankan imbasan kesediaan Smarty 5 sebelum meneruskan naik taraf.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Naik taraf tidak boleh bermula selagi templat mengandungi teg tidak serasi Smarty 4 yang tidak akan dipaparkan.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Templat berikut mengandungi teg &lt;{php}&gt; / &lt;{include_php}&gt; yang dibuang dalam Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Alihkan logik PHP ke pengawal modul dan assign() hasilnya kepada templat, atau daftarkan pemalam Smarty. Kemudian imbas semula.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Imbas semula');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Saya faham bahawa templat yang disenaraikan di atas mengandungi teg tidak serasi Smarty 4 yang tidak akan dipaparkan, dan saya memilih untuk meneruskan juga.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Teruskan walaupun ada penghalang');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Tiada penghalang ditemui — anda boleh meneruskan naik taraf.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Menyediakan templat anda untuk Smarty 5</h3>

<p>XOOPS 2.7.x berjalan pada <strong>Smarty 4</strong>. Imbasan kesediaan ini memastikan laman web anda terus berfungsi pada Smarty 4 hari ini sambil menyediakannya untuk enjin Smarty 5 pada masa hadapan, tanpa kejutan kemudian:</p>
<ul>
<li><strong>Penghalang</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) dilaporkan dengan warna merah — ia mesti dibuang sebelum naik taraf boleh bermula.</li>
<li>Item <strong>serasi ke hadapan</strong> (pewarisan blok, <code>date_format</code>) dibetulkan secara automatik atas permintaan — disandarkan dahulu, output sama pada Smarty 4.</li>
<li>Item <strong>kerja semula manual</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, format tarikh tempatan, pengubah suai asli) dilaporkan untuk anda rancang — tidak sekali-kali ditulis semula secara senyap.</li>
</ul>
EOT,
);
