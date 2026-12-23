<?php
//
// _LANGCODE: th
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

$content = '
<p>
    <abbr title="eXtensible Object-Oriented Portal System">XOOPS</abbr> เป็นโอเพ่นซอร์ส
    ระบบการเผยแพร่เว็บเชิงวัตถุที่เขียนด้วย PHP เป็นเครื่องมือที่เหมาะสำหรับ
    การพัฒนาเว็บไซต์ชุมชนไดนามิกขนาดเล็กถึงขนาดใหญ่ พอร์ทัลภายในบริษัท พอร์ทัลองค์กร เว็บล็อก และอื่นๆ อีกมากมาย
</p>
<p>
    XOOPS ได้รับการเผยแพร่ภายใต้เงื่อนไขของ
    <a href="https://www.gnu.org/licenses/gpl-2.0.html" rel="external">GNU ใบอนุญาตสาธารณะทั่วไป (GPL)</a>
    เวอร์ชัน 2 ขึ้นไป และใช้งานและแก้ไขได้ฟรี
    สามารถแจกจ่ายซ้ำได้ฟรีตราบใดที่คุณปฏิบัติตามเงื่อนไขการแจกจ่ายของ GPL
</p>
<h3>ความต้องการ</h3>
<ul>
    <li>WWW เซิร์ฟเวอร์ (<a href="https://www.apache.org/" rel="external">Apache</a>, <a href="https://www.nginx.com/" rel="external">NGINX</a>, IIS ฯลฯ)</li>
    <li><a href="https://www.php.net/" rel="external">PHP</a> 8.4 หรือสูงกว่า 8.5+ แนะนำ</li>
    <li><a href="https://www.mysql.com/" rel="external">MySQL</a> 5.7.8 หรือสูงกว่า 8.4.5+ แนะนำ </li>
</ul>
<h3>ก่อนติดตั้ง</h3>
<ol>
    <li>ตั้งค่าเซิร์ฟเวอร์ WWW, PHP และเซิร์ฟเวอร์ฐานข้อมูลอย่างถูกต้อง</li>
    <li>เตรียมฐานข้อมูลสำหรับไซต์ XOOPS ของคุณ</li>
    <li>เตรียมบัญชีผู้ใช้และให้สิทธิ์ผู้ใช้ในการเข้าถึงฐานข้อมูล</li>
    <li>ทำให้ไดเร็กทอรีและไฟล์เหล่านี้สามารถเขียนได้: %s</li>
    <li>เพื่อความปลอดภัย ขอแนะนำอย่างยิ่งให้ย้ายไดเร็กทอรีสองรายการด้านล่างออกจาก <a href="https://privacyaustralia.net/phpsec/projects/guide/php-security-guide-databases-and-sql/" rel="external">document root</a> และเปลี่ยนชื่อโฟลเดอร์: %s</li>
    <li>สร้าง (หากยังไม่มี) และทำให้ไดเร็กทอรีเหล่านี้สามารถเขียนได้: %s</li>
    <li>เปิดคุกกี้และ JavaScript ของเบราว์เซอร์ของคุณ</li>
</ol>
<h3>หมายเหตุพิเศษ</h3>
<ol>
    <li>การผสมผสานซอฟต์แวร์ระบบเฉพาะบางอย่างอาจต้องมีการกำหนดค่าเพิ่มเติมบางอย่างจึงจะทำงานได้
    กับ XOOPS หากหัวข้อใดหัวข้อหนึ่งเหล่านี้นำไปใช้กับสภาพแวดล้อมของคุณ โปรดดูเนื้อหาทั้งหมด
    <a href="https://xoops.gitbook.io/xoops-install-upgrade/" rel="external">คู่มือการติดตั้ง XOOPS</a> สำหรับข้อมูลเพิ่มเติม<br><br>

    <li><strong>SELinux</strong> ระบบที่เปิดใช้งาน (เช่น <strong>CentOS</strong>  และ <strong>RHEL</strong>) อาจต้องมีการเปลี่ยนแปลงบริบทด้านความปลอดภัย
    สำหรับไดเร็กทอรี XOOPS นอกเหนือจากการอนุญาตไฟล์ปกติเพื่อให้ไดเร็กทอรีสามารถเขียนได้
    ปรึกษาเอกสารระบบของคุณและ/หรือผู้ดูแลระบบ
</ol>
';

return $content;
