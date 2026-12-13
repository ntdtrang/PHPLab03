<?php
declare(strict_types=1);

/* ---------- Escape HTML ---------- */

function e(mixed $value): string
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/* ---------- Redirect ---------- */

function redirect_to(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

/* ---------- Request method ---------- */

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="'
        . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';

    if (
        !is_string($sent) ||
        !hash_equals(csrf_token(), $sent)
    ) {
        http_response_code(403);
        exit('403 — CSRF token không hợp lệ.');
    }
}

/* ---------- Flash message ---------- */

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = [
        'type' => $type,
        'message' => $message
    ];
}

function take_flashes(): array
{
    $items = $_SESSION['flash'] ?? [];

    unset($_SESSION['flash']);

    return $items;
}

/* ---------- FoundIt categories ---------- */

const CATEGORIES = [
    'electronics' => 'Đồ điện tử',
    'documents'   => 'Giấy tờ / thẻ',
    'wallet'      => 'Ví / tiền',
    'clothing'    => 'Quần áo / balo',
    'other'       => 'Khác',
];

const STATUSES = [
    'open'     => 'Đang chờ chủ',
    'returned' => 'Đã trả lại',
];

/* ---------- Validate item ---------- */

function validate_item(array $input): array
{
    $errors = [];

    // Chỉ nhận chuỗi; nếu ai đó gửi title[]=x (mảng) thì coi như rỗng, không bị warning
    $get = fn(string $k): string => is_string($input[$k] ?? null) ? trim($input[$k]) : '';

    $title       = $get('title');
    $description = $get('description');
    $category    = $get('category');
    $location    = $get('location');
    $foundDate   = $get('found_date');

    if (mb_strlen($title) < 3 || mb_strlen($title) > 120) {
        $errors['title'] = 'Tiêu đề phải từ 3 đến 120 ký tự.';
    }

    if (
        mb_strlen($description) < 10 ||
        mb_strlen($description) > 1000
    ) {
        $errors['description'] = 'Mô tả phải từ 10 đến 1000 ký tự.';
    }

    if (!array_key_exists($category, CATEGORIES)) {
        $errors['category'] = 'Danh mục không hợp lệ.';
    }

    if (mb_strlen($location) < 2 || mb_strlen($location) > 100) {
        $errors['location'] = 'Địa điểm phải từ 2 đến 100 ký tự.';
    }

    $date = DateTime::createFromFormat('!Y-m-d', $foundDate);

    if (
        !$date ||
        $date->format('Y-m-d') !== $foundDate ||
        $foundDate > date('Y-m-d')
    ) {
        $errors['found_date'] = 'Ngày nhặt không hợp lệ.';
    }

    return [
        'errors' => $errors,
        'data' => [
            'title' => $title,
            'description' => $description,
            'category' => $category,
            'location' => $location,
            'found_date' => $foundDate,
        ],
    ];
}

/** Đọc tham số GET dạng chuỗi. Nếu là mảng (?q[]=x) hoặc không có thì trả mặc định, tránh warning. */
function get_str(string $key, string $default = ''): string
{
    $v = $_GET[$key] ?? $default;
    return is_string($v) ? $v : $default;
}