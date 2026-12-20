<?php

declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('log_errors', '1');

session_name('INS3064_EX13_SESSION');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$host = '127.0.0.1';
$databaseName = 'auth_app';
$databaseUser = 'root';
$databasePassword = '';

try {
    $serverPdo = new PDO(
        "mysql:host={$host};charset=utf8mb4",
        $databaseUser,
        $databasePassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    $serverPdo->exec(
        'CREATE DATABASE IF NOT EXISTS auth_app
         CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );
    unset($serverPdo);

    $pdo = new PDO(
        "mysql:host={$host};dbname={$databaseName};charset=utf8mb4",
        $databaseUser,
        $databasePassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            username VARCHAR(30) NOT NULL,
            email VARCHAR(254) NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uq_auth_users_username (username),
            UNIQUE KEY uq_auth_users_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS remember_tokens (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id INT UNSIGNED NOT NULL,
            token_hash VARCHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY uq_auth_remember_token_hash (token_hash),
            INDEX idx_auth_remember_user_id (user_id),
            INDEX idx_auth_remember_expires_at (expires_at),
            CONSTRAINT fk_auth_remember_user
                FOREIGN KEY (user_id)
                REFERENCES users (id)
                ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $seedUsers = [
        [
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'admin123',
            'role' => 'admin',
        ],
        [
            'username' => 'student',
            'email' => 'student@example.com',
            'password' => 'student123',
            'role' => 'user',
        ],
    ];
    $findSeedUser = $pdo->prepare(
        'SELECT id FROM users
         WHERE username = :username OR email = :email
         LIMIT 1'
    );
    $insertSeedUser = $pdo->prepare(
        'INSERT INTO users (username, email, password_hash, role)
         VALUES (:username, :email, :password_hash, :role)'
    );
    foreach ($seedUsers as $seedUser) {
        $findSeedUser->execute([
            'username' => $seedUser['username'],
            'email' => $seedUser['email'],
        ]);
        if ($findSeedUser->fetchColumn() !== false) {
            continue;
        }

        $insertSeedUser->execute([
            'username' => $seedUser['username'],
            'email' => $seedUser['email'],
            'password_hash' => password_hash($seedUser['password'], PASSWORD_DEFAULT),
            'role' => $seedUser['role'],
        ]);
    }
} catch (PDOException $exception) {
    error_log('Exercise 13 database setup failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database setup failed. Check that XAMPP MySQL is running and the auth_app database settings are correct.');
}

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type === 'error' ? 'error' : 'success',
        'message' => $message,
    ];
}

function consumeFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return is_array($flash) ? $flash : null;
}

function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(string $redirect = 'login.php'): void
{
    $submittedToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        ? $_POST['csrf_token']
        : '';
    if (!hash_equals(csrfToken(), $submittedToken)) {
        setFlash('error', 'Your form session expired. Please try again.');
        header('Location: ' . $redirect, true, 303);
        exit;
    }
}

function clearRememberCookie(): void
{
    setcookie('remember_me', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    unset($_COOKIE['remember_me']);
}

function clearCurrentRememberToken(PDO $pdo): void
{
    $token = $_COOKIE['remember_me'] ?? null;
    if (is_string($token) && preg_match('/\A[a-f0-9]{64}\z/', $token)) {
        $statement = $pdo->prepare(
            'DELETE FROM remember_tokens WHERE token_hash = :token_hash'
        );
        $statement->execute(['token_hash' => hash('sha256', $token)]);
    }
    clearRememberCookie();
}

function issueRememberToken(PDO $pdo, int $userId): string
{
    $token = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $token);
    $expiresAt = gmdate('Y-m-d H:i:s', time() + 30 * 24 * 60 * 60);

    $pdo->beginTransaction();
    try {
        $deleteOldTokens = $pdo->prepare(
            'DELETE FROM remember_tokens WHERE user_id = :user_id'
        );
        $deleteOldTokens->execute(['user_id' => $userId]);

        $insertToken = $pdo->prepare(
            'INSERT INTO remember_tokens (user_id, token_hash, expires_at)
             VALUES (:user_id, :token_hash, :expires_at)'
        );
        $insertToken->execute([
            'user_id' => $userId,
            'token_hash' => $tokenHash,
            'expires_at' => $expiresAt,
        ]);
        $pdo->commit();
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }

    setcookie('remember_me', $token, [
        'expires' => time() + 30 * 24 * 60 * 60,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $_COOKIE['remember_me'] = $token;

    return $token;
}

function restoreRememberedSession(PDO $pdo): bool
{
    if (isset($_SESSION['user_id'])) {
        return true;
    }

    $token = $_COOKIE['remember_me'] ?? null;
    if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) {
        if ($token !== null) {
            clearRememberCookie();
        }

        return false;
    }

    $tokenHash = hash('sha256', $token);
    $findToken = $pdo->prepare(
        'SELECT remember_tokens.id AS token_id, users.id, users.username, users.role
         FROM remember_tokens
         INNER JOIN users ON users.id = remember_tokens.user_id
         WHERE remember_tokens.token_hash = :token_hash
           AND remember_tokens.expires_at > UTC_TIMESTAMP()
         LIMIT 1'
    );
    $findToken->execute(['token_hash' => $tokenHash]);
    $user = $findToken->fetch();
    if ($user === false) {
        $deleteToken = $pdo->prepare(
            'DELETE FROM remember_tokens WHERE token_hash = :token_hash'
        );
        $deleteToken->execute(['token_hash' => $tokenHash]);
        clearRememberCookie();

        return false;
    }

    session_regenerate_id(true);
    issueRememberToken($pdo, (int) $user['id']);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['username'] = (string) $user['username'];
    $_SESSION['role'] = (string) $user['role'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    return true;
}

function requireLogin(): void
{
    if (!isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role'])) {
        setFlash('error', 'Please log in to continue.');
        header('Location: login.php', true, 303);
        exit;
    }
}

function requireRole(string $role): void
{
    requireLogin();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        http_response_code(403);
        require __DIR__ . '/unauthorized.php';
        exit;
    }
}

try {
    restoreRememberedSession($pdo);
} catch (PDOException $exception) {
    error_log('Exercise 13 remembered login failed: ' . $exception->getMessage());
    clearRememberCookie();
}
