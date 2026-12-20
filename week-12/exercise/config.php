<?php

declare(strict_types=1);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_name('INS3064_EX12_SESSION');
session_start();

ini_set('display_errors', '0');
ini_set('log_errors', '1');
set_exception_handler(static function (Throwable $exception): void {
    error_log('Exercise 12 request failed: ' . $exception->getMessage());
    http_response_code(500);
    echo 'The request could not be completed. Please try again.';
});

if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$dbHost = getenv('INS3064_EX12_DB_HOST');
$dbHost = $dbHost === false || $dbHost === '' ? '127.0.0.1' : $dbHost;
$dbName = 'ins3064_week12_exercise_product_manager';
$dbUser = getenv('INS3064_EX12_DB_USER');
$dbUser = $dbUser === false || $dbUser === '' ? 'root' : $dbUser;
$dbPassword = getenv('INS3064_EX12_DB_PASSWORD');
$dbPassword = $dbPassword === false ? '' : $dbPassword;

$pdoOptions = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $serverPdo = new PDO(
        "mysql:host={$dbHost};charset=utf8mb4",
        $dbUser,
        $dbPassword,
        $pdoOptions
    );
    $serverPdo->exec(
        'CREATE DATABASE IF NOT EXISTS `ins3064_week12_exercise_product_manager`
         CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
    );
    unset($serverPdo);

    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPassword,
        $pdoOptions
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS categories (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            description TEXT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uq_ex12_categories_name (name)
        ) ENGINE=InnoDB'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS products (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(150) NOT NULL,
            category_id INT UNSIGNED NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            stock INT UNSIGNED NOT NULL DEFAULT 0,
            description TEXT NULL,
            image VARCHAR(255) NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            INDEX idx_ex12_products_category_id (category_id),
            CONSTRAINT fk_ex12_products_category
                FOREIGN KEY (category_id)
                REFERENCES categories (id)
                ON DELETE RESTRICT
                ON UPDATE CASCADE
        ) ENGINE=InnoDB'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS exercise_setup (
            setup_key VARCHAR(64) NOT NULL,
            completed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (setup_key)
        ) ENGINE=InnoDB'
    );

    $seedCheck = $pdo->prepare(
        'SELECT setup_key
         FROM exercise_setup
         WHERE setup_key = :setup_key'
    );
    $seedCheck->execute(['setup_key' => 'sample_data_v1']);

    if ($seedCheck->fetchColumn() === false) {
        $categories = [
            ['name' => 'Electronics', 'description' => 'Electronic devices and accessories'],
            ['name' => 'Home & Kitchen', 'description' => 'Useful items for the home and kitchen'],
            ['name' => 'Books', 'description' => 'Books and learning materials'],
            ['name' => 'Clothing', 'description' => 'Apparel and everyday clothing'],
        ];
        $findCategory = $pdo->prepare(
            'SELECT id FROM categories WHERE name = :name'
        );
        $insertCategory = $pdo->prepare(
            'INSERT INTO categories (name, description) VALUES (:name, :description)'
        );

        $pdo->beginTransaction();
        foreach ($categories as $category) {
            $findCategory->execute(['name' => $category['name']]);
            if ($findCategory->fetchColumn() === false) {
                $insertCategory->execute($category);
            }
        }

        $sampleProducts = [
            ['name' => 'Wireless Mouse', 'category' => 'Electronics', 'price' => '24.99', 'stock' => 25, 'description' => 'An ergonomic wireless mouse for daily use.'],
            ['name' => 'USB-C Hub', 'category' => 'Electronics', 'price' => '39.50', 'stock' => 8, 'description' => 'A compact multi-port USB-C hub.'],
            ['name' => 'Ceramic Coffee Mug', 'category' => 'Home & Kitchen', 'price' => '12.00', 'stock' => 40, 'description' => 'A reusable ceramic mug for hot drinks.'],
            ['name' => 'Web Development Basics', 'category' => 'Books', 'price' => '29.95', 'stock' => 5, 'description' => 'An introductory guide to building websites.'],
            ['name' => 'Cotton T-Shirt', 'category' => 'Clothing', 'price' => '19.99', 'stock' => 15, 'description' => 'A comfortable cotton shirt for everyday wear.'],
        ];
        $findProduct = $pdo->prepare(
            'SELECT id FROM products WHERE name = :name LIMIT 1'
        );
        $insertProduct = $pdo->prepare(
            'INSERT INTO products (name, category_id, price, stock, description)
             VALUES (:name, :category_id, :price, :stock, :description)'
        );
        foreach ($sampleProducts as $product) {
            $findProduct->execute(['name' => $product['name']]);
            if ($findProduct->fetchColumn() !== false) {
                continue;
            }

            $findCategory->execute(['name' => $product['category']]);
            $categoryId = $findCategory->fetchColumn();
            if ($categoryId === false) {
                throw new RuntimeException('A required sample category is missing.');
            }

            $insertProduct->execute([
                'name' => $product['name'],
                'category_id' => (int) $categoryId,
                'price' => $product['price'],
                'stock' => $product['stock'],
                'description' => $product['description'],
            ]);
        }

        $markSeeded = $pdo->prepare(
            'INSERT INTO exercise_setup (setup_key) VALUES (:setup_key)'
        );
        $markSeeded->execute(['setup_key' => 'sample_data_v1']);
        $pdo->commit();
    }
} catch (PDOException $exception) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Exercise 12 database setup failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database setup failed. Check that XAMPP MySQL is running and the Exercise 12 database settings are correct.');
} catch (RuntimeException $exception) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Exercise 12 sample data setup failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Exercise 12 sample data could not be initialized.');
}
