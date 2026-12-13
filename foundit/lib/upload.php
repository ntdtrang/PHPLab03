<?php
declare(strict_types=1);

// Upload ảnh an toàn qua "năm cửa":
// 1) không lỗi upload  2) không quá dung lượng  3) kiểu thật (finfo) nằm trong whitelist
// 4) đặt tên mới bằng random_bytes  5) move_uploaded_file vào uploads/

const ALLOWED_IMAGE_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

/**
 * ok=true,  name=null  : người dùng không chọn file
 * ok=true,  name='...' : đã lưu, name là tên file mới
 * ok=false             : bị từ chối, error là lý do
 * $folder là 'items' hoặc 'avatars'.
 */
function save_uploaded_image(?array $file, string $folder, int $maxBytes): array
{
    $fail = fn(string $msg): array => ['ok' => false, 'name' => null, 'error' => $msg];

    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'name' => null, 'error' => null];
    }

    // Cửa 1: lỗi upload (kể cả vượt upload_max_filesize trong php.ini)
    if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        return $fail('Ảnh không được vượt quá 2 MB.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return $fail('Upload thất bại.');
    }

    // Cửa 2: dung lượng do server đo
    if ($file['size'] > $maxBytes) {
        return $fail('Ảnh không được vượt quá 2 MB.');
    }

    // Cửa 3: kiểu THẬT đọc từ nội dung file, không tin $file['type'] hay đuôi file
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset(ALLOWED_IMAGE_TYPES[$mime])) {
        return $fail('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
    }

    // Cửa 4: tên mới ngẫu nhiên, đuôi lấy từ whitelist
    $name = bin2hex(random_bytes(16)) . '.' . ALLOWED_IMAGE_TYPES[$mime];

    // Cửa 5: chuyển vào thư mục đích
    $dir = __DIR__ . '/../uploads/' . $folder;
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        return $fail('Không tạo được thư mục lưu ảnh.');
    }
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        return $fail('Không lưu được ảnh.');
    }

    return ['ok' => true, 'name' => $name, 'error' => null];
}

/** Xoá ảnh cũ. Chỉ xoá file do app tạo (32 ký tự hex) nên không thể xoá ra ngoài uploads/. */
function delete_upload(string $folder, ?string $name): void
{
    if ($name === null || !preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $name)) {
        return;
    }
    $path = __DIR__ . '/../uploads/' . $folder . '/' . $name;
    if (is_file($path)) {
        unlink($path);
    }
}

/** Đường dẫn để in vào thẻ <img>. */
function upload_url(string $folder, ?string $name): ?string
{
    return $name ? 'uploads/' . $folder . '/' . rawurlencode(basename($name)) : null;
}