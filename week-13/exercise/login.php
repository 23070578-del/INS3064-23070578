<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php', true, 303);
    exit;
}

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken('login.php');
    $username = trim(isset($_POST['username']) && is_string($_POST['username']) ? $_POST['username'] : '');
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    $findUser = $pdo->prepare(
        'SELECT id, username, password_hash, role
         FROM users
         WHERE username = :username
         LIMIT 1'
    );
    $findUser->execute(['username' => $username]);
    $user = $findUser->fetch();

    if ($user === false || !password_verify($password, (string) $user['password_hash'])) {
        $error = 'Invalid username or password.';
    } else {
        session_regenerate_id(true);
        $remember = isset($_POST['remember_me'])
            && is_string($_POST['remember_me'])
            && $_POST['remember_me'] === '1';

        try {
            if ($remember) {
                issueRememberToken($pdo, (int) $user['id']);
            } else {
                clearCurrentRememberToken($pdo);
            }
        } catch (PDOException $exception) {
            error_log('Exercise 13 login session setup failed: ' . $exception->getMessage());
            $error = 'Login could not be completed. Please try again.';
        }

        if ($error === '') {
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = (string) $user['username'];
            $_SESSION['role'] = (string) $user['role'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            setFlash('success', 'Welcome, ' . (string) $user['username'] . '.');
            header('Location: dashboard.php', true, 303);
            exit;
        }
    }
}

$pageTitle = 'Login';
$activePage = 'login';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">INS3064 · Exercise 13</p>
    <h1>Welcome back</h1>
    <p>Log in to continue to your account dashboard.</p>
</section>

<section class="card form-card">
    <?php if ($error !== ''): ?>
        <div class="validation-errors" role="alert"><p><?= h($error) ?></p></div>
    <?php endif; ?>
    <form method="post" action="login.php" class="form-grid">
        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
        <label for="username">Username
            <input id="username" name="username" type="text" autocomplete="username"
                   value="<?= h($username) ?>" required autofocus>
        </label>
        <label for="password">Password
            <input id="password" name="password" type="password" autocomplete="current-password" required>
        </label>
        <label class="checkbox-label" for="remember_me">
            <input id="remember_me" name="remember_me" type="checkbox" value="1">
            <span>Remember me for 30 days</span>
        </label>
        <button class="button button--primary" type="submit">Login</button>
    </form>
    <p class="form-note">New here? <a href="register.php">Create an account</a>.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
