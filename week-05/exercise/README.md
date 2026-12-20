# Week 5 Exercise

This folder contains Week 5 exercises.
# Exercise 05 – Introduction to SQL

## 1. Overview

This exercise focuses on practicing SQL queries using MySQL and phpMyAdmin. I work with the existing `shop_db` database created in Week 4.

## 2. Objectives

- Practice INSERT, SELECT, UPDATE, and DELETE statements.
- Filter data using WHERE, AND, OR, LIKE, BETWEEN, and IN.
- Sort and limit query results.
- Use aggregate functions such as COUNT, SUM, AVG, MIN, and MAX.
- Practice GROUP BY and HAVING.
- Create simple product reports using SQL.

## 3. Files

- `session05_exercise.sql`: SQL queries for Exercise 05.

## 4. How to Run

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin.
3. Select the existing `shop_db` database.
4. Open the `session05_exercise.sql` file.
5. Copy and execute the SQL statements in phpMyAdmin.

**Note:** This exercise uses the existing `shop_db` database from Week 4. Do not execute the INSERT statements repeatedly because they may create duplicate products.

## 5. Tasks Completed

### Part A – Basic CRUD

- Inserted 10 new products.
- Retrieved products using different conditions.
- Updated product prices and stock quantities.
- Deleted inactive products.

### Part B – Advanced Queries

- Sorted products using ORDER BY.
- Used LIMIT and OFFSET for pagination.
- Applied aggregate functions.
- Grouped products by category.
- Filtered grouped results using HAVING.

### Part C – Reporting (Challenge)

- Calculated total inventory value.
- Classified stock status using CASE.
- Ranked products within each category.
- Grouped products into price ranges.
- Created a product dashboard.
- Displayed the top 3 products by inventory value.

## 6. What I Learned

Through this exercise, I learned how to manage product data using SQL, write advanced queries, and generate simple reports from a database.

## 7. Tools Used

- XAMPP
- MySQL / MariaDB
- phpMyAdmin
- Visual Studio Code
- GitHub

## 8. Video Demonstration

- Video: [Exercise 05 Demo] https://youtu.be/f0bmlKAfI9M
