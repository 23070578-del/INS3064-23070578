<?php

declare(strict_types=1);
require_once __DIR__ . '/config.php';
requireAuthentication();

function setUploadMessage(string $message, string $type = 'error'): void
{
    $_SESSION['upload_message'] = $message;
    $_SESSION['upload_message_type'] = $type;
    header('Location: uploads_form.php', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setUploadMessage('Invalid upload request.');
}

$token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
    ? $_POST['csrf_token'] : '';
if (!validateCSRFToken($token)) {
    http_response_code(403);
    exit('Invalid or expired form session.');
}

if (!isset($_FILES['product_image']) || !is_array($_FILES['product_image'])) {
    setUploadMessage('Please select an image.');
}

$file = $_FILES['product_image'];
$uploadError = $file['error'] ?? UPLOAD_ERR_NO_FILE;
if (!is_int($uploadError) || $uploadError !== UPLOAD_ERR_OK) {
    setUploadMessage('The image could not be uploaded. Please try again.');
}

$temporaryPath = $file['tmp_name'] ?? '';
$originalName = $file['name'] ?? '';
if (!is_string($temporaryPath) || !is_string($originalName)
    || !is_uploaded_file($temporaryPath)) {
    setUploadMessage('The uploaded file could not be verified.');
}

$fileSize = @filesize($temporaryPath);
if ($fileSize === false) {
    setUploadMessage('The uploaded file size could not be verified.');
}
if ($fileSize < 1) {
    setUploadMessage('Choose a non-empty image.');
}
if ($fileSize > 2 * 1024 * 1024) {
    setUploadMessage('The image must be 2 MB or smaller.');
}

if (!function_exists('finfo_open')) {
    setUploadMessage('Image validation is unavailable.');
}
$fileInfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = $fileInfo === false ? false : finfo_file($fileInfo, $temporaryPath);
if ($fileInfo !== false) {
    finfo_close($fileInfo);
}

$allowedTypes = [
    'image/jpeg' => ['jpg', 'jpeg'],
    'image/png' => ['png'],
    'image/gif' => ['gif'],
    'image/webp' => ['webp'],
];
if (!is_string($mimeType) || !isset($allowedTypes[$mimeType])) {
    setUploadMessage('Only JPEG, PNG, GIF, and WebP images are allowed.');
}

$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
if (!in_array($extension, $allowedTypes[$mimeType], true)) {
    setUploadMessage('The file extension does not match the image content.');
}

$dimensions = @getimagesize($temporaryPath);
if ($dimensions === false) {
    setUploadMessage('The uploaded file is not a valid image.');
}

$uploadDirectory = __DIR__ . '/secure_uploads';
if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
    setUploadMessage('Uploads are temporarily unavailable.');
}

$storedName = bin2hex(random_bytes(16)) . '.' . $extension;
$destination = $uploadDirectory . DIRECTORY_SEPARATOR . $storedName;
if (!move_uploaded_file($temporaryPath, $destination)) {
    setUploadMessage('The image could not be saved. Please try again.');
}

try {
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
} catch (PDOException $exception) {
    error_log('Uploaded file metadata could not be stored: ' . $exception->getMessage());
    @unlink($destination);
    setUploadMessage('The image could not be saved. Please try again.');
}

setUploadMessage('Image uploaded successfully.', 'success');
