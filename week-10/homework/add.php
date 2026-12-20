
<?php
session_start();
require_once 'config.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$groups = ['Family', 'Friends', 'Work', 'Other', 'General'];
$errors = [];

$name = '';
$email = '';
$phone = '';
$group = 'General';
$notes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $group = $_POST['group_name'] ?? 'General';
    $notes = trim($_POST['notes'] ?? '');

    if ($name === '') {
        $errors[] = 'Name is required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!in_array($group, $groups, true)) {
        $errors[] = 'Please select a valid group.';
    }

    // Check whether email already exists
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $check = $pdo->prepare(
            "SELECT id FROM contacts WHERE email = :email"
        );
        $check->execute(['email' => $email]);

        if ($check->fetch()) {
            $errors[] = 'This email address already exists.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO contacts (name, email, phone, group_name, notes)
             VALUES (:name, :email, :phone, :group_name, :notes)"
        );

        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'group_name' => $group,
            'notes' => $notes
        ]);

        $_SESSION['message'] = 'Contact added successfully!';
        $_SESSION['message_type'] = 'success';

        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container form-container">
    <header class="page-header">
        <div>
            <h1>Add New Contact</h1>
            <p>Enter the contact information below.</p>
        </div>
        <a href="index.php" class="btn btn-light">← Back to Contacts</a>
    </header>

    <section class="content-card">
        <?php if (!empty($errors)): ?>
            <div class="flash error">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="add.php">
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name"
                       value="<?= e($name) ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email"
                       value="<?= e($email) ?>" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone"
                       value="<?= e($phone) ?>">
            </div>

            <div class="form-group">
                <label for="group_name">Group</label>
                <select id="group_name" name="group_name">
                    <?php foreach ($groups as $item): ?>
                        <option value="<?= e($item) ?>"
                            <?= $group === $item ? 'selected' : '' ?>>
                            <?= e($item) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" rows="4"><?= e($notes) ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Contact</button>
                <a href="index.php" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </section>
</div>

</body>
</html>
