<?php
/*
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

/**
 * Modern Theme Language Definitions
 */
// _LANGCODE: th

// Compatibility with default/oxygen theme
if (!defined('_OXYGEN_SYSOPTIONS')) {
    define('_OXYGEN_SYSOPTIONS', 'ตัวเลือกระบบ');
}

// -- Dashboard: KPI Cards --
define('_MODERN_TOTAL_USERS', 'ผู้ใช้ทั้งหมด');
define('_MODERN_NEW_THIS_MONTH', 'ใหม่เดือนนี้');
define('_MODERN_ACTIVE_MODULES', 'โมดูลที่ใช้งาน');
define('_MODERN_ACTIVE_MODULES_USERS', 'โมดูลสำหรับผู้ใช้');
define('_MODERN_ACTIVE_MODULES_ADMINS', 'โมดูลเฉพาะผู้ดูแล');
define('_MODERN_ACTIVE_USERS', 'ผู้ใช้ที่ใช้งาน');
define('_MODERN_LAST_30_DAYS', '30 วันที่ผ่านมา');
define('_MODERN_SERVER_LOAD', 'โหลดเซิร์ฟเวอร์');
define('_MODERN_CURRENT', 'ปัจจุบัน');

// -- Dashboard: Charts --
define('_MODERN_USER_REGISTRATIONS', 'การลงทะเบียนผู้ใช้');
define('_MODERN_NEW_USERS_6_MONTHS', 'ผู้ใช้ใหม่ใน 6 เดือนที่ผ่านมา');
define('_MODERN_USER_GROUPS', 'กลุ่มผู้ใช้');
define('_MODERN_DISTRIBUTION_BY_GROUP', 'การกระจายตามกลุ่ม');
define('_MODERN_CONTENT_DISTRIBUTION', 'การกระจายเนื้อหา');
define('_MODERN_CONTENT_ACROSS_MODULES', 'เนื้อหาในโมดูล');
define('_MODERN_NEW_USERS', 'ผู้ใช้ใหม่');

// -- Dashboard: System Information --
define('_MODERN_SYSTEM_INFORMATION', 'ข้อมูลระบบ');
define('_MODERN_COMPOSER_PACKAGES', 'แพ็กเกจ Composer');
define('_MODERN_COMPONENT', 'ส่วนประกอบ');
define('_MODERN_VALUE', 'ค่า');
define('_MODERN_STATUS', 'สถานะ');
define('_MODERN_PACKAGE', 'แพ็กเกจ');
define('_MODERN_VERSION', 'เวอร์ชัน');
define('_MODERN_SERVER_API', 'API เซิร์ฟเวอร์');
define('_MODERN_OPERATING_SYSTEM', 'ระบบปฏิบัติการ');
define('_MODERN_MEMORY_LIMIT', 'ขีดจำกัดหน่วยความจำ');
define('_MODERN_UPLOAD_MAX_SIZE', 'ขนาดอัปโหลดสูงสุด');
define('_MODERN_MAX_EXECUTION_TIME', 'เวลาประมวลผลสูงสุด');
define('_MODERN_POST_MAX_SIZE', 'ขนาด POST สูงสุด');
define('_MODERN_FILE_UPLOADS', 'อัปโหลดไฟล์');

// -- Dashboard: Status Badges --
define('_MODERN_STATUS_ACTIVE', 'ใช้งาน');
define('_MODERN_STATUS_RUNNING', 'กำลังทำงาน');
define('_MODERN_STATUS_GOOD', 'ดี');
define('_MODERN_STATUS_CONFIGURED', 'ตั้งค่าแล้ว');
define('_MODERN_STATUS_ADEQUATE', 'เพียงพอ');
define('_MODERN_STATUS_ENABLED', 'เปิดใช้งาน');

// -- Sidebar --
define('_MODERN_CONTROL_PANEL', 'แผงควบคุม');
define('_MODERN_MODULES', 'โมดูล');
define('_MODERN_SYSTEM', 'ระบบ');

// -- Header --
define('_MODERN_TOGGLE_MENU', 'สลับเมนู');
define('_MODERN_ONLINE', 'ออนไลน์');
define('_MODERN_TOGGLE_DARK_MODE', 'สลับโหมดมืด');

