<?php

require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)$_POST['id'];
    $action = $_POST['action'] ?? '';

    if ($id === current_user()['id']) {
        flash('error', 'You cannot change your own account here.');
        redirect('admin/users.php');
    }

    if ($action === 'role') {
        $role = $_POST['role'] === 'admin' ? 'admin' : 'user';
        $pdo->prepare("UPDATE users SET role=? WHERE id=?")->execute([$role, $id]);
    } elseif ($action === 'status') {
        $status = $_POST['status'] === 'disabled' ? 'disabled' : 'active';
        $pdo->prepare("UPDATE users SET status=? WHERE id=?")->execute([$status, $id]);
    } elseif ($action === 'delete') {
        $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
    }

    flash('success', 'User account updated.');
    redirect('admin/users.php');
}

$users = $pdo->query("SELECT id,name,email,role,status,is_verified,created_at FROM users ORDER BY created_at DESC")->fetchAll();
$pageTitle = 'Manage users';
require __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between mb-4">
    <div>
        <div class="eyebrow">Administration</div>
        <h1 class="page-title">Users</h1>
    </div>

    <a href="user-create.php" class="btn btn-primary align-self-center"><i class="bi bi-person-plus"></i> Add user / admin</a>
</div>

<div class="panel p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Verified</th>
                    <th>Status</th>
                    <th>Manage</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($u['name']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e($u['role']) ?></td>
                        <td><?= $u['is_verified'] ? 'Yes' : 'No' ?></td>
                        <td><?= e($u['status']) ?></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <form method="post">
                                    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                    <input type="hidden" name="action" value="role">
                                    <input type="hidden" name="role" value="<?= $u['role'] === 'admin' ? 'user' : 'admin' ?>">
                                    <button class="btn btn-sm btn-outline-primary"><?= $u['role'] === 'admin' ? 'Make user' : 'Make admin' ?></button>
                                </form>

                                <form method="post">
                                    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                    <input type="hidden" name="action" value="status">
                                    <input type="hidden" name="status" value="<?= $u['status'] === 'active' ? 'disabled' : 'active' ?>">
                                    <button class="btn btn-sm btn-outline-secondary"><?= $u['status'] === 'active' ? 'Disable' : 'Enable' ?></button>
                                </form>

                                <?php if ($u['id'] !== current_user()['id']): ?>
                                    <form method="post" onsubmit="return confirm('Delete this user and their content?')">
                                        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>