<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

if (!is_admin()) {
    http_response_code(403);
    exit('Доступ запрещен. Админ-панель доступна только администраторам.');
}
