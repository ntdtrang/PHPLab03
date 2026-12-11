<?php
require __DIR__ . '/lib/bootstrap.php';

$perPage = (int)$config['per_page'];                       // 8 tin/trang
$statusOptions = ['open' => 'Chưa trả', 'returned' => 'Đã trả lại', 'all' => 'Tất cả'];

/* ---------- 1) Đọc bộ lọc và kiểm tra bằng whitelist ---------- */
$status = get_str('status', 'open');
if (!array_key_exists($status, $statusOptions)) {
    $status = 'open';                                      // giá trị lạ -> về mặc định
}

$category = get_str('category');
if (!array_key_exists($category, CATEGORIES)) {
    $category = '';                                        // giá trị lạ -> bỏ lọc
}

$q = trim(get_str('q'));
if (mb_strlen($q) > 100) {
    $q = mb_substr($q, 0, 100);
}

/* ---------- 2) Ghép WHERE: câu SQL chỉ chứa placeholder ---------- */
$where  = [];
$params = [];

if ($status !== 'all') {
    $where[] = 'i.status = :status';
    $params[':status'] = $status;
}
if ($category !== '') {
    $where[] = 'i.category = :category';
    $params[':category'] = $category;
}
if ($q !== '') {
    // prepare thật (EMULATE_PREPARES=false) không cho dùng lại cùng một tên placeholder -> :q1, :q2
    $where[] = '(i.title LIKE :q1 OR i.location LIKE :q2)';
    $params[':q1'] = '%' . $q . '%';
    $params[':q2'] = '%' . $q . '%';
}
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

/* ---------- 3) Đếm tổng rồi tính trang ---------- */
$stmt = $pdo->prepare("SELECT COUNT(*) FROM items i $sqlWhere");
$stmt->execute($params);
$total      = (int)$stmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$page = filter_var(get_str('page', '1'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($page === false) {
    $page = 1;
}
$page   = min($page, $totalPages);                         // page=99 -> trang cuối
$offset = ($page - 1) * $perPage;

/* ---------- 4) Lấy dữ liệu trang hiện tại ---------- */
$sql = "SELECT i.id, i.title, i.category, i.location, i.found_date, i.status, i.photo
        FROM items i
        $sqlWhere
        ORDER BY i.found_date DESC, i.id DESC
        LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $name => $value) {
    $stmt->bindValue($name, $value);                       // chuỗi
}
$stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);     // LIMIT/OFFSET bắt buộc là số nguyên
$stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
$stmt->execute();
$items = $stmt->fetchAll();

/* ---------- 5) Link phân trang giữ nguyên bộ lọc ---------- */
$filters = ['q' => $q, 'category' => $category, 'status' => $status];
function page_url(int $p, array $filters): string
{
    $query = array_filter($filters, fn($v) => $v !== '');
    $query['page'] = $p;
    return 'index.php?' . http_build_query($query);
}

$pageTitle = 'Đồ nhặt được';
require __DIR__ . '/partials/header.php';
?>
<section class="page-head">
    <h1>Đồ nhặt được trong trường</h1>
</section>

<form method="get" class="filters">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm theo tiêu đề hoặc nơi nhặt">

    <select name="category">
        <option value="">Tất cả danh mục</option>
        <?php foreach (CATEGORIES as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $category === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="status">
        <?php foreach ($statusOptions as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>

    <button class="btn" type="submit">Lọc</button>
</form>

<p class="muted">Tìm thấy <?= $total ?> tin.</p>

<?php if (!$items): ?>
    <p>Không tìm thấy tin nào.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($items as $it): ?>
            <article class="card">
                <a href="item.php?id=<?= (int)$it['id'] ?>">
                    <img src="<?= e(upload_url('items', $it['photo'])) ?>" alt="<?= e($it['title']) ?>">
                </a>
                <h3><a href="item.php?id=<?= (int)$it['id'] ?>"><?= e($it['title']) ?></a></h3>
                <p class="muted">
                    <?= e(CATEGORIES[$it['category']] ?? $it['category']) ?> · <?= e($it['location']) ?><br>
                    Ngày nhặt: <?= e(date('d/m/Y', strtotime($it['found_date']))) ?>
                </p>
                <?php if ($it['status'] === 'returned'): ?>
                    <span class="badge">Đã trả lại</span>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="pager">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <?php if ($p === $page): ?>
                    <strong><?= $p ?></strong>
                <?php else: ?>
                    <a href="<?= e(page_url($p, $filters)) ?>"><?= $p ?></a>
                <?php endif; ?>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>