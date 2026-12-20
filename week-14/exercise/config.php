<?php

declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('log_errors', '1');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'");

$dsn = 'mysql:host=127.0.0.1;dbname=secure_app;charset=utf8mb4';
$dbUser = 'root';
$dbPassword = '';

try {
    $pdo = new PDO($dsn, $dbUser, $dbPassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $exception) {
    error_log('Secure app database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('The application is temporarily unavailable.');
}

function generateCSRFToken(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function getCSRFToken(): string
{
    return generateCSRFToken();
}

function validateCSRFToken(string $token): bool
{
    $stored = generateCSRFToken();
    return hash_equals($stored, $token);
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function isAuthenticated(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['username'])
        && is_int($_SESSION['user_id']);
}

function requireAuthentication(): void
{
    if (!isAuthenticated()) {
        header('Location: login.php', true, 302);
        exit;
    }
}
