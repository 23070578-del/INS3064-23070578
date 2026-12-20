<?php

declare(strict_types=1);
require_once __DIR__ . '/config.php';
requireAuthentication();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
if ($id === false || $id === null) {
    http_response_code(404);
    exit('File not found.');
}

$statement = $pdo->prepare(
    'SELECT id, original_name, stored_name, mime_type, file_size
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

$path = __DIR__ . '/secure_uploads/' . $storedName;
if (!is_file($path) || !is_readable($path)) {
    http_response_code(404);
    exit('File not found.');
}

$allowedMimeTypes = [
    'image/jpeg',
    'image/png',
    'image/gif',
    'image/webp',
];
$mimeType = (string) $file['mime_type'];
if (!in_array($mimeType, $allowedMimeTypes, true)) {
    http_response_code(404);
    exit('File not found.');
}

header('Content-Type: ' . $mimeType);
header('Content-Length: ' . (string) filesize($path));
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
