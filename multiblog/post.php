<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$postId = (int) ($_GET['id'] ?? 0);
if ($postId <= 0) {
    http_response_code(404);
    exit('Пост не найден.');
}

$stmt = $pdo->prepare(
    'SELECT posts.id, posts.title, posts.body, posts.image_path, posts.created_at, users.name AS author_name
     FROM posts
     INNER JOIN users ON users.id = posts.author_id
     WHERE posts.id = :id
     LIMIT 1'
);
$stmt->execute(['id' => $postId]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    exit('Пост не найден.');
}

$commentsStmt = $pdo->prepare(
    'SELECT comments.id, comments.body, comments.created_at, users.name AS user_name
     FROM comments
     INNER JOIN users ON users.id = comments.user_id
     WHERE comments.post_id = :post_id
     ORDER BY comments.created_at DESC'
);
$commentsStmt->execute(['post_id' => $postId]);
$comments = $commentsStmt->fetchAll();

$pageTitle = $post['title'] . ' — MultiBlog';
require __DIR__ . '/includes/header.php';
?>
<article class="single-post">
    <div class="post-meta">
        <span>Автор: <?= e($post['author_name']) ?></span>
        <span><?= e(format_date($post['created_at'])) ?></span>
    </div>
    <h1><?= e($post['title']) ?></h1>

    <?php if (!empty($post['image_path'])): ?>
        <img class="single-post-image" src="<?= e(url($post['image_path'])) ?>" alt="Изображение к статье <?= e($post['title']) ?>">
    <?php endif; ?>

    <div class="single-post-body"><?= nl2br(e($post['body'])) ?></div>

    <div class="single-post-actions">
        <button class="like-btn js-like-btn" type="button" data-like-key="post-view-<?= (int) $post['id'] ?>">
            ❤ <span>0</span>
        </button>
    </div>
</article>

<section class="comments-section">
    <div class="section-heading">
        <h2>Комментарии</h2>
        <span id="comments-count"><?= count($comments) ?></span>
    </div>

    <?php if (is_logged_in()): ?>
        <form id="comment-form" class="comment-form" action="<?= e(url('actions/add_comment.php')) ?>" method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="post_id" value="<?= (int) $post['id'] ?>">
            <label for="comment-body">Оставить комментарий</label>
            <textarea id="comment-body" name="body" rows="4" maxlength="1000" required placeholder="Напишите свой комментарий..."></textarea>
            <div class="form-actions">
                <button class="button" type="submit">Отправить</button>
                <span class="ajax-status" id="comment-status"></span>
            </div>
        </form>
    <?php else: ?>
        <div class="hint-box">Чтобы оставить комментарий, войдите.</div>
    <?php endif; ?>

    <div id="comments-list" class="comments-list">
        <?php foreach ($comments as $comment): ?>
            <article class="comment-item" data-comment-id="<?= (int) $comment['id'] ?>">
                <div class="comment-header">
                    <strong><?= e($comment['user_name']) ?></strong>
                    <span><?= e(format_date($comment['created_at'])) ?></span>
                </div>
                <p><?= nl2br(e($comment['body'])) ?></p>
                <button class="like-btn like-btn-small js-like-btn" type="button" data-like-key="comment-<?= (int) $comment['id'] ?>">
                    ❤ <span>0</span>
                </button>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<script src="<?= e(url('assets/js/post.js')) ?>"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
