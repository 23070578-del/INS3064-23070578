
<?php
session_start();
require_once 'config.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Get search keyword
$search = trim($_GET['search'] ?? '');

// Allow only approved sorting columns
$allowedSorts = ['name', 'email', 'phone', 'group_name', 'created_at'];
$sort = $_GET['sort'] ?? 'created_at';

if (!in_array($sort, $allowedSorts, true)) {
    $sort = 'created_at';
}

$direction = strtoupper($_GET['direction'] ?? 'DESC');
if (!in_array($direction, ['ASC', 'DESC'], true)) {
    $direction = 'DESC';
}

// Search contacts using prepared statements
$sql = "SELECT * FROM contacts";
$params = [];

if ($search !== '') {
    $sql .= " WHERE name LIKE :search_name OR email LIKE :search_email";
    $params['search_name'] = "%$search%";
    $params['search_email'] = "%$search%";
}

$sql .= " ORDER BY $sort $direction";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$contacts = $stmt->fetchAll();

// Count total contacts
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM contacts");
$countStmt->execute();
$total = (int)$countStmt->fetchColumn();
// Get one-time flash message
$message = $_SESSION['message'] ?? '';
$messageType = $_SESSION['message_type'] ?? 'success';

unset($_SESSION['message'], $_SESSION['message_type']);

function sortLink($column, $label, $sort, $direction, $search) {
    $nextDirection = ($sort === $column && $direction === 'ASC') ? 'DESC' : 'ASC';

    $url = '?' . http_build_query([
        'sort' => $column,
        'direction' => $nextDirection,
        'search' => $search
    ]);

    return '<a href="' . e($url) . '">' . e($label) . '</a>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <header class="page-header">
        <div>
            <h1>Contact Manager</h1>
            <p>Manage your personal and professional contacts.</p>
        </div>
        <a href="add.php" class="btn btn-primary">+ Add New Contact</a>
    </header>

    <?php if ($message): ?>
        <div class="flash <?= e($messageType) ?>">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <section class="stats-card">
        <div>
            <span class="stats-label">Total Contacts</span>
            <h2><?= $total ?></h2>
        </div>
        <div class="stats-icon">👥</div>
    </section>

    <section class="content-card">
        <div class="section-heading">
            <div>
                <h2>All Contacts</h2>
                <p>Search and manage your contact list.</p>
            </div>
        </div>

        <form method="GET" action="index.php" class="search-form">
            <input
                type="text"
                name="search"
                placeholder="Search by name or email..."
                value="<?= e($search) ?>"
            >
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="index.php" class="btn btn-light">Reset</a>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th><?= sortLink('name', 'Name', $sort, $direction, $search) ?></th>
                        <th><?= sortLink('email', 'Email', $sort, $direction, $search) ?></th>
                        <th><?= sortLink('phone', 'Phone', $sort, $direction, $search) ?></th>
                        <th><?= sortLink('group_name', 'Group', $sort, $direction, $search) ?></th>
                        <th><?= sortLink('created_at', 'Created At', $sort, $direction, $search) ?></th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($contacts) > 0): ?>
                        <?php foreach ($contacts as $contact): ?>
                            <tr>
                                <td class="contact-name"><?= e($contact['name']) ?></td>
                                <td><?= e($contact['email']) ?></td>
                                <td><?= e($contact['phone']) ?></td>
                                <td>
                                    <span class="group-badge">
                                        <?= e($contact['group_name']) ?>
                                    </span>
                                </td>
                                <td><?= e($contact['created_at']) ?></td>
                                <td class="actions">
                                    <a href="edit.php?id=<?= (int)$contact['id'] ?>" class="action-edit">Edit</a>
                                    <a href="delete.php?id=<?= (int)$contact['id'] ?>" class="action-delete">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="empty-state">
                                No contacts found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="table-footer">
            Showing <?= count($contacts) ?> contact(s)
            <?php if ($search !== ''): ?>
                for "<?= e($search) ?>"
            <?php endif; ?>
        </p>
    </section>

    <footer class="page-footer">
        Contact Manager | Homework 10
    </footer>
</div>

</body>
</html>
