# Week 6 Homework

This folder contains Week 6 homework assignments.
# Week 06 – Homework 06: Online Bookstore Database

## 1. Overview

This homework focuses on designing an Online Bookstore Database using MySQL. The database is designed following relational database principles and Third Normal Form (3NF).

## 2. Database Tables

The database contains 10 tables:

1. `authors`
2. `publishers`
3. `categories`
4. `books`
5. `book_authors`
6. `book_categories`
7. `customers`
8. `orders`
9. `order_items`
10. `reviews`

## 3. Database Design

The database includes:

- Primary keys and foreign keys.
- One-to-many relationships.
- Many-to-many relationships using junction tables.
- Unique constraints to prevent duplicate data.
- Check constraints and default values.
- InnoDB storage engine.
- UTF-8 character encoding (`utf8mb4`).

The database is organized to reduce data redundancy and maintain data consistency.

## 4. Files

- `bookstore_erd.md` – Database Entity Relationship Diagram and table relationships.
- `bookstore_db.sql` – SQL script for creating tables and inserting sample data.

## 5. Sample Data

The database includes sample data such as:

- 8 books.
- 6 authors.
- 4 publishers.
- 5 categories.
- 5 customers.
- 6 orders.
- At least 12 order items.
- 10 reviews.

## 6. How to Run

1. Start Apache and MySQL in XAMPP Control Panel.
2. Open phpMyAdmin.
3. Import `bookstore_db.sql`.
4. Select the bookstore database.
5. Check the tables and sample data.

## 7. What I Learned

- How to design an online bookstore database.
- How to create an Entity Relationship Diagram (ERD).
- How to implement primary keys and foreign keys.
- How to create one-to-many and many-to-many relationships.
- How to apply database normalization up to 3NF.
- How to use constraints to maintain data integrity.

## 8. Video Demonstration

YouTube: https://youtu.be/-XHJOpwM-6c