// -- Customizer --
define('_MODERN_THEME_SETTINGS', 'การตั้งค่าธีม');
define('_MODERN_COLOR_SCHEME', 'รูปแบบสี');
define('_MODERN_COLOR_DEFAULT_BLUE', 'สีน้ำเงินเริ่มต้น');
define('_MODERN_COLOR_DEFAULT', 'ค่าเริ่มต้น');
define('_MODERN_COLOR_NATURE_GREEN', 'สีเขียวธรรมชาติ');
define('_MODERN_COLOR_GREEN', 'สีเขียว');
define('_MODERN_COLOR_ROYAL_PURPLE', 'สีม่วงหลวง');
define('_MODERN_COLOR_PURPLE', 'สีม่วง');
define('_MODERN_COLOR_WARM_ORANGE', 'สีส้มอบอุ่น');
define('_MODERN_COLOR_ORANGE', 'สีส้ม');
define('_MODERN_COLOR_OCEAN_TEAL', 'สีน้ำทะเล');
define('_MODERN_COLOR_TEAL', 'สีน้ำทะเล');
define('_MODERN_COLOR_BOLD_RED', 'สีแดงเข้ม');
define('_MODERN_COLOR_RED', 'สีแดง');
define('_MODERN_DASHBOARD_SECTIONS', 'ส่วนแดชบอร์ด');
define('_MODERN_KPI_CARDS', 'การ์ด KPI');
define('_MODERN_CHARTS', 'กราฟ');
define('_MODERN_MODULE_WIDGETS', 'วิดเจ็ตโมดูล');
define('_MODERN_CONTENT_TRACKING', 'การติดตามเนื้อหา');
define('_MODERN_CONTENT_TRACKING_HINT', 'เลือกโมดูลที่จะแสดงในกราฟการกระจายเนื้อหา');
define('_MODERN_SIDEBAR', 'แถบด้านข้าง');
define('_MODERN_COMPACT_MODE', 'โหมดกะทัดรัด');
define('_MODERN_SHOW_ICONS', 'แสดงไอคอน');
define('_MODERN_DISPLAY', 'การแสดงผล');
define('_MODERN_ANIMATIONS', 'แอนิเมชัน');
define('_MODERN_COMPACT_VIEW', 'มุมมองกะทัดรัด');
define('_MODERN_RESET_TO_DEFAULTS', 'รีเซ็ตเป็นค่าเริ่มต้น');
define('_MODERN_CLOSE_SETTINGS', 'ปิดการตั้งค่า');
define('_MODERN_CUSTOMIZE_THEME', 'ปรับแต่งธีม');
define('_MODERN_CONFIRM_RESET', 'รีเซ็ตการปรับแต่งทั้งหมดเป็นค่าเริ่มต้น?');

// -- Footer --
define('_MODERN_POWERED_BY', 'ขับเคลื่อนโดย XOOPS');
define('_MODERN_THEME_VERSION', 'ธีมผู้ดูแลระบบสมัยใหม่ v1.0');

// -- Page --
define('_MODERN_OPEN', 'เปิด');

// -- Widgets --
define('_MODERN_VIEW_ALL', 'ดูทั้งหมด');

// -- Content Module Labels (for Content Distribution chart) --
define('_MODERN_MOD_ARTICLES', 'บทความ');
define('_MODERN_MOD_NEWS', 'ข่าว');
define('_MODERN_MOD_DOWNLOADS', 'ดาวน์โหลด');
define('_MODERN_MOD_JOBS', 'งาน');
define('_MODERN_MOD_BLOG_POSTS', 'บล็อก');
define('_MODERN_MOD_ALUMNI', 'ศิษย์เก่า');
define('_MODERN_MOD_PEDIGREES', 'ลำดับวงศ์ตระกูล');
define('_MODERN_MOD_PROPERTIES', 'อสังหาริมทรัพย์');
define('_MODERN_MOD_FORUM_POSTS', 'โพสต์ฟอรัม');
define('_MODERN_MOD_LINKS', 'ลิงก์');

// -- Charts: Dataset Labels --
define('_MODERN_ITEMS', 'รายการ');

// ---- scaffolded for [thai] from english/htdocs/modules/system/themes/modern/language/english/main.php ----
define('_MODERN_COMPOSER_ADVISORIES_NONE', 'ไม่มีประกาศความปลอดภัยที่เผยแพร่แล้วครอบคลุมเวอร์ชันที่ติดตั้ง (ตรวจสอบด้วย Packagist)');
define('_MODERN_COMPOSER_ADVISORIES_UNAVAILABLE', 'ไม่สามารถตรวจสอบประกาศความปลอดภัยได้');
