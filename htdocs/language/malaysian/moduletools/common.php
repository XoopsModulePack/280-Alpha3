<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.
*/

/**
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    XOOPS Development Team
 */

$define = static function (string $name, mixed $value): void {
    if (!\defined($name)) {
        \define($name, $value);
    }
};

$define('_CO_MTOOLS_GDLIBSTATUS', 'Sokongan pustaka GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'Versi pustaka GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Dilumpuhkan</span> (Tiada imej kecil tersedia)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Didayakan</span> (Imej kecil tersedia)');
$define('_CO_MTOOLS_IMAGEINFO', 'Status pelayan');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Saiz maksimum kiriman yang dibenarkan (arahan post_max_size dalam php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Saiz maksimum muat naik yang dibenarkan (arahan upload_max_filesize dalam php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Had memori (arahan memory_limit dalam php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Versi meta muat turun:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>MATI</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>HIDUP</span>');
$define('_CO_MTOOLS_SERVERPATH', 'Laluan pelayan ke akar XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Status muat naik pelayan: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>Maklumat diambil daripada fail ini PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Nota. Laluan muat naik *MESTI* mengandungi laluan pelayan penuh bagi folder muat naik anda.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Cetak</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>Cipta PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Kemas kini gagal - tidak dapat menamakan semula medan \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Kemas kini gagal - tidak dapat menambah medan baharu');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Kemas kini gagal - tidak dapat menamakan semula jadual \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Tidak dapat mencipta lajur dalam pangkalan data : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Modul ini memerlukan XOOPS %s+ (%s dipasang)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Modul ini memerlukan PHP versi %s+ (%s dipasang)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Tidak dapat mengalih keluar tag daripada Modul Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Folder muat naik telah dipadamkan');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Tidak dapat memadam direktori %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Tidak dapat memadam %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Tidak dapat memuatkan pemalam');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Kembali ke Pentadbiran ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Gambaran keseluruhan');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Penafian');
$define('_CO_MTOOLS_' . 'LICENSE', 'Lesen');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Sokongan');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Jana data ujian');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Bilangan rekod');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Bahasa');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Benih (pilihan)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Tambah');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Ganti');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'tiada penjana teks untuk bahasa ini');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Pilihan penjanaan tidak sah.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Borang tidak sah atau telah luput. Buka borang itu semula.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Ganti akan memadam semua baris sedia ada dalam jadual ini.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Penulisan ini tidak boleh diundur.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Sahkan penggantian');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '%d baris dijana dengan benih %d.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Tiada baris diubah. Tidak dapat menyalin muat naik contoh ke %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Semak penulisan fail yang telah selesai ini dengan sandaran sebelum import anda dan pulihkan jika perlu: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Set data');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'baris');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Import Data Contoh');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Eksport Jadual ke YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Eksport disimpan dalam folder awam modul dan hanya patut mengandungi data contoh.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Label eksport (pilihan)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Padam set data ini');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Borang tidak sah atau telah luput. Buka borang itu semula.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Hanya eksport tempatan boleh dipadam.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Padam %s dan muat naiknya sendiri?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Import %s? Ini akan memadam SEMUA data modul semasa. Perubahan MyISAM tidak boleh diundur.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Contoh ini menggunakan modul versi %s. Versi yang dipasang ialah %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Set ini tiada muat naik. Fail yang dirujuk mungkin tiada.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Sahkan');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Set data dialih keluar.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Cuba padam semula');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Import Data Contoh (akan memadam SEMUA data semasa)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Adakah anda pasti mahu Import Data Contoh? (Ini akan memadam SEMUA data semasa)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Data Contoh berjaya diimport');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Baris data contoh telah diimport, tetapi folder berikut tidak dapat disalin (menyalin fail memerlukan webmaster): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Eksport Jadual ke YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Jadual berjaya dieksport ke YAML');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Kosongkan Data Contoh');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Data Contoh telah dikosongkan');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Adakah anda pasti mahu Kosongkan Data Contoh? (Ini akan memadam SEMUA data semasa)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Eksport Skema DB ke YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Skema DB berjaya dieksport ke YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'RALAT: Eksport Skema DB ke YAML gagal');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Tunjukkan Butang Contoh?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Jika ya, butang "Tambah Data Contoh" akan kelihatan kepada Pentadbir. Lalainya ialah Ya untuk pemasangan pertama.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Sembunyikan butang Import');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Tunjukkan butang Import');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Import Data Contoh gagal');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Sahkan');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Layari item mengikut abjad</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Lain-lain');
$define('_CO_MTOOLS_' . 'ALL', 'Semua');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Hak Akses');
$define('_CO_MTOOLS_' . 'ACTION', 'Tindakan');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Hak Aktif');
$define('_CO_MTOOLS_' . 'BADMIN', 'Pentadbiran Blok');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Penerangan');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Tengah Tengah');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Tengah Kiri');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Tengah Kanan');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Kiri');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Kanan');
$define('_CO_MTOOLS_' . 'SIDE', 'Penjajaran');
$define('_CO_MTOOLS_' . 'TITLE', 'Tajuk');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Kelihatan');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Kelihatan Dalam');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Susunan');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Kebenaran');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Pentadbir Blok');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Pentadbir Blok/Kumpulan');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Urus');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Tambah blok baharu');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Edit blok');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Klon blok');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Kumpulan Pentadbir');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Masa Cache');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Pentadbir Blok');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Kemas kini berjaya');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Pengurusan Templat');
$define('_CO_MTOOLS_' . 'GENERATE', 'Jana');
$define('_CO_MTOOLS_' . 'FILENAME', 'Nama Fail');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrasi');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'Folder "%s" wujud');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'Folder "%s" tidak wujud. Cipta folder yang dinyatakan dengan CHMOD 777.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Tunjukkan Butang Alat Pembangunan?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Jika ya, Tab "Migrasi" dan alat Pembangunan lain akan kelihatan kepada Pentadbir.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Maklum balas');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Pangkalan data telah dimigrasikan ke skema semasa.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Amaran! Ini untuk pembangun sahaja. Sahkan penulisan fail skema daripada pangkalan data semasa.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Fail skema semasa telah ditulis');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Versi Baharu: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Tersedia</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Tidak tersedia</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>Sepatutnya mempunyai kebenaran ( %d ), tetapi ia mempunyai ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Cipta folder');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Tetapkan kebenaran');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Direktori telah dicipta');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Direktori tidak dapat dicipta');
$define('_CO_MTOOLS_' . 'PERMSET', 'Kebenaran telah ditetapkan');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'Kebenaran tidak dapat ditetapkan');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Fail telah disalin');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Fail tidak dapat disalin');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'Konfigurasi Imej LUARAN');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Lebar Paparan Imej');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Lebar paparan untuk imej');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Tinggi Paparan Imej');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Tinggi paparan untuk imej');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- Konfigurasi Imej LUARAN ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Laluan muat naik Imej');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Laluan untuk memuat naik imej');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Saiz Fail Imej (dalam Bait)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Saiz fail maksimum bagi fail imej (dalam Bait)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Statistik Modul');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Kategori:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Item');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Tidak diterbitkan');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Diterbitkan');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Ditolak');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Menunggu semakan');

