<?php
$flash = get_flash();
$pageTitle = $pageTitle ?? 'Многопользовательский блог';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-wrap">
        <a class="brand" href="<?= e(url('index.php')) ?>">MultiBlog</a>
        <button class="burger" type="button" aria-label="Открыть меню" data-burger>
            <span></span><span></span><span></span>
        </button>
        <nav class="main-nav" data-nav>
            <a href="<?= e(url('index.php')) ?>">Главная</a>
            <?php if (is_logged_in()): ?>
                <span class="nav-user">Привет, <?= e(current_user_name()) ?></span>
                <?php if (is_admin()): ?>
                    <a href="<?= e(url('admin/posts.php')) ?>">Админ-панель</a>
                <?php endif; ?>
                <a href="<?= e(url('logout.php')) ?>">Выйти</a>
            <?php else: ?>
                <a href="<?= e(url('login.php')) ?>">Войти</a>
                <a href="<?= e(url('register.php')) ?>" class="nav-accent">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="site-main">
    <div class="container">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
