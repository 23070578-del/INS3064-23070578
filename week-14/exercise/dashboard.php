<?php

declare(strict_types=1);
require_once __DIR__ . '/config.php';
requireAuthentication();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Dashboard</title><link rel="stylesheet" href="style.css"></head>
<body>
<main class="container">
    <h1>Dashboard</h1>
    <p>Welcome, <strong><?= e((string) $_SESSION['username']) ?></strong>.</p>
    <p>Email: <?= e((string) $_SESSION['email']) ?></p>
    <nav>
        <a href="uploads_form.php">Secure uploads</a>
        <a href="logout.php">Logout</a>
    </nav>
</main>
</body>
</html>
