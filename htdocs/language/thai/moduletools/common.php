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

$define('_CO_MTOOLS_GDLIBSTATUS', 'การรองรับไลบรารี GD: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'เวอร์ชันไลบรารี GD: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>ปิดใช้งาน</span> (ไม่มีภาพขนาดย่อ)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>เปิดใช้งาน</span> (มีภาพขนาดย่อ)');
$define('_CO_MTOOLS_IMAGEINFO', 'สถานะเซิร์ฟเวอร์');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'ขนาดข้อมูล POST สูงสุดที่อนุญาต (ไดเรกทีฟ post_max_size ใน php.ini): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'ขนาดการอัปโหลดสูงสุดที่อนุญาต (ไดเรกทีฟ upload_max_filesize ใน php.ini): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'ขีดจำกัดหน่วยความจำ (ไดเรกทีฟ memory_limit ใน php.ini): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>เวอร์ชันข้อมูลเมตาของดาวน์โหลด:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>ปิด</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>เปิด</span>');
$define('_CO_MTOOLS_SERVERPATH', 'เส้นทางบนเซิร์ฟเวอร์ไปยังรูทของ XOOPS: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'สถานะการอัปโหลดของเซิร์ฟเวอร์: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>ข้อมูลจากไฟล์ ini ของ PHP:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'หมายเหตุ เส้นทางอัปโหลด*ต้อง*เป็นเส้นทางเต็มบนเซิร์ฟเวอร์ของโฟลเดอร์อัปโหลดของคุณ');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>พิมพ์</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>สร้าง PDF</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'อัปเดตล้มเหลว - ไม่สามารถเปลี่ยนชื่อฟิลด์ \'%s\'');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'อัปเดตล้มเหลว - ไม่สามารถเพิ่มฟิลด์ใหม่');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'อัปเดตล้มเหลว - ไม่สามารถเปลี่ยนชื่อตาราง \'%s\'');
$define('_CO_MTOOLS_ERROR_COLUMN', 'ไม่สามารถสร้างคอลัมน์ในฐานข้อมูล: %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'โมดูลนี้ต้องใช้ XOOPS %s ขึ้นไป (ติดตั้งอยู่ %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'โมดูลนี้ต้องใช้ PHP เวอร์ชัน %s ขึ้นไป (ติดตั้งอยู่ %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'ไม่สามารถลบแท็กออกจากโมดูล Tag');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'ลบโฟลเดอร์อัปโหลดแล้ว');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'ไม่สามารถลบไดเรกทอรี %s');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'ไม่สามารถลบ %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'ไม่สามารถโหลดปลั๊กอิน');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'กลับไปยังการดูแลระบบของ ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'ภาพรวม');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'ข้อจำกัดความรับผิด');
$define('_CO_MTOOLS_' . 'LICENSE', 'สัญญาอนุญาต');
$define('_CO_MTOOLS_' . 'SUPPORT', 'การสนับสนุน');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'สร้างข้อมูลทดสอบ');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'จำนวนระเบียน');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'ภาษา');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'ค่า seed สำหรับการสุ่ม (ไม่บังคับ)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'เพิ่ม');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'แทนที่');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'ไม่มีตัวสร้างข้อความสำหรับภาษานี้');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'ตัวเลือกการสร้างไม่ถูกต้อง');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'แบบฟอร์มไม่ถูกต้องหรือหมดอายุ โปรดเปิดแบบฟอร์มอีกครั้ง');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'การแทนที่จะลบแถวที่มีอยู่ทั้งหมดในตารางเหล่านี้');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'การเขียนข้อมูลเหล่านี้ไม่สามารถย้อนกลับได้');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'ยืนยันการแทนที่');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', 'สร้างแล้ว %d แถว ด้วยค่า seed %d');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'ไม่มีแถวใดถูกเปลี่ยนแปลง ไม่สามารถคัดลอกไฟล์อัปโหลดตัวอย่างไปยัง %s');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'ตรวจสอบไฟล์ที่เขียนเสร็จแล้วเหล่านี้เทียบกับข้อมูลสำรองก่อนการนำเข้า และกู้คืนหากจำเป็น: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'ชุดข้อมูล');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'แถว');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'นำเข้าข้อมูลตัวอย่าง');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'ส่งออกตารางเป็น YAML');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'ไฟล์ส่งออกจะถูกเก็บในโฟลเดอร์สาธารณะของโมดูล และควรมีเฉพาะข้อมูลตัวอย่างเท่านั้น');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'ป้ายกำกับการส่งออก (ไม่บังคับ)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'ลบชุดข้อมูลนี้');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'แบบฟอร์มไม่ถูกต้องหรือหมดอายุ โปรดเปิดแบบฟอร์มอีกครั้ง');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'ลบได้เฉพาะการส่งออกที่สร้างในเว็บไซต์นี้เท่านั้น');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'ลบ %s และไฟล์อัปโหลดของชุดนี้หรือไม่');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'นำเข้า %s หรือไม่ การทำเช่นนี้จะลบข้อมูลปัจจุบันของโมดูลทั้งหมด การเปลี่ยนแปลงของ MyISAM ไม่สามารถย้อนกลับได้');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'ข้อมูลตัวอย่างใช้โมดูลเวอร์ชัน %s เวอร์ชันที่ติดตั้งอยู่คือ %s');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'ชุดข้อมูลนี้ไม่มีไฟล์อัปโหลด ไฟล์ที่ถูกอ้างถึงอาจขาดหายไป');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'ยืนยัน');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'นำชุดข้อมูลออกแล้ว');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'ลองลบอีกครั้ง:');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'นำเข้าข้อมูลตัวอย่าง (จะลบข้อมูลปัจจุบันทั้งหมด)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'คุณแน่ใจหรือไม่ว่าจะนำเข้าข้อมูลตัวอย่าง (ข้อมูลปัจจุบันทั้งหมดจะถูกลบ)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'นำเข้าข้อมูลตัวอย่างสำเร็จ');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'นำเข้าแถวข้อมูลตัวอย่างแล้ว แต่ไม่สามารถคัดลอกโฟลเดอร์เหล่านี้ (การคัดลอกไฟล์ต้องใช้สิทธิ์เว็บมาสเตอร์): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'ส่งออกตารางเป็น YAML');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'ส่งออกตารางเป็น YAML สำเร็จ');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'ล้างข้อมูลตัวอย่าง');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'ล้างข้อมูลตัวอย่างแล้ว');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'คุณแน่ใจหรือไม่ว่าจะล้างข้อมูลตัวอย่าง (ข้อมูลปัจจุบันทั้งหมดจะถูกลบ)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'ส่งออกโครงสร้างฐานข้อมูลเป็น YAML');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'ส่งออกโครงสร้างฐานข้อมูลเป็น YAML สำเร็จ');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'ข้อผิดพลาด: การส่งออกโครงสร้างฐานข้อมูลเป็น YAML ล้มเหลว');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'แสดงปุ่มข้อมูลตัวอย่างหรือไม่');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'หากเลือกใช่ ผู้ดูแลจะเห็นปุ่ม "เพิ่มข้อมูลตัวอย่าง" ค่าเริ่มต้นเมื่อติดตั้งครั้งแรกคือใช่');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'ซ่อนปุ่มนำเข้า');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'แสดงปุ่มนำเข้า');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'นำเข้าข้อมูลตัวอย่างล้มเหลว');

