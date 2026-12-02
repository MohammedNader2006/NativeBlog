<?php

require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);

$s = $pdo->prepare("SELECT p.*,u.name author,c.name category FROM posts p JOIN users u ON u.id=p.user_id LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=? AND p.status='published'");
$s->execute([$id]);
$post = $s->fetch();

if (!$post) {
    http_response_code(404);
    exit('Post not found');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    verify_csrf();
    $body = trim($_POST['body'] ?? '');

    if ($body !== '') {
        $q = $pdo->prepare("INSERT INTO comments(post_id,user_id,body) VALUES(?,?,?)");
        $q->execute([$id, current_user()['id'], $body]);
        flash('success', 'Your comment was added.');
    }

    redirect('post.php?id=' . $id);
}

$comments = $pdo->prepare("SELECT c.*,u.name FROM comments c JOIN users u ON u.id=c.user_id WHERE c.post_id=? AND c.status='approved' ORDER BY c.created_at DESC");
$comments->execute([$id]);
$comments = $comments->fetchAll();

$pageTitle = $post['title'];
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <a href="index.php" class="text-decoration-none muted"><i class="bi bi-arrow-left"></i> Back to stories</a>

        <article class="panel p-4 p-md-5 mt-3">
            <span class="tag"><?= e($post['category'] ?? 'Uncategorized') ?></span>
            <h1 class="page-title mt-3 mb-3"><?= e($post['title']) ?></h1>
            <div class="muted mb-4">By <strong><?= e($post['author']) ?></strong> · <?= date('F j, Y', strtotime($post['created_at'])) ?></div>
            <hr>
            <div class="post-content mt-4"><?= nl2br(e($post['content'])) ?></div>
        </article>

        <section class="panel p-4 mt-4">
            <h3 class="h5 fw-bold mb-3">Discussion (<?= count($comments) ?>)</h3>

            <?php if (is_logged_in()): ?>
                <form method="post" class="mb-4">
                    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                    <textarea class="form-control mb-2" name="body" rows="3" required maxlength="3000" placeholder="Share your thoughts..."></textarea>
                    <button class="btn btn-primary">Post comment</button>
                </form>
            <?php else: ?>
                <p class="muted"><a href="auth/login.php">Log in</a> to join the discussion.</p>
            <?php endif; ?>

            <?php foreach ($comments as $c): ?>
                <div class="comment">
                    <div class="fw-bold"><?= e($c['name']) ?> <small class="muted fw-normal">· <?= date('M j, Y', strtotime($c['created_at'])) ?></small></div>
                    <div class="mt-2"><?= nl2br(e($c['body'])) ?></div>
                </div>
            <?php endforeach; ?>
        </section>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>