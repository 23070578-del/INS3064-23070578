# Week 10 Exercise

This folder contains Week 10 exercises.
# Week 10 Exercise – PHP with MySQL

## 1. Overview

This exercise focuses on connecting PHP with MySQL and building a Product Management System.

The application uses PDO to connect to the database and perform database operations.

## 2. Files

- `session10_exercise.php` – Main PHP application containing the database connection, product management, search, and pagination features.

## 3. Database

Database name: `store_db`

Table name: `products`

The products table contains:
- id
- name
- description
- price
- stock
- category
- created_at

## 4. Features

### Part A – Connect and Read
- Connect PHP to MySQL using PDO.
- Retrieve and display product information.

### Part B – Full CRUD
- Create new products.
- Read product information.
- Update existing products.
- Delete products.
- Use prepared statements for database operations.

### Part C – Pagination and Search
- Search products by name or category.
- Display products using pagination.
- Navigate between pages.

## 5. How to Run

1. Start Apache and MySQL using XAMPP.
2. Create the `store_db` database and the `products` table in phpMyAdmin.
3. Place `session10_exercise.php` inside the `week-10-exercise` folder in the XAMPP `htdocs` directory.
4. Open the browser and visit:

   `http://localhost/week-10-exercise/session10_exercise.php`

## 6. What I Learned

- Connecting PHP to MySQL using PDO.
- Using prepared statements.
- Performing CRUD operations.
- Implementing search functionality.
- Implementing pagination.

## 7. Video Demonstration

Exercise 10 Video: https://youtu.be/z8sEABb3M9I
