<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'user_2fa tablosunu denetlemek için information_schema okunamadı');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'information_schema okunamadı; user_2fa tablosu oluşturulmadı');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'twofactor_mode tercihini denetlemek için config tablosu okunamadı');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'twofactor_mode seçeneklerini denetlemek için configoption tablosu okunamadı');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'config tablosu okunamadı; twofactor_mode tercihi eklenmedi');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'twofactor_mode tercih satırı eklendikten sonra bulunamadı');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'configoption tablosu okunamadı; twofactor_mode seçenekleri eklenmedi');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'SCEditor ifade simgelerini denetlemek için smiles tablosu okunamadı');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'Düzenleyici tercihleri denetlenemedi');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'Düzenleyici tercihleri eklenmedi');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'Seçenekleri için %s tercihi bulunamadı');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', '%d tercih kategorisi zaten başka bir kategori tarafından kullanılıyor; Düzenleyici tercihleri bu kimliğe ihtiyaç duyuyor');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', '%s geçiş kilidi alınamadı; yükseltmeyi yeniden deneyin');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', '%s geçiş kilidi serbest bırakılamadı');
