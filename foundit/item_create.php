<?php
require __DIR__ . '/lib/bootstrap.php';
$me = require_login($pdo);                      // khách -> chuyển về login.php

$data = ['title' => '', 'description' => '', 'category' => '', 'location' => '', 'found_date' => date('Y-m-d')];
$errors = [];

// Ảnh vượt post_max_size thì PHP bỏ trống cả $_POST lẫn $_FILES -> báo lỗi rõ ràng thay vì lỗi CSRF
if (is_post() && !$_POST && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    $errors['photo'] = 'Dữ liệu gửi lên quá lớn. Ảnh tối đa 2 MB.';
} elseif (is_post()) {
    verify_csrf();

    // 1) Validate các trường chữ
    $result = validate_item($_POST);
    $errors = $result['errors'];
    $data   = $result['data'];

    $hasFile = ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    if (!$hasFile) {
        $errors['photo'] = 'Bắt buộc phải chọn ảnh.';
    }

    // 2) Dữ liệu đúng hết rồi mới nhận file
    $photo = null;
    if (!$errors) {
        $up = save_uploaded_image($_FILES['photo'], 'items', $config['upload_max_bytes']);
        if (!$up['ok']) {
            $errors['photo'] = $up['error'];
        }
        $photo = $up['name'];
    }

    // 3) INSERT. user_id lấy từ SESSION ($me), KHÔNG lấy từ form
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO items (user_id, title, description, category, location, found_date, photo)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $me['id'], $data['title'], $data['description'], $data['category'],
                $data['location'], $data['found_date'], $photo,
            ]);
            $newId = (int)$pdo->lastInsertId();
            flash('success', 'Đăng tin thành công.');
            redirect_to('item.php?id=' . $newId);        // Post/Redirect/Get
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            delete_upload('items', $photo);              // DB lỗi -> dọn file vừa lưu
            $errors['form'] = 'Không lưu được tin. Vui lòng thử lại.';
        }
    }
}

$pageTitle = 'Đăng tin';
$submitLabel = 'Đăng tin';
require __DIR__ . '/partials/header.php';
?>
<section class="page-head"><h1>Đăng tin nhặt được đồ</h1></section>
<?php if (isset($errors['form'])): ?><div class="alert alert-error"><?= e($errors['form']) ?></div><?php endif; ?>
<?php require __DIR__ . '/partials/item_form.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>