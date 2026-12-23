<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s, Apache 2.4\'ün Apache 2.2 gibi erişimi reddetmesi için güncellendi');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '%s yazılamadı. Hâlâ Apache 2.2 sözdizimini kullanıyor; Apache 2.4 bu sözdizimine erişimi reddetmek yerine sunucu hatasıyla yanıt verir. Bunu bu sürümdeki xoops_data/.htaccess ile değiştirin.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'Eski varlık %s kaldırılamadı. Elle kaldırın veya dizin izinlerini düzeltip yeniden deneyin.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', '%s incelenemedi. Dosya ve dizin izinlerini denetleyip yeniden deneyin.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'Kullanılmayan tema Bootstrap dosyalarını arşivle');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'xBootstrap5 ve xSwatch5 için isteğe bağlı temizlik. Bunu yalnızca şablonlarınız ve özel sayfalarınız Bootstrap\'i artık tema klasörlerinden yüklemiyorsa seçin. Tanınan standart dosyalar xoops_data altındaki bir kurtarma klasörüne taşınacaktır. Dosyaları yerinde bırakmak için devam edin.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Kurtarma klasörü: %s. Arşivlenmiş bir dosyayı geri yüklemek için onu ilgili tema yoluna geri kopyalayın.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '%s güvenli biçimde arşivlenemedi. xoops_data ve tema dizininin yazılabilir olduğunu ve aynı dosya sisteminde sabit bağlantıları desteklediğini denetleyin.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', '%s temizliği tamamlanamadı. Elle geri yüklemeden önce %s konumunda korunan girdiyi inceleyin.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', '%1$s tablosunun dizinleri information_schema üzerinden okunamadı; bu nedenle süresi dolmuş oturum açma belirteçlerini kaldırmaya yönelik dizin denetlenemedi veya eklenemedi. Veritabanı hata günlüğünü ve veritabanı kullanıcısının bu tablo üzerinde yetkisi olup olmadığını denetleyip yeniden deneyin; dizini kendiniz eklemiş olsanız bile (%2$s), dizinler okunamadığı sürece yükseltme tamamlanamaz.');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', '%1$s tablosuna süresi dolmuş oturum açma belirteçlerini kaldırmaya yönelik dizin eklenemedi. Kendiniz ekleyip yeniden deneyin: %2$s');
