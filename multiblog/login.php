<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect(url('index.php'));
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Сессия устарела. Обновите страницу и попробуйте снова.';
    }

    if ($login === '' || $password === '') {
        $errors[] = 'Заполните все поля.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('
            SELECT id, name, email, password, role
            FROM users
            WHERE email = :email OR name = :name
            LIMIT 1
        ');
        $stmt->execute([
            ':email' => $login,
            ':name'  => $login
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = 'Неверный логин/email или пароль.';
        } else {
            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id'    => (int) $user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ];

            set_flash('success', 'Вы успешно вошли в систему.');
            redirect(url('index.php'));
        }
    }
}

$pageTitle = 'Вход — MultiBlog';
require __DIR__ . '/includes/header.php';
?>
<section class="auth-card">
    <h1>Авторизация</h1>
    <p>Введите email или имя пользователя и пароль.</p>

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
            Логин или Email
            <input type="text" name="login" value="<?= e(old('login')) ?>" required>
        </label>
        <label>
            Пароль
            <input type="password" name="password" required>
        </label>
        <button class="button" type="submit">Войти</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>