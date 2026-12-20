# Week 4 Homework

This folder contains Week 4 homework assignments.
# Week 04 – Homework 04: University Course Registration System

## Task

Design and create a relational database for a University Course Registration System using MySQL.

The database manages academic departments, instructors, students, courses, semesters, and student course registrations.

## Files

| File | Purpose |
|---|---|
| `university_db.sql` | SQL script to create the database, tables, relationships, constraints, and sample data. |

## Database Structure

The database is named `university_db` and contains six tables:

- `departments` – stores academic department information.
- `instructors` – stores instructor information and department relationships.
- `students` – stores student information and their academic departments.
- `courses` – stores course information, departments, and instructors.
- `semesters` – stores academic semester information.
- `enrollments` – connects students, courses, and semesters.

## What I Built

- Created the `university_db` database.
- Designed six related tables.
- Defined primary keys and foreign keys.
- Applied appropriate data types and constraints.
- Added sample data to the tables.
- Used the enrollment table to represent the many-to-many relationship between students and courses.

## How to Run

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Select the **Import** tab.
4. Choose `university_db.sql`.
5. Click **Import** or **Go** to execute the SQL file.
6. Check the database and its tables in phpMyAdmin.

## What I Learned

- How to design a relational database.
- How to create tables and define primary and foreign keys.
- How to use constraints to maintain data integrity.
- How to model relationships between students, courses, and semesters.

## Problems and How I Solved Them

I used phpMyAdmin to execute the SQL script and check the database structure and sample records. I reviewed the table relationships and query results to verify the database.

## Demo Video

https://youtu.be/qD8dS5oUMFg