$define('_CO_MTOOLS_' . 'CONFIRM', 'ยืนยัน');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>เรียกดูรายการตามลำดับตัวอักษร</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'อื่น ๆ');
$define('_CO_MTOOLS_' . 'ALL', 'ทั้งหมด');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'สิทธิ์การเข้าถึง');
$define('_CO_MTOOLS_' . 'ACTION', 'การดำเนินการ');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'สิทธิ์ที่ใช้งานอยู่');
$define('_CO_MTOOLS_' . 'BADMIN', 'การจัดการบล็อก');
$define('_CO_MTOOLS_' . 'BLKDESC', 'คำอธิบาย');
$define('_CO_MTOOLS_' . 'CBCENTER', 'กึ่งกลาง ตรงกลาง');
$define('_CO_MTOOLS_' . 'CBLEFT', 'กึ่งกลาง ซ้าย');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'กึ่งกลาง ขวา');
$define('_CO_MTOOLS_' . 'SBLEFT', 'ซ้าย');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'ขวา');
$define('_CO_MTOOLS_' . 'SIDE', 'การจัดวาง');
$define('_CO_MTOOLS_' . 'TITLE', 'หัวเรื่อง');
$define('_CO_MTOOLS_' . 'VISIBLE', 'แสดง');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'แสดงใน');
$define('_CO_MTOOLS_' . 'WEIGHT', 'น้ำหนัก');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'สิทธิ์');
$define('_CO_MTOOLS_' . 'BLOCKS', 'จัดการบล็อก');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'จัดการบล็อก/กลุ่ม');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'จัดการ');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'เพิ่มบล็อกใหม่');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'แก้ไขบล็อก');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'โคลนบล็อก');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'กลุ่มผู้ดูแล');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'ระยะเวลาแคช');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'จัดการบล็อก');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'อัปเดตสำเร็จ');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'การจัดการแม่แบบ');
$define('_CO_MTOOLS_' . 'GENERATE', 'สร้าง');
$define('_CO_MTOOLS_' . 'FILENAME', 'ชื่อไฟล์');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'ย้ายโครงสร้าง');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'มีโฟลเดอร์ "%s" อยู่แล้ว');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'ไม่มีโฟลเดอร์ "%s" โปรดสร้างโฟลเดอร์ที่ระบุโดยกำหนด CHMOD 777');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'แสดงปุ่มเครื่องมือพัฒนาหรือไม่');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'หากเลือกใช่ ผู้ดูแลจะเห็นแท็บ "ย้ายโครงสร้าง" และเครื่องมือพัฒนาอื่น ๆ');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'ข้อเสนอแนะ');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'ย้ายฐานข้อมูลเป็นโครงสร้างปัจจุบันแล้ว');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'คำเตือน! สำหรับนักพัฒนาเท่านั้น โปรดยืนยันการเขียนไฟล์โครงสร้างจากฐานข้อมูลปัจจุบัน');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'เขียนไฟล์โครงสร้างปัจจุบันแล้ว');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'เวอร์ชันใหม่: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>มีให้ใช้</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>ไม่มีให้ใช้</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>ควรมีสิทธิ์ ( %d ) แต่ปัจจุบันเป็น ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'สร้างโฟลเดอร์');
$define('_CO_MTOOLS_' . 'SETMPERM', 'กำหนดสิทธิ์');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'สร้างไดเรกทอรีแล้ว');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'ไม่สามารถสร้างไดเรกทอรี');
$define('_CO_MTOOLS_' . 'PERMSET', 'กำหนดสิทธิ์แล้ว');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'ไม่สามารถกำหนดสิทธิ์');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'คัดลอกไฟล์แล้ว');
$define('_CO_MTOOLS_FILENOTCOPIED', 'ไม่สามารถคัดลอกไฟล์');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'การกำหนดค่ารูปภาพภายนอก');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'ความกว้างในการแสดงรูปภาพ');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'ความกว้างที่ใช้แสดงรูปภาพ');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'ความสูงในการแสดงรูปภาพ');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'ความสูงที่ใช้แสดงรูปภาพ');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- การกำหนดค่ารูปภาพภายนอก ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'เส้นทางอัปโหลดรูปภาพ');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'เส้นทางสำหรับอัปโหลดรูปภาพ');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'ขนาดไฟล์รูปภาพ (ไบต์)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','ขนาดสูงสุดของไฟล์รูปภาพ (ไบต์)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'สถิติโมดูล');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'หมวดหมู่:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'รายการ');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'ไม่เผยแพร่');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'เผยแพร่แล้ว');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'ถูกปฏิเสธ');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'รอตรวจสอบ');

