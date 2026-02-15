<?php
require __DIR__ . '/../config/database.php';
require_admin();

$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($productId <= 0) {
    redirect('admin/dashboard.php');
}

$stmt = $pdo->prepare('SELECT image FROM products WHERE id = ? LIMIT 1');
$stmt->execute([$productId]);
$product = $stmt->fetch();

$deleteStmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
$deleteStmt->execute([$productId]);

if ($product && !empty($product['image'])) {
    $file = ROOT_PATH . '/' . $product['image'];
    if (is_file($file)) {
        unlink($file);
    }
}

redirect('admin/dashboard.php');
