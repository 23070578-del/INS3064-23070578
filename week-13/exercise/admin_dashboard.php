<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken('admin_dashboard.php');
    $userId = filter_var(
        $_POST['user_id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );
    $role = isset($_POST['role']) && is_string($_POST['role']) ? $_POST['role'] : '';

    if ($userId === false || $userId === null || !in_array($role, ['user', 'admin'], true)) {
        setFlash('error', 'Choose a valid user and role.');
    } else {
        $findUser = $pdo->prepare('SELECT id FROM users WHERE id = :id');
        $findUser->execute(['id' => $userId]);
        if ($findUser->fetchColumn() === false) {
            setFlash('error', 'The selected user could not be found.');
        } else {
            try {
                $updateRole = $pdo->prepare(
                    'UPDATE users SET role = :role WHERE id = :id'
                );
                $updateRole->execute([
                    'role' => $role,
                    'id' => $userId,
                ]);
                setFlash('success', 'User role updated successfully.');
            } catch (PDOException $exception) {
                error_log('Exercise 13 role update failed: ' . $exception->getMessage());
                setFlash('error', 'The user role could not be updated. Please try again.');
            }
        }
    }

    header('Location: admin_dashboard.php', true, 303);
    exit;
}

$summaryQuery = $pdo->prepare(
    "SELECT COUNT(*) AS total_users,
            SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) AS total_admins
     FROM users"
);
$summaryQuery->execute();
$summary = $summaryQuery->fetch();

$usersQuery = $pdo->prepare(
    'SELECT id, username, email, role, created_at
     FROM users
     ORDER BY id ASC'
);
$usersQuery->execute();
$users = $usersQuery->fetchAll();

$pageTitle = 'Admin Panel';
$activePage = 'admin';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">Administration</p>
    <h1>Admin Panel</h1>
    <p>Review user accounts and manage their roles.</p>
</section>

<section class="summary-grid">
    <article class="card summary-card">
        <span class="summary-label">Total users</span>
        <strong><?= h($summary['total_users'] ?? 0) ?></strong>
    </article>
    <article class="card summary-card">
        <span class="summary-label">Total admins</span>
        <strong><?= h($summary['total_admins'] ?? 0) ?></strong>
    </article>
</section>

<section class="card table-card">
    <div class="section-heading">
        <div>
            <h2>Registered users</h2>
            <p>Password hashes are not included in this listing.</p>
        </div>
    </div>
    <?php if ($users === []): ?>
        <p class="empty-state">There are no registered users.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Registered</th>
                        <th>Update role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= h($user['username']) ?></td>
                            <td><?= h($user['email']) ?></td>
                            <td><span class="role-badge role-badge--<?= h($user['role']) ?>"><?= h(ucfirst($user['role'])) ?></span></td>
                            <td><?= h($user['created_at']) ?></td>
                            <td>
                                <form class="role-form" method="post" action="admin_dashboard.php">
                                    <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                                    <input type="hidden" name="user_id" value="<?= h($user['id']) ?>">
                                    <label class="visually-hidden" for="role-<?= h($user['id']) ?>">
                                        Role for <?= h($user['username']) ?>
                                    </label>
                                    <select id="role-<?= h($user['id']) ?>" name="role">
                                        <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                    </select>
                                    <button class="button button--small button--secondary" type="submit">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
