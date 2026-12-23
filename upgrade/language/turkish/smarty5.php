<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS Smarty 5 Hazırlığı');
define('_XOOPS_SMARTY5_BADTOKEN', 'Güvenlik belirteci uyuşmazlığı — istek yok sayıldı. Lütfen yeniden tarayın ve tekrar deneyin.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Hiçbir şablon taranmadı — dizin veya uzantı geçerli değildi. Hiçbir şey kaydedilmedi; lütfen düzeltin ve yeniden tarayın.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Smarty 5 Hazırlığı — Tarama Sonuçları');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Kural');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Katman');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Eşleşme');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Dosya');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Düzeltme Sayısı');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Yazılamıyor — otomatik onarım için dosya izinlerini düzeltin.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'İleriye dönük uyumlu — otomatik düzeltilebilir (Smarty 4 ve 5\'te geçerli).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4 engelleyicisi — derlenmeyecek. PHP mantığını modül denetleyicisine taşıyıp sonucu assign() ile atayın veya bir eklenti kaydedin.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Olası düz işaretleme (ör. satır içi JS/ASP) — inceleyin; otomatik düzeltilmez.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Smarty 5\'ten önce elle düzenleme gerekir — otomatik düzeltilmez.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Smarty 5 Hazırlık Özeti');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Denetlenen dosyalar');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4 engelleyicileri (düzeltilmeli)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'İleriye dönük uyumlu (otomatik düzeltilebilir)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Elle düzenleme (Smarty 5 için planlayın)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Smarty 5 Hazırlığı — Uygulanan Onarımlar');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Yedek');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Yeniden Tarama Seçenekleri');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Taramayı Çalıştır');
define('_XOOPS_SMARTY5_SCANNER_END', 'Taramayı bitir / devam et');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Tarama modu');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (3→4 ön koşulları)');
define('_XOOPS_SMARTY5_MODE_S5', 'Smarty 5 hazırlığı');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Her ikisi (önerilir)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'İleriye dönük uyumlu otomatik düzeltmeleri (blok kalıtımı ve date_format) uygulamak için «Evet» seçeneğini işaretleyip Taramayı Çalıştır\'a tıklayın. Kullanıcı tarafından özelleştirilmiş şablonlar önce *.preflight-bak olarak yedeklenir.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Yükseltmeye devam etmeden önce Smarty 5 hazırlık taramasını çalıştırın.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Şablonlar, görüntülenmeyecek Smarty 4 ile uyumsuz etiketler içerdiği sürece yükseltme başlayamaz.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Aşağıdaki şablonlar, Smarty 4\'te kaldırılan &lt;{php}&gt; / &lt;{include_php}&gt; etiketlerini içeriyor:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'PHP mantığını modül denetleyicisine taşıyıp sonucu şablona assign() ile atayın veya bir Smarty eklentisi kaydedin. Ardından yeniden tarayın.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Yeniden tara');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Yukarıda listelenen şablonların görüntülenmeyecek Smarty 4 ile uyumsuz etiketler içerdiğini anlıyorum ve yine de devam etmeyi seçiyorum.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Engelleyicilere rağmen devam et');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Engelleyici bulunamadı — yükseltmeye devam edebilirsiniz.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Şablonlarınızı Smarty 5'e hazırlama</h3>

<p>XOOPS 2.7.x, <strong>Smarty 4</strong> üzerinde çalışır. Bu hazırlık taraması, sitenizi bugün Smarty 4'te çalışır durumda tutarken gelecekteki bir Smarty 5 motoruna hazırlar; sonradan sürpriz yaşamazsınız:</p>
<ul>
<li><strong>Engelleyiciler</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) kırmızıyla bildirilir — yükseltme başlamadan önce kaldırılmaları gerekir.</li>
<li><strong>İleriye dönük uyumlu</strong> öğeler (blok kalıtımı, <code>date_format</code>) istek üzerine otomatik düzeltilir — önce yedeklenir, Smarty 4'te çıktı aynıdır.</li>
<li><strong>Elle düzenleme</strong> gerektiren öğeler (<code>{insert}</code>, <code>{make_nocache}</code>, yerel ayara bağlı tarih biçimleri, yerel değiştiriciler) planlamanız için bildirilir — asla sessizce yeniden yazılmaz.</li>
</ul>
EOT,
);
