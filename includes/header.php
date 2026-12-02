<?php

require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/style.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark site-nav">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php"><span class="brand-mark">N</span> NexaBlog Posts</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>

            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto">

                    <?php if (is_logged_in()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/user/dashboard.php">My Posts</a></li>
                    <?php endif; ?>

                    <?php if (is_admin()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a></li>
                    <?php endif; ?>
                </ul>

                <div class="d-flex gap-2 align-items-center">
                    <?php if (is_logged_in()): ?>
                        <span class="text-white-50 small d-none d-md-inline">Hi, <?= e(current_user()['name']) ?></span>
                        <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/auth/logout.php">Log out</a>
                    <?php else: ?>
                        <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/auth/login.php">Log in</a>
                        <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/auth/register.php">Get started</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <?php if ($f = get_flash()): ?>
            <div class="alert alert-<?= e($f['type'] === 'error' ? 'danger' : $f['type']) ?> alert-dismissible fade show"><?= e($f['message']) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>