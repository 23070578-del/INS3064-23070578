
<?php
session_start();
require_once 'config.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// When the confirmation form is submitted, use POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        die('Invalid contact ID. <a href="index.php">Go back</a>');
    }

    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = :id");
    $stmt->execute(['id' => $id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['message'] = 'Contact deleted successfully!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Contact not found.';
        $_SESSION['message_type'] = 'error';
    }

    header('Location: index.php');
    exit;
}

if (!$id || $id < 1) {
    die('Contact not found. <a href="index.php">Go back</a>');
}

$stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = :id");
$stmt->execute(['id' => $id]);
$contact = $stmt->fetch();

if (!$contact) {
    die('Contact not found. <a href="index.php">Go back</a>');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container form-container">
    <header class="page-header">
        <div>
            <h1>Delete Contact</h1>
            <p>Review the contact before deleting.</p>
        </div>
        <a href="index.php" class="btn btn-light">← Back to Contacts</a>
    </header>

    <section class="content-card">
        <div class="flash warning">
            Are you sure you want to delete this contact?
        </div>

        <div class="contact-details">
            <p><strong>Name:</strong> <?= e($contact['name']) ?></p>
            <p><strong>Email:</strong> <?= e($contact['email']) ?></p>
            <p><strong>Phone:</strong> <?= e($contact['phone']) ?></p>
            <p><strong>Group:</strong> <?= e($contact['group_name']) ?></p>
        </div>

        <form method="POST" action="delete.php">
            <input type="hidden" name="id" value="<?= (int)$contact['id'] ?>">

            <div class="form-actions">
                <button type="submit" class="btn btn-danger">
                    Yes, Delete Contact
                </button>
                <a href="index.php" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </section>
</div>

</body>
</html>
