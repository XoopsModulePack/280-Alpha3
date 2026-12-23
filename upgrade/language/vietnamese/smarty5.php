<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'Mức sẵn sàng Smarty 5 của XOOPS');
define('_XOOPS_SMARTY5_BADTOKEN', 'Mã bảo mật không khớp — yêu cầu đã bị bỏ qua. Vui lòng quét lại và thử lại.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Không có mẫu giao diện nào được quét — thư mục hoặc phần mở rộng không hợp lệ. Chưa có gì được ghi lại; vui lòng sửa và quét lại.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Mức sẵn sàng Smarty 5 — Kết quả quét');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Quy tắc');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Mức');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Khớp');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Tệp');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Số lần sửa');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Không thể ghi — hãy sửa quyền của tệp để tự động sửa chữa.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Tương thích về sau — có thể tự động sửa (hợp lệ trên cả Smarty 4 và 5).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Lỗi chặn của Smarty 4 — sẽ không biên dịch được. Hãy chuyển logic PHP sang controller của mô-đun và assign() kết quả, hoặc đăng ký một plugin.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Có thể là mã đánh dấu nguyên văn (ví dụ JS/ASP nội tuyến) — hãy xem xét; không tự động sửa.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Cần chỉnh sửa thủ công trước khi dùng Smarty 5 — không tự động sửa.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Tóm tắt mức sẵn sàng Smarty 5');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Số tệp đã kiểm tra');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Lỗi chặn của Smarty 4 (phải sửa)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Tương thích về sau (có thể tự động sửa)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Cần chỉnh sửa thủ công (lên kế hoạch cho Smarty 5)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Mức sẵn sàng Smarty 5 — Các sửa chữa đã áp dụng');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Bản sao lưu');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Tùy chọn quét lại');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Chạy quét');
define('_XOOPS_SMARTY5_SCANNER_END', 'Kết thúc quét / tiếp tục');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Chế độ quét');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (điều kiện tiên quyết 3→4)');
define('_XOOPS_SMARTY5_MODE_S5', 'Mức sẵn sàng Smarty 5');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Cả hai (khuyến nghị)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Chọn “Có” và nhấn Chạy quét để áp dụng các bản sửa tự động tương thích về sau (kế thừa khối và date_format). Các mẫu giao diện do người dùng tùy biến sẽ được sao lưu sang *.preflight-bak trước.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'Hãy chạy quét mức sẵn sàng Smarty 5 trước khi tiếp tục nâng cấp.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'Không thể bắt đầu nâng cấp khi các mẫu giao diện còn chứa thẻ không tương thích với Smarty 4 và sẽ không hiển thị được.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'Các mẫu giao diện sau chứa thẻ &lt;{php}&gt; / &lt;{include_php}&gt; đã bị loại bỏ trong Smarty 4:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Hãy chuyển logic PHP vào controller của mô-đun và assign() kết quả cho mẫu giao diện, hoặc đăng ký một plugin Smarty. Sau đó quét lại.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Quét lại');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Tôi hiểu rằng các mẫu giao diện nêu trên chứa thẻ không tương thích với Smarty 4 và sẽ không hiển thị được, và tôi vẫn chọn tiếp tục.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Tiếp tục bất chấp lỗi chặn');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Không tìm thấy lỗi chặn — bạn có thể tiếp tục nâng cấp.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Chuẩn bị các mẫu giao diện của bạn cho Smarty 5</h3>

<p>XOOPS 2.7.x chạy trên <strong>Smarty 4</strong>. Bản quét mức sẵn sàng này giúp trang web của bạn tiếp tục hoạt động trên Smarty 4 ngay hôm nay, đồng thời chuẩn bị cho engine Smarty 5 trong tương lai, không có bất ngờ về sau:</p>
<ul>
<li><strong>Lỗi chặn</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) được báo màu đỏ — phải gỡ bỏ trước khi có thể bắt đầu nâng cấp.</li>
<li>Các mục <strong>tương thích về sau</strong> (kế thừa khối, <code>date_format</code>) được tự động sửa khi có yêu cầu — sao lưu trước, kết quả giống hệt trên Smarty 4.</li>
<li>Các mục <strong>cần chỉnh sửa thủ công</strong> (<code>{insert}</code>, <code>{make_nocache}</code>, định dạng ngày theo ngôn ngữ, modifier gốc) được báo cáo để bạn lên kế hoạch — không bao giờ bị âm thầm viết lại.</li>
</ul>
EOT,
);
