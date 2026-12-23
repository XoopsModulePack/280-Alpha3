<?php

// _LANGCODE: vi
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS Trình nâng cấp</h2>

<p>
<em>Nâng cấp</em> sẽ kiểm tra cài đặt XOOPS này và áp dụng mọi bản vá cần thiết để làm cho nó tương thích 
bằng mã XOOPS mới. Các bản vá có thể bao gồm các thay đổi về cơ sở dữ liệu, thêm cài đặt mặc định cho các phiên bản mới.
các mục cấu hình, cập nhật tệp và dữ liệu, v.v.
Trình hướng dẫn kiểm tra từng bước dựa trên trạng thái hiện tại của trang web của bạn, nên bước của phiên bản trước đó vẫn có thể còn việc cần làm.
<p>
Sau mỗi bản vá, trình nâng cấp sẽ báo cáo trạng thái và đợi thông tin đầu vào của bạn tiếp tục. Tại
khi kết thúc nâng cấp, quyền điều khiển sẽ chuyển sang chức năng cập nhật mô-đun hệ thống.

<div class="alert alert-warning">
Sau khi nâng cấp hoàn tất, đừng quên:
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> xóa thư mục nâng cấp</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> cập nhật bất kỳ mô-đun nào đã thay đổi</li>
</div>

EOT,
);

// ---- scaffolded for [vietnamese] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'Tôi đã có bản sao lưu mới của cơ sở dữ liệu, mainfile.php và thư mục xoops_data, và tôi biết cách khôi phục nó.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'Các bản vá thay đổi trực tiếp cơ sở dữ liệu và tệp, và không thể hoàn tác từ đây. Hãy sao lưu trước, rồi đánh dấu vào ô bên dưới để tiếp tục.');
