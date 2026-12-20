# INS3064 Homework 12 — Product Management System

A PHP MVC application for managing product categories and products with MySQL/MariaDB. It includes product image uploads, catalog search and filtering, and paginated product listings.

## Technologies

- PHP 8
- MySQL or MariaDB
- PDO with prepared statements
- HTML5 and CSS
- XAMPP / Apache

## Required software

- XAMPP with Apache and MySQL enabled
- PHP Fileinfo extension enabled for image MIME validation
- A browser

## Database setup

1. Start Apache and MySQL in the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin`.
3. Use **Import** and select `sql/schema.sql`.
4. Confirm the `product_management` database contains `categories` and `products`.

The schema creates the database and tables and adds sample rows. Product categories may be left blank; deleting a category sets a linked product's `category_id` to `NULL`.

## Database configuration

The application loads its PDO connection from `config/database.php`. If your local MySQL host, database name, username, or password differs, update those values in that file. Keep database credentials out of public pages and version-controlled screenshots.

## Run with XAMPP

1. Place this project at `C:\xampp2\htdocs\INS3064\product_app` (or use the equivalent `htdocs` location on your computer).
2. Make sure `public/uploads/` exists and is writable by Apache.
3. Enable PHP's Fileinfo extension in the XAMPP PHP configuration if it is not already enabled.
4. Start Apache and MySQL.
5. Open **http://localhost/INS3064/product_app/public/index.php**.

## Features

- Category create, list, edit, and POST delete
- Product create, list, detail, edit, and POST delete
- Optional category assignment with database `ON DELETE SET NULL` behavior
- JPEG, PNG, and GIF uploads (maximum 2 MB), MIME/extension validation, generated filenames, and safe replacement/deletion
- Partial product-name search and category filtering, including combined filters
- Ten products per page with filter-preserving pagination
- Session flash messages, CSRF token checks, server-side validation, and escaped output
- Responsive admin dashboard and catalog interface

## Project structure

```text
product_app/
├── config/
│   └── database.php
├── controllers/
│   ├── CategoryController.php
│   ├── DashboardController.php
│   └── ProductController.php
├── models/
│   ├── CategoryModel.php
│   ├── DashboardModel.php
│   └── ProductModel.php
├── public/
│   ├── css/
│   │   └── style.css
│   ├── uploads/
│   │   └── .htaccess
│   ├── db_connection_test.php
│   └── index.php
├── sql/
│   └── schema.sql
└── views/
    ├── categories/
    │   ├── create.php
    │   ├── edit.php
    │   └── index.php
    ├── dashboard/
    │   └── index.php
    ├── products/
    │   ├── create.php
    │   ├── edit.php
    │   ├── index.php
    │   └── view.php
    └── layout.php
```

## Demo video

Homework 12 demo video URL: **[Add your demo video URL here]**
