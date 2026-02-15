<?php
require __DIR__ . '/config/database.php';

$pageTitle = 'Интернет-магазин тактической одежды';

$stmt = $pdo->query(
    'SELECT p.id, p.name, p.price, p.image, p.country, p.stock, c.name AS category_name
     FROM products p
     INNER JOIN categories c ON c.id = p.category_id
     ORDER BY p.created_at DESC
     LIMIT 8'
);
$products = $stmt->fetchAll();

include ROOT_PATH . '/includes/header.php';
?>
<section class="hero-box p-4 p-lg-5 mb-4">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <h1 class="h3 mb-3">Tactical Store - международный магазин тактической экипировки</h1>
            <p class="mb-0 text-muted">Куртки, брюки, обувь и аксессуары от проверенных производителей. Надежное снаряжение для службы, тренировок и активного отдыха.</p>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            <a href="<?= BASE_URL ?>catalog.php" class="btn btn-amz px-4">Перейти в каталог</a>
        </div>
    </div>
</section>

<h2 class="h4 mb-3">Популярные товары</h2>
<div class="row g-4">
    <?php foreach ($products as $product): ?>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="product-card h-100">
                <?php $img = $product['image'] ? BASE_URL . e($product['image']) : BASE_URL . 'uploads/no-image.svg'; ?>
                <img src="<?= $img ?>" alt="<?= e($product['name']) ?>" class="product-image">
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <div class="small text-muted mb-1"><?= e($product['category_name']) ?> • <?= e($product['country']) ?></div>
                    <h3 class="h6 card-title-cut"><?= e($product['name']) ?></h3>
                    <div class="price mb-2"><?= number_format((float) $product['price'], 2, ',', ' ') ?> ₽</div>
                    <div class="small mb-3 <?= (int) $product['stock'] > 0 ? 'text-success' : 'text-danger' ?>">
                        <?= (int) $product['stock'] > 0 ? 'В наличии: ' . (int) $product['stock'] : 'Нет в наличии' ?>
                    </div>
                </div>
                <div class="p-3 pt-0">
                    <a href="<?= BASE_URL ?>product.php?id=<?= (int) $product['id'] ?>" class="btn btn-outline-dark w-100">Подробнее</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
