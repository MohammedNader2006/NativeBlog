<?php

require_once __DIR__ . '/../includes/functions.php';
$token = $_GET['token'] ?? '';
$msg = 'Invalid or expired verification link.';
$type = 'danger';

if (preg_match('/^[a-f0-9]{64}$/', $token)) {
    $q = $pdo->prepare("SELECT id FROM users WHERE verification_token=? AND is_verified=0");
    $q->execute([$token]);
    $u = $q->fetch();

    if ($u) {
        $q = $pdo->prepare("UPDATE users SET is_verified=1,verification_token=NULL WHERE id=?");
        $q->execute([$u['id']]);
        $msg = 'Email verified successfully. You can now log in.';
        $type = 'success';
    }
}

$pageTitle = 'Email verification';
require __DIR__ . '/../includes/header.php';
?>

<div class="auth-panel text-center">
    <i class="bi bi-envelope-check display-4 text-primary"></i>
    <h1 class="mt-3">Email verification</h1>
    <div class="alert alert-<?= $type ?> mt-3"><?= e($msg) ?></div>
    <a class="btn btn-primary" href="login.php">Go to login</a>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>