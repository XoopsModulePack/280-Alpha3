<?php
/**
 * @copyright    2000-2026 XOOPS Project https://xoops.org/
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       XOOPS Development Team
 * _LANGCODE    en
 * _CHARSET     UTF-8
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

//2.7.0

// Navigation
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Pengurus Menu');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Kembali ke Senarai Menu');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Paparan Kategori');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Petua:</strong><ul><li>Gunakan pemalar bahasa (cth. MENUS_HOME) sebagai tajuk supaya ia dapat diterjemahkan.</li><li>Cipta menus.php tersuai dalam folder bahasa anda untuk menggantikan nilai pemalar.</li><li>Seret item untuk menyusun semula. Sarang disokong sehingga 3 peringkat.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Aktif');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Didayakan');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Dinyahdayakan');
define('_AM_SYSTEM_MENUS_SAVED', 'Berjaya disimpan');
define('_AM_SYSTEM_MENUS_DELETED', 'Berjaya dipadam');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Susunan disimpan');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Senarai Kategori');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Senarai Item');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Tambah Kategori');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Edit Kategori');
define('_AM_SYSTEM_MENUS_DELCAT', 'Padam Kategori');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Tajuk Kategori');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Nama pemalar bahasa (cth. MENUS_HOME) boleh digunakan di sini supaya label dapat diterjemahkan.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Awalan (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Penanda pilihan yang dipaparkan sebelum tajuk kategori, seperti ikon Font Awesome.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Akhiran (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Penanda pilihan yang dipaparkan selepas tajuk kategori.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Pautan untuk kategori itu sendiri, seperti “index.php” atau URL mutlak.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Sasaran Pautan');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Kedudukan');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Adakah anda pasti mahu memadam kategori “%s” dan semua itemnya?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Tambah Item');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Edit Item');
define('_AM_SYSTEM_MENUS_DELITEM', 'Padam Item');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Tajuk Item');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Nama pemalar bahasa boleh digunakan di sini supaya label dapat diterjemahkan.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Awalan (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Penanda pilihan yang dipaparkan sebelum tajuk item, seperti ikon Font Awesome.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Akhiran (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Penanda pilihan yang dipaparkan selepas tajuk item. Menyokong ruang letak <{xoInboxCount}>.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Sasaran Pautan');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Kedudukan');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Item Induk');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Kategori');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Adakah anda pasti mahu memadam item “%s” dan sub-itemnya?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Tetingkap yang sama');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Tetingkap baharu');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Kumpulan yang boleh melihat kategori ini');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Pengguna mesti mempunyai akses kategori sebelum mana-mana itemnya kelihatan.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Kumpulan yang boleh melihat item ini');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Kebenaran item disemak selepas kebenaran kategori induk.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Perubahan menu telah disimpan, tetapi kebenaran kumpulan tidak dapat disimpan. Semak kumpulan mana yang mempunyai akses.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Kategori tidak ditemui');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Kategori yang dilindungi tidak boleh dipadam');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Tidak boleh didayakan: kategori tidak aktif');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Item tidak ditemui');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Item yang dilindungi tidak boleh dipadam');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Item induk yang dipilih tidak sah');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Induk tidak dapat ditetapkan: ia akan mewujudkan rujukan bulat');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'Kedalaman sarang maksimum (3 peringkat) melebihi had');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Tidak boleh didayakan: item induk tidak aktif');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Tiada item submenu dalam kategori ini.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Dayakan item ini sebelum mengeditnya');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Dayakan item ini sebelum memadamnya');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
