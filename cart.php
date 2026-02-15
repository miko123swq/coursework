<?php
require __DIR__ . '/config/database.php';
require_login();

$userId = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = (int) ($_POST['product_id'] ?? 0);

    if ($action === 'update') {
        $qty = max(1, (int) ($_POST['quantity'] ?? 1));
        $stmt = $pdo->prepare('UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?');
        $stmt->execute([$qty, $userId, $productId]);
    }

    if ($action === 'remove') {
        $stmt = $pdo->prepare('DELETE FROM cart_items WHERE user_id = ? AND product_id = ?');
        $stmt->execute([$userId, $productId]);
    }

    redirect('cart.php');
}

$stmt = $pdo->prepare('SELECT ci.product_id, ci.quantity, p.name, p.price, p.stock
                       FROM cart_items ci
                       INNER JOIN products p ON p.id = ci.product_id
                       WHERE ci.user_id = ?
                       ORDER BY ci.id DESC');
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

$total = 0;
foreach ($items as $item) {
    $total += (float) $item['price'] * (int) $item['quantity'];
}

$pageTitle = 'Корзина';
include ROOT_PATH . '/includes/header.php';
?>
<h1 class="h3 mb-4">Корзина</h1>

<?php if (!$items): ?>
    <div class="alert alert-info">Ваша корзина пуста.</div>
    <a href="<?= BASE_URL ?>catalog.php" class="btn btn-dark">Перейти в каталог</a>
<?php else: ?>
    <div class="table-responsive bg-white border rounded p-2">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th>Товар</th>
                <th>Цена</th>
                <th>Количество</th>
                <th>Сумма</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= e($item['name']) ?></td>
                    <td><?= number_format((float) $item['price'], 2, ',', ' ') ?> ₽</td>
                    <td>
                        <form method="post" class="d-flex" style="max-width:120px;">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                            <input type="number" data-cart-qty name="quantity" min="1" max="<?= max(1, (int) $item['stock']) ?>" value="<?= (int) $item['quantity'] ?>" class="form-control form-control-sm">
                        </form>
                    </td>
                    <td><?= number_format((float) $item['price'] * (int) $item['quantity'], 2, ',', ' ') ?> ₽</td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        <h2 class="h4 mb-0">Итого: <span class="price"><?= number_format($total, 2, ',', ' ') ?> ₽</span></h2>
        <a href="<?= BASE_URL ?>checkout.php" class="btn btn-success">Оформить заказ</a>
    </div>
<?php endif; ?>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
