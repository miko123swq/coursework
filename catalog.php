<?php
require __DIR__ . '/config/database.php';

$pageTitle = 'Каталог';

$categoryId = isset($_GET['category']) ? (int) $_GET['category'] : 0;
$country = trim($_GET['country'] ?? '');
$sort = $_GET['sort'] ?? 'new';

$conditions = [];
$params = [];

if ($categoryId > 0) {
    $conditions[] = 'p.category_id = ?';
    $params[] = $categoryId;
}

if ($country !== '') {
    $conditions[] = 'p.country = ?';
    $params[] = $country;
}

$orderBy = 'p.created_at DESC';
if ($sort === 'price_asc') {
    $orderBy = 'p.price ASC';
} elseif ($sort === 'price_desc') {
    $orderBy = 'p.price DESC';
}

$sql = 'SELECT p.id, p.name, p.price, p.image, p.country, p.stock, c.name AS category_name
        FROM products p
        INNER JOIN categories c ON c.id = p.category_id';

if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$sql .= ' ORDER BY ' . $orderBy;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();
$countries = $pdo->query('SELECT DISTINCT country FROM products ORDER BY country ASC')->fetchAll();

include ROOT_PATH . '/includes/header.php';
?>
<h1 class="h3 mb-4">Каталог товаров</h1>

<form method="get" class="row g-2 mb-4">
    <div class="col-md-4">
        <label class="form-label">Категория</label>
        <select name="category" class="form-select">
            <option value="0">Все категории</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>" <?= $categoryId === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Страна</label>
        <select name="country" class="form-select">
            <option value="">Все страны</option>
            <?php foreach ($countries as $item): ?>
                <option value="<?= e($item['country']) ?>" <?= $country === $item['country'] ? 'selected' : '' ?>><?= e($item['country']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Сортировка</label>
        <select name="sort" class="form-select">
            <option value="new" <?= $sort === 'new' ? 'selected' : '' ?>>Сначала новые</option>
            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Цена по возрастанию</option>
            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Цена по убыванию</option>
        </select>
    </div>
    <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-dark w-100" type="submit">Применить</button>
    </div>
</form>

<div class="row g-4">
    <?php if (!$products): ?>
        <div class="col-12"><div class="alert alert-info">Товары не найдены.</div></div>
    <?php endif; ?>

    <?php foreach ($products as $product): ?>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="product-card h-100">
                <?php $img = $product['image'] ? BASE_URL . e($product['image']) : BASE_URL . 'uploads/no-image.svg'; ?>
                <img src="<?= $img ?>" alt="<?= e($product['name']) ?>" class="product-image">
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <div class="small text-muted mb-1"><?= e($product['category_name']) ?> • <?= e($product['country']) ?></div>
                    <h2 class="h6 card-title-cut"><?= e($product['name']) ?></h2>
                    <div class="price mb-2"><?= number_format((float) $product['price'], 2, ',', ' ') ?> ₽</div>
                </div>
                <div class="p-3 pt-0">
                    <a href="<?= BASE_URL ?>product.php?id=<?= (int) $product['id'] ?>" class="btn btn-outline-dark w-100">Открыть</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
