<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s telah dikemas kini supaya Apache 2.4 menafikan akses kepadanya seperti yang dilakukan oleh Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '%s tidak dapat ditulis. Ia masih menggunakan sintaks Apache 2.2, yang dibalas oleh Apache 2.4 dengan ralat pelayan dan bukannya menafikan akses. Gantikannya dengan xoops_data/.htaccess daripada keluaran ini.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Tidak dapat memadam aset lapuk %s. Padamkannya secara manual atau betulkan kebenaran direktorinya dan cuba lagi.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'Tidak dapat memeriksa %s. Semak kebenaran fail dan direktori, kemudian cuba lagi.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Arkibkan fail Bootstrap tema yang tidak digunakan');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Pembersihan pilihan untuk xBootstrap5 dan xSwatch5. Pilih ini hanya jika templat dan halaman tersuai anda tidak lagi memuatkan Bootstrap daripada folder tema masing-masing. Fail asal yang dikenali akan dipindahkan ke folder pemulihan di bawah xoops_data. Teruskan untuk membiarkannya di tempatnya.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Folder pemulihan: %s. Untuk memulihkan fail yang diarkibkan, salin semula ke laluan tema yang sepadan.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'Tidak dapat mengarkibkan %s dengan selamat. Pastikan xoops_data dan direktori tema boleh ditulis dan menyokong pautan keras pada sistem fail yang sama.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'Pembersihan %s tidak dapat diselesaikan. Semak entri yang dikekalkan di %s sebelum memulihkannya secara manual.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'Tidak dapat membaca indeks %1$s daripada information_schema, maka indeks untuk membuang token log masuk yang telah tamat tempoh tidak dapat disemak atau ditambah. Semak log ralat pangkalan data dan pastikan pengguna pangkalan data mempunyai keistimewaan pada jadual itu, kemudian cuba lagi; naik taraf tidak dapat disiapkan sehingga indeks dapat dibaca, walaupun anda menambah indeks sendiri (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'Tidak dapat menambah indeks untuk membuang token log masuk yang telah tamat tempoh pada %1$s. Tambahkannya sendiri dan cuba lagi: %2$s');
