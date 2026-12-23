<?php
// mymenu
define('_MD_A_MYMENU_MYTPLSADMIN','');
define('_MD_A_MYMENU_MYBLOCKSADMIN','สิทธิ์');
define('_MD_A_MYMENU_MYPREFERENCES','การตั้งค่า');
// index.php
define('_AM_TH_DATETIME', 'เวลา');
define('_AM_TH_USER', 'ผู้ใช้');
define('_AM_TH_IP', 'IP');
define('_AM_TH_ตัวแทน', 'AGENT');
define('_AM_TH_TYPE', 'ประเภท');
define('_AM_TH_DESCRIPTION', 'คำอธิบาย');
define('_AM_TH_BADIPS','IP ไม่ถูกต้อง<br><br><span style="font-weight:normal;">เขียนแต่ละบรรทัด IP<br>blank หมายความว่าอนุญาตให้ใช้ IP ทั้งหมด</span>');
define('_AM_TH_GROUP1IPS','IP ที่อนุญาตสำหรับ Group=1<br><br><span style="font-weight:normal;">ป้อนหนึ่งที่อยู่หรือหนึ่งคำนำหน้าต่อบรรทัด คำนำหน้าลงท้ายด้วยจุดหรือเครื่องหมายทวิภาค (192.168. หรือ 2001:db8:)<br>ใส่ IP ปัจจุบันของคุณ หรือเว้นว่างไว้เพื่ออนุญาตทุก IP</span>');
define('_AM_LABEL_COMPACTLOG', 'บันทึกแบบย่อ');
define('_AM_BUTTON_COMPACTLOG', 'บีบอัด!');
define('_AM_JS_COMPACTLOGCONFIRM', 'บันทึกที่ซ้ำกัน (IP,ประเภท) จะถูกลบออก');
define('_AM_LABEL_REMOVEALL', 'ลบทุกบันทึก');
define('_AM_BUTTON_REMOVEALL', 'ลบทั้งหมด!');
define('_AM_JS_REMOVEALLCONFIRM', 'บันทึกทั้งหมดจะถูกลบออกอย่างแน่นอน คุณโอเคจริงๆเหรอ?');
define('_AM_LABEL_REMOVE', 'ลบบันทึกที่เลือก:');
define('_AM_BUTTON_REMOVE', 'ลบ!');
define('_AM_JS_REMOVECONFIRM', 'ลบ ตกลงไหม?');
define('_AM_MSG_IPFILESUPDATED', 'ไฟล์สำหรับ IP ได้รับการอัพเดตแล้ว');
define('_AM_MSG_BADIPSCANTOPEN', 'ไฟล์สำหรับ IP ที่ไม่ดีไม่สามารถเปิดได้');
define('_AM_MSG_GROUP1IPSCANTOPEN', 'ไม่สามารถเปิดไฟล์สำหรับการอนุญาต group=1 ได้');
define('_AM_MSG_REMOVED', 'บันทึกถูกลบแล้ว');
define('_AM_MSG_DELFAILED', 'ไม่สามารถลบบันทึกได้');
define('_AM_FMT_CONFIGSNOTWRITABLE', 'เปลี่ยนไดเร็กทอรี configs ที่เขียนได้: %s');
// prefix_manager.php
define('_AM_H3_PREFIXMAN', 'ตัวจัดการคำนำหน้า');
define('_AM_MSG_DBUPDATED', 'อัปเดตฐานข้อมูลสำเร็จ!');
define('_AM_CONFIRM_DELETE', 'ข้อมูลทั้งหมดจะถูกทิ้ง ตกลง?');
define('_AM_TXT_HOWTOCHANGEDB',"หากคุณต้องการเปลี่ยนคำนำหน้า <br> แก้ไข %s/data/secure.php ด้วยตนเอง.<br><br>define('XOOPS_DB_PREFIX', '<b>%s</b>');");
// advisory.php
define('_AM_ADV_NOTSECURE', 'ไม่ปลอดภัย');
define('_AM_ADV_TRUSTPATHPUBLIC', 'หากคุณเห็นภาพ -NG- หรือลิงก์ส่งคืนหน้าปกติ แสดงว่า XOOPS_TRUST_PATH ของคุณวางไม่ถูกต้อง ตำแหน่งที่ดีที่สุดสำหรับ XOOPS_TRUST_PATH อยู่นอก DocumentRoot หากคุณไม่สามารถทำเช่นนั้นได้ คุณจะต้องใส่ .htaccess (DENY FROM ALL) ไว้ข้างใต้ XOOPS_TRUST_PATH เป็นวิธีที่ดีที่สุดอันดับสอง');
define('_AM_ADV_TRUSTPATHPUBLICLINK', 'ตรวจสอบว่าไฟล์ PHP ภายใน TRUST_PATH ถูกตั้งค่าเป็นแบบอ่านอย่างเดียว (ต้องเป็นข้อผิดพลาด 404,403 หรือ 500)');
define('_AM_ADV_REGISTERGLOBALS',"หาก 'เปิด' การตั้งค่านี้จะเชิญชวนให้เกิดการโจมตีแบบฉีดที่หลากหลาย หากทำได้ ให้ตั้งค่า 'register_globals off' ใน php.ini หรือหากเป็นไปไม่ได้ ให้สร้างหรือแก้ไข .htaccess ในไดเร็กทอรี XOOPS ของคุณ:");
define('_AM_ADV_ALLOWURLFOPEN',"หาก \"เปิด\" การตั้งค่านี้จะทำให้ผู้โจมตีสามารถเรียกใช้สคริปต์โดยอำเภอใจบนเซิร์ฟเวอร์ระยะไกล<br>ผู้ดูแลระบบเท่านั้นที่สามารถเปลี่ยนตัวเลือกนี้ได้<br>หากคุณเป็นผู้ดูแลระบบ ให้แก้ไข php.ini หรือ httpd.conf.<br><b>ตัวอย่าง httpd.conf:<br> &nbsp; php_admin_flag &nbsp; Allow_url_fopen &nbsp; off</b><br>Else อ้างสิทธิ์กับผู้ดูแลระบบของคุณ");
define('_AM_ADV_USETRANSSID',"หาก 'เปิด' รหัสเซสชันของคุณจะแสดงในแท็กจุดยึด ฯลฯ<br>เพื่อป้องกันการ hi-jacking เซสชัน ให้เพิ่มบรรทัดลงใน .htaccess ใน XOOPS_ROOT_PATH.<br><b>php_flag session.use_trans_sid off</b>");
define('_AM_ADV_DBPREFIX',"การตั้งค่านี้เชิญ 'การแทรก SQL'.<br>อย่าลืมเปิด 'บังคับฆ่าเชื้อ *' ในการตั้งค่าของโมดูลนี้");
define('_AM_ADV_LINK_TO_PREFIXMAN', 'ไปที่ตัวจัดการคำนำหน้า');
define('_AM_ADV_MAINUNPATCHED', 'คุณควรแก้ไข mainfile.php ของคุณเหมือนที่เขียนใน README');
define('_AM_ADV_DBFACTORYPATCHED', 'โรงงานฐานข้อมูลของคุณพร้อมสำหรับ DBLayer Trapping anti-SQL-Injection แล้ว');
define('_AM_ADV_DBFACTORYUNPATCHED', 'โรงงานฐานข้อมูลของคุณไม่พร้อมสำหรับ DBLayer Trapping anti-SQL-Injection จำเป็นต้องมีแพทช์บางอย่าง');
define('_AM_ADV_SUBTITLECHECK', 'ตรวจสอบว่า Protector ทำงานได้ดีหรือไม่');
define('_AM_ADV_CHECKCONTAMI', 'การปนเปื้อน');
define('_AM_ADV_CHECKISOCOM', 'ความคิดเห็นที่แยกออก');
//XOOPS 2.5.4
define('_AM_ADV_REGISTERGLOBALS2', 'และวางไว้ในบรรทัดด้านล่าง:');
//XOOPS 2.5.8
define('_AM_PROTECTOR_PREFIX', 'คำนำหน้า');
define('_AM_PROTECTOR_TABLES', 'ตาราง');
define('_AM_PROTECTOR_UPDATED', 'อัปเดตแล้ว');
define('_AM_PROTECTOR_COPY', 'คัดลอก');
define('_AM_PROTECTOR_ACTIONS', 'การกระทำ');
// XOOPS 2.5.10 v Protector 3.60
define('_AM_LABEL_BAN_BY_IP', 'แบน IP ในบันทึกที่ถูกตรวจสอบ:');
define('_AM_BUTTON_BAN_BY_IP', 'IP แบน!');
define('_AM_JS_BANCONFIRM', 'IP แบน ตกลงไหม?');
define('_AM_MSG_BANNEDIP', 'IP ถูกแบนแล้ว');
define('_AM_ADMINSTATS_TITLE', 'สรุปบันทึก Protector');
// XOOPS 2.5.11
define('_AM_ADMINSTATS_LAST_MONTH', 'เดือนที่แล้ว');
define('_AM_ADMINSTATS_LAST_WEEK', 'สัปดาห์ที่แล้ว');
define('_AM_ADMINSTATS_LAST_DAY', 'เมื่อวาน');
define('_AM_ADMINSTATS_LAST_HOUR', 'ชั่วโมงที่แล้ว');

//2.7.1 backfilled translations
define('_AM_TH_AGENT', 'AGENT');

// ---- scaffolded for [thai] from english/htdocs/xoops_lib/modules/protector/language/english/admin.php ----
define('_AM_MSG_GROUP1IPSINVALID', 'ไม่ได้บันทึกทั้งสองรายการ โปรดป้อนที่อยู่หรือคำนำหน้าของกลุ่ม 1 ที่ถูกต้องซึ่งรวม IP ปัจจุบันของคุณ หรือเว้นว่างไว้เพื่ออนุญาตทุก IP');
