<?php

declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('log_errors', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'");

function escapeOutput(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validCsrf(string $token): bool
{
    return hash_equals(csrfToken(), $token);
}

try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=secure_app;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('Secure version database error: ' . $exception->getMessage());
    http_response_code(500);
    exit('The application is temporarily unavailable.');
}

$action = isset($_GET['action']) && is_string($_GET['action']) ? $_GET['action'] : 'login';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        ? $_POST['csrf_token'] : '';
    if (!validCsrf($token)) {
        http_response_code(403);
        exit('Invalid or expired form session.');
    }

    if ($action === 'register') {
        $username = trim(isset($_POST['username']) && is_string($_POST['username']) ? $_POST['username'] : '');
        $email = strtolower(trim(isset($_POST['email']) && is_string($_POST['email']) ? $_POST['email'] : ''));
        $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
        $confirmation = isset($_POST['confirm_password']) && is_string($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

        if ($username === '' || $email === '' || $password === '' || $password !== $confirmation) {
            $message = 'Please complete the form and make sure passwords match.';
        } elseif (strlen($password) < 8 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Please enter a valid email and use at least 8 password characters.';
        } else {
            $statement = $pdo->prepare(
                'SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1'
            );
            $statement->execute(['username' => $username, 'email' => $email]);
            if ($statement->fetch() !== false) {
                $message = 'That username or email is already registered.';
            } else {
                $statement = $pdo->prepare(
                    'INSERT INTO users (username, email, password_hash)
                     VALUES (:username, :email, :password_hash)'
                );
                $statement->execute([
                    'username' => $username,
                    'email' => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ]);
                $message = 'Registration successful.';
            }
        }
    } elseif ($action === 'login') {
        $username = trim(isset($_POST['username']) && is_string($_POST['username']) ? $_POST['username'] : '');
        $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
        $statement = $pdo->prepare(
            'SELECT id, username, email, password_hash
             FROM users WHERE username = :username LIMIT 1'
        );
        $statement->execute(['username' => $username]);
        $user = $statement->fetch();
        if ($user === false || !password_verify($password, (string) $user['password_hash'])) {
            $message = 'Invalid username or password.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = (string) $user['username'];
            $_SESSION['email'] = (string) $user['email'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    } elseif ($action === 'upload') {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403);
            exit('Authentication required.');
        }
        if (!isset($_FILES['product_image']) || !is_array($_FILES['product_image'])) {
            $message = 'Please select an image.';
        } else {
            $file = $_FILES['product_image'];
            $temporaryPath = $file['tmp_name'] ?? '';
            $originalName = $file['name'] ?? '';
            $fileSize = is_string($temporaryPath) ? @filesize($temporaryPath) : false;
            $extension = is_string($originalName) ? strtolower(pathinfo($originalName, PATHINFO_EXTENSION)) : '';

            if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath)) {
                $message = 'The upload could not be verified.';
            } elseif ($fileSize === false || $fileSize > 2097152) {
                $message = 'The image must be 2 MB or smaller.';
            } else {
                $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = $fileInfo === false ? false : finfo_file($fileInfo, $temporaryPath);
                if ($fileInfo !== false) {
                    finfo_close($fileInfo);
                }
                $allowed = [
                    'image/jpeg' => ['jpg', 'jpeg'],
                    'image/png' => ['png'],
                    'image/gif' => ['gif'],
                    'image/webp' => ['webp'],
                ];
                if (!is_string($mimeType) || !isset($allowed[$mimeType])
                    || !in_array($extension, $allowed[$mimeType], true)
                    || @getimagesize($temporaryPath) === false) {
                    $message = 'Only valid JPEG, PNG, GIF, and WebP images are allowed.';
                } else {
                    $directory = __DIR__ . '/secure_app/secure_uploads';
                    $storedName = bin2hex(random_bytes(16)) . '.' . $extension;
                    if (!move_uploaded_file($temporaryPath, $directory . '/' . $storedName)) {
                        $message = 'The image could not be saved.';
                    } else {
                        $statement = $pdo->prepare(
                            'INSERT INTO uploaded_files
                             (original_name, stored_name, mime_type, file_size)
                             VALUES (:original_name, :stored_name, :mime_type, :file_size)'
                        );
                        $statement->execute([
                            'original_name' => basename((string) $originalName),
                            'stored_name' => $storedName,
                            'mime_type' => $mimeType,
                            'file_size' => $fileSize,
                        ]);
                        $message = 'Upload successful.';
                    }
                }
            }
        }
    }
}

if ($action === 'view') {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(403);
        exit('Authentication required.');
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    if ($id === false || $id === null) {
        http_response_code(404);
        exit('File not found.');
    }

    $statement = $pdo->prepare(
        'SELECT stored_name, mime_type
         FROM uploaded_files
         WHERE id = :id
         LIMIT 1'
    );
    $statement->execute(['id' => $id]);
    $file = $statement->fetch();
    if ($file === false) {
        http_response_code(404);
        exit('File not found.');
    }

    $storedName = (string) $file['stored_name'];
    if (!preg_match('/\A[a-f0-9]{32}\.(?:jpg|jpeg|png|gif|webp)\z/', $storedName)) {
        http_response_code(404);
        exit('File not found.');
    }

    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $mimeType = (string) $file['mime_type'];
    $path = __DIR__ . '/secure_app/secure_uploads/' . $storedName;
    if (!in_array($mimeType, $allowedMimeTypes, true)
        || !is_file($path) || !is_readable($path)) {
        http_response_code(404);
        exit('File not found.');
    }

    header('Content-Type: ' . $mimeType);
    header('Content-Length: ' . (string) filesize($path));
    readfile($path);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Secure Version</title></head>
<body>
<h1>Secure version demonstration</h1>
<?php if ($message !== ''): ?><p><?= escapeOutput($message) ?></p><?php endif; ?>

<h2>Register</h2>
<form method="post" action="?action=register">
    <input type="hidden" name="csrf_token" value="<?= escapeOutput(csrfToken()) ?>">
    <input name="username" placeholder="Username" required>
    <input name="email" type="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Password" required>
    <input name="confirm_password" type="password" placeholder="Confirm password" required>
    <button type="submit">Register</button>
</form>

<h2>Login</h2>
<form method="post" action="?action=login">
    <input type="hidden" name="csrf_token" value="<?= escapeOutput(csrfToken()) ?>">
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>

<h2>Upload</h2>
<form method="post" action="?action=upload" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= escapeOutput(csrfToken()) ?>">
    <input type="file" name="product_image" accept="image/jpeg,image/png,image/gif,image/webp" required>
    <button type="submit">Upload</button>
</form>
</body>
</html>
