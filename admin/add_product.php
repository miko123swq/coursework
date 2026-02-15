<?php
require __DIR__ . '/../config/database.php';
require_admin();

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
        $errors[] = 'Заполните все обязательные поля корректно.';
    }

    $imagePath = null;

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
                    $imagePath = 'uploads/' . $fileName;
                }
            }
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO products (name, description, price, image, category_id, country, stock)
                               VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$name, $description, $price, $imagePath, $categoryId, $country, $stock]);
        redirect('admin/dashboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Добавление товара</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Добавление товара</h1>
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
                    <input type="text" name="name" class="form-control" required value="<?= e($_POST['name'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Цена (₽)</label>
                    <input type="number" step="0.01" min="0.01" name="price" class="form-control" required value="<?= e($_POST['price'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Остаток</label>
                    <input type="number" min="0" name="stock" class="form-control" required value="<?= e($_POST['stock'] ?? '0') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Категория</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Выберите категорию</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>" <?= ((int) ($_POST['category_id'] ?? 0) === (int) $category['id']) ? 'selected' : '' ?>>
                                <?= e($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Страна</label>
                    <input type="text" name="country" class="form-control" required value="<?= e($_POST['country'] ?? '') ?>">
                </div>

                <div class="col-12">
                    <label class="form-label">Описание</label>
                    <textarea name="description" class="form-control" rows="4" required><?= e($_POST['description'] ?? '') ?></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Изображение</label>
                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="col-12">
                    <button class="btn btn-dark" type="submit">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
