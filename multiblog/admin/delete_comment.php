<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_auth.php';
require_post();

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Сессия устарела.');
    redirect(url('admin/comments.php'));
}

$commentId = (int) ($_POST['id'] ?? 0);
if ($commentId <= 0) {
    set_flash('error', 'Комментарий не выбран.');
    redirect(url('admin/comments.php'));
}

$stmt = $pdo->prepare('DELETE FROM comments WHERE id = :id');
$stmt->execute(['id' => $commentId]);

set_flash('success', 'Комментарий удален.');
redirect(url('admin/comments.php'));
