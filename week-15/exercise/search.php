<?php

declare(strict_types=1);
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed.',
        'products' => [],
        'count' => 0,
    ]);
    exit;
}

$query = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';

if ($query === '') {
    $statement = $pdo->prepare(
        'SELECT id, name, price, stock, created_at
         FROM products
         ORDER BY id DESC'
    );
    $statement->execute();
} else {
    $statement = $pdo->prepare(
        'SELECT id, name, price, stock, created_at
         FROM products
         WHERE name LIKE :search
         ORDER BY id DESC'
    );
    $statement->execute(['search' => '%' . $query . '%']);
}

$products = $statement->fetchAll();
echo json_encode([
    'success' => true,
    'message' => $query === '' ? 'All products retrieved.' : 'Search completed.',
    'products' => $products,
    'count' => count($products),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
