CREATE DATABASE IF NOT EXISTS exercise15_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE exercise15_db;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO products (name, price, stock)
SELECT sample.name, sample.price, sample.stock
FROM (
    SELECT 'Laptop' AS name, 899.99 AS price, 12 AS stock
    UNION ALL SELECT 'Wireless Mouse', 24.50, 35
    UNION ALL SELECT 'USB Keyboard', 49.99, 20
    UNION ALL SELECT 'Bluetooth Speaker', 79.95, 8
) AS sample
WHERE NOT EXISTS (
    SELECT 1 FROM products WHERE products.name = sample.name
);
