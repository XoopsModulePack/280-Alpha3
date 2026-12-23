<?php

// _LANGCODE: ms
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS Penaik taraf</h2>

<p>
<em>Naik taraf</em> akan memeriksa pemasangan XOOPS ini dan menggunakan sebarang tampalan yang diperlukan untuk menjadikannya serasi 
dengan kod XOOPS baharu. Tampalan mungkin termasuk perubahan pangkalan data, menambah tetapan lalai untuk baharu
item konfigurasi, kemas kini fail dan data, dan banyak lagi.
Wizard menyemak setiap langkah berdasarkan keadaan semasa laman web anda, jadi langkah daripada versi terdahulu mungkin masih mempunyai kerja yang perlu dilakukan.
<p>
Selepas setiap tampalan, peningkatan akan melaporkan status dan menunggu input anda diteruskan. Pada
akhir naik taraf, kawalan akan beralih kepada fungsi kemas kini modul sistem.

<div class="alert alert-warning">
Setelah naik taraf selesai, jangan lupa untuk:
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> padamkan folder naik taraf</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> kemas kini mana-mana modul yang telah berubah</li>
</div>

EOT,
);

// ---- scaffolded for [malaysian] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'Saya mempunyai sandaran terkini pangkalan data, mainfile.php dan folder xoops_data, dan saya tahu cara memulihkannya.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'Tampalan mengubah pangkalan data dan fail secara langsung dan tidak boleh dibuat asal dari sini. Buat sandaran dahulu, kemudian tandakan kotak di bawah untuk meneruskan.');
