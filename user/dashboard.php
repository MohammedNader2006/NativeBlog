<?php

require_once __DIR__ . '/../includes/functions.php';
require_login();

// تغيير حالة المقال (
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $id     = (int)($_POST['id'] ?? 0);
    $status = ($_POST['status'] ?? '') === 'published' ? 'published' : 'draft';

    $stmt = $pdo->prepare("UPDATE posts SET status = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$status, $id, current_user()['id']]);

    flash('success', $status === 'published' ? 'Post published.' : 'Post moved to drafts.');
    redirect('user/dashboard.php');
}

//  مقالات اليوزر
$q = $pdo->prepare("SELECT p.*,c.name category FROM posts p LEFT JOIN categories c ON c.id=p.category_id WHERE p.user_id=? ORDER BY p.created_at DESC");
$q->execute([current_user()['id']]);
$posts = $q->fetchAll();

$pageTitle = 'My dashboard';
require __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <div class="eyebrow">Creator space</div>
        <h1 class="page-title">My Posts</h1>
        <p class="muted mb-0">Manage your stories and conversations.</p>
    </div>

    <a class="btn btn-primary" href="post-create.php"><i class="bi bi-plus-lg"></i> New post</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="muted">Total posts</div>
            <div class="stat-number"><?= count($posts) ?></div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="muted">Published</div>
            <div class="stat-number"><?= count(array_filter($posts, fn($p) => $p['status'] === 'published')) ?></div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="muted">Drafts</div>
            <div class="stat-number"><?= count(array_filter($posts, fn($p) => $p['status'] === 'draft')) ?></div>
        </div>
    </div>
</div>

<div class="panel p-3 p-md-4">
    <h3 class="h5 fw-bold mb-3">Your posts</h3>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($posts as $p): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($p['title']) ?></td>
                        <td><?= e($p['category'] ?? '—') ?></td>
                        <td><span class="badge text-bg-<?= $p['status'] === 'published' ? 'success' : 'secondary' ?>"><?= e($p['status']) ?></span></td>
                        <td><?= date('M j, Y', strtotime($p['created_at'])) ?></td>
                        <td class="text-nowrap">

                          <form class="d-inline" method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input type="hidden" name="id" value="<?= $p['id'] ?>">
    <input type="hidden" name="status" value="<?= $p['status'] === 'published' ? 'draft' : 'published' ?>">
    <button class="btn btn-sm btn-outline-secondary">
        <?= $p['status'] === 'published' ? 'Unpublish' : 'Publish' ?>
    </button>
</form>
                            <a class="btn btn-sm btn-outline-primary" href="post-edit.php?id=<?= $p['id'] ?>">Edit</a>

                            <form class="d-inline" method="post" action="post-delete.php" onsubmit="return confirm('Delete this post permanently?')">
                                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$posts): ?>
                    <tr>
                        <td colspan="5" class="text-center muted py-4">You haven't published anything yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>