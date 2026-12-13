<?php
require __DIR__ . '/lib/bootstrap.php';
$item = require_manage_item($pdo, $_GET['id'] ?? null);   // gác cửa: login / 404 / 403

$data = [
    'title'       => $item['title'],
    'description' => $item['description'],
    'category'    => $item['category'],
    'location'    => $item['location'],
    'found_date'  => $item['found_date'],
];
$errors = [];

if (is_post() && !$_POST && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    $errors['photo'] = 'Dữ liệu gửi lên quá lớn. Ảnh tối đa 2 MB.';
} elseif (is_post()) {
    verify_csrf();
    $result = validate_item($_POST);
    $errors = $result['errors'];
    $data   = $result['data'];

    $photo = $item['photo'];                    // mặc định giữ ảnh cũ
    $newPhoto = null;
    if (!$errors) {
        $up = save_uploaded_image($_FILES['photo'] ?? null, 'items', $config['upload_max_bytes']);
        if (!$up['ok']) {
            $errors['photo'] = $up['error'];
        } elseif ($up['name'] !== null) {
            $photo = $newPhoto = $up['name'];
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE items SET title = ?, description = ?, category = ?, location = ?, found_date = ?, photo = ?
                 WHERE id = ?'
            );
            $stmt->execute([
                $data['title'], $data['description'], $data['category'],
                $data['location'], $data['found_date'], $photo,
                $item['id'],                    // id của tin ĐÃ kiểm tra quyền
            ]);
            if ($newPhoto !== null) {
                delete_upload('items', $item['photo']);   // xoá ảnh cũ SAU khi DB cập nhật xong
            }
            flash('success', 'Đã cập nhật tin.');
            redirect_to('item.php?id=' . (int)$item['id']);
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            delete_upload('items', $newPhoto);
            $errors['form'] = 'Không cập nhật được tin. Vui lòng thử lại.';
        }
    }
}

$pageTitle = 'Sửa tin';
$submitLabel = 'Cập nhật';
$currentPhoto = $item['photo'];
require __DIR__ . '/partials/header.php';
?>
<section class="page-head"><h1>Sửa tin #<?= (int)$item['id'] ?></h1></section>
<?php if (isset($errors['form'])): ?><div class="alert alert-error"><?= e($errors['form']) ?></div><?php endif; ?>
<?php require __DIR__ . '/partials/item_form.php'; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>