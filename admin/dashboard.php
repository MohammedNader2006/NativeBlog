<?php

require_once __DIR__ . '/../includes/functions.php';
require_admin();

$stats = [
    'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'posts' => $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn(),
    'comments' => $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn(),
    'pending' => $pdo->query("SELECT COUNT(*) FROM comments WHERE status='pending'")->fetchColumn()
];

$latest = $pdo->query("SELECT p.id,p.title,p.status,u.name FROM posts p JOIN users u ON u.id=p.user_id ORDER BY p.created_at DESC LIMIT 8")->fetchAll();

$pageTitle = 'Admin dashboard';
require __DIR__ . '/../includes/header.php';
?>

<div class="mb-4">
    <div class="eyebrow">Administration</div>
    <h1 class="page-title">Admin dashboard</h1>
    <p class="muted">Manage the community, content and taxonomy.</p>
</div>

<div class="row g-3 mb-4">
    <?php foreach (['users' => 'Users', 'posts' => 'Posts', 'comments' => 'Comments', 'pending' => 'Pending comments'] as $k => $label): ?>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="muted"><?= $label ?></div>
                <div class="stat-number"><?= $stats[$k] ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <a class="panel p-4 d-block text-decoration-none" href="posts.php">
            <i class="bi bi-file-earmark-text fs-3 text-primary"></i>
            <h5 class="mt-2">Manage posts</h5>
            <span class="muted">All published posts and drafts</span>
        </a>
    </div>

    <div class="col-md-3">
        <a class="panel p-4 d-block text-decoration-none" href="users.php">
            <i class="bi bi-people fs-3 text-primary"></i>
            <h5 class="mt-2">Manage users</h5>
            <span class="muted">Roles, status and accounts</span>
        </a>
    </div>

    <div class="col-md-3">
        <a class="panel p-4 d-block text-decoration-none" href="taxonomy.php">
            <i class="bi bi-tags fs-3 text-primary"></i>
            <h5 class="mt-2">Categories & tags</h5>
            <span class="muted">Organize the blog</span>
        </a>
    </div>

    <div class="col-md-3">
        <a class="panel p-4 d-block text-decoration-none" href="comments.php">
            <i class="bi bi-chat-left-text fs-3 text-primary"></i>
            <h5 class="mt-2">Moderate comments</h5>
            <span class="muted">Approve or remove comments</span>
        </a>
    </div>
</div>

<div class="panel p-4">
    <h3 class="h5 fw-bold">Recent posts</h3>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Post</th>
                    <th>Author</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($latest as $p): ?>
                    <tr>
                        <td><?= e($p['title']) ?></td>
                        <td><?= e($p['name']) ?></td>
                        <td><?= e($p['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>