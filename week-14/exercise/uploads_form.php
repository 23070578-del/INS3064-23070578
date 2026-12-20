<?php

declare(strict_types=1);
require_once __DIR__ . '/config.php';
requireAuthentication();

$message = isset($_SESSION['upload_message']) && is_string($_SESSION['upload_message'])
    ? $_SESSION['upload_message'] : '';
$messageType = isset($_SESSION['upload_message_type']) && $_SESSION['upload_message_type'] === 'error'
    ? 'error' : 'success';
unset($_SESSION['upload_message'], $_SESSION['upload_message_type']);
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Secure uploads</title><link rel="stylesheet" href="style.css"></head>
<body>
<main class="container">
    <h1>Product image upload</h1>
    <?php if ($message !== ''): ?>
        <p class="message <?= e($messageType) ?>"><?= e($message) ?></p>
    <?php endif; ?>
    <form method="post" action="uploads_handler.php" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(getCSRFToken()) ?>">
        <label>Product image
            <input type="file" name="product_image" accept="image/jpeg,image/png,image/gif,image/webp" required>
        </label>
        <button type="submit">Upload image</button>
    </form>
    <p><a href="dashboard.php">Back to dashboard</a></p>
</main>
</body>
</html>
