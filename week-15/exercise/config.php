<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');

$dsn = 'mysql:host=127.0.0.1;dbname=exercise15_db;charset=utf8mb4';

try {
    $pdo = new PDO($dsn, 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $exception) {
    error_log('Exercise 15 database error: ' . $exception->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database is temporarily unavailable.',
        'products' => [],
        'count' => 0,
    ]);
    exit;
}