$define('_CO_MTOOLS_ERROR403', 'คุณไม่ได้รับอนุญาตให้ดูหน้านี้!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'จำนวนอักขระสำหรับตัดทอนช่องข้อความยาว');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'กำหนดจำนวนอักขระสูงสุดสำหรับการตัดทอนช่องข้อความยาว');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'คุณแน่ใจหรือไม่ว่าจะลบบล็อกนี้');

//Cloning
$define('_CO_MTOOLS_CLONE', 'โคลน');
$define('_CO_MTOOLS_CLONE_DSC', 'การโคลนโมดูลไม่เคยง่ายเช่นนี้มาก่อน! เพียงพิมพ์ชื่อที่คุณต้องการแล้วกดปุ่มส่ง!');
$define('_CO_MTOOLS_CLONE_TITLE', 'โคลน %s');
$define('_CO_MTOOLS_CLONE_NAME', 'เลือกชื่อสำหรับโมดูลใหม่');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'ห้ามใช้อักขระพิเศษ! <br>ห้ามเลือกชื่อไดเรกทอรีของโมดูลหรือชื่อตารางฐานข้อมูลที่มีอยู่แล้ว!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'ข้อผิดพลาด: ชื่อโมดูลไม่ถูกต้อง โปรดลองชื่ออื่น!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'ข้อผิดพลาด: ชื่อโมดูลนี้ถูกใช้แล้ว โปรดลองชื่ออื่น!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'ยินดีด้วย! สร้าง %s สำเร็จแล้ว!<br>คุณอาจต้องการแก้ไขไฟล์ภาษา');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'โปรดทราบ ไม่สามารถสร้างโลโก้ของโมดูลใหม่ได้ โปรดพิจารณาแก้ไข assets/images/logo_module.png ด้วยตนเอง!');
$define('_CO_MTOOLS_CLONE_FAIL', 'ขออภัย ไม่สามารถสร้างโคลนใหม่ได้ คุณอาจต้องกำหนดสิทธิ์การเขียน (CHMOD 777) ให้โฟลเดอร์ \'modules\' ชั่วคราวแล้วลองอีกครั้ง');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'สร้างมาร์กอัป Schema ด้วย JSON LD');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'ทำเครื่องหมายโมดูลของคุณด้วยข้อมูลที่มีโครงสร้าง เพื่อช่วยให้เครื่องมือค้นหาเข้าใจเนื้อหาหน้าเว็บของคุณได้ดีขึ้น');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'ไม่พบคลังเก็บโค้ด: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'ไม่พบเวอร์ชันที่เผยแพร่: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'ไม่สามารถเปลี่ยนชื่อโฟลเดอร์อัปโหลด โปรดเปลี่ยนชื่อด้วยตนเอง');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'ยังไม่ได้ติดตั้ง TCPDF for XOOPS ใน /class/libraries/vendor/tecnickcom/tcpdf/ <br> โปรดอ่าน /docs/readme.txt หรือคลิกแท็บช่วยเหลือเพื่อดูวิธีรับ!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'การส่งออกล้มเหลว และไม่มีสิ่งใดถูกส่งออก: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'ไม่สามารถส่งออกโครงสร้างฐานข้อมูลได้');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'ไม่สามารถบันทึกสิทธิ์ของบล็อก และไม่สามารถกู้คืนสิทธิ์เดิมได้ โปรดตรวจสอบสิทธิ์ของบล็อก');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'ไม่สามารถบันทึกสิทธิ์ของบล็อก สิทธิ์เดิมยังคงอยู่');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'ตารางที่บันทึกถาวรแล้ว: %s ไฟล์ที่เขียนเสร็จแล้ว: %s ให้ลองคัดลอกโฟลเดอร์ที่ล้มเหลวอีกครั้ง หรือกู้คืนข้อมูลและไฟล์ที่ระบุจากข้อมูลสำรองก่อนการนำเข้า และลบไฟล์ที่สร้างขึ้นใหม่');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'โมดูลนี้ไม่มีไฟล์สิทธิ์ตัวอย่าง จึงไม่มีการเปลี่ยนแปลงสิทธิ์');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'ข้ามแถวสิทธิ์ที่ไม่ถูกต้อง: %d');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'ตารางถูกเปลี่ยนแปลงโดยไม่ใช้ทรานแซกชัน เนื่องจาก %s: หากเกิดความล้มเหลวจะไม่สามารถย้อนกลับได้');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'ไฟล์สิทธิ์ตัวอย่างมีการให้สิทธิ์ของมากกว่าหนึ่งโมดูล จึงถูกข้าม สิทธิ์ของโมดูลไม่ถูกเปลี่ยนแปลง');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'ไม่สามารถอ่านคีย์นอกที่อ้างอิง %s ได้ครบถ้วน โปรดตรวจสอบว่าการลบแถวส่งผลต่อตารางอื่นหรือไม่');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'ไฟล์สิทธิ์ตัวอย่างไม่มีการให้สิทธิ์ที่ถูกต้อง จึงถูกข้าม สิทธิ์ของโมดูลไม่ถูกเปลี่ยนแปลง');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'บันทึกสิทธิ์ของบล็อกได้บางส่วน ส่วนที่เหลือบันทึกไม่ได้ บล็อกเหล่านั้นยังใช้สิทธิ์เดิม โปรดตรวจสอบสิทธิ์ของบล็อก');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'ลบบล็อกแล้ว แต่ไม่สามารถนำสิทธิ์ของบล็อกออกได้ โปรดตรวจสอบสิทธิ์ของบล็อก');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'เว็บมาสเตอร์ต้องเป็นผู้ส่งออกไฟล์ที่ถูกอ้างถึง %s');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'ไม่อนุญาตให้ใช้ชื่อไฟล์หรือนามสกุลใน %s โปรดแก้ไขการอ้างอิงก่อนส่งออก');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'ไม่พบไฟล์ที่ %s โปรดวางไฟล์ไว้ที่นั่น หรือลบระเบียนที่อ้างถึงไฟล์นั้น แล้วส่งออกอีกครั้ง');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'ไฟล์ %s ชี้ไปยังตำแหน่งนอกโฟลเดอร์อัปโหลดของโมดูล โปรดวางไฟล์ไว้ในโฟลเดอร์นั้น');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'ไฟล์หรือโฟลเดอร์อัปโหลดของ %s เป็นลิงก์ โปรดใช้ไฟล์และโฟลเดอร์ปกติ');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'ปลายทางการส่งออกของ %s ไม่ปลอดภัย โปรดตรวจสอบไดเรกทอรีตัวอย่างและลิงก์ในนั้น');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'ไม่สามารถสร้างโฟลเดอร์ส่งออกสำหรับ %s โปรดตรวจสอบสิทธิ์ของไดเรกทอรีและพื้นที่ว่าง');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'ไม่สามารถอ่านหรือคัดลอก %s โปรดตรวจสอบสิทธิ์ของไฟล์และพื้นที่ว่าง');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'ผลรวมตรวจสอบของ %s เปลี่ยนไปในระหว่างการส่งออก โปรดรอให้การอัปเดตไฟล์เสร็จสิ้นแล้วลองอีกครั้ง');
