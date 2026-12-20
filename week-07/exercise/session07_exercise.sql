
/*
 * INS3064 - Week 07 Exercise
 * Student Name: Nguyen Thi Thao
 * Student ID: 23070578
 * Topic: Advanced SQL
 * Database: shop_db_w07
 */

DROP DATABASE IF EXISTS shop_db_w07;
CREATE DATABASE shop_db_w07
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE shop_db_w07;

/* =====================================================
   DATABASE SETUP
   ===================================================== */

CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    city VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock_qty INT DEFAULT 0,
    FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATE NOT NULL,
    status ENUM('pending', 'processing', 'completed', 'cancelled')
        DEFAULT 'pending',
    FOREIGN KEY (customer_id)
        REFERENCES customers(customer_id)
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)
        REFERENCES orders(order_id)
        ON DELETE CASCADE,
    FOREIGN KEY (product_id)
        REFERENCES products(product_id)
        ON DELETE RESTRICT
) ENGINE=InnoDB;

/* =====================================================
   SAMPLE DATA
   ===================================================== */

INSERT INTO customers
(first_name, last_name, email, city)
VALUES
('An', 'Nguyen', 'an@example.com', 'Hanoi'),
('Binh', 'Tran', 'binh@example.com', 'Ho Chi Minh City'),
('Chi', 'Le', 'chi@example.com', 'Da Nang'),
('Dung', 'Pham', 'dung@example.com', 'Hanoi'),
('Hoa', 'Vu', 'hoa@example.com', 'Hai Phong');

INSERT INTO categories (category_name)
VALUES
('Electronics'),
('Books'),
('Clothing'),
('Home Appliances');

INSERT INTO products
(category_id, product_name, price, stock_qty)
VALUES
(1, 'Laptop', 15000000, 10),
(1, 'Smartphone', 9000000, 20),
(2, 'Database Design Book', 250000, 50),
(2, 'SQL Beginner Book', 180000, 40),
(3, 'T-shirt', 200000, 30),
(4, 'Electric Fan', 650000, 15);

INSERT INTO orders
(customer_id, order_date, status)
VALUES
(1, '2026-01-10', 'completed'),
(2, '2026-01-12', 'completed'),
(1, '2026-02-05', 'processing'),
(3, '2026-02-10', 'pending'),
(4, '2026-02-15', 'completed');

INSERT INTO order_items
(order_id, product_id, quantity, unit_price)
VALUES
(1, 1, 1, 15000000),
(1, 3, 2, 250000),
(2, 2, 1, 9000000),
(2, 5, 3, 200000),
(3, 4, 2, 180000),
(4, 6, 1, 650000),
(5, 3, 1, 250000);

/* =====================================================
   EXERCISE A: JOIN QUERIES
   ===================================================== */

/*
 * Query A1: Orders with Customer Names
 * Description: Uses INNER JOIN to display orders with customer names.
 * Expected Output: Orders with matching customers.
 */
SELECT
    o.order_id,
    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
    o.order_date,
    o.status
FROM orders o
INNER JOIN customers c
    ON o.customer_id = c.customer_id
ORDER BY o.order_id;

/*
 * Query A2: All Customers and Their Orders
 * Description: Uses LEFT JOIN to include customers without orders.
 * Expected Output: All five customers and their orders, if available.
 */
SELECT
    c.customer_id,
    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
    o.order_id,
    o.status
FROM customers c
LEFT JOIN orders o
    ON c.customer_id = o.customer_id
ORDER BY c.customer_id;

/*
 * Query A3: Products with Category Names
 * Description: Joins products and categories.
 * Expected Output: Products with their category names.
 */
SELECT
    p.product_id,
    p.product_name,
    cat.category_name,
    p.price
FROM products p
INNER JOIN categories cat
    ON p.category_id = cat.category_id
ORDER BY p.product_id;

/*
 * Query A4: Order Details
 * Description: Joins orders, order_items, and products.
 * Expected Output: Products included in each order.
 */
SELECT
    o.order_id,
    p.product_name,
    oi.quantity,
    oi.unit_price,
    oi.quantity * oi.unit_price AS line_total
FROM orders o
INNER JOIN order_items oi
    ON o.order_id = oi.order_id
INNER JOIN products p
    ON oi.product_id = p.product_id
ORDER BY o.order_id, p.product_id;

/*
 * Query A5: Customers Without Orders
 * Description: Uses LEFT JOIN and IS NULL to find customers
 *              who have not placed any orders.
 * Expected Output: Customers without orders, if any.
 */
SELECT
    c.customer_id,
    c.first_name,
    c.last_name,
    c.email
FROM customers c
LEFT JOIN orders o
    ON c.customer_id = o.customer_id
WHERE o.order_id IS NULL;

