<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'ไม่สามารถอ่าน information_schema เพื่อตรวจสอบตาราง user_2fa ได้');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'ไม่สามารถอ่าน information_schema ได้ จึงไม่ได้สร้างตาราง user_2fa');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'ไม่สามารถอ่านตาราง config เพื่อตรวจสอบการตั้งค่า twofactor_mode ได้');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'ไม่สามารถอ่านตาราง configoption เพื่อตรวจสอบตัวเลือกของ twofactor_mode ได้');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'ไม่สามารถอ่านตาราง config ได้ จึงไม่ได้เพิ่มการตั้งค่า twofactor_mode');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'ไม่พบแถวการตั้งค่า twofactor_mode หลังจากเพิ่มแล้ว');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'ไม่สามารถอ่านตาราง configoption ได้ จึงไม่ได้เพิ่มตัวเลือกของ twofactor_mode');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'ไม่สามารถอ่านตาราง smiles เพื่อตรวจสอบอีโมติคอนของ SCEditor ได้');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'ไม่สามารถตรวจสอบการตั้งค่าตัวแก้ไขได้');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'ไม่ได้เพิ่มการตั้งค่าตัวแก้ไข');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'ไม่พบการตั้งค่า %s สำหรับตัวเลือกของมัน');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'หมวดหมู่การตั้งค่า %d ถูกใช้โดยหมวดหมู่อื่นแล้ว การตั้งค่าตัวแก้ไขต้องใช้ ID นั้น');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'ไม่สามารถรับการล็อกการย้ายข้อมูล %s ได้ โปรดลองอัปเกรดอีกครั้ง');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'ไม่สามารถปล่อยการล็อกการย้ายข้อมูล %s ได้');
