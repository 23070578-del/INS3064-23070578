
-- =========================================================
-- INS3064 - WEEK 06 EXERCISE
-- Topic: Database Design and Normalization
-- Student: Nguyen Thi Thao
-- Student ID: 23070578
-- =========================================================


-- =========================================================
-- EXERCISE A: BLOG DATABASE DESIGN
-- =========================================================

DROP DATABASE IF EXISTS blog_db;

CREATE DATABASE blog_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE blog_db;

-- Table 1: blog_users
CREATE TABLE blog_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table 2: categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Table 3: posts
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NULL,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    body TEXT NOT NULL,
    status ENUM('draft', 'published') DEFAULT 'draft',
    published_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_posts_user
        FOREIGN KEY (user_id)
        REFERENCES blog_users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_posts_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Table 4: comments
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_comments_post
        FOREIGN KEY (post_id)
        REFERENCES posts(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_comments_user
        FOREIGN KEY (user_id)
        REFERENCES blog_users(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Table 5: tags
CREATE TABLE tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Junction table: post_tags
CREATE TABLE post_tags (
    post_id INT NOT NULL,
    tag_id INT NOT NULL,

    PRIMARY KEY (post_id, tag_id),

    CONSTRAINT fk_post_tags_post
        FOREIGN KEY (post_id)
        REFERENCES posts(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_post_tags_tag
        FOREIGN KEY (tag_id)
        REFERENCES tags(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Sample data
INSERT INTO blog_users (username, email, password_hash) VALUES
('thao', 'thao@example.com', 'hash_thao'),
('minh', 'minh@example.com', 'hash_minh'),
('linh', 'linh@example.com', 'hash_linh');

INSERT INTO categories (name, slug) VALUES
('Technology', 'technology'),
('Travel', 'travel'),
('Education', 'education');

INSERT INTO posts
(user_id, category_id, title, slug, body, status, published_at)
VALUES
(1, 1, 'Introduction to MySQL', 'introduction-to-mysql',
 'A beginner guide to MySQL.', 'published', '2026-12-01 09:00:00'),
(2, 2, 'Travel Tips', 'travel-tips',
 'Useful tips for planning a trip.', 'published', '2026-12-02 10:00:00'),
(1, 3, 'Learning Database Design', 'learning-database-design',
 'An introduction to database design.', 'draft', NULL);

INSERT INTO comments (post_id, user_id, body) VALUES
(1, 2, 'Very useful article.'),
(1, 3, 'Thank you for sharing.'),
(2, 1, 'Great travel tips.');

INSERT INTO tags (name, slug) VALUES
('PHP', 'php'),
('MySQL', 'mysql'),
('Design', 'design');

INSERT INTO post_tags (post_id, tag_id) VALUES
(1, 1),
(1, 2),
(2, 3),
(3, 2),
(3, 3);

-- Check Exercise A
SHOW TABLES;

SELECT * FROM blog_users;
SELECT * FROM categories;
SELECT * FROM posts;
SELECT * FROM comments;
SELECT * FROM tags;
SELECT * FROM post_tags;


-- =========================================================
-- EXERCISE B: E-COMMERCE DATABASE DESIGN
-- =========================================================

DROP DATABASE IF EXISTS ecommerce_db;

CREATE DATABASE ecommerce_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ecommerce_db;

-- Table 1: customers
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_customers_email (email)
) ENGINE=InnoDB;

-- Table 2: categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    parent_id INT NULL,

    CONSTRAINT fk_categories_parent
        FOREIGN KEY (parent_id)
        REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Table 3: products
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT chk_products_price
        CHECK (price > 0),

    CONSTRAINT chk_products_stock
        CHECK (stock_quantity >= 0),

    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_products_category (category_id)
) ENGINE=InnoDB;

-- Table 4: orders
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    status ENUM(
        'pending',
        'processing',
        'shipped',
        'delivered',
        'cancelled'
    ) DEFAULT 'pending',
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT chk_orders_total
        CHECK (total_amount >= 0),

    CONSTRAINT fk_orders_customer
        FOREIGN KEY (customer_id)
        REFERENCES customers(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_orders_customer (customer_id),
    INDEX idx_orders_status (status)
) ENGINE=InnoDB;

-- Table 5: order_items
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,

    CONSTRAINT chk_order_items_quantity
        CHECK (quantity > 0),

    CONSTRAINT chk_order_items_price
        CHECK (unit_price > 0),

    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id)
        REFERENCES orders(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_order_product (order_id, product_id)
) ENGINE=InnoDB;

-- Sample data
INSERT INTO customers (full_name, email, phone, address) VALUES
('Nguyen An', 'an@example.com', '0901000001', 'Hanoi'),
('Tran Binh', 'binh@example.com', '0901000002', 'Thanh Hoa'),
('Le Chi', 'chi@example.com', '0901000003', 'Da Nang'),
('Pham Dung', 'dung@example.com', '0901000004', 'Ho Chi Minh City'),
('Hoang Giang', 'giang@example.com', '0901000005', 'Hai Phong');

INSERT INTO categories (name, parent_id) VALUES
('Electronics', NULL),
('Books', NULL),
('Smartphones', 1),
('Laptops', 1);

INSERT INTO products
(category_id, name, description, price, stock_quantity)
VALUES
(3, 'Smartphone A', 'A modern smartphone.', 12000000, 20),
(3, 'Smartphone B', 'A budget smartphone.', 6500000, 30),
(4, 'Laptop A', 'A laptop for students.', 18000000, 10),
(4, 'Laptop B', 'A business laptop.', 25000000, 8),
(2, 'SQL for Beginners', 'A database learning book.', 250000, 50),
(2, 'Database Design', 'A book about database design.', 320000, 40);

INSERT INTO orders (customer_id, status, total_amount) VALUES
(1, 'delivered', 12250000),
(2, 'processing', 18000000),
(3, 'shipped', 25000000),
(4, 'pending', 6500000),
(5, 'delivered', 500000);

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1, 1, 1, 12000000),
(1, 5, 1, 250000),
(2, 3, 1, 18000000),
(3, 4, 1, 25000000),
(4, 2, 1, 6500000),
(5, 5, 2, 250000);

-- Check Exercise B
SHOW TABLES;

SELECT * FROM customers;
SELECT * FROM categories;
SELECT * FROM products;
SELECT * FROM orders;
SELECT * FROM order_items;


-- =========================================================
-- EXERCISE C: NORMALIZE THIS (CHALLENGE / BONUS)
-- =========================================================

DROP DATABASE IF EXISTS normalization_db;

CREATE DATABASE normalization_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE normalization_db;

/*
Normalization explanation:

1NF:
Each column contains atomic values. There are no repeating groups.

2NF:
Student information and instructor information are stored
in separate tables. Non-key attributes depend on the whole key.

3NF:
Course information is separated from enrollment information.
Instructor details are stored in the instructors table.
The instructor email is not repeated in course enrollment rows.

The design uses four related tables:
students, instructors, courses, and enrollments.
*/

-- Table 1: students
CREATE TABLE students (
    student_id INT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Table 2: instructors
CREATE TABLE instructors (
    instructor_id INT AUTO_INCREMENT PRIMARY KEY,
    instructor_name VARCHAR(100) NOT NULL,
    instructor_email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Table 3: courses
CREATE TABLE courses (
    course_code VARCHAR(20) PRIMARY KEY,
    course_name VARCHAR(150) NOT NULL,
    instructor_id INT NOT NULL,

    CONSTRAINT fk_courses_instructor
        FOREIGN KEY (instructor_id)
        REFERENCES instructors(instructor_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Table 4: enrollments
CREATE TABLE enrollments (
    student_id INT NOT NULL,
    course_code VARCHAR(20) NOT NULL,
    grade VARCHAR(5) NOT NULL,
    semester VARCHAR(20) NOT NULL,

    PRIMARY KEY (student_id, course_code),

    CONSTRAINT fk_enrollments_student
        FOREIGN KEY (student_id)
        REFERENCES students(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_enrollments_course
        FOREIGN KEY (course_code)
        REFERENCES courses(course_code)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Insert normalized sample data
INSERT INTO students
(student_id, student_name, student_email)
VALUES
(1, 'An Nguyen', 'an@vnu.edu.vn'),
(2, 'Binh Tran', 'binh@vnu.edu.vn'),
(3, 'Chi Le', 'chi@vnu.edu.vn');

INSERT INTO instructors
(instructor_name, instructor_email)
VALUES
('Dr. Tuan', 'tuan@vnu.edu.vn'),
('Dr. Lan', 'lan@vnu.edu.vn'),
('Dr. Hung', 'hung@vnu.edu.vn');

INSERT INTO courses
(course_code, course_name, instructor_id)
VALUES
('CS101', 'Intro to CS', 1),
('MA201', 'Linear Algebra', 2),
('PH100', 'Physics I', 3);

INSERT INTO enrollments
(student_id, course_code, grade, semester)
VALUES
(1, 'CS101', 'A', 'Fall2024'),
(1, 'MA201', 'B+', 'Fall2024'),
(2, 'CS101', 'A-', 'Fall2024'),
(3, 'CS101', 'B', 'Fall2024'),
(3, 'PH100', 'A', 'Spr2025');

-- Reconstruct the original five rows
SELECT
    s.student_id,
    s.student_name,
    s.student_email,
    c.course_code,
    c.course_name,
    i.instructor_name,
    i.instructor_email,
    e.grade,
    e.semester
FROM enrollments AS e
INNER JOIN students AS s
    ON e.student_id = s.student_id
INNER JOIN courses AS c
    ON e.course_code = c.course_code
INNER JOIN instructors AS i
    ON c.instructor_id = i.instructor_id
ORDER BY s.student_id, c.course_code;

-- Check Exercise C
SHOW TABLES;

SELECT * FROM students;
SELECT * FROM instructors;
SELECT * FROM courses;
SELECT * FROM enrollments;

-- =========================================================
-- END OF WEEK 06 EXERCISE
-- =========================================================
