<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_auth.php';
require_post();

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Сессия устарела.');
    redirect(url('admin/posts.php'));
}

$postId = (int) ($_POST['id'] ?? 0);
if ($postId <= 0) {
    set_flash('error', 'Не выбран пост для удаления.');
    redirect(url('admin/posts.php'));
}

$stmt = $pdo->prepare('SELECT image_path FROM posts WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $postId]);
$post = $stmt->fetch();
if (!$post) {
    set_flash('error', 'Пост не найден.');
    redirect(url('admin/posts.php'));
}

delete_image_file($post['image_path']);
$deleteStmt = $pdo->prepare('DELETE FROM posts WHERE id = :id');
$deleteStmt->execute(['id' => $postId]);

set_flash('success', 'Пост и связанные комментарии удалены.');
redirect(url('admin/posts.php'));
