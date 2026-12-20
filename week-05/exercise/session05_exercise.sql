
-- INS3064 - Week 05 Exercise
-- Topic: Introduction to SQL
-- Student ID: 23070578
-- Student Name: Nguyen Thi Thao
--
-- Database: shop_db
-- This exercise covers INSERT, SELECT, WHERE, UPDATE, DELETE,
-- ORDER BY, LIMIT, OFFSET, aggregate functions, GROUP BY, HAVING,
-- CASE expressions, and product ranking.

USE shop_db;

-- ============================================================
-- EXERCISE A: BASIC CRUD (REQUIRED)
-- ============================================================

-- A1. INSERT 10 new products into the products table.
-- The products use the existing category IDs from Week 04.
-- Expected output: 10 new product records are inserted.

INSERT INTO products
    (category_id, product_name, description, price, stock_qty, is_active)
VALUES
    (1, 'iPhone 15 Pro', 'Apple smartphone with advanced features', 28990000.00, 12, 1),
    (1, 'Samsung Galaxy S24 Ultra', 'Samsung premium smartphone', 26990000.00, 15, 1),
    (2, 'Dell XPS 13', 'Dell premium laptop', 32990000.00, 8, 1),
    (2, 'MacBook Pro 14', 'Apple professional laptop', 45990000.00, 6, 1),
    (3, 'Logitech Pro Mouse', 'Wireless mouse for productivity', 1290000.00, 30, 1),
    (3, 'Mechanical Keyboard Pro', 'Mechanical keyboard for work and gaming', 1890000.00, 20, 1),
    (4, 'iPad Pro 11', 'Apple professional tablet', 21990000.00, 10, 1),
    (4, 'Samsung Galaxy Tab S9', 'Samsung Android tablet', 16990000.00, 9, 1),
    (3, 'USB-C Hub', 'Multi-port USB-C adapter', 590000.00, 40, 1),
    (3, 'Wireless Headphones', 'Wireless headphones with noise cancellation', 2490000.00, 25, 1);

-- A2. SELECT all products.
-- Expected output: all products currently stored in the table.

SELECT *
FROM products;

-- A3. Use WHERE to find products with a price greater than 10,000,000.
-- Expected output: products whose price is above 10,000,000.

SELECT product_id, product_name, price
FROM products
WHERE price > 10000000;

-- A4. Use BETWEEN to find products priced from 500,000 to 2,000,000.
-- Expected output: products within the specified price range.

SELECT product_id, product_name, price
FROM products
WHERE price BETWEEN 500000 AND 2000000;

-- A5. Use LIKE to find product names containing "Pro".
-- Expected output: products whose names contain the word "Pro".

SELECT product_id, product_name, price
FROM products
WHERE product_name LIKE '%Pro%';

-- A6. Use IN to find products in categories 1 and 4.
-- Expected output: products belonging to category 1 or category 4.

SELECT product_id, category_id, product_name, price
FROM products
WHERE category_id IN (1, 4);

-- A7. Use AND to find active products priced above 10,000,000.
-- Expected output: active products with prices above 10,000,000.

SELECT product_id, product_name, price, is_active
FROM products
WHERE price > 10000000
  AND is_active = 1;

-- A8. UPDATE the price and stock quantity of iPhone 15.
-- Expected output: iPhone 15 has a price of 19,490,000
-- and a stock quantity of 18.

UPDATE products
SET price = 19490000.00,
    stock_qty = 18
WHERE product_name = 'iPhone 15';

-- Check the updated iPhone 15 record.

SELECT product_id, product_name, price, stock_qty
FROM products
WHERE product_name = 'iPhone 15';

-- A9. DELETE products that are inactive.
-- Expected output: inactive products are removed.
-- Note: In the original Week 04 data, Samsung Galaxy Tab
-- is inactive (product_id = 8).

DELETE FROM products
WHERE is_active = 0;

-- A10. Display the remaining products.
-- Expected output: all products remaining after the DELETE operation.

SELECT *
FROM products
ORDER BY product_id;


-- ============================================================
-- EXERCISE B: ADVANCED QUERIES (REQUIRED)
-- ============================================================

-- B1. Sort products by price from highest to lowest.
-- Expected output: products are displayed from the most expensive
-- to the least expensive.

