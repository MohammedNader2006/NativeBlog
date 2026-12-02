<?php

require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
        $error = 'Enter a name, valid email, and password (at least 8 characters).';
    } else {
        $q = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $q->execute([$email]);

        if ($q->fetch()) {
            $error = 'This email is already registered.';
        } else {
            $token = bin2hex(random_bytes(32));
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $q = $pdo->prepare("INSERT INTO users(name,email,password,role,is_verified,verification_token) VALUES(?,?,?,'user',0,?)");
            $q->execute([$name, $email, $hash, $token]);
            $sent = send_verification_email($email, $name, $token);
            flash('info', $sent ? 'Account created. Check your email to verify your account.' : 'Account created, but email could not be sent. Configure PHP mail/SMTP and use the resend verification option or contact the administrator.');
            redirect('auth/login.php');
        }
    }
}

$pageTitle = 'Create account';
require __DIR__ . '/../includes/header.php';
?>

<div class="auth-panel">
    <div class="eyebrow">Join NexaBlog</div>
    <h1 class="mt-2">Create your account</h1>
    <p class="muted">Share ideas with a thoughtful community.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

        <label class="form-label">Full name</label>
        <input class="form-control mb-3" name="name" required value="<?= e($_POST['name'] ?? '') ?>">

        <label class="form-label">Email address</label>
        <input class="form-control mb-3" type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">

        <label class="form-label">Password</label>
        <input class="form-control mb-3" type="password" name="password" minlength="8" required>

        <button class="btn btn-primary w-100 py-2">Create account</button>
    </form>

    <p class="text-center muted mt-3 mb-0">Already registered? <a href="login.php">Log in</a></p>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>