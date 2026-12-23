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

$define('_CO_MTOOLS_GDLIBSTATUS', 'GD kitaplığı desteği: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'GD Kitaplığı sürümü: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Devre dışı</span> (Küçük resim kullanılamıyor)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Etkin</span> (Küçük resimler kullanılabilir)');
$define('_CO_MTOOLS_IMAGEINFO', 'Sunucu durumu');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'İzin verilen en büyük gönderi boyutu (php.ini içindeki post_max_size yönergesi): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'İzin verilen en büyük yükleme boyutu (php.ini içindeki upload_max_filesize yönergesi): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Bellek sınırı (php.ini içindeki memory_limit yönergesi): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>İndirme meta sürümü:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>KAPALI</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>AÇIK</span>');
$define('_CO_MTOOLS_SERVERPATH', 'XOOPS kök dizininin sunucu yolu: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Sunucu yükleme durumu: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>PHP ini dosyasından alınan bilgiler:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Not. Yükleme yolu, yükleme klasörünüzün tam sunucu yolunu *MUTLAKA* içermelidir.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Yazdır</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>PDF oluştur</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'Güncelleme başarısız - \'%s\' alanının adı değiştirilemedi');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'Güncelleme başarısız - yeni alanlar eklenemedi');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'Güncelleme başarısız - \'%s\' tablosunun adı değiştirilemedi');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Veritabanında sütun oluşturulamadı : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Bu modül XOOPS %s+ gerektiriyor (%s kurulu)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Bu modül PHP %s+ sürümünü gerektiriyor (%s kurulu)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Etiketler Tag modülünden kaldırılamadı');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'Yükleme klasörleri silindi');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', '%s dizini silinemedi');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', '%s silinemedi');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Eklenti yüklenemedi');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Yönetim sayfasına dön: ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Genel bakış');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Sorumluluk reddi');
$define('_CO_MTOOLS_' . 'LICENSE', 'Lisans');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Destek');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Test verisi üret');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Kayıt sayısı');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Dil');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Rastgelelik tohumu (isteğe bağlı)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Ekle');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Değiştir');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'bu dil için metin üreteci yok');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Geçersiz üretme seçenekleri.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Geçersiz veya süresi dolmuş form. Formu yeniden açın.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'Değiştir seçeneği bu tablolardaki tüm mevcut satırları siler.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Bu yazma işlemleri geri alınamaz.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Değiştirmeyi onayla');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '%d satır, %d tohum değeriyle üretildi.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Hiçbir satır değiştirilmedi. Örnek yüklemeler şu konuma kopyalanamadı: %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Yazımı tamamlanan şu dosyaları içe aktarma öncesi yedeğinizle karşılaştırın ve gerekirse geri yükleyin: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Veri kümesi');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'satır');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Örnek Verileri İçe Aktar');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Tabloları YAML Olarak Dışa Aktar');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Dışa aktarımlar modülün herkese açık bir klasöründe saklanır ve yalnızca örnek veri içermelidir.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Dışa aktarma etiketi (isteğe bağlı)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Bu veri kümesini sil');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Geçersiz veya süresi dolmuş form. Formu yeniden açın.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Yalnızca yerel bir dışa aktarım silinebilir.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', '%s ve kendi yüklemeleri silinsin mi?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', '%s içe aktarılsın mı? Bu işlem mevcut modül verilerinin TÜMÜNÜ siler. MyISAM değişiklikleri geri alınamaz.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'Örnek verinin kullandığı modül sürümü: %s. Kurulu sürüm: %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Bu kümede yükleme yok. Başvurulan dosyalar eksik olabilir.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Onayla');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Veri kümesi kaldırıldı.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Silmeyi yeniden dene:');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Örnek Verileri İçe Aktar (mevcut TÜM veriler silinir)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Örnek verileri içe aktarmak istediğinizden emin misiniz? (Mevcut TÜM veriler silinecek)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'Örnek veriler başarıyla içe aktarıldı');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'Örnek veri satırları içe aktarıldı, ancak şu klasörler kopyalanamadı (dosya kopyalamak için site yöneticisi gerekir): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Tabloları YAML Olarak Dışa Aktar');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'Tablolar YAML olarak başarıyla dışa aktarıldı');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Örnek Verileri Temizle');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'Örnek veriler temizlendi');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Örnek verileri temizlemek istediğinizden emin misiniz? (Mevcut TÜM veriler silinecek)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Veritabanı Şemasını YAML Olarak Dışa Aktar');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Veritabanı şeması YAML olarak başarıyla dışa aktarıldı');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'HATA: Veritabanı şeması YAML olarak dışa aktarılamadı');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Örnek düğmesi gösterilsin mi?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Evet seçilirse "Örnek Veri Ekle" düğmesi yöneticiye görünür. İlk kurulumda varsayılan değer Evet\'tir.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'İçe aktarma düğmelerini gizle');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'İçe aktarma düğmelerini göster');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'Örnek veriler içe aktarılamadı');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Onayla');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Öğelere alfabetik olarak göz atın</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Diğer');
$define('_CO_MTOOLS_' . 'ALL', 'Tümü');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Erişim Hakları');
$define('_CO_MTOOLS_' . 'ACTION', 'İşlem');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Etkin Haklar');
$define('_CO_MTOOLS_' . 'BADMIN', 'Blok Yönetimi');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Açıklama');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Orta - Orta');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Orta - Sol');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Orta - Sağ');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Sol');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Sağ');
$define('_CO_MTOOLS_' . 'SIDE', 'Hizalama');
$define('_CO_MTOOLS_' . 'TITLE', 'Başlık');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Görünür');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Göründüğü Yer');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Ağırlık');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'İzinler');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Blok Yönetimi');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Blok/Grup Yönetimi');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Yönet');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Yeni blok ekle');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Bloku düzenle');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Bloku kopyala');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Yönetici Grupları');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Önbellek Süresi');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Blok Yönetimi');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Güncelleme başarılı');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Şablon Yönetimi');
$define('_CO_MTOOLS_' . 'GENERATE', 'Üret');
$define('_CO_MTOOLS_' . 'FILENAME', 'Dosya Adı');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Taşıma');
$define('_CO_MTOOLS_' . 'FOLDER_YES', '"%s" klasörü mevcut');
$define('_CO_MTOOLS_' . 'FOLDER_NO', '"%s" klasörü yok. Belirtilen klasörü CHMOD 777 ile oluşturun.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Geliştirme Araçları düğmesi gösterilsin mi?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Evet seçilirse "Taşıma" sekmesi ve diğer geliştirme araçları yöneticiye görünür.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Geri bildirim');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Veritabanı güncel şemaya taşındı.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Uyarı! Bu yalnızca geliştiriciler içindir. Şema dosyasının mevcut veritabanından yazılmasını onaylayın.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'Güncel şema dosyası yazıldı');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Yeni Sürüm: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Kullanılabilir</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Kullanılamıyor</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>İzin ( %d ) olmalı, ancak ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Klasör oluştur');
$define('_CO_MTOOLS_' . 'SETMPERM', 'İzni ayarla');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'Dizin oluşturuldu');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'Dizin oluşturulamıyor');
$define('_CO_MTOOLS_' . 'PERMSET', 'İzin ayarlandı');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'İzin ayarlanamıyor');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'Dosya kopyalandı');
$define('_CO_MTOOLS_FILENOTCOPIED', 'Dosya kopyalanamıyor');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'HARİCİ görsel yapılandırması');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Görsel Görüntüleme Genişliği');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'Görselin görüntülenme genişliği');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Görsel Görüntüleme Yüksekliği');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'Görselin görüntülenme yüksekliği');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- HARİCİ görsel yapılandırması ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Görsel yükleme yolu');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Görsellerin yükleneceği yol');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Görsel Dosya Boyutu (bayt)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','Görsel dosyasının en büyük boyutu (bayt)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Modül İstatistikleri');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Kategoriler:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Öğeler');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Yayında değil');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Yayınlandı');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Reddedildi');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Onay bekliyor');

