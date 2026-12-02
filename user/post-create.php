<?php

require_once __DIR__ . '/../includes/functions.php';
require_login();
$error = '';
$cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$allTags = $pdo->query("SELECT * FROM tags ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $cat = (int)($_POST['category_id'] ?? 0);
    $status = $_POST['status'] === 'published' ? 'published' : 'draft';

    if ($title === '' || $content === '') {
        $error = 'Title and content are required.';
    } else {
        $q = $pdo->prepare("INSERT INTO posts(user_id,category_id,title,content,status) VALUES(?,?,?,?,?)");
        $q->execute([current_user()['id'], $cat ?: null, $title, $content, $status]);
        $pid = (int)$pdo->lastInsertId();

        foreach (array_unique(array_map('intval', $_POST['tags'] ?? [])) as $tid) {
            $pdo->prepare("INSERT IGNORE INTO post_tags(post_id,tag_id) VALUES(?,?)")->execute([$pid, $tid]);
        }

        flash('success', 'Post created.');
        redirect('user/dashboard.php');
    }
}

$pageTitle = 'Write a post';
require __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="page-title mb-4">Write a new story</h1>

        <div class="panel p-4">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

                <label class="form-label">Post title</label>
                <input class="form-control mb-3" name="title" required maxlength="220">

                <label class="form-label">Content</label>
                <textarea class="form-control mb-3" name="content" rows="13" required placeholder="Start writing..."></textarea>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" name="category_id">
                            <option value="">No category</option>

                            <?php foreach ($cats as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tags</label>
                        <select class="form-select" name="tags[]" multiple>
                            <?php foreach ($allTags as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= e($t['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="muted">Hold Ctrl/Cmd to select multiple.</small>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary" name="status" value="published">Publish</button>
                    <button class="btn btn-outline-secondary" name="status" value="draft">Save draft</button>
                    <a href="dashboard.php" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>