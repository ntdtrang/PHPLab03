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
        http_response_code(403);
        exit('403 — Bạn không có quyền truy cập.');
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

/* ---------- Item access guard ---------- */

function require_manage_item(PDO $pdo, int $itemId): array
{
    $user = require_login($pdo);

    if ($itemId <= 0) {
        http_response_code(404);
        exit('404 — Không tìm thấy tin đăng.');
    }

    $stmt = $pdo->prepare(
        'SELECT * FROM items WHERE id = ?'
    );

    $stmt->execute([$itemId]);

    $item = $stmt->fetch();

    if (!$item) {
        http_response_code(404);
        exit('404 — Không tìm thấy tin đăng.');
    }

    if (!can_manage_item($user, $item)) {
        http_response_code(403);
        exit('403 — Bạn không có quyền quản lý tin này.');
    }

    return $item;
}
