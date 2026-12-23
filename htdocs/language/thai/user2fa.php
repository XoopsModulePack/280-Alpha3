<?php
/**
 * Second-factor challenge strings.
 *
 * A file of their own, apart from user.php: xoops_loadLanguage() falls back
 * to English for a missing file but never fills gaps in a present one, so
 * a language pack that predates the challenge renders it in English rather
 * than failing on an undefined constant.
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @package             core
 * @since               2.7.4
 */

// XOOPS 2.7.4: two-factor challenge
define('_US_2FA_TITLE', 'ขั้นตอนที่สอง');
define('_US_2FA_PROMPT', 'ป้อนรหัสจากแอปยืนยันตัวตนของคุณ');
define('_US_2FA_CODE', 'รหัสยืนยันตัวตน');
define('_US_2FA_PROMPT_EMAIL', 'เราได้ส่งรหัสหกหลักไปที่ %s แล้ว โปรดป้อนด้านล่าง');
define('_US_2FA_CODE_EMAIL', 'รหัสจากอีเมลของคุณ');
define('_US_2FA_SEND', 'ส่งรหัสใหม่');
define('_US_2FA_SENT', 'ส่งรหัสใหม่ไปที่ %s แล้ว ใช้ได้นานสิบนาที');
define('_US_2FA_SEND_WAIT', 'มีการส่งรหัสไปเมื่อไม่ถึงหนึ่งนาทีที่แล้ว โปรดตรวจสอบกล่องจดหมายเข้าและโฟลเดอร์สแปมก่อนขอรหัสใหม่');
define('_US_2FA_SEND_FAILED', 'ไม่สามารถส่งรหัสได้ในขณะนี้ โปรดลองอีกครั้งในอีกสักครู่ หรือใช้รหัสกู้คืน');
define('_US_2FA_EMAIL_SUBJECT', '%s: รหัสเข้าสู่ระบบของคุณ');
define('_US_2FA_EMAIL_BODY', 'รหัสเข้าสู่ระบบของคุณสำหรับ %s คือ:

%s

ใช้ได้นาน %d นาทีและใช้ได้เพียงครั้งเดียว หากคุณไม่ได้ร้องขอ โปรดเพิกเฉยต่อข้อความนี้และพิจารณาเปลี่ยนรหัสผ่านของคุณ');
define('_US_2FA_RECOVERY', 'ใช้รหัสกู้คืนแทน');
define('_US_2FA_RECOVERY_HINT', 'รหัสกู้คืนแต่ละรหัสใช้ได้เพียงครั้งเดียว การใช้รหัสหนึ่งจะส่งอีเมลถึงคุณ');
define('_US_2FA_SUBMIT', 'ดำเนินการต่อ');
define('_US_2FA_STARTAGAIN', 'การเข้าสู่ระบบนี้หมดอายุหรือถูกขัดจังหวะ โปรดเริ่มใหม่');
define('_US_2FA_BACKTOLOGIN', 'กลับไปที่แบบฟอร์มเข้าสู่ระบบ');
define('_US_2FA_BADCODE', 'รหัสนั้นไม่ได้รับการยอมรับ');
define('_US_2FA_LOCKED', 'พยายามมากเกินไป ขั้นตอนที่สองถูกล็อกเป็นเวลาสิบห้านาที รหัสกู้คืนยังคงใช้งานได้');
define('_US_2FA_UNAVAILABLE', 'ขั้นตอนที่สองไม่พร้อมใช้งานในขณะนี้ รหัสกู้คืนยังคงใช้งานได้ หรือติดต่อผู้ดูแลไซต์');
define('_US_2FA_REQUIRED', 'บัญชีนี้เปิดใช้งานการยืนยันตัวตนแบบสองปัจจัย โปรดเข้าสู่ระบบผ่านหน้าเข้าสู่ระบบของไซต์');
define('_US_2FA_HTTP_LOGIN', 'หน้าต่างป๊อปอัปนี้ไม่สามารถทำการเข้าสู่ระบบแบบสองปัจจัยผ่าน HTTP ให้เสร็จสมบูรณ์ได้ เนื่องจากรหัสผ่านของคุณจะถูกส่งโดยไม่มีการเข้ารหัส โปรดใช้การเข้าสู่ระบบของไซต์แทน หรือขอให้ผู้ดูแลเปิดใช้งาน HTTPS สำหรับไซต์');
define('_US_2FA_LOCKED_MAIL_SUBJECT', '%s: ขั้นตอนที่สองถูกล็อก');
define('_US_2FA_LOCKED_MAIL_BODY', 'มีการป้อนรหัสขั้นตอนที่สองที่ไม่ถูกต้องห้าครั้งสำหรับบัญชีของคุณที่ %s จาก %s ขั้นตอนที่สองถูกล็อกเป็นเวลาสิบห้านาที หากไม่ใช่คุณ โปรดเปลี่ยนรหัสผ่านของคุณ');
define('_US_2FA_RECOVERY_MAIL_SUBJECT', '%s: มีการใช้รหัสกู้คืน');
define('_US_2FA_RECOVERY_MAIL_BODY', 'มีการใช้รหัสกู้คืนเพื่อเข้าสู่ระบบบัญชีของคุณที่ %s จาก %s รหัสนั้นใช้งานไม่ได้อีกต่อไป หากไม่ใช่คุณ โปรดเปลี่ยนรหัสผ่านและรีเซ็ตรหัสกู้คืนของคุณ');
