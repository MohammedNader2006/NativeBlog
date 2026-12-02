<?php

require_once __DIR__ . '/../includes/functions.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$q =$pdo->prepare(is_admin() ? "SELECT * FROM posts WHERE id=?" : "SELECT * FROM posts WHERE id=? AND user_id=?");
is_admin() ? $q->execute([$id]) : $q->execute([$id, current_user()['id']]);
$post =$q->fetch();

if (!$post) {
    http_response_code(404);
    exit('Post not found or access denied.');
}

$cats =$pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$tags =$pdo->query("SELECT * FROM tags ORDER BY name")->fetchAll();
$selected =$pdo->prepare("SELECT tag_id FROM post_tags WHERE post_id=?");
$selected->execute([$id]);$selected = array_column($selected->fetchAll(), 'tag_id');$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $status =$_POST['status'] === 'published' ? 'published' : 'draft';

    if (!$title || !$content) {$error = 'Title and content are required.';
    } else {
        $pdo->prepare("UPDATE posts SET title=?,content=?,category_id=?,status=?,updated_at=NOW() WHERE id=?" . (is_admin() ? "" : " AND user_id=?"))->execute(is_admin() ? [$title,$content, (int)($_POST['category_id'] ?? 0) ?: null,$status, $id] : [$title, $content, (int)($_POST['category_id'] ?? 0) ?: null, $status,$id, current_user()['id']]);
        $pdo->prepare("DELETE FROM post_tags WHERE post_id=?")->execute([$id]);

        foreach (array_unique(array_map('intval', $_POST['tags'] ?? [])) as $tid) {$pdo->prepare("INSERT IGNORE INTO post_tags(post_id,tag_id) VALUES(?,?)")->execute([$id,$tid]);
        }

        flash('success', 'Post updated.');
        redirect('user/dashboard.php');
    }
}

$pageTitle = 'Edit post';
require __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="page-title mb-4">Edit story</h1>

        <div class="panel p-4">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

                <label class="form-label">Title</label>
                <input class="form-control mb-3" name="title" required value="<?= e($_POST['title'] ?? $post['title']) ?>">

                <label class="form-label">Content</label>
                <textarea class="form-control mb-3" name="content" rows="13" required><?= e($_POST['content'] ?? $post['content']) ?></textarea>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" name="category_id">
                            <option value="">No category</option>

                            <?php foreach ($cats as$c): ?>
                                <option value="<?= $c['id'] ?>" <?= $c['id'] == $post['category_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tags</label>
                        <select class="form-