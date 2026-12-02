<?php

require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('user/dashboard.php');
}

verify_csrf();

if (is_admin()) {
    $pdo->prepare("DELETE FROM posts WHERE id=?")->execute([(int)($_POST['id'] ?? 0)]);
} else {
    $pdo->prepare("DELETE FROM posts WHERE id=? AND user_id=?")->execute([(int)($_POST['id'] ?? 0), current_user()['id']]);
}

flash('success', 'Post deleted.');
redirect('user/dashboard.php');