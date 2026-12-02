<?php

require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $q = $pdo->prepare("SELECT * FROM users WHERE email=? AND status='active'");
    $q->execute([$email]);
    $u = $q->fetch();

    if (!$u || !password_verify($pass, $u['password'])) {
        $error = 'Incorrect email or password.';
    } elseif (!(int)$u['is_verified']) {
        $error = 'Please verify your email before logging in. Check your inbox.';
    } else {
        set_user_session($u);
        redirect($u['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php');
    }
}

$pageTitle = 'Log in';
require __DIR__ . '/../includes/header.php';
?>

<div class="auth-panel">
    <div class="eyebrow">Welcome back</div>
    <h1 class="mt-2">Log in to NexaBlog</h1>
    <p class="muted">Continue where your ideas left off.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

        <label class="form-label">Email address</label>
        <input class="form-control mb-3" type="email" name="email" required>

        <label class="form-label">Password</label>
        <input class="form-control mb-3" type="password" name="password" required>

        <button class="btn btn-primary w-100 py-2">Log in</button>
    </form>

    <p class="text-center muted mt-3 mb-0">New here? <a href="register.php">Create an account</a></p>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>