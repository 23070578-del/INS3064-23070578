<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setFlash('error', 'Use the Logout button to sign out.');
    header('Location: dashboard.php', true, 303);
    exit;
}

verifyCsrfToken('dashboard.php');
$rememberTokensCleared = true;
try {
    $deleteTokens = $pdo->prepare(
        'DELETE FROM remember_tokens WHERE user_id = :user_id'
    );
    $deleteTokens->execute(['user_id' => (int) $_SESSION['user_id']]);
} catch (PDOException $exception) {
    error_log('Exercise 13 logout could not remove remember tokens: ' . $exception->getMessage());
    $rememberTokensCleared = false;
}

clearRememberCookie();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $parameters = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $parameters['path'],
        'domain' => $parameters['domain'],
        'secure' => $parameters['secure'],
        'httponly' => $parameters['httponly'],
        'samesite' => $parameters['samesite'] ?? 'Lax',
    ]);
}
session_destroy();
session_id('');
session_start();
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
setFlash(
    $rememberTokensCleared ? 'success' : 'error',
    $rememberTokensCleared
        ? 'You have been logged out.'
        : 'You have been logged out, but remembered sessions could not be cleared.'
);

header('Location: login.php', true, 303);
exit;
