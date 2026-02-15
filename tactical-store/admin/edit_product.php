<?php
require __DIR__ . '/../config/database.php';
require_admin();

$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($productId <= 0) {
    redirect('admin/dashboard.php');
}

$productStmt = $pdo->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
$productStmt->execute([$productId]);
$product = $productStmt->fetch();

if (!$product) {
    redirect('admin/dashboard.php');
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $country = trim($_POST['country'] ?? '');
    $stock = max(0, (int) ($_POST['stock'] ?? 0));

    if ($name === '' || $description === '' || $price <= 0 || $categoryId <= 0 || $country === '') {
        $errors[] = 'Заполните все поля корректно.';
    }

    $imagePath = $product['image'];

    if (!empty($_FILES['image']['name'])) {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Ошибка загрузки изображения.';
        } else {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ext, $allowed, true)) {
                $errors[] = 'Допустимые форматы: jpg, jpeg, png, webp.';
            } else {
                $fileName = uniqid('product_', true) . '.' . $ext;
                $target = ROOT_PATH . '/uploads/' . $fileName;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $errors[] = 'Не удалось сохранить изображение.';
                } else {
                    if (!empty($product['image'])) {
                        $oldFile = ROOT_PATH . '/' . $product['image'];
                        if (is_file($oldFile)) {
                            unlink($oldFile);
                        }
                    }
                    $imagePath = 'uploads/' . $fileName;
                }
            }
        }
    }

    if (!$errors) {
        $updateStmt = $pdo->prepare('UPDATE products
                                     SET name = ?, description = ?, price = ?, image = ?, category_id = ?, country = ?, stock = ?
                                     WHERE id = ?');
        $updateStmt->execute([$name, $description, $price, $imagePath, $categoryId, $country, $stock, $productId]);
        redirect('admin/dashboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Редактирование товара</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Редактирование товара #<?= (int) $product['id'] ?></h1>
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="btn btn-outline-secondary btn-sm">Назад</a>
    </div>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger py-2"><?= e($error) ?></div>
    <?php endforeach; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Название</label>
                    <input type="text" name="name" class="form-control" required value="<?= e($_POST['name'] ?? $product['name']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Цена (₽)</label>
                    <input type="number" step="0.01" min="0.01" name="price" class="form-control" required value="<?= e($_POST['price'] ?? (string) $product['price']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Остаток</label>
                    <input type="number" min="0" name="stock" class="form-control" required value="<?= e($_POST['stock'] ?? (string) $product['stock']) ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Категория</label>
                    <select name="category_id" class="form-select" required>
                        <?php foreach ($categories as $category): ?>
                            <?php $selectedCategory = (int) ($_POST['category_id'] ?? $product['category_id']); ?>
                            <option value="<?= (int) $category['id'] ?>" <?= $selectedCategory === (int) $category['id'] ? 'selected' : '' ?>>
                                <?= e($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Страна</label>
                    <input type="text" name="country" class="form-control" required value="<?= e($_POST['country'] ?? $product['country']) ?>">
                </div>

                <div class="col-12">
                    <label class="form-label">Описание</label>
                    <textarea name="description" class="form-control" rows="4" required><?= e($_POST['description'] ?? $product['description']) ?></textarea>
                </div>

                <?php if (!empty($product['image'])): ?>
                    <div class="col-12">
                        <img src="<?= BASE_URL . e($product['image']) ?>" alt="Текущее изображение" style="max-height:160px;" class="border rounded">
                    </div>
                <?php endif; ?>

                <div class="col-12">
                    <label class="form-label">Новое изображение</label>
                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="col-12">
                    <button class="btn btn-dark" type="submit">Обновить</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
