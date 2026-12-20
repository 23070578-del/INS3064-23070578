CREATE DATABASE IF NOT EXISTS product_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE product_management;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(254) NOT NULL,
    password VARCHAR(255) NOT NULL,
    remember_token CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email),
    UNIQUE KEY uq_users_remember_token (remember_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    description TEXT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT UNSIGNED NULL,
    image VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_products_category_id (category_id),
    INDEX idx_products_name (name),
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id)
        REFERENCES categories (id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (name, description)
SELECT sample.name, sample.description
FROM (
    SELECT 'Electronics' AS name, 'Devices and electronic accessories' AS description
    UNION ALL
    SELECT 'Home & Kitchen', 'Useful items for the home and kitchen'
    UNION ALL
    SELECT 'Books', 'Printed books and learning materials'
    UNION ALL
    SELECT 'Clothing', 'Apparel and everyday clothing'
) AS sample
WHERE NOT EXISTS (
    SELECT 1
    FROM categories
    WHERE categories.name = sample.name
);

INSERT INTO products (name, description, price, category_id, image)
SELECT sample.name, sample.description, sample.price, categories.id, NULL
FROM (
    SELECT 'Wireless Mouse' AS name, 'An ergonomic wireless mouse for everyday use.' AS description, 24.99 AS price, 'Electronics' AS category_name
    UNION ALL
    SELECT 'USB-C Hub', 'A compact multi-port USB-C hub.', 39.50, 'Electronics'
    UNION ALL
    SELECT 'Bluetooth Speaker', 'A portable speaker with clear, balanced sound.', 54.95, 'Electronics'
    UNION ALL
    SELECT 'Ceramic Coffee Mug', 'A reusable ceramic mug for hot drinks.', 12.00, 'Home & Kitchen'
    UNION ALL
    SELECT 'Stainless Steel Water Bottle', 'A durable reusable bottle for everyday use.', 18.75, 'Home & Kitchen'
    UNION ALL
    SELECT 'Adjustable Desk Lamp', 'An adjustable LED lamp for a desk or workspace.', 32.00, 'Home & Kitchen'
    UNION ALL
    SELECT 'Web Development Basics', 'An introductory guide to building websites.', 29.95, 'Books'
    UNION ALL
    SELECT 'Data Structures and Algorithms', 'A practical introduction to core computer science concepts.', 44.00, 'Books'
    UNION ALL
    SELECT 'The Garden Notebook', 'A guide to planning and maintaining a home garden.', 16.50, 'Books'
    UNION ALL
    SELECT 'Cotton T-Shirt', 'A comfortable cotton shirt for everyday wear.', 19.99, 'Clothing'
) AS sample
JOIN (
    SELECT MIN(id) AS id, name
    FROM categories
    GROUP BY name
) AS categories ON categories.name = sample.category_name
WHERE NOT EXISTS (
    SELECT 1
    FROM products
    WHERE products.name = sample.name
);
