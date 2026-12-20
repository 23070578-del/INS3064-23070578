<?php

require_once __DIR__ . '/../config.php';
$currentUser = isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role'])
    ? [
        'id' => (int) $_SESSION['user_id'],
        'username' => (string) $_SESSION['username'],
        'role' => (string) $_SESSION['role'],
    ]
    : null;
$flash = consumeFlash();
$pageTitle = isset($pageTitle) && is_string($pageTitle) ? $pageTitle : 'Auth App';
$activePage = isset($activePage) && is_string($activePage) ? $activePage : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?> | Exercise 13 Auth App</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="page-shell">
        <header class="site-header">
            <a class="brand" href="<?= $currentUser === null ? 'login.php' : 'dashboard.php' ?>">
                <span class="brand-mark" aria-hidden="true">A</span>
                <span>Auth App<small>INS3064 · Exercise 13</small></span>
            </a>
            <nav class="main-nav" aria-label="Main navigation">
                <?php if ($currentUser !== null): ?>
                    <a class="<?= $activePage === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
                    <?php if ($currentUser['role'] === 'admin'): ?>
                        <a class="<?= $activePage === 'admin' ? 'active' : '' ?>" href="admin_dashboard.php">Admin Panel</a>
                    <?php endif; ?>
                    <span class="nav-user">Hello, <?= h($currentUser['username']) ?></span>
                    <form method="post" action="logout.php">
                        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                        <button class="nav-logout" type="submit">Logout</button>
                    </form>
                <?php else: ?>
                    <a class="<?= $activePage === 'login' ? 'active' : '' ?>" href="login.php">Login</a>
                    <a class="<?= $activePage === 'register' ? 'active' : '' ?>" href="register.php">Register</a>
                <?php endif; ?>
            </nav>
        </header>

        <main class="main-content">
            <?php if (is_array($flash) && isset($flash['message'])): ?>
                <?php $flashType = ($flash['type'] ?? '') === 'error' ? 'error' : 'success'; ?>
                <div class="flash flash--<?= h($flashType) ?>"
                     role="<?= $flashType === 'error' ? 'alert' : 'status' ?>">
                    <p><?= h($flash['message']) ?></p>
                </div>
            <?php endif; ?>
