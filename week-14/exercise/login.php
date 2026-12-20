<?php

declare(strict_types=1);
require_once __DIR__ . '/config.php';

if (isAuthenticated()) {
    header('Location: dashboard.php', true, 302);
    exit;
}

$username = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        ? $_POST['csrf_token'] : '';
    if (!validateCSRFToken($token)) {
        http_response_code(403);
        exit('Invalid or expired form session.');
    }

    $username = trim(isset($_POST['username']) && is_string($_POST['username']) ? $_POST['username'] : '');
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    $statement = $pdo->prepare(
        'SELECT id, username, email, password_hash FROM users WHERE username = :username LIMIT 1'
    );
    $statement->execute(['username' => $username]);
    $user = $statement->fetch();

    if ($username === '' || $password === '' || $user === false
        || !password_verify($password, (string) $user['password_hash'])) {
        $message = 'Invalid username or password.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = (string) $user['username'];
        $_SESSION['email'] = (string) $user['email'];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header('Location: dashboard.php', true, 302);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login</title><link rel="stylesheet" href="style.css"></head>
<body>
<main class="container">
    <h1>Secure login</h1>
    <?php if ($message !== ''): ?>
        <p class="message error"><?= e($message) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(getCSRFToken()) ?>">
        <label>Username<input name="username" value="<?= e($username) ?>" required></label>
        <label>Password<input name="password" type="password" required></label>
        <button type="submit">Login</button>
    </form>
    <p><a href="register.php">Create an account</a></p>
</main>
</body>
</html>
