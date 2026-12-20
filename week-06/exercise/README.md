# Week 6 Exercise

This folder contains Week 6 exercises.
# Week 06 – Exercise: Database Design

## 1. Overview

This exercise focuses on relational database design, table relationships, constraints, indexes, and database normalization using MySQL.

## 2. Exercise Tasks

### Part A: Blog Database

Created a blogging platform database with six tables:

- `blog_users`
- `categories`
- `posts`
- `comments`
- `tags`
- `post_tags`

Implemented one-to-many and many-to-many relationships using primary keys and foreign keys.

### Part B: E-commerce Database

Created an e-commerce database with five tables:

- `customers`
- `categories`
- `products`
- `orders`
- `order_items`

Implemented table relationships, unique constraints, indexes, and appropriate data types.

### Part C: Database Normalization

Normalized a student course registration database into four tables:

- `students`
- `instructors`
- `courses`
- `enrollments`

Applied First Normal Form (1NF), Second Normal Form (2NF), and Third Normal Form (3NF).

Used JOIN queries to reconstruct the original data. The query successfully returned five rows.

## 3. Files

- `session06_exercise.sql` – SQL script for all three exercise parts.

## 4. How to Run

1. Start Apache and MySQL in XAMPP Control Panel.
2. Open phpMyAdmin.
3. Import `session06_exercise.sql`.
4. Check the following databases:
   - `blog_db`
   - `ecommerce_db`
   - `normalization_db`
5. Run the JOIN query in `normalization_db` to verify the reconstructed data.

**Note:** The SQL script uses `DROP DATABASE IF EXISTS` for the three exercise databases. Back up existing databases with these names before importing.

## 5. What I Learned

- How to design relational databases.
- How to create primary keys and foreign keys.
- How to implement one-to-many and many-to-many relationships.
- How to use constraints and indexes.
- How to normalize databases into 3NF.
- How to use JOIN queries to combine data from multiple tables.

## 6. Video Demonstration

YouTube: https://youtu.be/r0PfMaGeH90
