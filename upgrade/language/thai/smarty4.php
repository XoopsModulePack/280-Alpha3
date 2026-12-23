<?php

// _LANGCODE: th
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY4_MIGRATION', 'การย้ายไปใช้ XOOPS Smarty4');

define('_XOOPS_SMARTY4_SCANNER_RESULTS', 'ผลการสแกน');
define('_XOOPS_SMARTY4_SCANNER_RUN', 'เริ่มสแกน');
define('_XOOPS_SMARTY4_SCANNER_END', 'ออกจากเครื่องมือสแกน');
define('_XOOPS_SMARTY4_SCANNER_RULE', 'กฎ');
define('_XOOPS_SMARTY4_SCANNER_MATCH', 'รายการที่พบ');
define('_XOOPS_SMARTY4_SCANNER_FILE', 'ไฟล์');
define('_XOOPS_SMARTY4_SCANNER_FIXED', 'จำนวนที่แก้ไข');
define('_XOOPS_SMARTY4_SCANNER_MANUAL_REVIEW', 'ต้องมีการตรวจสอบด้วยตนเอง');
define('_XOOPS_SMARTY4_SCANNER_AUTOFIX', 'แก้ไขอัตโนมัติได้: ตัวแปรรายการใน foreach จะถูกเปลี่ยนชื่อโดยเติม "_item" ต่อท้าย (เช่น "foo" จะกลายเป็น "foo_item")');
define('_XOOPS_SMARTY4_SCANNER_NOT_WRITABLE', 'ไม่สามารถเขียนได้');

define('_XOOPS_SMARTY4_RESCAN_OPTIONS', 'ตัวเลือกการสแกนซ้ำ');

define('_XOOPS_SMARTY4_FIX_BUTTON', 'คลิกช่องทำเครื่องหมาย "ใช่" ด้านล่าง จากนั้นคลิกปุ่มเริ่มสแกนเพื่อลองแก้ไขปัญหาที่พบโดยอัตโนมัติ');
define('_XOOPS_SMARTY4_SCANNER_MARK_COMPLETE', 'ทำเครื่องหมายว่าเสร็จสมบูรณ์');

define('_XOOPS_SMARTY4_TEMPLATE_DIR', 'ไดเรกทอรีเทมเพลต (ไม่บังคับ)');
define('_XOOPS_SMARTY4_TEMPLATE_EXT', 'ส่วนขยายเทมเพลต (ไม่บังคับ)');


define(
    '_XOOPS_SMARTY4_SCANNER_OFFER',
    <<<'EOT'
<h3>XOOPS 2.7.0 มีการเปลี่ยนแปลงสำคัญ: Smarty 4</h3>

<p>การเปลี่ยนแปลงนี้อาจกระทบกับธีมเก่าบางธีมได้ ดังนั้นก่อนดำเนินการอัปเกรด โปรดทำตามขั้นตอนเหล่านี้:

<li>เรียกใช้ preflight.php เพื่อตรวจสอบธีมหรือเทมเพลตโมดูลที่ล้าสมัย</li>
<li>หากพบปัญหา โปรดอ่านเอกสารนี้เพื่อทำความเข้าใจการแก้ไขที่จำเป็นก่อนดำเนินการอัปเกรด</li>
<li>หลังจากแก้ไขตามที่จำเป็นแล้ว ให้เรียกใช้ preflight.php อีกครั้ง</li>
<li>หากไม่พบปัญหาเพิ่มเติม คุณสามารถเริ่มกระบวนการอัปเกรดได้</li>
</p>
EOT,
);
