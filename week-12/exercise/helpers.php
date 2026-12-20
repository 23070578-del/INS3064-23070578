<?php

declare(strict_types=1);

const PRODUCT_UPLOAD_DIRECTORY = __DIR__ . '/uploads';
const PRODUCT_MAX_IMAGE_SIZE = 2097152;

function e($value): string
{
    if (!is_scalar($value) && $value !== null) {
        return '';
    }

    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type === 'error' ? 'error' : 'success',
        'message' => $message,
    ];
}

function consume_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return is_array($flash) ? $flash : null;
}

function redirect_to(string $location): void
{
    header('Location: ' . $location, true, 303);
    exit;
}

function verify_csrf_token(): void
{
    $submittedToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        ? $_POST['csrf_token']
        : '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    if (!is_string($sessionToken) || !hash_equals($sessionToken, $submittedToken)) {
        set_flash('error', 'Your form session expired. Please try again.');
        redirect_to('index.php');
    }
}

function post_string(string $key): string
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
}

function empty_product_values(): array
{
    return [
        'name' => '',
        'category_id' => '',
        'price' => '',
        'stock' => '',
        'description' => '',
    ];
}

function submitted_product_values(): array
{
    $values = [];
    foreach (empty_product_values() as $key => $default) {
        $values[$key] = post_string($key);
    }

    return $values;
}

function validate_product_values(PDO $pdo, array $values): array
{
    $errors = [];
    $name = trim($values['name']);
    $categoryValue = trim($values['category_id']);
    $price = trim($values['price']);
    $stockValue = trim($values['stock']);
    $description = trim($values['description']);
    $categoryId = filter_var(
        $categoryValue,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($name === '') {
        $errors[] = 'Product name is required.';
    } elseif (character_length($name) > 150) {
        $errors[] = 'Product name must be 150 characters or fewer.';
    }

    if (!preg_match('/\A\d{1,8}(?:\.\d{1,2})?\z/', $price) || (float) $price <= 0) {
        $errors[] = 'Price must be greater than zero and have no more than two decimal places.';
    }

    $stock = filter_var(
        $stockValue,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0, 'max_range' => 4294967295]]
    );
    if ($stock === false) {
        $errors[] = 'Stock must be a whole number greater than or equal to zero.';
    }

    if ($categoryId === false) {
        $errors[] = 'Choose a valid category.';
    } else {
        $categoryStatement = $pdo->prepare(
            'SELECT id FROM categories WHERE id = :id'
        );
        $categoryStatement->execute(['id' => $categoryId]);
        if ($categoryStatement->fetchColumn() === false) {
            $errors[] = 'Choose a category that exists.';
        }
    }

    return [
        [
            'name' => $name,
            'category_id' => $categoryId === false ? null : $categoryId,
            'price' => $price,
            'stock' => $stock === false ? 0 : $stock,
            'description' => $description === '' ? null : $description,
        ],
        $errors,
    ];
}

function character_length(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    $length = preg_match_all('/./us', $value);

    return $length === false ? strlen($value) : $length;
}

function store_product_image($file): ?string
{
    if ($file === null) {
        return null;
    }
    if (!is_array($file) || !isset($file['error']) || !is_int($file['error'])) {
        throw new RuntimeException('The image upload request is invalid.');
    }
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            throw new RuntimeException('Image size must not exceed 2 MB.');
        }
        throw new RuntimeException('The image upload failed. Please try again.');
    }

    $temporaryPath = $file['tmp_name'] ?? null;
    $originalName = $file['name'] ?? null;
    if (!is_string($temporaryPath) || !is_string($originalName)
        || !is_uploaded_file($temporaryPath)) {
        throw new RuntimeException('The uploaded image could not be verified.');
    }

    $actualSize = @filesize($temporaryPath);
    if ($actualSize === false) {
        error_log('Exercise 12 could not inspect an uploaded image size.');
        throw new RuntimeException('The uploaded image size could not be verified.');
    }
    if ($actualSize < 1) {
        throw new RuntimeException('Choose a non-empty image.');
    }
    if ($actualSize > PRODUCT_MAX_IMAGE_SIZE) {
        throw new RuntimeException('Image size must not exceed 2 MB.');
    }

    $extensions = [
        'jpg' => ['mime' => 'image/jpeg', 'stored' => 'jpg'],
        'jpeg' => ['mime' => 'image/jpeg', 'stored' => 'jpg'],
        'png' => ['mime' => 'image/png', 'stored' => 'png'],
        'gif' => ['mime' => 'image/gif', 'stored' => 'gif'],
        'webp' => ['mime' => 'image/webp', 'stored' => 'webp'],
    ];
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    if (!isset($extensions[$extension])) {
        throw new RuntimeException('Choose a JPEG, PNG, GIF, or WEBP image.');
    }
    if (!function_exists('finfo_open')) {
        error_log('Exercise 12 image validation requires the PHP Fileinfo extension.');
        throw new RuntimeException('Image validation is unavailable. Contact the site administrator.');
    }

    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    if ($fileInfo === false) {
        error_log('Exercise 12 could not initialize Fileinfo for an image upload.');
        throw new RuntimeException('Image validation is unavailable. Contact the site administrator.');
    }
    $mimeType = finfo_file($fileInfo, $temporaryPath);
    finfo_close($fileInfo);
    if ($mimeType !== $extensions[$extension]['mime']) {
        throw new RuntimeException('The image content does not match its file extension.');
    }

    if (!is_dir(PRODUCT_UPLOAD_DIRECTORY) && !@mkdir(PRODUCT_UPLOAD_DIRECTORY, 0755, true)
        && !is_dir(PRODUCT_UPLOAD_DIRECTORY)) {
        error_log('Exercise 12 upload directory could not be created.');
        throw new RuntimeException('Images cannot be saved right now.');
    }
    if (!is_writable(PRODUCT_UPLOAD_DIRECTORY)) {
        error_log('Exercise 12 upload directory is not writable.');
        throw new RuntimeException('Images cannot be saved right now.');
    }

    try {
        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$extension]['stored'];
    } catch (Throwable $exception) {
        error_log('Exercise 12 could not generate a secure image filename.');
        throw new RuntimeException('A safe image filename could not be generated.');
    }

    $destination = PRODUCT_UPLOAD_DIRECTORY . DIRECTORY_SEPARATOR . $filename;
    if (!@move_uploaded_file($temporaryPath, $destination)) {
        error_log('Exercise 12 could not move an uploaded image into its upload directory.');
        throw new RuntimeException('The image could not be saved. Please try again.');
    }

    return $filename;
}

function safe_product_image_name($filename): ?string
{
    if (!is_string($filename)
        || !preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|gif|webp)\z/', $filename)) {
        return null;
    }

    return $filename;
}

function delete_product_image($filename): bool
{
    $safeFilename = safe_product_image_name($filename);
    if ($safeFilename === null) {
        return true;
    }

    $path = PRODUCT_UPLOAD_DIRECTORY . DIRECTORY_SEPARATOR . $safeFilename;
    if (is_file($path) && (!is_writable($path) || !@unlink($path))) {
        error_log('Exercise 12 could not remove product image ' . $safeFilename . '.');
        return false;
    }

    return true;
}