SELECT product_id, product_name, price
FROM products
ORDER BY price DESC;

-- B2. Display the five most expensive products.
-- Expected output: exactly five rows, ordered by descending price.

SELECT product_id, product_name, price
FROM products
ORDER BY price DESC
LIMIT 5;

-- B3. Display the second page of products.
-- Expected output: three products, skipping the first three
-- products in ascending product_id order.

SELECT product_id, product_name, price
FROM products
ORDER BY product_id ASC
LIMIT 3 OFFSET 3;

-- B4. Find products whose names contain "Samsung".
-- Expected output: products with "Samsung" in their names.

SELECT product_id, product_name, price
FROM products
WHERE product_name LIKE '%Samsung%';

-- B5. Count the number of products in each category.
-- Expected output: one row for each category_id with its product count.

SELECT category_id, COUNT(*) AS total_products
FROM products
GROUP BY category_id
ORDER BY category_id;

-- B6. Calculate the average, minimum, and maximum product prices.
-- Expected output: one row containing the three price statistics.

SELECT
    AVG(price) AS average_price,
    MIN(price) AS minimum_price,
    MAX(price) AS maximum_price
FROM products;

-- B7. Calculate the total inventory value.
-- Expected output: one value calculated from price multiplied by stock_qty.

SELECT SUM(price * stock_qty) AS total_inventory_value
FROM products;

-- B8. Find categories with at least three products.
-- Expected output: only categories containing three or more products.

SELECT
    category_id,
    COUNT(*) AS total_products
FROM products
GROUP BY category_id
HAVING COUNT(*) >= 3
ORDER BY category_id;


-- ============================================================
-- EXERCISE C: REPORTING (CHALLENGE / BONUS)
-- ============================================================

-- C1. Calculate the total inventory value for all products.
-- Expected output: the total value of all products in stock.

SELECT
    SUM(price * stock_qty) AS total_inventory_value
FROM products;

-- C2. Classify products according to their stock quantity.
-- Expected output: each product is labelled as Out of Stock,
-- Low Stock, or In Stock.

SELECT
    product_id,
    product_name,
    stock_qty,
    CASE
        WHEN stock_qty = 0 THEN 'Out of Stock'
        WHEN stock_qty < 10 THEN 'Low Stock'
        ELSE 'In Stock'
    END AS stock_status
FROM products
ORDER BY stock_qty ASC;


-- C3. Rank products by price within each category.
-- Expected output: products are ranked from highest to lowest
-- price within their respective categories.

SET @current_category := NULL;
SET @category_rank := 0;

SELECT
    ranked_products.category_id,
    ranked_products.product_name,
    ranked_products.price,
    @category_rank := IF(
        @current_category = ranked_products.category_id,
        @category_rank + 1,
        1
    ) AS category_rank,
    @current_category := ranked_products.category_id AS category_tracker
FROM (
    SELECT category_id, product_name, price
    FROM products
    ORDER BY category_id ASC, price DESC
    LIMIT 18446744073709551615
) AS ranked_products;

-- C4. Group products into price ranges.
-- Expected output: each product is assigned to a price range.

SELECT
    product_name,
    price,
    CASE
        WHEN price < 1000000 THEN 'Budget'
        WHEN price < 10000000 THEN 'Mid-range'
        ELSE 'Premium'
    END AS price_range
FROM products
ORDER BY price ASC;

-- C5. Create a dashboard-style summary using aggregate functions.
-- Expected output: one summary row showing the number of products,
-- total stock, average price, highest price, lowest price,
-- and total inventory value.

SELECT
    COUNT(*) AS total_products,
    SUM(stock_qty) AS total_stock,
    AVG(price) AS average_price,
    MAX(price) AS highest_price,
    MIN(price) AS lowest_price,
    SUM(price * stock_qty) AS total_inventory_value
FROM products;

-- C6. Display the three products with the highest inventory value.
-- Expected output: the three products with the largest
-- price multiplied by stock_qty.

SELECT
    product_id,
    product_name,
    price,
    stock_qty,
    (price * stock_qty) AS inventory_value
FROM products
ORDER BY inventory_value DESC
LIMIT 3;

-- ============================================================
-- END OF WEEK 05 EXERCISE
-- ============================================================
