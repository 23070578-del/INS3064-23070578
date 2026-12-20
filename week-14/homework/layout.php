<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$flashType = is_array($flash) && ($flash['type'] ?? '') === 'error' ? 'error' : 'success';
$activeRoute = isset($_GET['route']) && is_string($_GET['route']) ? $_GET['route'] : 'categories';
$currentUser = isset($currentUser) && is_array($currentUser)
    ? $currentUser
    : (
        isset($_SESSION['user_id'], $_SESSION['username'])
        && is_string($_SESSION['username'])
            ? ['id' => (int) $_SESSION['user_id'], 'username' => $_SESSION['username']]
            : null
    );
$csrfToken = isset($csrfToken) && is_string($csrfToken)
    ? $csrfToken
    : (is_string($_SESSION['csrf_token'] ?? null) ? $_SESSION['csrf_token'] : '');
$pageTitle = isset($pageTitle) && is_string($pageTitle)
    ? $pageTitle . ' | Homework 15'
    : 'Product Management | Homework 15';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $escape($pageTitle) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="index.php" aria-label="Product Management home">
                <span class="brand-mark" aria-hidden="true">PM</span>
                <span class="brand-name">Product<span>Management</span></span>
            </a>

            <?php if ($currentUser !== null): ?>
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
            <?php else: ?>
                <p class="nav-label">Account</p>
                <nav class="primary-nav" aria-label="Account navigation">
                    <a class="nav-item <?= $activeRoute === 'auth' && ($_GET['action'] ?? 'login') !== 'register' ? 'nav-item--active' : '' ?>"
                       href="index.php?route=auth&amp;action=login">
                        <span class="nav-icon" aria-hidden="true">L</span>
                        <span>Login</span>
                    </a>
                    <a class="nav-item <?= $activeRoute === 'auth' && ($_GET['action'] ?? '') === 'register' ? 'nav-item--active' : '' ?>"
                       href="index.php?route=auth&amp;action=register">
                        <span class="nav-icon" aria-hidden="true">R</span>
                        <span>Register</span>
                    </a>
                </nav>
            <?php endif; ?>

            <div class="sidebar-footer">
                <span class="status-indicator" aria-hidden="true"></span>
                <span>INS3064 · Homework 15</span>
            </div>
        </aside>

        <div class="main-panel">
            <header class="topbar">
                <span class="topbar-label">Administration</span>
                <?php if ($currentUser !== null): ?>
                    <?php $avatarLetter = strtoupper(substr((string) $currentUser['username'], 0, 1)); ?>
                    <div class="account-actions">
                        <span class="topbar-user">
                            <span class="avatar" aria-hidden="true"><?= $escape($avatarLetter) ?></span>
                            <span><?= $escape($currentUser['username']) ?></span>
                        </span>
                        <a class="account-link" href="index.php?route=user&amp;action=profile">Profile</a>
                        <a class="account-link" href="index.php?route=user&amp;action=change-password">Change Password</a>
                        <form method="post" action="index.php?route=user&amp;action=logout">
                            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                            <button class="account-link account-logout" type="submit">Logout</button>
                        </form>
                    </div>
                <?php else: ?>
                    <a class="account-link" href="index.php?route=auth&amp;action=login">Sign in</a>
                <?php endif; ?>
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
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="js/app.js"></script>
</body>
</html>
