<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'ความพร้อมสำหรับ Smarty 5 ของ XOOPS');
define('_XOOPS_SMARTY5_BADTOKEN', 'โทเค็นความปลอดภัยไม่ตรงกัน — คำขอถูกละเว้น โปรดสแกนใหม่แล้วลองอีกครั้ง');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'ไม่ได้สแกนเทมเพลตใด ๆ — ไดเรกทอรีหรือนามสกุลไฟล์ไม่ถูกต้อง ไม่มีการบันทึกข้อมูล โปรดแก้ไขแล้วสแกนใหม่');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'ความพร้อมสำหรับ Smarty 5 — ผลการสแกน');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'กฎ');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'ระดับ');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'ที่ตรงกัน');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'ไฟล์');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'จำนวนที่แก้ไข');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'เขียนไม่ได้ — แก้ไขสิทธิ์ของไฟล์เพื่อให้ซ่อมแซมอัตโนมัติได้');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'เข้ากันได้กับเวอร์ชันถัดไป — แก้ไขอัตโนมัติได้ (ใช้ได้ทั้งบน Smarty 4 และ 5)');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'ตัวขัดขวางของ Smarty 4 — จะคอมไพล์ไม่ผ่าน ย้ายตรรกะ PHP ไปยังคอนโทรลเลอร์ของโมดูลแล้ว assign() ผลลัพธ์ หรือลงทะเบียนปลั๊กอิน');
define('_XOOPS_SMARTY5_NOTE_WARN', 'อาจเป็นมาร์กอัปตามตัวอักษร (เช่น JS/ASP แบบอินไลน์) — โปรดตรวจสอบ ไม่ได้แก้ไขอัตโนมัติ');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'ต้องปรับแก้ด้วยตนเองก่อนใช้ Smarty 5 — ไม่ได้แก้ไขอัตโนมัติ');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'สรุปความพร้อมสำหรับ Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'ไฟล์ที่ตรวจสอบ');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'ตัวขัดขวางของ Smarty 4 (ต้องแก้ไข)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'เข้ากันได้กับเวอร์ชันถัดไป (แก้ไขอัตโนมัติได้)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'ต้องปรับแก้ด้วยตนเอง (วางแผนสำหรับ Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'ความพร้อมสำหรับ Smarty 5 — การซ่อมแซมที่ดำเนินการแล้ว');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'สำรองข้อมูล');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'ตัวเลือกการสแกนใหม่');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'เริ่มสแกน');
define('_XOOPS_SMARTY5_SCANNER_END', 'สิ้นสุดการสแกน / ดำเนินการต่อ');
define('_XOOPS_SMARTY5_SCAN_MODE', 'โหมดการสแกน');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (ข้อกำหนดเบื้องต้น 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'ความพร้อมสำหรับ Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'ทั้งสองอย่าง (แนะนำ)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'ติ๊ก “ใช่” แล้วกดเริ่มสแกนเพื่อใช้การแก้ไขอัตโนมัติที่เข้ากันได้กับเวอร์ชันถัดไป (block inheritance และ date_format) เทมเพลตที่ผู้ใช้ปรับแต่งจะถูกสำรองไว้ที่ *.preflight-bak ก่อน');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'รันการสแกนความพร้อมสำหรับ Smarty 5 ก่อนดำเนินการอัปเกรดต่อ');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'ไม่สามารถเริ่มการอัปเกรดได้ขณะที่เทมเพลตมีแท็กที่เข้ากันไม่ได้กับ Smarty 4 ซึ่งจะแสดงผลไม่ได้');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'เทมเพลตต่อไปนี้มีแท็ก &lt;{php}&gt; / &lt;{include_php}&gt; ซึ่งถูกลบออกใน Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'ย้ายตรรกะ PHP ไปยังคอนโทรลเลอร์ของโมดูลแล้ว assign() ผลลัพธ์ไปยังเทมเพลต หรือลงทะเบียนปลั๊กอิน Smarty จากนั้นสแกนใหม่');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'สแกนใหม่');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'ฉันเข้าใจว่าเทมเพลตที่ระบุไว้ข้างต้นมีแท็กที่เข้ากันไม่ได้กับ Smarty 4 ซึ่งจะแสดงผลไม่ได้ และฉันเลือกที่จะดำเนินการต่อ');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'ดำเนินการต่อแม้มีตัวขัดขวาง');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'ไม่พบตัวขัดขวาง — คุณสามารถดำเนินการอัปเกรดต่อได้');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>การเตรียมเทมเพลตของคุณสำหรับ Smarty 5</h3>

<p>XOOPS 2.7.x ทำงานบน <strong>Smarty 4</strong> การสแกนความพร้อมนี้ช่วยให้เว็บไซต์ของคุณทำงานบน Smarty 4 ได้ต่อไปในวันนี้ พร้อมเตรียมความพร้อมสำหรับเอนจิน Smarty 5 ในอนาคต โดยไม่มีเรื่องน่าแปลกใจในภายหลัง:</p>
<ul>
<li><strong>ตัวขัดขวาง</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) จะแสดงเป็นสีแดง — ต้องลบออกก่อนจึงจะเริ่มการอัปเกรดได้</li>
<li>รายการที่<strong>เข้ากันได้กับเวอร์ชันถัดไป</strong> (block inheritance, <code>date_format</code>) จะแก้ไขอัตโนมัติเมื่อร้องขอ — สำรองข้อมูลก่อน และผลลัพธ์เหมือนเดิมบน Smarty 4</li>
<li>รายการที่<strong>ต้องปรับแก้ด้วยตนเอง</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, รูปแบบวันที่ตามภาษา, โมดิฟายเออร์เนทีฟ) จะถูกรายงานให้คุณวางแผน — ไม่มีการเขียนทับอย่างเงียบ ๆ</li>
</ul>
EOT,
);
