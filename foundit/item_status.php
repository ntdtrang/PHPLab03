<?php
require __DIR__ . '/lib/bootstrap.php';

if (!is_post()) {                               // chỉ nhận POST
    header('Allow: POST');
    abort_page($pdo, 405, 'Trang này chỉ nhận phương thức POST.');
}
verify_csrf();                                  // thiếu / sai token -> 403
$item = require_manage_item($pdo, $_POST['id'] ?? null);

$newStatus = $item['status'] === 'open' ? 'returned' : 'open';
$stmt = $pdo->prepare('UPDATE items SET status = ? WHERE id = ?');
$stmt->execute([$newStatus, $item['id']]);

flash('success', $newStatus === 'returned' ? 'Đã đánh dấu đã trả lại.' : 'Đã mở lại tin.');
redirect_to('item.php?id=' . (int)$item['id']);