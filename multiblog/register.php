<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect(url('index.php'));
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Сессия устарела. Обновите страницу и попробуйте снова.';
    }

    if ($name === '') {
        $errors[] = 'Укажите имя.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Укажите корректный email.';
    }

    if (mb_strlen($password) < 6) {
        $errors[] = 'Пароль должен быть не менее 6 символов.';
    }

    if ($password !== $passwordConfirm) {
        $errors[] = 'Пароли не совпадают.';
    }

    if (!$errors) {
        $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = :email OR name = :name LIMIT 1');
        $checkStmt->execute(['email' => $email, 'name' => $name]);
        if ($checkStmt->fetch()) {
            $errors[] = 'Пользователь с таким email или именем уже существует.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (:name, :email, :password)');
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hash,
        ]);

        set_flash('success', 'Регистрация прошла успешно. Теперь войдите в аккаунт.');
        redirect(url('login.php'));
    }
}

$pageTitle = 'Регистрация — MultiBlog';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-card">
    <h1>Регистрация</h1>
    <p>Создайте учетную запись, чтобы оставлять комментарии.</p>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>
            Имя
            <input type="text" name="name" value="<?= old('name') ?>" maxlength="100" required>
        </label>
        <label>
            Email
            <input type="email" name="email" value="<?= old('email') ?>" maxlength="190" required>
        </label>
        <label>
            Пароль
            <input type="password" name="password" minlength="6" required>
        </label>
        <label>
            Подтверждение пароля
            <input type="password" name="password_confirm" minlength="6" required>
        </label>
        <button class="button" type="submit">Зарегистрироваться</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
