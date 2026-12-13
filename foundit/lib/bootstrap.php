<?php
declare(strict_types=1);

// Để date('Y-m-d') đúng theo giờ Việt Nam (kiểm tra "ngày không ở tương lai")
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Thiết lập cookie session
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);

// Khởi tạo session nếu chưa có
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Nạp cấu hình
$config = require __DIR__ . '/../config.php';

// Nạp các thư viện dùng chung
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/upload.php';
