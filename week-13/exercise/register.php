<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php', true, 303);
    exit;
}

$values = ['username' => '', 'email' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken('register.php');
    $username = trim(isset($_POST['username']) && is_string($_POST['username']) ? $_POST['username'] : '');
    $email = trim(isset($_POST['email']) && is_string($_POST['email']) ? $_POST['email'] : '');
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $confirmation = isset($_POST['confirm_password']) && is_string($_POST['confirm_password'])
        ? $_POST['confirm_password']
        : '';
    $values = ['username' => $username, 'email' => $email];

    if ($username === '' || $email === '' || $password === '' || $confirmation === '') {
        $errors[] = 'Complete every field.';
    }
    if ($username !== '' && !preg_match('/\A[A-Za-z0-9_]{3,30}\z/', $username)) {
        $errors[] = 'Username must be 3–30 characters using only letters, numbers, and underscores.';
    }
    if ($email !== '' && (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 254)) {
        $errors[] = 'Enter a valid email address.';
    }
    if ($password !== '' && character_length($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }
    if ($password !== $confirmation) {
        $errors[] = 'Passwords do not match.';
    }

    $findDuplicate = $pdo->prepare(
        'SELECT username, email
         FROM users
         WHERE username = :username OR email = :email'
    );
    $findDuplicate->execute([
        'username' => $username,
        'email' => $email,
    ]);
    foreach ($findDuplicate->fetchAll() as $existingUser) {
        if (strcasecmp((string) $existingUser['username'], $username) === 0) {
            $errors[] = 'That username is already registered.';
        }
        if (strcasecmp((string) $existingUser['email'], $email) === 0) {
            $errors[] = 'That email address is already registered.';
        }
    }

    if ($errors === []) {
        try {
            $insertUser = $pdo->prepare(
                'INSERT INTO users (username, email, password_hash, role)
                 VALUES (:username, :email, :password_hash, :role)'
            );
            $insertUser->execute([
                'username' => $username,
                'email' => $email,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'user',
            ]);
        } catch (PDOException $exception) {
            error_log('Exercise 13 registration failed: ' . $exception->getMessage());
            $errors[] = 'The username or email is already in use. Please try another.';
        }
    }

    if ($errors === []) {
        setFlash('success', 'Registration successful. You can now log in.');
        header('Location: login.php', true, 303);
        exit;
    }
}

function character_length(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    $length = preg_match_all('/./us', $value);

    return $length === false ? strlen($value) : $length;
}

$pageTitle = 'Register';
$activePage = 'register';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">Create your account</p>
    <h1>Register</h1>
    <p>Use a unique username and a valid email address to get started.</p>
</section>

<section class="card form-card">
    <?php if ($errors !== []): ?>
        <div class="validation-errors" role="alert">
            <?php foreach (array_unique($errors) as $error): ?>
                <p><?= h($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <form method="post" action="register.php" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
        <label for="username">Username
            <input id="username" name="username" type="text" minlength="3" maxlength="30"
                   pattern="[A-Za-z0-9_]{3,30}" autocomplete="username"
                   value="<?= h($values['username']) ?>" required>
        </label>
        <label for="email">Email
            <input id="email" name="email" type="email" maxlength="254" autocomplete="email"
                   value="<?= h($values['email']) ?>" required>
        </label>
        <label for="password">Password
            <input id="password" name="password" type="password" minlength="6"
                   autocomplete="new-password" required>
        </label>
        <label for="confirm_password">Confirm Password
            <input id="confirm_password" name="confirm_password" type="password" minlength="6"
                   autocomplete="new-password" required>
        </label>
        <button class="button button--primary" type="submit">Create Account</button>
    </form>
    <p class="form-note">Already registered? <a href="login.php">Log in</a>.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
