<?php
require __DIR__ . '/config/database.php';
require_login();

$userId = (int) $_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT ci.product_id, ci.quantity, p.name, p.price, p.stock
                       FROM cart_items ci
                       INNER JOIN products p ON p.id = ci.product_id
                       WHERE ci.user_id = ?');
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

if (!$items) {
    redirect('cart.php');
}

$total = 0;
foreach ($items as $item) {
    $total += (float) $item['price'] * (int) $item['quantity'];
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        $checkStmt = $pdo->prepare('SELECT stock FROM products WHERE id = ? FOR UPDATE');
        foreach ($items as $item) {
            $checkStmt->execute([(int) $item['product_id']]);
            $row = $checkStmt->fetch();
            $currentStock = (int) ($row['stock'] ?? 0);
            if ($currentStock < (int) $item['quantity']) {
                throw new RuntimeException('Недостаточно товара на складе: ' . $item['name']);
            }
        }

        $orderStmt = $pdo->prepare('INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, "new")');
        $orderStmt->execute([$userId, $total]);
        $orderId = (int) $pdo->lastInsertId();

        $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
        $stockStmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');

        foreach ($items as $item) {
            $itemStmt->execute([
                $orderId,
                (int) $item['product_id'],
                (int) $item['quantity'],
                (float) $item['price']
            ]);

            $stockStmt->execute([(int) $item['quantity'], (int) $item['product_id']]);
        }

        $clearStmt = $pdo->prepare('DELETE FROM cart_items WHERE user_id = ?');
        $clearStmt->execute([$userId]);

        $pdo->commit();
        redirect('profile.php?success=1');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = $e->getMessage();
    }
}

$pageTitle = 'Оформление заказа';
include ROOT_PATH . '/includes/header.php';
?>
<h1 class="h3 mb-4">Оформление заказа</h1>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="bg-white border rounded p-3">
            <h2 class="h5 mb-3">Состав заказа</h2>
            <ul class="list-group list-group-flush">
                <?php foreach ($items as $item): ?>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span><?= e($item['name']) ?> x <?= (int) $item['quantity'] ?></span>
                        <span><?= number_format((float) $item['price'] * (int) $item['quantity'], 2, ',', ' ') ?> ₽</span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="bg-white border rounded p-3">
            <div class="mb-2 text-muted">Итоговая сумма</div>
            <div class="price mb-3"><?= number_format($total, 2, ',', ' ') ?> ₽</div>
            <form method="post">
                <button type="submit" class="btn btn-success w-100">Подтвердить заказ</button>
            </form>
        </div>
    </div>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
