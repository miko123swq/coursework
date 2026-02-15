<?php
require __DIR__ . '/config/database.php';

$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($productId <= 0) {
    redirect('catalog.php');
}

$stmt = $pdo->prepare('SELECT p.*, c.name AS category_name
                       FROM products p
                       INNER JOIN categories c ON c.id = p.category_id
                       WHERE p.id = ? LIMIT 1');
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    exit('Товар не найден');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_logged_in()) {
        redirect('login.php');
    }

    $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
    if ($quantity > (int) $product['stock']) {
        $error = 'Недостаточно товара на складе.';
    } else {
        $addStmt = $pdo->prepare('INSERT INTO cart_items (user_id, product_id, quantity)
                                  VALUES (?, ?, ?)
                                  ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)');
        $addStmt->execute([(int) $_SESSION['user_id'], $productId, $quantity]);
        redirect('cart.php');
    }
}

$pageTitle = $product['name'];
include ROOT_PATH . '/includes/header.php';
?>
<div class="row g-4">
    <div class="col-lg-5">
        <?php $img = $product['image'] ? BASE_URL . e($product['image']) : BASE_URL . 'uploads/no-image.svg'; ?>
        <img src="<?= $img ?>" alt="<?= e($product['name']) ?>" class="img-fluid rounded border">
    </div>
    <div class="col-lg-7">
        <h1 class="h3 mb-2"><?= e($product['name']) ?></h1>
        <p class="text-muted mb-1">Категория: <?= e($product['category_name']) ?></p>
        <p class="text-muted mb-3">Страна: <?= e($product['country']) ?></p>
        <div class="price mb-3"><?= number_format((float) $product['price'], 2, ',', ' ') ?> ₽</div>
        <p><?= nl2br(e($product['description'])) ?></p>

        <p class="mb-3 <?= (int) $product['stock'] > 0 ? 'text-success' : 'text-danger' ?>">
            <?= (int) $product['stock'] > 0 ? 'В наличии: ' . (int) $product['stock'] : 'Нет в наличии' ?>
        </p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if ((int) $product['stock'] > 0): ?>
            <form method="post" class="d-flex gap-2 align-items-start">
                <input type="number" name="quantity" class="form-control" style="max-width:130px;" min="1" max="<?= (int) $product['stock'] ?>" value="1" required>
                <button type="submit" class="btn btn-amz">Добавить в корзину</button>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
