<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'อัปเดต %s แล้ว เพื่อให้ Apache 2.4 ปฏิเสธการเข้าถึงไฟล์นี้เช่นเดียวกับ Apache 2.2');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'ไม่สามารถเขียน %s ได้ ไฟล์นี้ยังใช้ไวยากรณ์ของ Apache 2.2 ซึ่ง Apache 2.4 จะตอบกลับด้วยข้อผิดพลาดของเซิร์ฟเวอร์แทนที่จะปฏิเสธการเข้าถึง โปรดแทนที่ด้วย xoops_data/.htaccess จากรุ่นนี้');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'ไม่สามารถลบแอสเซ็ตที่ล้าสมัย %s ได้ โปรดลบด้วยตนเอง หรือแก้ไขสิทธิ์ของไดเรกทอรีแล้วลองอีกครั้ง');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'ไม่สามารถตรวจสอบ %s ได้ โปรดตรวจสอบสิทธิ์ของไฟล์และไดเรกทอรี แล้วลองอีกครั้ง');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'เก็บถาวรไฟล์ Bootstrap ของธีมที่ไม่ได้ใช้');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'การล้างข้อมูลแบบไม่บังคับสำหรับ xBootstrap5 และ xSwatch5 เลือกตัวเลือกนี้เฉพาะเมื่อเทมเพลตและหน้าที่กำหนดเองของคุณไม่โหลด Bootstrap จากโฟลเดอร์ธีมอีกต่อไป ไฟล์มาตรฐานที่ตรวจพบจะถูกย้ายไปยังโฟลเดอร์กู้คืนภายใต้ xoops_data เลือกดำเนินการต่อเพื่อเก็บไฟล์ไว้ที่เดิม');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'โฟลเดอร์กู้คืน: %s หากต้องการกู้คืนไฟล์ที่เก็บถาวร ให้คัดลอกกลับไปยังพาธธีมที่ตรงกัน');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'ไม่สามารถเก็บถาวร %s ได้อย่างปลอดภัย โปรดตรวจสอบว่า xoops_data และไดเรกทอรีธีมเขียนได้ และรองรับฮาร์ดลิงก์บนระบบไฟล์เดียวกัน');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'ไม่สามารถล้างข้อมูลของ %s ให้เสร็จสมบูรณ์ได้ โปรดตรวจสอบรายการที่เก็บรักษาไว้ที่ %s ก่อนกู้คืนด้วยตนเอง');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'ไม่สามารถอ่านดัชนีของ %1$s จาก information_schema ได้ จึงไม่สามารถตรวจสอบหรือเพิ่มดัชนีสำหรับลบโทเค็นการเข้าสู่ระบบที่หมดอายุได้ โปรดตรวจสอบบันทึกข้อผิดพลาดของฐานข้อมูลและตรวจสอบว่าผู้ใช้ฐานข้อมูลมีสิทธิ์ในตารางนั้น แล้วลองอีกครั้ง การอัปเกรดจะเสร็จสมบูรณ์ไม่ได้จนกว่าจะอ่านดัชนีได้ แม้คุณจะเพิ่มดัชนีเองแล้วก็ตาม (%2$s)');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'ไม่สามารถเพิ่มดัชนีสำหรับลบโทเค็นการเข้าสู่ระบบที่หมดอายุลงใน %1$s ได้ โปรดเพิ่มด้วยตนเองแล้วลองอีกครั้ง: %2$s');
