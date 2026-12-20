<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
requireLogin();

$findUser = $pdo->prepare(
    'SELECT username, email, role, created_at
     FROM users
     WHERE id = :id'
);
$findUser->execute(['id' => (int) $_SESSION['user_id']]);
$user = $findUser->fetch();
if ($user === false) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php', true, 303);
    exit;
}

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">Account overview</p>
    <h1>Welcome, <?= h($user['username']) ?>!</h1>
    <p>Your Exercise 13 account dashboard.</p>
</section>

<section class="summary-grid">
    <article class="card summary-card">
        <span class="summary-label">Username</span>
        <strong><?= h($user['username']) ?></strong>
    </article>
    <article class="card summary-card">
        <span class="summary-label">Account role</span>
        <strong class="role-badge role-badge--<?= h($user['role']) ?>"><?= h(ucfirst($user['role'])) ?></strong>
    </article>
    <article class="card summary-card">
        <span class="summary-label">Email</span>
        <strong class="summary-value"><?= h($user['email']) ?></strong>
    </article>
    <article class="card summary-card">
        <span class="summary-label">Member since</span>
        <strong class="summary-value"><?= h($user['created_at']) ?></strong>
    </article>
</section>

<section class="card welcome-card">
    <h2>Your account</h2>
    <p>You are signed in as <strong><?= h($user['username']) ?></strong> with the
        <strong><?= h($user['role']) ?></strong> role.</p>
    <?php if ($user['role'] === 'admin'): ?>
        <a class="button button--primary" href="admin_dashboard.php">Open Admin Panel</a>
    <?php else: ?>
        <p class="user-note">This page shows your account information only.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
