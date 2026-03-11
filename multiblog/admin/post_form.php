<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/admin_auth.php';

$postId = (int) ($_GET['id'] ?? 0);
$isEdit = $postId > 0;
$errors = [];
$post = [
    'title' => '',
    'body' => '',
    'image_path' => '',
];

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT id, title, body, image_path FROM posts WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $postId]);
    $post = $stmt->fetch();
    if (!$post) {
        exit('Пост не найден.');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postId = (int) ($_POST['id'] ?? 0);
    $isEdit = $postId > 0;
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $removeImage = isset($_POST['remove_image']);

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Сессия устарела. Обновите страницу.';
    }

    if ($title === '') {
        $errors[] = 'Укажите заголовок.';
    }

    if ($body === '') {
        $errors[] = 'Укажите текст поста.';
    }

    $existingPost = null;
    if ($isEdit) {
        $stmt = $pdo->prepare('SELECT id, title, body, image_path, author_id FROM posts WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $postId]);
        $existingPost = $stmt->fetch();
        if (!$existingPost) {
            $errors[] = 'Редактируемый пост не найден.';
        }
    }

    $imagePath = $existingPost['image_path'] ?? null;

    if (!$errors) {
        try {
            $uploadedImage = upload_image($_FILES['image'] ?? []);
            if ($uploadedImage !== null) {
                delete_image_file($imagePath);
                $imagePath = $uploadedImage;
            } elseif ($removeImage) {
                delete_image_file($imagePath);
                $imagePath = null;
            }
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }

    if (!$errors) {
        if ($isEdit && $existingPost) {
            $stmt = $pdo->prepare('UPDATE posts SET title = :title, body = :body, image_path = :image_path WHERE id = :id');
            $stmt->execute([
                'title' => $title,
                'body' => $body,
                'image_path' => $imagePath,
                'id' => $postId,
            ]);
            set_flash('success', 'Пост успешно обновлен.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO posts (title, body, image_path, author_id) VALUES (:title, :body, :image_path, :author_id)');
            $stmt->execute([
                'title' => $title,
                'body' => $body,
                'image_path' => $imagePath,
                'author_id' => current_user_id(),
            ]);
            set_flash('success', 'Пост успешно создан.');
        }

        redirect(url('admin/posts.php'));
    }

    $post = [
        'title' => $title,
        'body' => $body,
        'image_path' => $imagePath,
    ];
}

$pageTitle = $isEdit ? 'Редактирование поста' : 'Добавление поста';
require __DIR__ . '/../includes/header.php';
?>
<section class="admin-section">
    <div class="section-heading section-heading-space">
        <h1><?= e($pageTitle) ?></h1>
        <a class="button button-light" href="<?= e(url('admin/posts.php')) ?>">Назад</a>
    </div>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form class="form-grid admin-form" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) $postId ?>">
        <?php endif; ?>

        <label>
            Заголовок
            <input type="text" name="title" maxlength="255" required value="<?= e($post['title'] ?? '') ?>">
        </label>

        <label>
            Текст поста
            <textarea name="body" rows="12" required><?= e($post['body'] ?? '') ?></textarea>
        </label>

        <label>
            Картинка
            <input type="file" name="image" accept="image/png,image/jpeg,image/gif,image/webp">
        </label>

        <?php if (!empty($post['image_path'])): ?>
            <div class="current-image-block">
                <img class="admin-preview-image" src="<?= e(url($post['image_path'])) ?>" alt="Текущее изображение">
                <label class="inline-check">
                    <input type="checkbox" name="remove_image" value="1">
                    Удалить текущее изображение
                </label>
            </div>
        <?php endif; ?>

        <button class="button" type="submit"><?= $isEdit ? 'Сохранить изменения' : 'Создать пост' ?></button>
    </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
