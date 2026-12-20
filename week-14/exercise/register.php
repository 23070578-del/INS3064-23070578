<?php

declare(strict_types=1);
require_once __DIR__ . '/config.php';

$values = ['username' => '', 'email' => ''];
$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        ? $_POST['csrf_token'] : '';
    if (!validateCSRFToken($token)) {
        http_response_code(403);
        exit('Invalid or expired form session.');
    }

    $username = trim(isset($_POST['username']) && is_string($_POST['username']) ? $_POST['username'] : '');
    $email = strtolower(trim(isset($_POST['email']) && is_string($_POST['email']) ? $_POST['email'] : ''));
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $confirmPassword = isset($_POST['confirm_password']) && is_string($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    $values = ['username' => $username, 'email' => $email];

    if ($username === '' || $email === '' || $password === '' || $confirmPassword === '') {
        $message = 'Please complete every field.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'error';
    } elseif (strlen($username) > 50) {
        $message = 'Username must be 50 characters or fewer.';
        $messageType = 'error';
    } elseif (strlen($password) < 8) {
        $message = 'Password must be at least 8 characters.';
        $messageType = 'error';
    } elseif ($password !== $confirmPassword) {
        $message = 'Passwords do not match.';
        $messageType = 'error';
    } else {
        $statement = $pdo->prepare('SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1');
        $statement->execute(['username' => $username, 'email' => $email]);
        if ($statement->fetch() !== false) {
            $message = 'That username or email is already registered.';
            $messageType = 'error';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $statement = $pdo->prepare(
                'INSERT INTO users (username, email, password_hash) VALUES (:username, :email, :password_hash)'
            );
            $statement->execute([
                'username' => $username,
                'email' => $email,
                'password_hash' => $passwordHash,
            ]);
            $message = 'Registration successful. You can now log in.';
            $values = ['username' => '', 'email' => ''];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Register</title><link rel="stylesheet" href="style.css"></head>
<body>
<main class="container">
    <h1>Create an account</h1>
    <?php if ($message !== ''): ?>
        <p class="message <?= e($messageType) ?>"><?= e($message) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(getCSRFToken()) ?>">
        <label>Username<input name="username" value="<?= e($values['username']) ?>" required maxlength="50"></label>
        <label>Email<input name="email" type="email" value="<?= e($values['email']) ?>" required maxlength="254"></label>
        <label>Password<input name="password" type="password" required minlength="8"></label>
        <label>Confirm password<input name="confirm_password" type="password" required minlength="8"></label>
        <button type="submit">Register</button>
    </form>
    <p><a href="login.php">Back to login</a></p>
</main>
</body>
</html>
