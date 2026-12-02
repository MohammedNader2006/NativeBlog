<?php

require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)$_POST['id'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        $pdo->prepare("UPDATE comments SET status='approved' WHERE id=?")->execute([$id]);
    } else {
        $pdo->prepare("DELETE FROM comments WHERE id=?")->execute([$id]);
    }

    flash('success', 'Comment moderation updated.');
    redirect('admin/comments.php');
}

$comments = $pdo->query("SELECT c.*,u.name,p.title FROM comments c JOIN users u ON u.id=c.user_id JOIN posts p ON p.id=c.post_id ORDER BY c.created_at DESC")->fetchAll();
$pageTitle = 'Moderate comments';
require __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title mb-4">Comment moderation</h1>

<div class="panel p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Comment</th>
                    <th>Author</th>
                    <th>Post</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($comments as $c): ?>
                    <tr>
                        <td><?= e(excerpt($c['body'], 100)) ?></td>
                        <td><?= e($c['name']) ?></td>
                        <td><?= e($c['title']) ?></td>
                        <td><?= e($c['status']) ?></td>
                        <td>
                            <div class="d-flex gap-1">
                                <?php if ($c['status'] !== 'approved'): ?>
                                    <form method="post">
                                        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                        <input type="hidden" name="action" value="approve">
                                        <button class="btn btn-sm btn-outline-success">Approve</button>
                                    </form>
                                <?php endif; ?>

                                <form method="post" onsubmit="return confirm('Delete comment?')">
                                    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$comments): ?>
                    <tr>
                        <td colspan="5" class="text-center muted">No comments yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>