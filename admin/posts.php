<?php

require_once __DIR__ . '/../includes/functions.php';
require_admin();

// تغيير حالة أي مقال (Publish / Draft)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $id     = (int)($_POST['id'] ?? 0);
    $status = ($_POST['status'] ?? '') === 'published' ? 'published' : 'draft';

    $stmt = $pdo->prepare("UPDATE posts SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);

    flash('success', $status === 'published' ? 'Post published.' : 'Post moved to drafts.');
    redirect('admin/posts.php');
}

$posts = $pdo->query("SELECT p.*,u.name author,c.name category FROM posts p JOIN users u ON u.id=p.user_id LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.created_at DESC")->fetchAll();

$pageTitle = 'Manage posts';
require __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="eyebrow">Administration</div>
        <h1 class="page-title">All posts</h1>
    </div>

    <a class="btn btn-primary" href="<?= BASE_URL ?>/user/post-create.php">Create post</a>
</div>

<div class="panel p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($posts as $p): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($p['title']) ?></td>
                        <td><?= e($p['author']) ?></td>
                        <td><?= e($p['category'] ?? '—') ?></td>
                        <td><?= e($p['status']) ?></td>
                        <td class="text-nowrap">

                            <form class="d-inline" method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input type="hidden" name="id" value="<?= $p['id'] ?>">
    <input type="hidden" name="status" value="<?= $p['status'] === 'published' ? 'draft' : 'published' ?>">
    <button class="btn btn-sm btn-outline-secondary">
        <?= $p['status'] === 'published' ? 'Unpublish' : 'Publish' ?>
    </button>
</form>

                            <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/user/post-edit.php?id=<?= $p['id'] ?>">Edit</a>


                            <form class="d-inline" method="post" action="<?= BASE_URL ?>/user/post-delete.php" onsubmit="return confirm('Delete this post permanently?')">
                                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$posts): ?>
                    <tr>
                        <td colspan="5" class="text-center muted">No posts found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>