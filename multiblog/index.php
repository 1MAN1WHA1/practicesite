<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Главная — MultiBlog';
$perPage = 5;
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

$totalPosts = (int) $pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn();
$totalPages = max(1, (int) ceil($totalPosts / $perPage));
if ($page > $totalPages && $totalPosts > 0) {
    $page = $totalPages;
    $offset = ($page - 1) * $perPage;
}

$stmt = $pdo->prepare(
    'SELECT posts.id, posts.title, posts.body, posts.image_path, posts.created_at, users.name AS author_name
     FROM posts
     INNER JOIN users ON users.id = posts.author_id
     ORDER BY posts.created_at DESC
     LIMIT :limit OFFSET :offset'
);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$posts = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div>
        <span class="badge">Новые публикации</span>
        <h1>Спокойная лента заметок и коротких материалов</h1>
        <p>На главной странице собраны свежие записи. Можно читать статьи, обсуждать их в комментариях и переходить к полным материалам.</p>
    </div>
</section>

<?php if (!$posts): ?>
    <section class="empty-state">
        <h2>Пока нет опубликованных постов</h2>
        <p>Добавьте первую запись через админ-панель.</p>
    </section>
<?php else: ?>
    <section class="posts-grid">
        <?php foreach ($posts as $post): ?>
            <article class="post-card">
                <?php if (!empty($post['image_path'])): ?>
                    <a href="<?= e(url('post.php')) ?>?id=<?= (int) $post['id'] ?>" class="post-card-image-wrap">
                        <img class="post-card-image" src="<?= e(url($post['image_path'])) ?>" alt="Изображение поста <?= e($post['title']) ?>">
                    </a>
                <?php else: ?>
                    <div class="post-card-image placeholder">Без изображения</div>
                <?php endif; ?>
                <div class="post-card-content">
                    <div class="post-meta">
                        <span><?= e($post['author_name']) ?></span>
                        <span><?= e(format_date($post['created_at'])) ?></span>
                    </div>
                    <h2><a href="<?= e(url('post.php')) ?>?id=<?= (int) $post['id'] ?>"><?= e($post['title']) ?></a></h2>
                    <p><?= e(truncate_text($post['body'], 200)) ?></p>
                    <div class="post-card-actions">
                        <a class="button button-light" href="<?= e(url('post.php')) ?>?id=<?= (int) $post['id'] ?>">Читать полностью</a>
                        <button class="like-btn js-like-btn" type="button" data-like-key="post-card-<?= (int) $post['id'] ?>">
                            ❤ <span>0</span>
                        </button>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <nav class="pagination" aria-label="Пагинация">
        <?php if ($page > 1): ?>
            <a class="button button-light" href="<?= e(url('index.php')) ?>?page=<?= $page - 1 ?>">Предыдущая</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a class="page-link <?= $i === $page ? 'active' : '' ?>" href="<?= e(url('index.php')) ?>?page=<?= $i ?>"><?= $i ?></a>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
            <a class="button button-light" href="<?= e(url('index.php')) ?>?page=<?= $page + 1 ?>">Следующая</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
