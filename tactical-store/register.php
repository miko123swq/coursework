<?php
require __DIR__ . '/config/database.php';

if (is_logged_in()) {
    redirect('index.php');
}

$pageTitle = 'Регистрация';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || mb_strlen($name) < 2) {
        $errors[] = 'Введите корректное имя (минимум 2 символа).';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email.';
    }

    if (mb_strlen($password) < 6) {
        $errors[] = 'Пароль должен содержать минимум 6 символов.';
    }

    if (!$errors) {
        $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $checkStmt->execute([$email]);

        if ($checkStmt->fetch()) {
            $errors[] = 'Пользователь с таким email уже существует.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insertStmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, "user")');
            $insertStmt->execute([$name, $email, $hash]);
            redirect('login.php?registered=1');
        }
    }
}

include ROOT_PATH . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="bg-white border rounded p-4">
            <h1 class="h4 mb-3">Регистрация</h1>

            <?php foreach ($errors as $error): ?>
                <div class="alert alert-danger py-2"><?= e($error) ?></div>
            <?php endforeach; ?>

            <form method="post" class="needs-validation" novalidate>
                <div class="mb-3">
                    <label class="form-label">Имя</label>
                    <input type="text" name="name" class="form-control" required minlength="2" value="<?= e($_POST['name'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-control" required minlength="6">
                </div>
                <button class="btn btn-dark w-100" type="submit">Создать аккаунт</button>
            </form>
        </div>
    </div>
</div>
<?php include ROOT_PATH . '/includes/footer.php'; ?>
