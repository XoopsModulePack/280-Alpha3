<?php
/**
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * _LANGCODE    th
 * _CHARSET     UTF-8
 */
define('_AM_SYSTEM_MAINTENANCE_NAV_MANAGER', 'การบำรุงรักษา');
define('_AM_SYSTEM_MAINTENANCE_NAV_LIST', 'การบำรุงรักษาทั้งหมด');
define('_AM_SYSTEM_MAINTENANCE_NAV_DUMP', 'ดัมพ์');
define('_AM_SYSTEM_MAINTENANCE_SESSION', 'ล้างตารางเซสชัน');
define('_AM_SYSTEM_MAINTENANCE_SESSION_OK', 'การบำรุงรักษาเซสชัน: ตกลง');
define('_AM_SYSTEM_MAINTENANCE_SESSION_NOTOK', 'การบำรุงรักษาเซสชัน: ข้อผิดพลาด');
define('_AM_SYSTEM_MAINTENANCE_AVATAR', 'ลบรูปโปรไฟล์ที่ไม่ได้ใช้');
define('_AM_SYSTEM_MAINTENANCE_CACHE', 'ล้างโฟลเดอร์แคช');
define('_AM_SYSTEM_MAINTENANCE_CACHE_OK', 'การบำรุงรักษาแคช: ตกลง');
define('_AM_SYSTEM_MAINTENANCE_CACHE_NOTOK', 'การบำรุงรักษาแคช: ข้อผิดพลาด');
define('_AM_SYSTEM_MAINTENANCE_TABLES', 'การบำรุงรักษาตาราง');
define('_AM_SYSTEM_MAINTENANCE_TABLES_OK', 'การบำรุงรักษาตาราง: ตกลง');
define('_AM_SYSTEM_MAINTENANCE_TABLES_NOTOK', 'การบำรุงรักษาตาราง: ข้อผิดพลาด');
define('_AM_SYSTEM_MAINTENANCE_QUERY_DESC', 'เพิ่มประสิทธิภาพ ตรวจสอบ ซ่อมแซม และวิเคราะห์ตารางของคุณ');
define('_AM_SYSTEM_MAINTENANCE_QUERY_OK', 'การบำรุงรักษาฐานข้อมูล: ตกลง');
define('_AM_SYSTEM_MAINTENANCE_QUERY_NOTOK', 'การบำรุงรักษาฐานข้อมูล: ข้อผิดพลาด');
define('_AM_SYSTEM_MAINTENANCE_TABLES_DESC', 'ANALYZE TABLE วิเคราะห์และจัดเก็บการกระจายคีย์สำหรับตาราง ระหว่างการวิเคราะห์ ตารางจะถูกล็อกด้วยการล็อกการอ่าน<br>
CHECK TABLE ตรวจสอบตารางหรือตารางเพื่อหาข้อผิดพลาด<br>
OPTIMIZE TABLE เพื่อเรียกคืนพื้นที่ที่ไม่ได้ใช้และจัดเรียงข้อมูลในไฟล์ข้อมูล<br>
REPAIR TABLE ซ่อมแซมตารางที่อาจเสียหาย');
define('_AM_SYSTEM_MAINTENANCE_RESULT', 'ผลลัพธ์');
define('_AM_SYSTEM_MAINTENANCE_RESULT_NO_RESULT', 'ไม่มีผลลัพธ์');
define('_AM_SYSTEM_MAINTENANCE_RESULT_CACHE', 'งานล้างแคช');
define('_AM_SYSTEM_MAINTENANCE_RESULT_SESSION', 'งานล้างตารางเซสชัน');
define('_AM_SYSTEM_MAINTENANCE_RESULT_QUERY', 'งานฐานข้อมูล');
define('_AM_SYSTEM_MAINTENANCE_RESULT_AVATAR', 'งานล้างอวาตาร์ที่ไม่ได้ใช้');
define('_AM_SYSTEM_MAINTENANCE_ERROR_MAINTENANCE', 'ไม่มีตัวเลือกการบำรุงรักษา');
define('_AM_SYSTEM_MAINTENANCE_TABLES1', 'ตาราง');
define('_AM_SYSTEM_MAINTENANCE_TABLES_OPTIMIZE', 'ปรับให้เหมาะสม');
define('_AM_SYSTEM_MAINTENANCE_TABLES_CHECK', 'ตรวจสอบ');
define('_AM_SYSTEM_MAINTENANCE_TABLES_REPAIR', 'ซ่อมแซม');
define('_AM_SYSTEM_MAINTENANCE_TABLES_ANALYZE', 'วิเคราะห์');
define('_AM_SYSTEM_MAINTENANCE_DUMP', 'ดัมพ์');
define('_AM_SYSTEM_MAINTENANCE_DUMP_TABLES_OR_MODULES', 'เลือกตารางหรือโมดูล');
define('_AM_SYSTEM_MAINTENANCE_DUMP_DROP', "เพิ่มคำสั่ง DROP TABLE IF EXISTS 'tables' ในดัมพ์");
define('_AM_SYSTEM_MAINTENANCE_DUMP_หรือ', 'OR');
define('_AM_SYSTEM_MAINTENANCE_DUMP_และ', 'AND');
define('_AM_SYSTEM_MAINTENANCE_DUMP_ERROR_TABLES_OR_MODULES', 'คุณต้องเลือกตารางหรือโมดูล');
define('_AM_SYSTEM_MAINTENANCE_DUMP_NO_TABLES', 'ไม่มีตาราง');
define('_AM_SYSTEM_MAINTENANCE_DUMP_TABLES', 'ตาราง');
define('_AM_SYSTEM_MAINTENANCE_DUMP_STRUCTURES', 'โครงสร้าง');
define('_AM_SYSTEM_MAINTENANCE_DUMP_NB_RECORDS', 'จำนวนรายการ');
define('_AM_SYSTEM_MAINTENANCE_DUMP_FILE_CREATED', 'สร้างไฟล์แล้ว');
define('_AM_SYSTEM_MAINTENANCE_DUMP_RESULT', 'ผลลัพธ์');
define('_AM_SYSTEM_MAINTENANCE_TIPS', '<ul>
<li>คุณสามารถดำเนินการบำรุงรักษาการติดตั้ง XOOPS ของคุณอย่างง่าย: ล้างแคชและตารางเซสชันของคุณ และทำการบำรุงรักษาตารางของคุณ</li>
</ul>');

//2.7.1 backfilled translations
define('_AM_SYSTEM_MAINTENANCE_DUMP_AND', 'AND');
define('_AM_SYSTEM_MAINTENANCE_DUMP_OR', 'OR');

//2.7.1 backfilled translations
define('_AM_SYSTEM_MAINTENANCE_CHOICE3', 'ซ่อมแซมตาราง');
define('_AM_SYSTEM_MAINTENANCE_CHOICE2', 'ตรวจสอบตาราง');
define('_AM_SYSTEM_MAINTENANCE_CHOICE4', 'วิเคราะห์ตาราง');
define('_AM_SYSTEM_MAINTENANCE_DUMP_RECORDS', 'ระเบียน');
define('_AM_SYSTEM_MAINTENANCE_CHOICE1', 'ปรับปรุงตาราง');

// ---- scaffolded for [thai] from english/htdocs/modules/system/language/english/admin/maintenance.php ----
define('_AM_SYSTEM_MAINTENANCE_DUMP_DIR_UNSAFE', 'ไม่สามารถสร้างหรือป้องกันไดเรกทอรีดัมพ์ได้ จึงไม่ได้เขียนไฟล์ดัมพ์');
define('_AM_SYSTEM_MAINTENANCE_DUMP_CHMOD_FAILED', 'เขียนไฟล์ดัมพ์แล้ว แต่ไม่สามารถจำกัดสิทธิ์ให้เหลือเฉพาะเจ้าของ (0600) ได้ โปรดตรวจสอบไฟล์ก่อนปล่อยไว้บนเซิร์ฟเวอร์');
