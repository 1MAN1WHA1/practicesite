<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается.']);
    exit;
}

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Нужно авторизоваться.']);
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    http_response_code(419);
    echo json_encode(['success' => false, 'message' => 'Сессия устарела. Обновите страницу.']);
    exit;
}

$postId = (int) ($_POST['post_id'] ?? 0);
$body = trim($_POST['body'] ?? '');

if ($postId <= 0 || $body === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Заполните комментарий.']);
    exit;
}

if (mb_strlen($body) > 1000) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Комментарий слишком длинный.']);
    exit;
}

$postStmt = $pdo->prepare('SELECT id FROM posts WHERE id = :id LIMIT 1');
$postStmt->execute(['id' => $postId]);
if (!$postStmt->fetch()) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Пост не найден.']);
    exit;
}

$stmt = $pdo->prepare('INSERT INTO comments (post_id, user_id, body) VALUES (:post_id, :user_id, :body)');
$stmt->execute([
    'post_id' => $postId,
    'user_id' => current_user_id(),
    'body' => $body,
]);

$commentId = (int) $pdo->lastInsertId();
$commentStmt = $pdo->prepare(
    'SELECT comments.id, comments.body, comments.created_at, users.name AS user_name
     FROM comments
     INNER JOIN users ON users.id = comments.user_id
     WHERE comments.id = :id LIMIT 1'
);
$commentStmt->execute(['id' => $commentId]);
$comment = $commentStmt->fetch();

echo json_encode([
    'success' => true,
    'message' => 'Комментарий добавлен.',
    'comment' => [
        'id' => (int) $comment['id'],
        'body' => $comment['body'],
        'body_html' => nl2br(e($comment['body'])),
        'user_name' => $comment['user_name'],
        'created_at' => format_date($comment['created_at']),
    ],
], JSON_UNESCAPED_UNICODE);
