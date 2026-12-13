<?php
declare(strict_types=1);

/* ---------- Login ---------- */

function login_user(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['role'] = $user['role'];
}

/* ---------- Logout ---------- */

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 3600,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

/* ---------- Current user ---------- */

function current_user(PDO $pdo): ?array
{
    static $cache = false;

    if ($cache !== false) {
        return $cache;
    }

    if (empty($_SESSION['user_id'])) {
        return $cache = null;
    }

    $stmt = $pdo->prepare(
        'SELECT id, username, email, full_name, role, avatar
         FROM users WHERE id = ?'
    );

    $stmt->execute([(int)$_SESSION['user_id']]);

    $user = $stmt->fetch();

    if (!$user) {
        logout_user();
        return $cache = null;
    }

    // Đồng bộ role mới nhất từ database
    $_SESSION['role'] = $user['role'];

    return $cache = $user;
}

/* ---------- Authentication ---------- */

function require_login(PDO $pdo): array
{
    $user = current_user($pdo);

    if ($user === null) {
        flash('error', 'Vui lòng đăng nhập để tiếp tục.');
        redirect_to('login.php');
    }

    return $user;
}

/* ---------- Authorization ---------- */

function require_role(PDO $pdo, string $role): array
{
    $user = require_login($pdo);

    if ($user['role'] !== $role) {
        abort_page($pdo, 403, 'Bạn đã đăng nhập nhưng không có quyền truy cập trang này.');
    }

    return $user;
}

function is_admin(?array $user): bool
{
    return $user !== null && $user['role'] === 'admin';
}

/* ---------- Item ownership ---------- */

function can_manage_item(?array $user, array $item): bool
{
    if ($user === null) {
        return false;
    }

    return (
        $user['role'] === 'admin' ||
        (int)$user['id'] === (int)$item['user_id']
    );
}

/* ---------- Hàm gác cửa: đăng nhập -> tìm tin (404) -> kiểm tra quyền (403) ---------- */

function require_manage_item(PDO $pdo, mixed $rawId): array
{
    $user = require_login($pdo);

    // ?id=abc, ?id=-1, thiếu id -> false -> 404
    $id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $item = false;

    if ($id !== false) {
        $stmt = $pdo->prepare('SELECT * FROM items WHERE id = ?');
        $stmt->execute([$id]);
        $item = $stmt->fetch();
    }

    if (!$item) {
        abort_page($pdo, 404, 'Không tìm thấy tin đăng.');
    }

    if (!can_manage_item($user, $item)) {
        abort_page($pdo, 403, 'Bạn không có quyền quản lý tin này.');
    }

    return $item;
}

/* ---------- Trang lỗi 403 / 404 / 405 ---------- */

function abort_page(PDO $pdo, int $code, string $message): never
{
    $titles = [403 => '403 — Forbidden', 404 => '404 — Not Found', 405 => '405 — Method Not Allowed'];
    http_response_code($code);
    $pageTitle = $titles[$code] ?? (string)$code;
    require __DIR__ . '/../partials/header.php';
    echo '<section class="panel center"><h1>' . e($pageTitle) . '</h1>'
        . '<p>' . e($message) . '</p>'
        . '<p><a class="btn" href="index.php">Về trang chủ</a></p></section>';
    require __DIR__ . '/../partials/footer.php';
    exit;
}
