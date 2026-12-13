<?php
require __DIR__ . '/lib/bootstrap.php';
$me = current_user($pdo);

// id không hợp lệ hoặc không tồn tại -> 404
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$item = false;
if ($id !== false) {
    $stmt = $pdo->prepare(
        'SELECT i.*, u.full_name, u.email
         FROM items i
         JOIN users u ON u.id = i.user_id
         WHERE i.id = ?'
    );
    $stmt->execute([$id]);
    $item = $stmt->fetch();
}
if (!$item) {
    abort_page($pdo, 404, 'Không tìm thấy tin đăng.');
}

$pageTitle = $item['title'];
require __DIR__ . '/partials/header.php';
?>
<section class="detail panel">
    <img src="<?= e(upload_url('items', $item['photo'])) ?>" alt="<?= e($item['title']) ?>">
    <div>
        <span class="badge <?= $item['status'] === 'open' ? 'open' : '' ?>"><?= e(STATUSES[$item['status']]) ?></span>
        <h1><?= e($item['title']) ?></h1>
        <p><strong>Danh mục:</strong> <?= e(CATEGORIES[$item['category']] ?? $item['category']) ?></p>
        <p><strong>Nơi nhặt:</strong> <?= e($item['location']) ?></p>
        <p><strong>Ngày nhặt:</strong> <?= e(date('d/m/Y', strtotime($item['found_date']))) ?></p>
        <p><?= nl2br(e($item['description'])) ?></p>
        <p><strong>Người đăng:</strong> <?= e($item['full_name']) ?></p>
        <?php if ($me): ?>
            <p><strong>Email liên hệ:</strong> <?= e($item['email']) ?></p>
        <?php else: ?>
            <p class="muted"><a href="login.php">Đăng nhập</a> để xem email liên hệ.</p>
        <?php endif; ?>

        <?php if (can_manage_item($me, $item)): ?>
            <div class="actions">
                <a class="btn" href="item_edit.php?id=<?= (int)$item['id'] ?>">Sửa</a>
                <form method="post" action="item_status.php" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                    <button class="btn ghost"><?= $item['status'] === 'open' ? 'Đánh dấu đã trả' : 'Mở lại tin' ?></button>
                </form>
                <form method="post" action="item_delete.php" class="inline" onsubmit="return confirm('Xoá tin này?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                    <button class="btn danger">Xoá</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>