/*
 * Query A6: Orders Above Average Value
 * Description: Uses a subquery to find orders whose total
 *              value is higher than the average order value.
 * Expected Output: Orders above the average order value.
 */
SELECT
    o.order_id,
    SUM(oi.quantity * oi.unit_price) AS order_total
FROM orders o
INNER JOIN order_items oi
    ON o.order_id = oi.order_id
GROUP BY o.order_id
HAVING SUM(oi.quantity * oi.unit_price) >
(
    SELECT AVG(order_total)
    FROM (
        SELECT
            SUM(quantity * unit_price) AS order_total
        FROM order_items
        GROUP BY order_id
    ) AS order_totals
)
ORDER BY order_total DESC;

/* =====================================================
   EXERCISE B: AGGREGATE REPORTING
   ===================================================== */

/*
 * Query B1: Total Orders
 * Description: Counts all orders.
 * Expected Output: One row containing the total number of orders.
 */
SELECT
    COUNT(*) AS total_orders
FROM orders;

/*
 * Query B2: Revenue by Order
 * Description: Calculates the total value of each order.
 * Expected Output: One row for each order.
 */
SELECT
    order_id,
    SUM(quantity * unit_price) AS order_revenue
FROM order_items
GROUP BY order_id
ORDER BY order_revenue DESC;

/*
 * Query B3: Product Sales Summary
 * Description: Calculates total quantities sold for each product.
 * Expected Output: Product names and total quantities sold.
 */
SELECT
    p.product_name,
    SUM(oi.quantity) AS total_sold
FROM products p
INNER JOIN order_items oi
    ON p.product_id = oi.product_id
GROUP BY p.product_id, p.product_name
ORDER BY total_sold DESC;

/*
 * Query B4: Revenue by Category
 * Description: Calculates revenue grouped by product category.
 * Expected Output: Category names and their total revenue.
 */
SELECT
    c.category_name,
    SUM(oi.quantity * oi.unit_price) AS total_revenue
FROM categories c
INNER JOIN products p
    ON c.category_id = p.category_id
INNER JOIN order_items oi
    ON p.product_id = oi.product_id
GROUP BY c.category_id, c.category_name
ORDER BY total_revenue DESC;

/*
 * Query B5: Customers with More Than One Order
 * Description: Uses GROUP BY and HAVING to find customers
 *              who placed more than one order.
 * Expected Output: Customers with at least two orders.
 */
SELECT
    c.customer_id,
    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
    COUNT(o.order_id) AS total_orders
FROM customers c
INNER JOIN orders o
    ON c.customer_id = o.customer_id
GROUP BY c.customer_id, c.first_name, c.last_name
HAVING COUNT(o.order_id) > 1
ORDER BY total_orders DESC;

/* =====================================================
   EXERCISE C: COMPLEX QUERIES (BONUS)
   ===================================================== */

/*
 * Query C1: Customer Spending Ranking
 * Description: Uses a subquery and window function to rank
 *              customers by their total spending.
 * Expected Output: Customers ranked by total spending.
 */
SELECT
    customer_id,
    customer_name,
    total_spending,
    RANK() OVER (ORDER BY total_spending DESC) AS spending_rank
FROM (
    SELECT
        c.customer_id,
        CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
        COALESCE(SUM(oi.quantity * oi.unit_price), 0) AS total_spending
    FROM customers c
    LEFT JOIN orders o
        ON c.customer_id = o.customer_id
    LEFT JOIN order_items oi
        ON o.order_id = oi.order_id
    GROUP BY c.customer_id, c.first_name, c.last_name
) AS customer_totals
ORDER BY spending_rank;

/*
 * Query C2: Monthly Revenue Report
 * Description: Groups order revenue by month and calculates
 *              the running total of revenue.
 * Expected Output: Monthly revenue and cumulative revenue.
 */
SELECT
    DATE_FORMAT(o.order_date, '%Y-%m') AS sales_month,
    SUM(oi.quantity * oi.unit_price) AS monthly_revenue,
    SUM(SUM(oi.quantity * oi.unit_price)) OVER (
        ORDER BY DATE_FORMAT(o.order_date, '%Y-%m')
    ) AS cumulative_revenue
FROM orders o
INNER JOIN order_items oi
    ON o.order_id = oi.order_id
GROUP BY DATE_FORMAT(o.order_date, '%Y-%m')
ORDER BY sales_month;

/* =====================================================
   VERIFICATION
   ===================================================== */

/* Check the number of records in each table. */
SELECT 'customers' AS table_name, COUNT(*) AS total_records FROM customers
UNION ALL
SELECT 'categories', COUNT(*) FROM categories
UNION ALL
SELECT 'products', COUNT(*) FROM products
UNION ALL
SELECT 'orders', COUNT(*) FROM orders
UNION ALL
SELECT 'order_items', COUNT(*) FROM order_items;
