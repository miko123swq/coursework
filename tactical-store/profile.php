<?php
require __DIR__ . '/config/database.php';
require_login();

$pageTitle = 'Профиль';
$userId = (int) $_SESSION['user_id'];

$orderStmt = $pdo->prepare('SELECT id, total_price, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$orderStmt->execute([$userId]);
$orders = $orderStmt->fetchAll();

include ROOT_PATH . '/includes/header.php';
?>
<h1 class="h3 mb-4">Личный кабинет</h1>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Заказ успешно оформлен.</div>
<?php endif; ?>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="bg-white border rounded p-3 h-100">
            <h2 class="h5 mb-3">Профиль пользователя</h2>
            <p class="mb-1"><strong>Имя:</strong> <?= e($_SESSION['user_name']) ?></p>
            <p class="mb-0"><strong>Email:</strong> <?= e($_SESSION['user_email']) ?></p>
        </div>
    </div>
</div>

<div class="bg-white border rounded p-3">
    <h2 class="h5 mb-3">История заказов</h2>

    <?php if (!$orders): ?>
        <div class="text-muted">У вас пока нет заказов.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Дата</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= (int) $order['id'] ?></td>
                        <td><?= e($order['created_at']) ?></td>
                        <td><?= number_format((float) $order['total_price'], 2, ',', ' ') ?> ₽</td>
                        <td><?= e($order['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
