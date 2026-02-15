<?php
require __DIR__ . '/../config/database.php';
require_admin();

$productsCount = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$ordersCount = (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$usersCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();

$products = $pdo->query('SELECT p.id, p.name, p.price, p.stock, p.country, c.name AS category_name
                         FROM products p
                         INNER JOIN categories c ON c.id = p.category_id
                         ORDER BY p.created_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Админ-панель</h1>
        <div>
            <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>index.php">Сайт</a>
            <a class="btn btn-outline-danger btn-sm" href="<?= BASE_URL ?>logout.php">Выход</a>
        </div>
    </div>

    <div class="mb-3 d-flex gap-2 flex-wrap">
        <a href="<?= BASE_URL ?>admin/add_product.php" class="btn btn-dark btn-sm">Добавить товар</a>
        <a href="<?= BASE_URL ?>admin/orders.php" class="btn btn-outline-dark btn-sm">Заказы</a>
        <a href="<?= BASE_URL ?>admin/users.php" class="btn btn-outline-dark btn-sm">Пользователи</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card p-3"><strong>Товаров:</strong> <?= $productsCount ?></div></div>
        <div class="col-md-4"><div class="card p-3"><strong>Заказов:</strong> <?= $ordersCount ?></div></div>
        <div class="col-md-4"><div class="card p-3"><strong>Пользователей:</strong> <?= $usersCount ?></div></div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h5 mb-3">Список товаров</h2>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Страна</th>
                        <th>Цена</th>
                        <th>Остаток</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= (int) $product['id'] ?></td>
                            <td><?= e($product['name']) ?></td>
                            <td><?= e($product['category_name']) ?></td>
                            <td><?= e($product['country']) ?></td>
                            <td><?= number_format((float) $product['price'], 2, ',', ' ') ?> ₽</td>
                            <td><?= (int) $product['stock'] ?></td>
                            <td class="text-end">
                                <a href="<?= BASE_URL ?>admin/edit_product.php?id=<?= (int) $product['id'] ?>" class="btn btn-outline-primary btn-sm">Редактировать</a>
                                <a href="<?= BASE_URL ?>admin/delete_product.php?id=<?= (int) $product['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Удалить товар?')">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