$define('_CO_MTOOLS_ERROR403', 'Anda tidak dibenarkan melihat halaman ini!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Bilangan Aksara untuk dipotong pada medan teks panjang');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Tetapkan bilangan maksimum aksara untuk memotong medan teks panjang');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Adakah anda pasti mahu memadam Blok ini?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Klon');
$define('_CO_MTOOLS_CLONE_DSC', 'Mengklon modul tidak pernah semudah ini! Taipkan sahaja nama yang anda mahu dan tekan butang hantar!');
$define('_CO_MTOOLS_CLONE_TITLE', 'Klon %s');
$define('_CO_MTOOLS_CLONE_NAME', 'Pilih nama untuk modul baharu');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Jangan gunakan aksara khas! <br>Jangan pilih nama direktori modul atau nama jadual pangkalan data yang sudah wujud!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'RALAT: Nama modul tidak sah, sila cuba nama lain!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'RALAT: Nama modul sudah digunakan, sila cuba nama lain!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Tahniah! %s berjaya dicipta!<br>Anda mungkin mahu membuat perubahan pada fail bahasa.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Perhatian, kami gagal mencipta logo modul baharu. Sila pertimbangkan untuk mengubah suai assets/images/logo_module.png secara manual!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Maaf, kami gagal mencipta klon baharu. Mungkin anda perlu menetapkan kebenaran menulis (CHMOD 777) buat sementara waktu pada folder \'modules\' dan cuba lagi.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Jana Penanda Skema melalui JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Tandakan modul anda dengan data berstruktur untuk membantu enjin carian memahami kandungan halaman web anda dengan lebih baik');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Repositori Tidak Ditemui: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Versi Keluaran Tidak Ditemui: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Tidak dapat menamakan semula folder muat naik, sila namakan semula secara manual');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS tidak dipasang dalam /class/libraries/vendor/tecnickcom/tcpdf/ <br> Sila baca /docs/readme.txt atau klik pada tab Bantuan untuk mengetahui cara mendapatkannya!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Eksport gagal, dan tiada apa-apa dieksport: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Pengeksportan skema pangkalan data tidak tersedia.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Kebenaran blok tidak dapat disimpan, dan kebenaran sebelumnya tidak dapat dipulihkan. Semak kebenaran blok.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Kebenaran blok tidak dapat disimpan; kebenaran sebelumnya dikekalkan.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Jadual yang telah dikomit: %s. Penulisan fail yang selesai: %s. Cuba salin semula folder yang gagal, atau pulihkan data dan fail yang disenaraikan daripada sandaran sebelum import anda. Buang fail yang baru dicipta.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Modul ini tiada fail contoh kebenaran; kebenarannya dibiarkan tidak berubah.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Baris kebenaran tidak sah yang dilangkau: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Jadual telah diubah tanpa transaksi, kerana %s: kegagalan tidak mungkin dapat diundur.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Fail contoh kebenaran mengandungi pemberian kebenaran untuk lebih daripada satu modul, jadi ia dilangkau; kebenaran modul dibiarkan tidak berubah.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'Kunci asing yang merujuk %s tidak dapat dibaca sepenuhnya. Semak sama ada pemadaman baris menjejaskan jadual lain.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Fail contoh kebenaran tidak mengandungi pemberian kebenaran yang sah, jadi ia dilangkau; kebenaran modul dibiarkan tidak berubah.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Sesetengah kebenaran blok telah disimpan dan yang lain tidak dapat disimpan; blok tersebut mengekalkan kebenaran sebelumnya. Semak kebenaran blok.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Blok telah dipadam, tetapi kebenarannya tidak dapat dialih keluar. Semak kebenaran blok.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Webmaster mesti mengeksport fail %s yang dirujuk.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'Nama fail atau sambungan dalam %s tidak dibenarkan. Betulkan rujukan sebelum mengeksport.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Fail tiada di %s. Letakkan fail di situ atau padam rekod yang merujuknya, kemudian eksport semula.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'Lokasi sebenar fail %s berada di luar folder muat naik modul. Letakkannya di dalam folder itu.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'Fail atau folder muat naik untuk %s ialah pautan. Gunakan fail dan folder biasa.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'Destinasi eksport untuk %s tidak selamat. Semak direktori contoh dan pautannya.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Tidak dapat mencipta folder eksport untuk %s. Semak kebenaran direktori dan ruang yang tersedia.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Tidak dapat membaca atau menyalin %s. Semak kebenaran fail dan ruang yang tersedia.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'Jumlah semak untuk %s berubah semasa eksport. Tunggu kemas kini fail selesai dan cuba lagi.');
