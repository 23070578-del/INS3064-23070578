# Week 4 Exercise

This folder contains Week 4 exercises.
# Week 04 – Exercise 04: Introduction to MySQL

## Task

Practice creating and managing relational databases using MySQL and phpMyAdmin.

The exercise includes three parts: Student Database, Product Database, and Library Database.

## Files

| File | Purpose |
|---|---|
| `session04_exercise.sql` | SQL script containing all three exercises, including database creation, table structures, relationships, constraints, and sample data. |

## Exercise A – Student Database

- Created the `student_management` database.
- Created two tables: `classes` and `students`.
- Defined primary keys and a foreign key relationship.
- Inserted two classes and five sample students.

## Exercise B – Product Database

- Created the `shop_db` database.
- Created two tables: `categories` and `products`.
- Applied primary keys, foreign keys, and data constraints.
- Inserted four categories and eight sample products.

## Exercise C – Library Database

- Created the `library_db` database.
- Created three tables: `books`, `members`, and `borrowings`.
- Defined relationships using foreign keys.
- Applied constraints to maintain data integrity.
- Inserted five books, three members, and five borrowing records.

## How to Run

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Select the **Import** tab.
4. Choose `session04_exercise.sql`.
5. Click **Import** or **Go** to execute the SQL script.
6. Check the three databases and their tables in phpMyAdmin.

## What I Learned

- How to create databases and tables using SQL.
- How to define primary keys and foreign keys.
- How to use constraints such as `NOT NULL`, `UNIQUE`, and `DEFAULT`.
- How to insert and retrieve data using SQL queries.
- How to manage related data in relational databases.

## Problems and How I Solved Them

I used phpMyAdmin to execute the SQL script and verify the databases, tables, and sample records. I checked the results using `SHOW TABLES` and `SELECT` statements.

## Demo Video

[Exercise 04 – YouTube Video] https://youtu.be/Y4ftCnri2h8
