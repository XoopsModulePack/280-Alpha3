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
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'ตัวจัดการเมนู');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'กลับไปยังรายการเมนู');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'มุมมองหมวดหมู่');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>เคล็ดลับ:</strong><ul><li>ใช้ค่าคงที่ภาษา (เช่น MENUS_HOME) เป็นชื่อ เพื่อให้แปลได้</li><li>สร้างไฟล์ menus.php แบบกำหนดเองในโฟลเดอร์ภาษาของคุณเพื่อแทนที่ค่าคงที่</li><li>ลากรายการเพื่อจัดลำดับใหม่ รองรับการซ้อนได้สูงสุด 3 ระดับ</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'ใช้งานอยู่');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'เปิดใช้งาน');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'ปิดใช้งาน');
define('_AM_SYSTEM_MENUS_SAVED', 'บันทึกสำเร็จ');
define('_AM_SYSTEM_MENUS_DELETED', 'ลบสำเร็จ');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'บันทึกลำดับแล้ว');
define('_AM_SYSTEM_MENUS_LISTCAT', 'รายการหมวดหมู่');
define('_AM_SYSTEM_MENUS_LISTITEM', 'รายการรายการเมนู');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'เพิ่มหมวดหมู่');
define('_AM_SYSTEM_MENUS_EDITCAT', 'แก้ไขหมวดหมู่');
define('_AM_SYSTEM_MENUS_DELCAT', 'ลบหมวดหมู่');
define('_AM_SYSTEM_MENUS_CATTITLE', 'ชื่อหมวดหมู่');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'สามารถใช้ชื่อค่าคงที่ภาษา (เช่น MENUS_HOME) ที่นี่ เพื่อให้ป้ายชื่อแปลได้');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'ส่วนนำหน้า (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'มาร์กอัปเพิ่มเติมที่แสดงก่อนชื่อหมวดหมู่ เช่น ไอคอน Font Awesome');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'ส่วนต่อท้าย (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'มาร์กอัปเพิ่มเติมที่แสดงหลังชื่อหมวดหมู่');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'ลิงก์ของตัวหมวดหมู่เอง เช่น “index.php” หรือ URL แบบสมบูรณ์');
define('_AM_SYSTEM_MENUS_CATTARGET', 'เป้าหมายของลิงก์');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'ตำแหน่ง');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'คุณแน่ใจหรือไม่ว่าต้องการลบหมวดหมู่ “%s” และรายการทั้งหมดในหมวดหมู่นี้?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'เพิ่มรายการ');
define('_AM_SYSTEM_MENUS_EDITITEM', 'แก้ไขรายการ');
define('_AM_SYSTEM_MENUS_DELITEM', 'ลบรายการ');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'ชื่อรายการ');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'สามารถใช้ชื่อค่าคงที่ภาษาที่นี่ เพื่อให้ป้ายชื่อแปลได้');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'ส่วนนำหน้า (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'มาร์กอัปเพิ่มเติมที่แสดงก่อนชื่อรายการ เช่น ไอคอน Font Awesome');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'ส่วนต่อท้าย (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'มาร์กอัปเพิ่มเติมที่แสดงหลังชื่อรายการ รองรับตัวแทน <{xoInboxCount}>');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'เป้าหมายของลิงก์');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'ตำแหน่ง');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'รายการหลัก');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'หมวดหมู่');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'คุณแน่ใจหรือไม่ว่าต้องการลบรายการ “%s” และรายการย่อยทั้งหมด?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'หน้าต่างเดิม');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'หน้าต่างใหม่');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'กลุ่มที่เห็นหมวดหมู่นี้ได้');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'ผู้ใช้ต้องมีสิทธิ์เข้าถึงหมวดหมู่ก่อน จึงจะเห็นรายการใด ๆ ในหมวดหมู่นั้น');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'กลุ่มที่เห็นรายการนี้ได้');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'ระบบจะตรวจสอบสิทธิ์ของรายการหลังจากสิทธิ์ของหมวดหมู่หลัก');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'บันทึกการเปลี่ยนแปลงเมนูแล้ว แต่ไม่สามารถบันทึกสิทธิ์ของกลุ่มได้ โปรดตรวจสอบว่ากลุ่มใดมีสิทธิ์เข้าถึง');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'ไม่พบหมวดหมู่');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'ไม่สามารถลบหมวดหมู่ที่ได้รับการป้องกัน');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'ไม่สามารถเปิดใช้งานได้: หมวดหมู่ถูกปิดใช้งานอยู่');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'ไม่พบรายการ');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'ไม่สามารถลบรายการที่ได้รับการป้องกัน');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'เลือกรายการหลักไม่ถูกต้อง');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'ไม่สามารถกำหนดรายการหลักได้ เพราะจะทำให้เกิดการอ้างอิงเป็นวงกลม');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'เกินความลึกของการซ้อนสูงสุด (3 ระดับ)');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'ไม่สามารถเปิดใช้งานได้: รายการหลักถูกปิดใช้งานอยู่');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'ไม่มีรายการเมนูย่อยในหมวดหมู่นี้');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'โปรดเปิดใช้งานรายการนี้ก่อนแก้ไข');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'โปรดเปิดใช้งานรายการนี้ก่อนลบ');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
