<?php
declare(strict_types=1);

// Các MIME type được phép
const ALLOWED_IMAGE_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

/**
 * Upload ảnh an toàn.
 *
 * Trả về:
 * ok = true, name = tên file mới
 * ok = false, error = lý do từ chối
 */
function save_uploaded_image(
    ?array $file,
    string $folder,
    int $maxBytes
): array {

    // Không có file
    if (
        $file === null ||
        ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE
    ) {
        return [
            'ok' => true,
            'name' => null,
            'error' => null
        ];
    }

    // Cửa 1: Kiểm tra lỗi upload
    if (
        $file['error'] !== UPLOAD_ERR_OK ||
        !is_uploaded_file($file['tmp_name'])
    ) {
        return [
            'ok' => false,
            'name' => null,
            'error' => 'Upload thất bại.'
        ];
    }

    // Cửa 2: Kiểm tra dung lượng
    $size = filesize($file['tmp_name']);

    if ($size === false || $size > $maxBytes) {
        return [
            'ok' => false,
            'name' => null,
            'error' => 'Ảnh không được vượt quá 2 MB.'
        ];
    }

    // Cửa 3: Kiểm tra MIME thực tế
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset(ALLOWED_IMAGE_TYPES[$mime])) {
        return [
            'ok' => false,
            'name' => null,
            'error' => 'Chỉ chấp nhận JPG, PNG hoặc WEBP.'
        ];
    }

    // Cửa 4: Tạo tên file ngẫu nhiên
    $extension = ALLOWED_IMAGE_TYPES[$mime];
    $filename = bin2hex(random_bytes(16)) . '.' . $extension;

    // Đảm bảo thư mục tồn tại
    if (!is_dir($folder)) {
        if (!mkdir($folder, 0755, true) && !is_dir($folder)) {
            return [
                'ok' => false,
                'name' => null,
                'error' => 'Không thể tạo thư mục upload.'
            ];
        }
    }

    // Cửa 5: Di chuyển file upload
    $destination = rtrim($folder, DIRECTORY_SEPARATOR)
        . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return [
            'ok' => false,
            'name' => null,
            'error' => 'Không thể lưu ảnh.'
        ];
    }

    return [
        'ok' => true,
        'name' => $filename,
        'error' => null
    ];
}

/* ---------- Delete uploaded image ---------- */

function delete_uploaded_image(
    ?string $filename,
    string $folder
): bool {

    if ($filename === null || $filename === '') {
        return true;
    }

    // Chỉ chấp nhận tên file do ứng dụng tạo
    if (!preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $filename)) {
        return false;
    }

    $path = rtrim($folder, DIRECTORY_SEPARATOR)
        . DIRECTORY_SEPARATOR . $filename;

    if (!is_file($path)) {
        return true;
    }

    return unlink($path);
}
