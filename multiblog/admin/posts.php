<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_auth.php';

$stmt = $pdo->query(
    'SELECT posts.id, posts.title, posts.created_at, users.name AS author_name,
            (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id) AS comments_count
     FROM posts
     INNER JOIN users ON users.id = posts.author_id
     ORDER BY posts.created_at DESC'
);
$posts = $stmt->fetchAll();
$pageTitle = 'Админ-панель: посты';
require __DIR__ . '/../includes/header.php';
?>
<section class="admin-section">
    <div class="section-heading section-heading-space">
        <h1>Управление постами</h1>
        <a class="button" href="<?= e(url('admin/post_form.php')) ?>">Добавить пост</a>
    </div>

    <?php if (!$posts): ?>
        <div class="empty-state">
            <p>Постов пока нет.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Заголовок</th>
                        <th>Автор</th>
                        <th>Дата</th>
                        <th>Комментарии</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                        <tr>
                            <td><?= (int) $post['id'] ?></td>
                            <td><?= e($post['title']) ?></td>
                            <td><?= e($post['author_name']) ?></td>
                            <td><?= e(format_date($post['created_at'])) ?></td>
                            <td><?= (int) $post['comments_count'] ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="button button-light button-small" href="<?= e(url('post.php')) ?>?id=<?= (int) $post['id'] ?>">Открыть</a>
                                    <a class="button button-light button-small" href="<?= e(url('admin/post_form.php')) ?>?id=<?= (int) $post['id'] ?>">Редактировать</a>
                                    <form action="<?= e(url('admin/delete_post.php')) ?>" method="post" onsubmit="return confirm('Удалить пост и все комментарии к нему?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
                                        <button class="button button-danger button-small" type="submit">Удалить</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="admin-links">
        <a class="button button-light" href="<?= e(url('admin/comments.php')) ?>">Последние комментарии</a>
    </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
