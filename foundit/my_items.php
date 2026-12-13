<?php
require __DIR__ . '/lib/bootstrap.php';
$me = require_login($pdo);

// Thống kê: id lấy từ session
$stmt = $pdo->prepare(
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(status = 'open'), 0)     AS open_count,
            COALESCE(SUM(status = 'returned'), 0) AS returned_count
     FROM items WHERE user_id = ?"
);
$stmt->execute([$me['id']]);
$stats = $stmt->fetch();

$stmt = $pdo->prepare(
    'SELECT id, title, category, location, found_date, status
     FROM items WHERE user_id = ?
     ORDER BY found_date DESC, id DESC'
);
$stmt->execute([$me['id']]);
$items = $stmt->fetchAll();

$pageTitle = 'Tin của tôi';
require __DIR__ . '/partials/header.php';
?>
<section class="page-head">
    <h1>Tin của tôi</h1>
    <a class="btn" href="item_create.php">+ Đăng tin</a>
</section>

<div class="stats">
    <div class="panel"><strong><?= (int)$stats['total'] ?></strong>Tổng số tin</div>
    <div class="panel"><strong><?= (int)$stats['open_count'] ?></strong>Đang chờ chủ</div>
    <div class="panel"><strong><?= (int)$stats['returned_count'] ?></strong>Đã trả lại</div>
</div>

<?php if (!$items): ?>
    <div class="panel empty">Bạn chưa đăng tin nào.</div>
<?php else: ?>
    <div class="panel table-wrap">
        <table class="table">
            <thead><tr><th>#</th><th>Tiêu đề</th><th>Danh mục</th><th>Nơi nhặt</th><th>Ngày</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td><?= (int)$it['id'] ?></td>
                    <td><a href="item.php?id=<?= (int)$it['id'] ?>"><?= e($it['title']) ?></a></td>
                    <td><?= e(CATEGORIES[$it['category']] ?? $it['category']) ?></td>
                    <td><?= e($it['location']) ?></td>
                    <td><?= e(date('d/m/Y', strtotime($it['found_date']))) ?></td>
                    <td><span class="badge <?= $it['status'] === 'open' ? 'open' : '' ?>"><?= e(STATUSES[$it['status']]) ?></span></td>
                    <td><a href="item_edit.php?id=<?= (int)$it['id'] ?>">Sửa</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>