$define('_CO_MTOOLS_ERROR403', 'Bu sayfayı görüntüleme izniniz yok!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Uzun metin alanının kısaltılacağı karakter sayısı');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Uzun metin alanlarının kısaltılacağı en fazla karakter sayısını belirleyin');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Bu bloku silmek istediğinizden emin misiniz?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Kopyala');
$define('_CO_MTOOLS_CLONE_DSC', 'Bir modülü kopyalamak hiç bu kadar kolay olmamıştı! İstediğiniz adı yazın ve gönder düğmesine basın!');
$define('_CO_MTOOLS_CLONE_TITLE', '%s kopyala');
$define('_CO_MTOOLS_CLONE_NAME', 'Yeni modül için bir ad seçin');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Özel karakter kullanmayın! <br>Mevcut bir modül dizin adını veya veritabanı tablo adını seçmeyin!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'HATA: Geçersiz modül adı, lütfen başka bir ad deneyin!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'HATA: Modül adı zaten kullanılıyor, lütfen başka bir ad deneyin!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Tebrikler! %s başarıyla oluşturuldu!<br>Dil dosyalarında değişiklik yapmak isteyebilirsiniz.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Dikkat, yeni modül logosu oluşturulamadı. Lütfen assets/images/logo_module.png dosyasını elle değiştirmeyi düşünün!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Üzgünüz, yeni kopya oluşturulamadı. \'modules\' klasörüne geçici olarak yazma izni (CHMOD 777) verip yeniden denemeniz gerekebilir.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'JSON LD ile Şema İşaretlemesi Üret');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Arama motorlarının web sayfanızın içeriğini daha iyi anlamasına yardımcı olmak için modülünüzü yapılandırılmış verilerle işaretleyin');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'Depo Bulunamadı: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'Yayımlanmış Sürüm Bulunamadı: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Yükleme klasörünün adı değiştirilemedi, lütfen elle değiştirin');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS, /class/libraries/vendor/tecnickcom/tcpdf/ konumunda kurulu değil <br> Nasıl edineceğinizi öğrenmek için lütfen /docs/readme.txt dosyasını okuyun veya Yardım sekmesine tıklayın!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Dışa aktarma başarısız oldu ve hiçbir şey dışa aktarılmadı: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Veritabanı şemasını dışa aktarma kullanılamıyor.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'Blok izinleri kaydedilemedi ve önceki izinler geri yüklenemedi. Blok izinlerini kontrol edin.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'Blok izinleri kaydedilemedi; önceki izinler korundu.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Kalıcı olarak işlenen tablolar: %s. Tamamlanan dosya yazımları: %s. Başarısız olan klasörleri kopyalamayı yeniden deneyin veya listelenen verileri ve dosyaları içe aktarma öncesi yedeğinizden geri yükleyin. Yeni oluşturulan dosyaları kaldırın.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'Modülün örnek izin dosyası yok; izinleri değiştirilmedi.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Atlanan geçersiz izin satırı sayısı: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'Tablolar işlem (transaction) kullanılmadan değiştirildi; neden: %s. Bir hata olsaydı geri alınamazdı.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'Örnek izin dosyası birden fazla modüle ait yetkiler içerdiği için atlandı; modülün izinleri değiştirilmedi.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', '%s tablosuna başvuran yabancı anahtarların tamamı okunamadı. Satırların silinmesinin diğer tabloları etkileyip etkilemediğini kontrol edin.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'Örnek izin dosyası geçerli bir yetki içermediği için atlandı; modülün izinleri değiştirilmedi.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Bazı blok izinleri kaydedildi, diğerleri kaydedilemedi; bu bloklar önceki izinlerini korudu. Blok izinlerini kontrol edin.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'Blok silindi, ancak izinleri kaldırılamadı. Blok izinlerini kontrol edin.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'Başvurulan %s dosyasını bir site yöneticisinin dışa aktarması gerekir.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', '%s içindeki dosya adına veya uzantısına izin verilmiyor. Dışa aktarmadan önce başvuruyu düzeltin.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Dosya şu konumda eksik: %s. Dosyayı oraya koyun veya ona başvuran kaydı silin, ardından yeniden dışa aktarın.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', '%s dosyası modülün yükleme klasörünün dışına çözümleniyor. Dosyayı bu klasörün içine koyun.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', '%s için dosya veya yükleme klasörü bir bağlantı. Normal bir dosya ve klasör kullanın.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', '%s için dışa aktarma hedefi güvenli değil. Örnek dizinini ve bağlantılarını kontrol edin.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', '%s için dışa aktarma klasörü oluşturulamıyor. Dizin izinlerini ve boş alanı kontrol edin.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', '%s okunamıyor veya kopyalanamıyor. Dosya izinlerini ve boş alanı kontrol edin.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', '%s için sağlama toplamı dışa aktarma sırasında değişti. Dosya güncellemelerinin bitmesini bekleyip yeniden deneyin.');
