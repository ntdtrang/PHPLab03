<?php
// Form dùng chung cho Đăng tin và Sửa tin.
// Cần có: $data, $errors, $submitLabel; khi sửa thêm $currentPhoto.
$err = function (string $key) use ($errors): void {
    if (isset($errors[$key])) {
        echo '<p class="err">' . e($errors[$key]) . '</p>';
    }
};
?>
<form class="panel form" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>

    <label>Tiêu đề <input name="title" value="<?= e($data['title']) ?>" maxlength="120"></label>
    <?php $err('title'); ?>

    <label>Mô tả <textarea name="description" rows="5" maxlength="1000"><?= e($data['description']) ?></textarea></label>
    <?php $err('description'); ?>

    <label>Danh mục
        <select name="category">
            <option value="">-- Chọn danh mục --</option>
            <?php foreach (CATEGORIES as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= $data['category'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <?php $err('category'); ?>

    <label>Nơi nhặt <input name="location" value="<?= e($data['location']) ?>" maxlength="100"></label>
    <?php $err('location'); ?>

    <label>Ngày nhặt <input type="date" name="found_date" value="<?= e($data['found_date']) ?>" max="<?= date('Y-m-d') ?>"></label>
    <?php $err('found_date'); ?>

    <label>Ảnh (JPG/PNG/WEBP, tối đa 2 MB)<?= empty($currentPhoto) ? ' — bắt buộc' : ' — bỏ trống nếu giữ ảnh cũ' ?>
        <input type="file" name="photo" accept="image/*">
    </label>
    <?php $err('photo'); ?>

    <?php if (!empty($currentPhoto)): ?>
        <div class="current-image">
            <img src="<?= e(upload_url('items', $currentPhoto)) ?>" alt="Ảnh hiện tại">
        </div>
    <?php endif; ?>

    <div class="actions">
        <button class="btn"><?= e($submitLabel) ?></button>
        <a class="btn ghost" href="index.php">Huỷ</a>
    </div>
</form>