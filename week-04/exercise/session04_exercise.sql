
-- =========================================================
-- INS3064 - WEEK 04 - EXERCISE 04
-- Student: Nguyen Thi Thao
-- Student ID: 23070578
-- Topic: Introduction to MySQL
-- Description: Student, Product and Library Databases
-- =========================================================


-- =========================================================
-- EXERCISE A: STUDENT DATABASE
-- =========================================================

DROP DATABASE IF EXISTS student_management;

CREATE DATABASE student_management
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE student_management;

-- Table 1: Classes
CREATE TABLE classes (
    class_id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(100) NOT NULL UNIQUE,
    room VARCHAR(30),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table 2: Students
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    class_id INT NULL,

    CONSTRAINT fk_students_classes
        FOREIGN KEY (class_id)
        REFERENCES classes(class_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Sample data: 2 classes
INSERT INTO classes (class_name, room) VALUES
('MIS Class 01', 'A101'),
('MIS Class 02', 'A102');

-- Sample data: 5 students
INSERT INTO students
(full_name, email, date_of_birth, gender, class_id)
VALUES
('Nguyen Thi Lan', 'lan.nguyen@example.com', '2004-03-15', 'Female', 1),
('Tran Van Minh', 'minh.tran@example.com', '2003-07-20', 'Male', 1),
('Le Thu Ha', 'ha.le@example.com', '2004-01-10', 'Female', 2),
('Pham Quang Huy', 'huy.pham@example.com', '2003-11-05', 'Male', 2),
('Do Mai Anh', 'anh.do@example.com', '2004-06-25', 'Other', 1);

-- Verify Exercise A
DESCRIBE classes;
DESCRIBE students;

SELECT * FROM classes;
SELECT * FROM students;


-- =========================================================
-- EXERCISE B: PRODUCT DATABASE
-- =========================================================

DROP DATABASE IF EXISTS shop_db;

CREATE DATABASE shop_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE shop_db;

-- Table 1: Categories
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB;

-- Table 2: Products
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock_qty INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT chk_product_price
        CHECK (price >= 0),

    CONSTRAINT chk_product_stock
        CHECK (stock_qty >= 0),

    CONSTRAINT fk_products_categories
        FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Sample data: 4 categories
INSERT INTO categories (category_name, description) VALUES
('Smartphones', 'Mobile phones and accessories'),
('Laptops', 'Personal and business laptops'),
('Accessories', 'Computer and mobile accessories'),
('Tablets', 'Portable tablet devices');

-- Sample data: 8 products
INSERT INTO products
(category_id, product_name, description, price, stock_qty, is_active)
VALUES
(1, 'iPhone 15', 'Apple smartphone', 19990000.00, 15, 1),
(1, 'Samsung Galaxy S24', 'Samsung smartphone', 18990000.00, 20, 1),
(2, 'Dell Inspiron 15', 'Dell laptop for students', 15990000.00, 10, 1),
(2, 'MacBook Air M2', 'Apple laptop', 24990000.00, 8, 1),
(3, 'Wireless Mouse', 'Wireless computer mouse', 350000.00, 50, 1),
(3, 'Mechanical Keyboard', 'Mechanical keyboard', 890000.00, 25, 1),
(4, 'iPad 10th Generation', 'Apple tablet', 10990000.00, 12, 1),
(4, 'Samsung Galaxy Tab', 'Samsung tablet', 7990000.00, 0, 0);

-- Verify Exercise B
DESCRIBE categories;
DESCRIBE products;

SELECT * FROM categories;
SELECT * FROM products;


-- =========================================================
-- EXERCISE C: LIBRARY DATABASE
-- CHALLENGE / BONUS
-- =========================================================

DROP DATABASE IF EXISTS library_db;

CREATE DATABASE library_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE library_db;

-- Table 1: Books
CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(150) NOT NULL,
    publisher VARCHAR(150),
    published_year YEAR,
    total_copies INT NOT NULL DEFAULT 1,
    available_copies INT NOT NULL DEFAULT 1,

    CONSTRAINT chk_books_total
        CHECK (total_copies >= 0),

    CONSTRAINT chk_books_available
        CHECK (
            available_copies >= 0
            AND available_copies <= total_copies
        )
) ENGINE=InnoDB;

-- Table 2: Members
CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    join_date DATE NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- Table 3: Borrowings
-- This table connects books and members.
CREATE TABLE borrowings (
    borrowing_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    member_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('borrowed', 'returned', 'overdue')
        NOT NULL DEFAULT 'borrowed',

    CONSTRAINT chk_borrowing_dates
        CHECK (
            return_date IS NULL
            OR return_date >= borrow_date
        ),

    CONSTRAINT fk_borrowings_books
        FOREIGN KEY (book_id)
        REFERENCES books(book_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_borrowings_members
        FOREIGN KEY (member_id)
        REFERENCES members(member_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Sample data: 5 books
INSERT INTO books
(isbn, title, author, publisher, published_year,
 total_copies, available_copies)
VALUES
('9786041234567', 'Learning PHP', 'John Smith', 'Tech Books', 2022, 5, 4),
('9786041234568', 'MySQL for Beginners', 'David Lee', 'IT Press', 2023, 4, 3),
('9786041234569', 'Web Development Basics', 'Mary Brown', 'Tech Books', 2021, 6, 5),
('9786041234570', 'Database Design', 'Peter Wilson', 'IT Press', 2020, 3, 2),
('9786041234571', 'Introduction to Programming', 'Anna White', 'Education Press', 2024, 5, 5);

-- Sample data: 3 members
INSERT INTO members
(full_name, email, phone, join_date, is_active)
VALUES
('Nguyen Van An', 'an.nguyen@example.com', '0901234567', '2025-01-10', 1),
('Tran Thi Binh', 'binh.tran@example.com', '0912345678', '2025-02-15', 1),
('Le Minh Chau', 'chau.le@example.com', '0987654321', '2025-03-20', 1);

-- Sample data: 5 borrowings
INSERT INTO borrowings
(book_id, member_id, borrow_date, return_date, status)
VALUES
(1, 1, '2025-04-01', NULL, 'borrowed'),
(2, 2, '2025-04-02', '2025-04-10', 'returned'),
(3, 1, '2025-04-05', NULL, 'overdue'),
(4, 3, '2025-04-08', '2025-04-15', 'returned'),
(5, 2, '2025-04-12', NULL, 'borrowed');

-- Verify Exercise C
DESCRIBE books;
DESCRIBE members;
DESCRIBE borrowings;

SELECT * FROM books;
SELECT * FROM members;
SELECT * FROM borrowings;


-- =========================================================
-- END OF WEEK 04 EXERCISE 04
-- =========================================================
