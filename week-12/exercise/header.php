<?php
$flash = consume_flash();
$pageTitle = isset($pageTitle) && is_string($pageTitle) ? $pageTitle : 'Product Manager';
$activePage = isset($activePage) && is_string($activePage) ? $activePage : 'products';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Exercise 12 Product Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-shell">
        <header class="site-header">
            <a class="brand" href="index.php">
                <span class="brand-mark" aria-hidden="true">PM</span>
                <span>Product Manager<small>INS3064 · Exercise 12</small></span>
            </a>
            <nav class="main-nav" aria-label="Main navigation">
                <a class="<?= $activePage === 'dashboard' ? 'active' : '' ?>"
                   href="dashboard.php" <?= $activePage === 'dashboard' ? 'aria-current="page"' : '' ?>>Dashboard</a>
                <a class="<?= $activePage === 'products' ? 'active' : '' ?>"
                   href="index.php" <?= $activePage === 'products' ? 'aria-current="page"' : '' ?>>Products</a>
                <a class="nav-add" href="create.php">Add Product</a>
            </nav>
        </header>

        <main class="main-content">
            <?php if (is_array($flash) && isset($flash['message'])): ?>
                <?php $flashType = ($flash['type'] ?? '') === 'error' ? 'error' : 'success'; ?>
                <div class="flash flash--<?= e($flashType) ?>"
                     role="<?= $flashType === 'error' ? 'alert' : 'status' ?>">
                    <span class="flash-symbol" aria-hidden="true"><?= $flashType === 'error' ? '!' : '✓' ?></span>
                    <p><?= e($flash['message']) ?></p>
                </div>
            <?php endif; ?>
