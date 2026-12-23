<?php
// _LANGCODE: th
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('LEGEND_XOOPS_PATHS', 'เส้นทางฟิสิคัล XOOPS');
define('LEGEND_DATABASE', 'ชุดอักขระฐานข้อมูล');

define('XOOPS_LIB_PATH_LABEL', 'XOOPS ไดเรกทอรีห้องสมุด');
define('XOOPS_LIB_PATH_HELP', 'Physical path to the XOOPS library directory WITHOUT trailing slash, for forward compatibility. Locate the folder out of ' . XOOPS_ROOT_PATH . ' to make it secure.');
define('XOOPS_DATA_PATH_LABEL', 'XOOPS ไดเรกทอรีไฟล์ข้อมูล');
define('XOOPS_DATA_PATH_HELP', 'Physical path to the XOOPS datafiles (writable) directory WITHOUT trailing slash, for forward compatibility. Locate the folder out of ' . XOOPS_ROOT_PATH . ' to make it secure.');

define('DB_COLLATION_LABEL', 'ชุดอักขระฐานข้อมูลและการจัดเรียง');
define('DB_COLLATION_HELP', 'ตั้งแต่ 4.12 MySQL รองรับชุดอักขระที่กำหนดเองและการจัดเรียง อย่างไรก็ตาม มันซับซ้อนกว่าที่คาดไว้ ดังนั้นอย่าทำการเปลี่ยนแปลงใดๆ เว้นแต่คุณจะมั่นใจในตัวเลือกของคุณ');
define('DB_COLLATION_NOCHANGE', 'ห้ามเปลี่ยนแปลง');

define('XOOPS_PATH_FOUND', 'พบเส้นทางแล้ว');
define('ERR_COULD_NOT_ACCESS', 'ไม่สามารถเข้าถึงโฟลเดอร์ที่ระบุ โปรดตรวจสอบว่ามีอยู่และสามารถอ่านได้โดยเซิร์ฟเวอร์');
define('CHECKING_PERMISSIONS', 'กำลังตรวจสอบสิทธิ์ของไฟล์และไดเร็กทอรี...');
define('ERR_NEED_WRITE_ACCESS', 'เซิร์ฟเวอร์จะต้องได้รับสิทธิ์ในการเขียนไฟล์และโฟลเดอร์ต่อไปนี้<br>(เช่น <em>chmod 777 directory_name</em> บนเซิร์ฟเวอร์ UNIX/LINUX)');
define('IS_NOT_WRITABLE', '%s ไม่สามารถเขียนได้');
define('IS_WRITABLE', '%s เขียนได้');
define('ERR_COULD_NOT_WRITE_MAINFILE', 'เกิดข้อผิดพลาดในการเขียนเนื้อหาไปยัง mainfile.php เขียนเนื้อหาลงใน mainfile.php ด้วยตนเอง');
