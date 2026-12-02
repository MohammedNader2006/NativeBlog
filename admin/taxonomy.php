<?php

require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $type = $_POST['type'] === 'tag' ? 'tags' : 'categories';

    if ($name !== '') {
        try {
            $pdo->prepare("INSERT INTO $type(name,slug) VALUES(?,?)")->execute([$name, strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-'))]);
            flash('success', 'Item added.');
        } catch (PDOException $e) {
            flash('error', 'This name already exists.');
        }
    }

    redirect('admin/taxonomy.php');
}

$cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$tags = $pdo->query("SELECT * FROM tags ORDER BY name")->fetchAll();

$pageTitle = 'Categories & tags';
require __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title mb-4">Categories & tags</h1>

<div class="row g-4">
    <div class="col-md-6">
        <div class="panel p-4">
            <h3 class="h5 fw-bold">Add category</h3>

            <form method="post" class="d-flex gap-2 mb-3">
                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                <input type="hidden" name="type" value="category">
                <input class="form-control" name="name" placeholder="Category name" required>
                <button class="btn btn-primary">Add</button>
            </form>

            <?php foreach ($cats as $c): ?>
                <span class="tag me-1 mb-2"><?= e($c['name']) ?></span>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="panel p-4">
            <h3 class="h5 fw-bold">Add tag</h3>

            <form method="post" class="d-flex gap-2 mb-3">
                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                <input type="hidden" name="type" value="tag">
                <input class="form-control" name="name" placeholder="Tag name" required>
                <button class="btn btn-primary">Add</button>
            </form>

            <?php foreach ($tags as $t): ?>
                <span class="tag me-1 mb-2">#<?= e($t['name']) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>