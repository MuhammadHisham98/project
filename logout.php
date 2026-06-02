<?php

require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    log_activity($pdo, 'logout', 'users', (int) current_user()['id'], current_user()['name'] . ' logged out.');
}

$_SESSION = [];
session_destroy();
redirect('login.php');

