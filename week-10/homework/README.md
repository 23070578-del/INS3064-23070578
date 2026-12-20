# Week 10 Homework

This folder contains Week 10 homework assignments.
# Week 10 Homework – Contact Manager

## 1. Overview

This project is a Contact Management System developed using PHP and MySQL.

It allows users to manage contact information through a web interface.

## 2. Project Structure

```text
contact_manager/
├── setup.sql
├── config.php
├── index.php
├── add.php
├── edit.php
├── delete.php
└── style.css
```

## 3. Database

Database name: `contact_manager`

Table name: `contacts`

The database setup script creates the required table and inserts sample contact records.

## 4. Features

- Connect to MySQL using PDO.
- Display contact records.
- Add new contacts.
- Edit existing contacts.
- Delete contacts.
- Search contacts by name or email.
- Validate user input.
- Use prepared statements.
- Display feedback messages after operations.
- Apply responsive CSS styling.

## 5. How to Run

1. Start Apache and MySQL using XAMPP.
2. Open phpMyAdmin.
3. Import and execute `setup.sql` to create the database and sample data.
4. Place the `contact_manager` folder in the appropriate XAMPP `htdocs` directory.
5. Open the application in your browser.

Example URL:

`http://localhost/INS3064/contact_manager/`

## 6. What I Learned

- Connecting PHP applications to MySQL.
- Using PDO and prepared statements.
- Implementing Create, Read, Update, and Delete operations.
- Searching and validating contact information.
- Organizing a PHP project into multiple files.

## 7. Video Demonstration

Homework 10 Video:https://youtu.be/YMVc7MjaaOU
