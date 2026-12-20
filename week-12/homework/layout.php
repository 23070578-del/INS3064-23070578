<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$flashType = is_array($flash) && ($flash['type'] ?? '') === 'error' ? 'error' : 'success';
$activeRoute = isset($_GET['route']) && is_string($_GET['route']) ? $_GET['route'] : 'categories';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management | Homework 12</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="index.php" aria-label="Product Management home">
                <span class="brand-mark" aria-hidden="true">PM</span>
                <span class="brand-name">Product<span>Management</span></span>
            </a>

            <p class="nav-label">Workspace</p>
            <nav class="primary-nav" aria-label="Main navigation">
                <a class="nav-item <?= $activeRoute === 'dashboard' ? 'nav-item--active' : '' ?>"
                   href="index.php?route=dashboard" <?= $activeRoute === 'dashboard' ? 'aria-current="page"' : '' ?>>
                    <span class="nav-icon" aria-hidden="true">D</span>
                    <span>Dashboard</span>
                </a>
                <a class="nav-item <?= $activeRoute === 'categories' ? 'nav-item--active' : '' ?>"
                   href="index.php?route=categories" <?= $activeRoute === 'categories' ? 'aria-current="page"' : '' ?>>
                    <span class="nav-icon" aria-hidden="true">C</span>
                    <span>Categories</span>
                </a>
                <a class="nav-item <?= $activeRoute === 'products' ? 'nav-item--active' : '' ?>"
                   href="index.php?route=products" <?= $activeRoute === 'products' ? 'aria-current="page"' : '' ?>>
                    <span class="nav-icon" aria-hidden="true">P</span>
                    <span>Products</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <span class="status-indicator" aria-hidden="true"></span>
                <span>INS3064 · Homework 12</span>
            </div>
        </aside>

        <div class="main-panel">
            <header class="topbar">
                <span class="topbar-label">Administration</span>
                <span class="topbar-user">
                    <span class="avatar" aria-hidden="true">A</span>
                    <span>Admin</span>
                </span>
            </header>

            <main class="main-content">
                <?php if (is_array($flash) && isset($flash['message'])): ?>
                    <div class="flash flash--<?= $escape($flashType) ?>"
                         role="<?= $flashType === 'error' ? 'alert' : 'status' ?>">
                        <span class="flash-icon" aria-hidden="true">
                            <?= $flashType === 'error' ? '!' : '✓' ?>
                        </span>
                        <p><?= $escape($flash['message']) ?></p>
                    </div>
                <?php endif; ?>

                <?= $content ?>
            </main>
        </div>
    </div>
</body>
</html>
