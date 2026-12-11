<?php
declare(strict_types=1);

// Đọc thông tin kết nối database từ config.php
$db = $config['db'];

// Tạo DSN
$dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset=utf8mb4";

try {
    // Tạo kết nối PDO
    $pdo = new PDO($dsn, $db['user'], $db['pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

} catch (PDOException $ex) {

    // Ghi lỗi chi tiết vào log dành cho lập trình viên
    error_log('DB connection failed: ' . $ex->getMessage());

    // Thông báo chung cho người dùng
    http_response_code(500);
    exit('Không kết nối được cơ sở dữ liệu. Vui lòng thử lại sau.');
}
