<?php

declare(strict_types=1);
require_once __DIR__ . '/config.php';

$action = isset($_GET['action']) && is_string($_GET['action'])
    ? strtolower(trim($_GET['action'])) : '';

function jsonResponse(bool $success, string $message, array $extra = [], int $status = 200): void
{
    http_response_code($status);
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message,
    ], $extra), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'list' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $statement = $pdo->prepare(
        'SELECT id, name, price, stock, created_at
         FROM products
         ORDER BY id DESC'
    );
    $statement->execute();
    jsonResponse(true, 'Products retrieved.', ['products' => $statement->fetchAll()]);
}

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
    $price = isset($_POST['price']) && is_string($_POST['price']) ? trim($_POST['price']) : '';
    $stock = isset($_POST['stock']) && is_string($_POST['stock']) ? trim($_POST['stock']) : '';

    $errors = [];
    if ($name === '') {
        $errors['name'] = 'Product name is required.';
    } elseif (strlen($name) > 150) {
        $errors['name'] = 'Product name must be 150 characters or fewer.';
    }
    if (!preg_match('/\A\d{1,8}(?:\.\d{1,2})?\z/', $price)) {
        $errors['price'] = 'Enter a valid price.';
    }
    if (!preg_match('/\A\d+\z/', $stock) || (int) $stock > 2147483647) {
        $errors['stock'] = 'Stock must be a non-negative whole number.';
    }
    if ($errors !== []) {
        jsonResponse(false, 'Validation failed.', ['errors' => $errors], 422);
    }

    try {
        $statement = $pdo->prepare(
            'INSERT INTO products (name, price, stock)
             VALUES (:name, :price, :stock)'
        );
        $statement->execute([
            'name' => $name,
            'price' => $price,
            'stock' => (int) $stock,
        ]);
        jsonResponse(true, 'Product added.', ['id' => (int) $pdo->lastInsertId()], 201);
    } catch (PDOException $exception) {
        error_log('Exercise 15 product insert failed: ' . $exception->getMessage());
        jsonResponse(false, 'The product could not be added.', [], 500);
    }
}

if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? filter_var($_POST['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : false;
    if ($id === false) {
        jsonResponse(false, 'Invalid product ID.', [], 422);
    }

    try {
        $statement = $pdo->prepare('DELETE FROM products WHERE id = :id');
        $statement->execute(['id' => $id]);
        if ($statement->rowCount() === 0) {
            jsonResponse(false, 'Product not found.', [], 404);
        }
        jsonResponse(true, 'Product deleted.', ['id' => $id]);
    } catch (PDOException $exception) {
        error_log('Exercise 15 product delete failed: ' . $exception->getMessage());
        jsonResponse(false, 'The product could not be deleted.', [], 500);
    }
}

jsonResponse(false, 'Invalid API action or request method.', [], 404);
