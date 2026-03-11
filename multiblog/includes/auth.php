<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

if (!is_logged_in()) {
    set_flash('error', 'Сначала войдите в аккаунт.');
    redirect(url('login.php'));
}
