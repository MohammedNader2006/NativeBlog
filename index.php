<?php

require_once __DIR__ . '/includes/functions.php';

$search = trim($_GET['q'] ?? '');
$category = (int)($_GET['category'] ?? 0);
$tag = (int)($_GET['tag'] ?? 0);

$sql = "SELECT p.*,u.name author,c.name category FROM posts p JOIN users u ON u.id=p.user_id LEFT JOIN categories c ON c.id=p.category_id WHERE p.status='published'";
$args = [];

if ($search !== '') {
    $sql .= " AND (p.title LIKE ? OR p.content LIKE ?)";
    $args[] = "%$search%";
    $args[] = "%$search%";
}

if ($category) {
    $sql .= " AND p.category_id=?";
    $args[] = $category;
}

if ($tag) {
    $sql .= " AND EXISTS(SELECT 1 FROM post_tags pt WHERE pt.post_id=p.id AND pt.tag_id=?)";
    $args[] = $tag;
}

$sql .= " ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($args);
$posts = $stmt->fetchAll();

$categories = $pdo->query("SELECT id,name FROM categories ORDER BY name")->fetchAll();

$pageTitle = 'Explore stories';
require __DIR__ . '/includes/header.php';
?>

<section class="hero mb-5">
    <div class="eyebrow mb-3">A space for curious minds</div>

    <h1>
        Stories, ideas & perspectives that matter.
    </h1>

    <?php if (is_logged_in()): ?>
        <a class="btn btn-light px-4" href="<?= BASE_URL ?>
    /user/post-create.php">Write Your Post <i class="bi bi-arrow-up-right"></i></a>
    <?php else: ?>
        <a class="btn btn-light px-4" href="<?= BASE_URL ?>/auth/register.php">Join the community <i class="bi bi-arrow-up-right">

        </i></a>
    <?php endif; ?>
</section>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <div class="eyebrow">The journal</div>
        <h2 class="page-title mb-0">Latest stories</h2>
    </div>

    <form class="d-flex gap-2" method="get">
        <input class="form-control" name="q" placeholder="Search articles..." value="<?= e($search) ?>">
        <button class="btn btn-primary"><i class="bi bi-search"></i></button>
    </form>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a class="tag" href="index.php">All stories</a>

    <?php foreach ($categories as $c): ?>
        <a class="tag" href="?category=<?= $c['id'] ?>">
            <?= e($c['name']) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <?php foreach ($posts as $p): $tags = $pdo->prepare("SELECT t.name,t.id FROM tags t JOIN post_tags pt ON pt.tag_id=t.id WHERE pt.post_id=?"); $tags->execute([$p['id']]); ?>

        <div class="col-lg-4 col-md-6">
            <article class="post-card">
                <div class="post-cover"></div>

                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="tag">
                            <?= e($p['category'] ?? 'Uncategorized') ?>
                        </span>

                        <small class="muted"><?= date('M j, Y', strtotime($p['created_at'])) ?>
                        </small>
                    </div>

                    <h3><?= e($p['title']) ?></h3>

                    <p class="muted mt-2"><?= e(excerpt($p['content'])) ?></p>

                    <div class="d-flex flex-wrap gap-1 mb-3">
                        <?php foreach ($tags as $t): ?>
                            <a class="tag" href="?tag=<?= $t['id'] ?>">#<?= e($t['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <small class="muted">By <?= e($p['author']) ?>
                        </small>

                        <a href="post.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">Read story <i class="bi bi-arrow-right">

                            </i>
                        </a>
                    </div>
                </div>
            </article>
        </div>

    <?php endforeach; ?>

    <?php if (!$posts): ?>
        <div class="col-12">
            <div class="panel p-5 text-center">
                <h4>No stories found</h4>
                <p class="muted mb-0">Try another search or category.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>