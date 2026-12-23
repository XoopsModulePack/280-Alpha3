<?php
/**
 * Installer main english strings declaration file
 *
 * @copyright    (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license          GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @package          installer
 * @since            2.3.0
 * @author           Haruki Setoyama  <haruki@planewave.org>
 * @author           Kazumi Ono <webmaster@myweb.ne.jp>
 * @author           Skalpa Keo <skalpa@xoops.org>
 * @author           Taiwen Jiang <phppp@users.sourceforge.net>
 * @author           dugris <dugris@frxoops.org>
 */
// _LANGCODE: th
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team
define('SHOW_HIDE_HELP', 'แสดง/ซ่อนข้อความช่วยเหลือ');
// License
//define('LICENSE_NOT_WRITEABLE', 'ไฟล์ลิขสิทธิ์ "%s" ไม่สามารถเขียนได้!');
//define('LICENSE_IS_WRITEABLE', '%s ใบอนุญาตสามารถเขียนได้');
// Configuration check page
define('SERVER_API', 'API เซิร์ฟเวอร์');
define('PHP_EXTENSION', '%s ส่วนขยาย');
define('CHAR_ENCODING', 'การเข้ารหัสตัวอักษร');
define('XML_PARSING', 'การแยกวิเคราะห์ XML');
define('REQUIREMENTS', 'ข้อกำหนด');
define('_PHP_VERSION', 'เวอร์ชัน PHP');
define('RECOMMENDED_SETTINGS', 'การตั้งค่าที่แนะนำ');
define('RECOMMENDED_EXTENSIONS', 'ส่วนขยายที่แนะนำ');
define('SETTING_NAME', 'ชื่อการตั้งค่า');
define('RECOMMENDED', 'แนะนำ');
define('CURRENT', 'ปัจจุบัน');
define('RECOMMENDED_EXTENSIONS_MSG', 'ส่วนขยายเหล่านี้ไม่จำเป็นสำหรับการใช้งานปกติ แต่อาจจำเป็นสำหรับการสำรวจ
 คุณสมบัติเฉพาะบางอย่าง (เช่น รองรับหลายภาษาหรือ RSS) ดังนั้นจึงแนะนำให้ทำการติดตั้ง');
define('NONE', 'ไม่มี');
define('SUCCESS', 'สำเร็จ');
define('WARNING', 'คำเตือน');
define('FAILED', 'ล้มเหลว');
// Titles (main and pages)
define('XOOPS_INSTALL_WIZARD', 'ตัวช่วยติดตั้ง XOOPS');
define('LANGUAGE_SELECTION', 'เลือกภาษา');
define('LANGUAGE_SELECTION_TITLE', 'เลือกภาษาของคุณ');        // L128
define('INTRODUCTION', 'บทนำ');
define('INTRODUCTION_TITLE', 'ยินดีต้อนรับสู่ตัวช่วยติดตั้ง XOOPS');        // L0
define('CONFIGURATION_CHECK', 'ตรวจสอบการกำหนดค่า');
define('CONFIGURATION_CHECK_TITLE', 'กำลังตรวจสอบการกำหนดค่าเซิร์ฟเวอร์');
define('PATHS_SETTINGS', 'การตั้งค่าเส้นทาง');
define('PATHS_SETTINGS_TITLE', 'การตั้งค่าเส้นทาง');
define('DATABASE_CONNECTION', 'การเชื่อมต่อฐานข้อมูล');
define('DATABASE_CONNECTION_TITLE', 'การเชื่อมต่อฐานข้อมูล');
define('DATABASE_CONFIG', 'การกำหนดค่าฐานข้อมูล');
define('DATABASE_CONFIG_TITLE', 'การกำหนดค่าฐานข้อมูล');
define('CONFIG_SAVE', 'บันทึกการกำหนดค่า');
define('CONFIG_SAVE_TITLE', 'กำลังบันทึกการกำหนดค่าระบบของคุณ');
define('TABLES_CREATION', 'การสร้างตาราง');
define('TABLES_CREATION_TITLE', 'การสร้างตารางฐานข้อมูล');
define('INITIAL_SETTINGS', 'การตั้งค่าเริ่มต้น');
define('INITIAL_SETTINGS_TITLE', 'โปรดป้อนการตั้งค่าเริ่มต้นของคุณ');
define('DATA_INSERTION', 'การแทรกข้อมูล');
define('DATA_INSERTION_TITLE', 'บันทึกการตั้งค่าของคุณไปยังฐานข้อมูล');
define('WELCOME', 'ยินดีต้อนรับ');
define('WELCOME_TITLE', 'ยินดีต้อนรับสู่ไซต์ XOOPS ของคุณ');        // L0
// Settings (labels and help text)
define('XOOPS_PATHS', 'เส้นทางฟิสิคัล XOOPS');
define('XOOPS_URLS', 'ตำแหน่งเว็บ');
define('XOOPS_ROOT_PATH_LABEL', 'XOOPS เอกสารเส้นทางทางกายภาพของรูท');
define('XOOPS_ROOT_PATH_HELP', 'พาธฟิสิคัลไปยังไดเร็กทอรีเอกสาร XOOPS (ให้บริการ) โดยไม่มีเครื่องหมายทับต่อท้าย');
define('XOOPS_LIB_PATH_LABEL', 'XOOPS ไดเรกทอรีห้องสมุด');
define('XOOPS_LIB_PATH_HELP', 'Physical path to the XOOPS library directory WITHOUT trailing slash, for forward compatibility. Locate the folder out of ' . XOOPS_ROOT_PATH_LABEL . ' to make it secure.');
define('XOOPS_DATA_PATH_LABEL', 'XOOPS ไดเรกทอรีไฟล์ข้อมูล');
define('XOOPS_DATA_PATH_HELP', 'Physical path to the XOOPS data files (writable) directory WITHOUT trailing slash, for forward compatibility. Locate the folder out of ' . XOOPS_ROOT_PATH_LABEL . ' to make it secure.');
define('XOOPS_URL_LABEL', 'ที่ตั้งเว็บไซต์ (URL)'); // L56
define('XOOPS_URL_HELP', 'หลัก URL ที่จะใช้ในการเข้าถึงการติดตั้ง XOOPS ของคุณ'); // L58
define('LEGEND_CONNECTION', 'การเชื่อมต่อเซิร์ฟเวอร์');
define('LEGEND_DATABASE', 'ฐานข้อมูล'); // L51
define('DB_HOST_LABEL', 'ชื่อโฮสต์เซิร์ฟเวอร์');    // L27
define('DB_HOST_HELP', 'ชื่อโฮสต์ของเซิร์ฟเวอร์ฐานข้อมูล หากคุณไม่แน่ใจ <em>localhost</em> ใช้งานได้ในกรณีส่วนใหญ่'); // L67
define('DB_USER_LABEL', 'ชื่อผู้ใช้');    // L28
define('DB_USER_HELP', 'ชื่อบัญชีผู้ใช้ที่จะใช้เชื่อมต่อกับเซิร์ฟเวอร์ฐานข้อมูล'); // L65
define('DB_PASS_LABEL', 'รหัสผ่าน');    // L52
define('DB_PASS_HELP', 'รหัสผ่านของบัญชีผู้ใช้ฐานข้อมูลของคุณ'); // L68
define('DB_NAME_LABEL', 'ชื่อฐานข้อมูล');    // L29
define('DB_NAME_HELP', 'ชื่อของฐานข้อมูลบนโฮสต์ โปรแกรมติดตั้งจะพยายามสร้างฐานข้อมูลหากไม่มีอยู่'); // L64
define('DB_CHARSET_LABEL', 'ชุดอักขระฐานข้อมูล');
define('DB_CHARSET_HELP', 'MySQL มีการรองรับชุดอักขระที่ช่วยให้คุณสามารถจัดเก็บข้อมูลโดยใช้ชุดอักขระที่หลากหลาย และทำการเปรียบเทียบตามการเปรียบเทียบที่หลากหลาย');
define('DB_COLLATION_LABEL', 'การจัดเรียงฐานข้อมูล');
define('DB_COLLATION_HELP', 'การจัดเรียงคือชุดกฎสำหรับการเปรียบเทียบอักขระในชุดอักขระ');
define('DB_PREFIX_LABEL', 'คำนำหน้าตาราง');    // L30
define('DB_PREFIX_HELP', 'คำนำหน้านี้จะถูกเพิ่มลงในตารางใหม่ทั้งหมดที่สร้างขึ้นเพื่อหลีกเลี่ยงความขัดแย้งของชื่อในฐานข้อมูล หากคุณไม่แน่ใจ ให้คงค่าเริ่มต้นไว้'); // L63
define('DB_PCONNECT_LABEL', 'ใช้การเชื่อมต่อถาวร');    // L54
define('DB_PCONNECT_HELP', "ค่าเริ่มต้นคือ 'ไม่' เว้นว่างไว้หากคุณไม่แน่ใจ"); // L69
define('DB_DATABASE_LABEL', 'ฐานข้อมูล');
define('LEGEND_ADMIN_ACCOUNT', 'บัญชีผู้ดูแลระบบ');
define('ADMIN_LOGIN_LABEL', 'เข้าสู่ระบบแอดมิน'); // L37
define('ADMIN_EMAIL_LABEL', 'อีเมลแอดมิน'); // L38
define('ADMIN_PASS_LABEL', 'รหัสผ่านแอดมิน'); // L39
define('ADMIN_CONFIRMPASS_LABEL', 'ยืนยันรหัสผ่าน'); // L74
// Buttons
define('BUTTON_PREVIOUS', 'ก่อนหน้า'); // L42
define('BUTTON_NEXT', 'ดำเนินการต่อ'); // L47
// Messages
define('XOOPS_FOUND', '%s พบแล้ว');
define('CHECKING_PERMISSIONS', 'กำลังตรวจสอบสิทธิ์ของไฟล์และไดเร็กทอรี...'); // L82
define('IS_NOT_WRITABLE', '%s ไม่สามารถเขียนได้'); // L83
define('IS_WRITABLE', '%s เขียนได้'); // L84
define('XOOPS_PATH_FOUND', 'พบเส้นทางแล้ว');
//define('READY_CREATE_TABLES', 'ตรวจไม่พบตาราง XOOPS<br>ตัวติดตั้งพร้อมที่จะสร้างตารางระบบ XOOPS แล้ว');
define('XOOPS_TABLES_FOUND', 'ตารางระบบ XOOPS มีอยู่แล้วในฐานข้อมูลของคุณ'); // L131
define('XOOPS_TABLES_CREATED', 'XOOPS ตารางระบบได้ถูกสร้างขึ้นแล้ว');
//define('READY_INSERT_DATA', 'ขณะนี้ตัวติดตั้งพร้อมที่จะแทรกข้อมูลเริ่มต้นลงในฐานข้อมูลของคุณแล้ว');
//define('READY_SAVE_MAINFILE', 'ตอนนี้ตัวติดตั้งพร้อมที่จะบันทึกการตั้งค่าที่ระบุไปที่ <em>mainfile.php</em> แล้ว');
define('SAVED_MAINFILE', 'บันทึกการตั้งค่าแล้ว');
define('SAVED_MAINFILE_MSG', 'ตัวติดตั้งได้บันทึกการตั้งค่าที่ระบุไปที่ <em>mainfile.php</em> และ <em>secure.php</em>');
define('DATA_ALREADY_INSERTED', 'XOOPS พบข้อมูลในฐานข้อมูล');
define('DATA_INSERTED', 'ข้อมูลเริ่มต้นถูกแทรกลงในฐานข้อมูลแล้ว');
// %s is database name
define('DATABASE_CREATED', 'ฐานข้อมูล %s สร้างแล้ว!'); // L43
// %s is table name
define('TABLE_NOT_CREATED', 'ไม่สามารถสร้างตารางได้ %s'); // L118
define('TABLE_CREATED', 'สร้างตาราง %s แล้ว'); // L45
define('ROWS_INSERTED', '%d รายการถูกแทรกลงในตาราง %s'); // L119
define('ROWS_FAILED', 'ไม่สามารถแทรกรายการ %d ลงในตาราง %s'); // L120
define('TABLE_ALTERED', 'ตาราง %s อัปเดตแล้ว'); // L133
define('TABLE_NOT_ALTERED', 'การอัปเดตตารางล้มเหลว %s'); // L134
define('TABLE_DROPPED', 'โต๊ะ %s หลุด'); // L163
define('TABLE_NOT_DROPPED', 'ไม่สามารถลบตาราง %s'); // L164
// Error messages
define('ERR_COULD_NOT_ACCESS', 'ไม่สามารถเข้าถึงโฟลเดอร์ที่ระบุ โปรดตรวจสอบว่ามีอยู่และสามารถอ่านได้โดยเซิร์ฟเวอร์');
define('ERR_NO_XOOPS_FOUND', 'ไม่พบการติดตั้ง XOOPS ในโฟลเดอร์ที่ระบุ');
define('ERR_INVALID_EMAIL', 'อีเมลไม่ถูกต้อง'); // L73
define('ERR_REQUIRED', 'ต้องการข้อมูล'); // L41
define('ERR_PASSWORD_MATCH', 'รหัสผ่านทั้งสองไม่ตรงกัน');
define('ERR_NEED_WRITE_ACCESS', 'เซิร์ฟเวอร์จะต้องได้รับสิทธิ์ในการเขียนไฟล์และโฟลเดอร์ต่อไปนี้<br>(เช่น <em>chmod 775 directory_name</em> บนเซิร์ฟเวอร์ UNIX/LINUX)<br>หากไม่พร้อมใช้งานหรือสร้างไม่ถูกต้อง โปรดสร้างด้วยตนเองและตั้งค่าการอนุญาตที่เหมาะสม');
define('ERR_NO_DATABASE', 'ไม่สามารถสร้างฐานข้อมูลได้ ติดต่อผู้ดูแลระบบเซิร์ฟเวอร์สำหรับรายละเอียด'); // L31
define('ERR_NO_DBCONNECTION', 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ฐานข้อมูลได้'); // L106
define('ERR_WRITING_CONSTANT', 'การเขียนคงที่ล้มเหลว %s'); // L122
define('ERR_COPY_MAINFILE', 'ไม่สามารถคัดลอกไฟล์การแจกจ่ายไปที่ %s');
define('ERR_WRITE_MAINFILE', 'ไม่สามารถเขียนลงใน %s ได้ โปรดตรวจสอบสิทธิ์ของไฟล์แล้วลองอีกครั้ง');
define('ERR_READ_MAINFILE', 'ไม่สามารถเปิด %s เพื่ออ่านได้');
define('ERR_INVALID_DBCHARSET', "ชุดอักขระ '%s' ไม่ได้รับการสนับสนุน");
define('ERR_INVALID_DBCOLLATION', "การจัดเรียง '%s' ไม่ได้รับการสนับสนุน");
define('ERR_CHARSET_NOT_SET', 'ไม่ได้ตั้งค่าชุดอักขระเริ่มต้นสำหรับฐานข้อมูล XOOPS');
define('_INSTALL_CHARSET', 'UTF-8');
define('SUPPORT', 'การสนับสนุน');
define('LOGIN', 'การพิสูจน์ตัวตน');
define('LOGIN_TITLE', 'การพิสูจน์ตัวตน');
define('USER_LOGIN', 'เข้าสู่ระบบผู้ดูแลระบบ');
define('USERNAME', 'ชื่อผู้ใช้ :');
define('PASSWORD', 'รหัสผ่าน :');
define('ICONV_CONVERSION', 'การแปลงชุดอักขระ');
define('ZLIB_COMPRESSION', 'การบีบอัด Zlib');
define('IMAGE_FUNCTIONS', 'ฟังก์ชันรูปภาพ');
define('IMAGE_METAS', 'ข้อมูลเมตาของรูปภาพ (exif)');
define('FILTER_FUNCTIONS', 'ฟังก์ชันตัวกรอง');
define('ADMIN_EXIST', 'บัญชีผู้ดูแลระบบมีอยู่แล้ว');
define('CONFIG_SITE', 'การกำหนดค่าเว็บไซต์');
define('CONFIG_SITE_TITLE', 'การกำหนดค่าเว็บไซต์');
define('MODULES', 'การติดตั้งโมดูล');
define('MODULES_TITLE', 'การติดตั้งโมดูล');
define('THEME', 'เลือกธีม');
define('THEME_TITLE', 'เลือกธีมเริ่มต้น');
define('INSTALLED_MODULES', 'โมดูลต่อไปนี้ได้รับการติดตั้งแล้ว');
define('NO_MODULES_FOUND', 'ไม่พบโมดูล');
define('NO_INSTALLED_MODULES', 'ไม่มีโมดูลที่ติดตั้ง');
define('THEME_NO_SCREENSHOT', 'ไม่พบภาพหน้าจอ');
define('IS_VALOR', ' => ');
// password message
define('PASSWORD_LABEL', 'ความแข็งแกร่งของรหัสผ่าน');
define('PASSWORD_DESC', 'ไม่ได้ป้อนรหัสผ่าน');
define('PASSWORD_GENERATOR', 'เครื่องสร้างรหัสผ่าน');
define('PASSWORD_GENERATE', 'สร้าง');
define('PASSWORD_COPY', 'คัดลอก');
define('PASSWORD_VERY_WEAK', 'อ่อนแอมาก');
define('PASSWORD_WEAK', 'อ่อนแอ');
define('PASSWORD_BETTER', 'ดีขึ้น');
define('PASSWORD_MEDIUM', 'ปานกลาง');
define('PASSWORD_STRONG', 'แข็งแกร่ง');
define('PASSWORD_STRONGEST', 'แข็งแกร่งที่สุด');
//2.5.7
define('WRITTEN_LICENSE', 'เขียน XOOPS %s รหัสใบอนุญาต: <strong>%s</strong>');
//2.5.8
define('CHMOD_CHGRP_REPEAT', 'ลองอีกครั้ง');
define('CHMOD_CHGRP_IGNORE', 'ใช้ต่อไป');
define('CHMOD_CHGRP_ERROR', 'โปรแกรมติดตั้งอาจไม่สามารถเขียนไฟล์การกำหนดค่า %1$s.<p>PHP กำลังเขียนไฟล์ภายใต้ผู้ใช้ %2$s และกลุ่ม %3$s.<p> ไดเรกทอรี %4$s/ มีผู้ใช้ %5$s และกลุ่ม %6$s');
//2.5.9
define('CURL_HTTP', 'ไคลเอนต์ URL ไลบรารี (cURL)');
define('XOOPS_COOKIE_DOMAIN_LABEL', 'โดเมนคุกกี้สำหรับเว็บไซต์');
define('XOOPS_COOKIE_DOMAIN_HELP', 'โดเมนสำหรับตั้งค่าคุกกี้ อาจว่างเปล่า โฮสต์ทั้งหมดจาก URL (www.example.com) หรือโดเมนที่จดทะเบียนโดยไม่มีโดเมนย่อย (example.com) เพื่อแชร์ข้ามโดเมนย่อย (www.example.com และ blog.example.com)');
define('INTL_SUPPORT', 'ฟังก์ชันการแปลสากล');
define('XOOPS_SOURCE_CODE', 'XOOPS บน GitHub');
define('XOOPS_INSTALLING', 'กำลังติดตั้ง');
define('XOOPS_ERROR_ENCOUNTERED', 'ข้อผิดพลาด');
define('XOOPS_ERROR_SEE_BELOW', 'ดูข้อความด้านล่าง');
define('MODULES_AVAILABLE', 'โมดูลที่มี');
define('INSTALL_THIS_MODULE', 'เพิ่ม %s');
//2.5.11
define('ERR_COPY_CONFIG_FILE', 'ไม่สามารถคัดลอกไฟล์การกำหนดค่า %s');
//2.7.0
// website name and slogan
define('_WEBSITE_NAME', 'XOOPS เว็บไซต์');
define('_WEBSITE_SLOGAN', 'ใช้เลย!');
define('_WEBSITE_META_KEYWORDS', 'xoops, เฟรมเวิร์กแอปพลิเคชันเว็บ, cms, ระบบจัดการเนื้อหา');
define('_WEBSITE_FOOTER', "ขับเคลื่อนโดย XOOPS © 2001-{X_YEAR} <a href='https://xoops.org' rel='external' title='The XOOPS Project'>The XOOPS Project</a>");
define('_WEBSITE_COPYRIGHT', 'ลิขสิทธิ์ © 2001-{X_YEAR}');
define('_WEBSITE_DESCRIPTION', 'XOOPS เป็นสคริปต์พอร์ทัลโอเพ่นซอร์สที่ใช้ Object Oriented แบบไดนามิกที่เขียนด้วย PHP');
define('_WEBSITE_CENSOR_REPLACE', 'อุ๊ย');

// ---- scaffolded for [thai] from english/htdocs/install/language/english/install.php ----
define('ADMIN_SHOW_PASSWORDS', 'แสดงรหัสผ่าน');
define('ADMIN_HIDE_PASSWORDS', 'ซ่อนรหัสผ่าน');
define('MISSING_REQUIRED_EXTENSIONS', 'ไม่พบส่วนขยาย PHP ที่จำเป็น');
define('MISSING_REQUIRED_EXTENSIONS_MSG', 'ไม่สามารถติดตั้ง XOOPS ได้ เนื่องจากส่วนขยาย PHP ที่จำเป็นต่อไปนี้ไม่พร้อมใช้งาน: %s โปรดเปิดใช้งานในการตั้งค่า PHP (php.ini) แล้วรีสตาร์ตเว็บเซิร์ฟเวอร์ จากนั้นโหลดหน้านี้ใหม่');
define('ERR_PASSWORD_CHARACTER', 'รหัสผ่านมีอักขระที่ไม่สามารถใช้ได้');
define('TOGGLE_NAVIGATION', 'สลับการนำทาง');

// XOOPS 2.8.0
define('ERR_LIBRARIES_NOT_INSTALLED', 'ยังไม่ได้ติดตั้งไลบรารี XOOPS ในโฟลเดอร์นี้: ไม่พบ vendor/autoload.php หรือไลบรารี XMF โปรดใช้แพ็กเกจรุ่นเผยแพร่ซึ่งมีไลบรารีเหล่านี้รวมอยู่ หรือเรียกใช้ "composer install" ในโฟลเดอร์รากของซอร์สโค้ด');
