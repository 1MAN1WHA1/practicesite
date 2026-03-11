<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_auth.php';

$stmt = $pdo->query(
    'SELECT comments.id, comments.body, comments.created_at, users.name AS user_name, posts.title AS post_title, posts.id AS post_id
     FROM comments
     INNER JOIN users ON users.id = comments.user_id
     INNER JOIN posts ON posts.id = comments.post_id
     ORDER BY comments.created_at DESC
     LIMIT 50'
);
$comments = $stmt->fetchAll();
$pageTitle = 'Админ-панель: комментарии';
require __DIR__ . '/../includes/header.php';
?>
<section class="admin-section">
    <div class="section-heading section-heading-space">
        <h1>Последние комментарии</h1>
        <a class="button button-light" href="<?= e(url('admin/posts.php')) ?>">К постам</a>
    </div>

    <?php if (!$comments): ?>
        <div class="empty-state">
            <p>Комментариев пока нет.</p>
        </div>
    <?php else: ?>
        <div class="comments-admin-list">
            <?php foreach ($comments as $comment): ?>
                <article class="comment-item">
                    <div class="comment-header wrap">
                        <div>
                            <strong><?= e($comment['user_name']) ?></strong>
                            <div class="comment-post-link">Пост: <a href="<?= e(url('post.php')) ?>?id=<?= (int) $comment['post_id'] ?>"><?= e($comment['post_title']) ?></a></div>
                        </div>
                        <span><?= e(format_date($comment['created_at'])) ?></span>
                    </div>
                    <p><?= nl2br(e($comment['body'])) ?></p>
                    <form action="<?= e(url('admin/delete_comment.php')) ?>" method="post" onsubmit="return confirm('Удалить комментарий?');">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $comment['id'] ?>">
                        <button class="button button-danger button-small" type="submit">Удалить</button>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
