<?php
require __DIR__ . '/lib/bootstrap.php';

if (!is_post()) {                               // không xoá bằng link GET
    header('Allow: POST');
    abort_page($pdo, 405, 'Trang này chỉ nhận phương thức POST.');
}
verify_csrf();
$item = require_manage_item($pdo, $_POST['id'] ?? null);

$stmt = $pdo->prepare('DELETE FROM items WHERE id = ?');
$stmt->execute([$item['id']]);

if ($stmt->rowCount() === 1) {
    delete_upload('items', $item['photo']);     // xoá dòng xong mới xoá file
    flash('success', 'Đã xoá tin.');
}
redirect_to('index.php');