<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = '127.0.0.1';
$dbname = 'tactical_store';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    exit('Ошибка подключения к базе данных: ' . $e->getMessage());
}

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

if (!defined('BASE_URL')) {
    $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
    $rootPath = str_replace('\\', '/', ROOT_PATH);
    $base = '';

    if ($docRoot !== '' && strpos($rootPath, $docRoot) === 0) {
        $base = str_replace($docRoot, '', $rootPath);
    }

    $base = '/' . trim($base, '/');
    if ($base === '/') {
        $base = '';
    }

    define('BASE_URL', $base . '/');
}

if (!function_exists('e')) {
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . ltrim($path, '/'));
        exit;
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return !empty($_SESSION['user_id']);
    }
}

if (!function_exists('is_admin')) {
    function is_admin(): bool
    {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
}

if (!function_exists('require_login')) {
    function require_login(): void
    {
        if (!is_logged_in()) {
            redirect('login.php');
        }
    }
}

if (!function_exists('require_admin')) {
    function require_admin(): void
    {
        if (!is_logged_in()) {
            redirect('admin/login.php');
        }

        if (!is_admin()) {
            http_response_code(403);
            exit('Доступ запрещен');
        }
    }
}

if (!function_exists('cart_count')) {
    function cart_count(PDO $pdo, int $userId): int
    {
        $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity), 0) AS total FROM cart_items WHERE user_id = ?');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return (int) ($row['total'] ?? 0);
    }
}

