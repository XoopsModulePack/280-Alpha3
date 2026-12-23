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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Menü Yöneticisi');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Menü Listesine Dön');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Kategori Görünümü');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>İpuçları:</strong><ul><li>Çevrilebilmeleri için başlık olarak dil sabitlerini (ör. MENUS_HOME) kullanın.</li><li>Sabit değerlerini geçersiz kılmak için dil klasörünüzde özel bir menus.php oluşturun.</li><li>Öğeleri yeniden sıralamak için sürükleyin. 3 düzeye kadar iç içe geçme desteklenir.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Etkin');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Etkinleştirildi');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Devre dışı');
define('_AM_SYSTEM_MENUS_SAVED', 'Başarıyla kaydedildi');
define('_AM_SYSTEM_MENUS_DELETED', 'Başarıyla silindi');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'Sıralama kaydedildi');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Kategorileri Listele');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Öğeleri Listele');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Kategori Ekle');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Kategoriyi Düzenle');
define('_AM_SYSTEM_MENUS_DELCAT', 'Kategoriyi Sil');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Kategori Başlığı');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Etiketin çevrilebilmesi için buraya bir dil sabitinin adı (ör. MENUS_HOME) yazılabilir.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Ön ek (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Kategori başlığından önce gösterilen isteğe bağlı işaretleme, örneğin bir Font Awesome simgesi.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Son ek (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Kategori başlığından sonra gösterilen isteğe bağlı işaretleme.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Kategorinin kendisi için bağlantı, örneğin «index.php» veya mutlak bir URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Bağlantı Hedefi');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Konum');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', '«%s» kategorisini ve tüm öğelerini silmek istediğinizden emin misiniz?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Öğe Ekle');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Öğeyi Düzenle');
define('_AM_SYSTEM_MENUS_DELITEM', 'Öğeyi Sil');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Öğe Başlığı');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Etiketin çevrilebilmesi için buraya bir dil sabitinin adı yazılabilir.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Ön ek (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Öğe başlığından önce gösterilen isteğe bağlı işaretleme, örneğin bir Font Awesome simgesi.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Son ek (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Öğe başlığından sonra gösterilen isteğe bağlı işaretleme. <{xoInboxCount}> yer tutucusunu destekler.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Bağlantı Hedefi');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Konum');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Üst Öğe');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Kategori');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', '«%s» öğesini ve alt öğelerini silmek istediğinizden emin misiniz?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Aynı pencere');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Yeni pencere');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Bu kategoriyi görebilen gruplar');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'Kullanıcıların, öğelerinden herhangi birini görebilmesi için önce kategoriye erişimi olmalıdır.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Bu öğeyi görebilen gruplar');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Öğe izinleri, üst kategori izninden sonra denetlenir.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'Menü değişiklikleri kaydedildi, ancak grup izinleri kaydedilemedi. Hangi grupların erişimi olduğunu kontrol edin.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'Kategori bulunamadı');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Korumalı bir kategori silinemez');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Etkinleştirilemiyor: kategori etkin değil');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Öğe bulunamadı');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Korumalı bir öğe silinemez');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Geçersiz üst öğe seçildi');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'Üst öğe ayarlanamıyor: döngüsel bir başvuru oluşturur');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'En fazla iç içe geçme derinliği (3 düzey) aşıldı');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Etkinleştirilemiyor: üst öğe etkin değil');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Bu kategoride alt menü öğesi yok.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Düzenlemeden önce bu öğeyi etkinleştirin');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Silmeden önce bu öğeyi etkinleştirin');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
