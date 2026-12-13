<?php
require __DIR__ . '/lib/bootstrap.php';
$me = require_role($pdo, 'admin');              // user thường -> 403

if (is_post()) {
    verify_csrf();
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $role = $_POST['role'] ?? '';

    if ($id === false || !in_array($role, ['admin', 'user'], true)) {
        flash('error', 'Dữ liệu không hợp lệ.');
    } elseif ($id === (int)$me['id']) {
        flash('error', 'Bạn không thể tự đổi vai trò của chính mình.');
    } else {
        $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
        $stmt->execute([$role, $id]);
        flash('success', $stmt->rowCount() === 1 ? "Đã đổi vai trò user #$id thành $role." : 'Không có thay đổi.');
    }
    redirect_to('admin_users.php');
}

// Không có dữ liệu người dùng trong câu SQL -> query() là đủ
$users = $pdo->query(
    'SELECT u.id, u.username, u.email, u.full_name, u.role, COUNT(i.id) AS item_count
     FROM users u
     LEFT JOIN items i ON i.user_id = u.id
     GROUP BY u.id, u.username, u.email, u.full_name, u.role
     ORDER BY u.id'
)->fetchAll();

$pageTitle = 'Quản lý user';
require __DIR__ . '/partials/header.php';
?>
<section class="page-head"><h1>Quản lý người dùng</h1></section>
<div class="panel table-wrap">
    <table class="table">
        <thead><tr><th>#</th><th>Username</th><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Số tin đã đăng</th><th>Đổi vai trò</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int)$u['id'] ?></td>
                <td><?= e($u['username']) ?></td>
                <td><?= e($u['full_name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="role role-<?= e($u['role']) ?>"><?= e($u['role']) ?></span></td>
                <td><?= (int)$u['item_count'] ?></td>
                <td>
                    <?php if ((int)$u['id'] === (int)$me['id']): ?>
                        <span class="muted small">(bạn)</span>
                    <?php else: ?>
                        <form method="post" class="inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                            <input type="hidden" name="role" value="<?= $u['role'] === 'admin' ? 'user' : 'admin' ?>">
                            <button class="btn sm ghost"><?= $u['role'] === 'admin' ? 'Hạ xuống user' : 'Nâng lên admin' ?></button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>