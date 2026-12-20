<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/core/SecurityHeaders.php';
SecurityHeaders::send();

try {
    require_once __DIR__ . '/../config/database.php';
    $message = 'Database connection successful.';
} catch (Throwable $exception) {
    $message = 'Database connection failed. Make sure MySQL is running and the database is available.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Test</title>
</head>
<body>
    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
</body>
</html>
