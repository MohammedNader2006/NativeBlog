<?php

require_once __DIR__ . '/../includes/functions.php';
require_admin();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $role = $_POST['role'] === 'admin' ? 'admin' : 'user';

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
        $error = 'Enter valid details. Password must be at least 8 characters.';
    } else {
        $q = $pdo->prepare("INSERT INTO users(name,email,password,role,is_verified) VALUES(?,?,?,?,1)");

        try {
            $q->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $role]);
            flash('success', 'Account created successfully.');
            redirect('admin/users.php');
        } catch (PDOException $e) {
            $error = 'That email address is already in use.';
        }
    }
}

$pageTitle = 'Create account';
require __DIR__ . '/../includes/header.php';
?>

<div class="auth-panel">
    <h1>Create user / admin</h1>
    <p class="muted">Admin-created accounts are verified immediately.</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

        <label class="form-label">Name</label>
        <input class="form-control mb-3" name="name" required>

        <label class="form-label">Email</label>
        <input class="form-control mb-3" name="email" type="email" required>

        <label class="form-label">Temporary password</label>
        <input class="form-control mb-3" name="password" type="password" minlength="8" required>

        <label class="form-label">Role</label>
        <select class="form-select mb-3" name="role">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>

        <button class="btn btn-primary w-100">Create account</button>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>