<?php
require __DIR__ . '/config/database.php';

if (is_logged_in()) {
    redirect('index.php');
}

$pageTitle = 'Вход';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        if ($user['role'] === 'admin') {
            redirect('admin/dashboard.php');
        }

        redirect('index.php');
    } else {
        $error = 'Неверный email или пароль.';
    }
}

include ROOT_PATH . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="bg-white border rounded p-4">
            <h1 class="h4 mb-3">Вход в аккаунт</h1>

            <?php if (isset($_GET['registered'])): ?>
                <div class="alert alert-success py-2">Регистрация успешна. Выполните вход.</div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-dark w-100" type="submit">Войти</button>
            </form>
        </div>
    </div>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
