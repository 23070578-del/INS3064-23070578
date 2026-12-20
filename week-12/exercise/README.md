# INS3064 Week 12 — Exercise 12 Product Manager

A standalone PHP and MySQL product inventory exercise. It demonstrates product CRUD, validated image uploads, session messages, and a dashboard with inventory statistics.

## Requirements

- XAMPP with Apache and MySQL running
- PHP 8 with PDO MySQL and Fileinfo enabled
- A modern web browser

## Database configuration

On the first request, `config.php` creates a dedicated database named `ins3064_week12_exercise_product_manager`, its tables, and four sample categories plus five sample products. The seed marker prevents sample data from being added again after a user deletes a sample product.

The local defaults are `127.0.0.1`, user `root`, and an empty password, matching a standard XAMPP setup. To use different settings, define these environment variables for PHP/Apache before starting the service:

- `INS3064_EX12_DB_HOST`
- `INS3064_EX12_DB_USER`
- `INS3064_EX12_DB_PASSWORD`

Database errors are logged on the server and are not displayed to visitors. You can inspect the created database in phpMyAdmin at `http://localhost/phpmyadmin`.

## Run the project

1. Keep this project at `C:\xampp2\htdocs\INS3064\week-12\exercise\product_manager`.
2. Ensure `uploads/` is writable by Apache. The application creates the folder if it is missing.
3. Ensure Fileinfo is enabled in the active XAMPP PHP configuration for image MIME checks.
4. Start Apache and MySQL in the XAMPP Control Panel.
5. Open **http://localhost/INS3064/week-12/exercise/product_manager/index.php**.

## Features

- Product list with joined category names, product count, price, stock, and actions
- Create, edit, and confirmation-based delete using prepared statements and POST-Redirect-GET
- Required category selection and server validation for name, price, and stock
- JPEG, PNG, GIF, and WEBP uploads, limited to 2 MB, checked by extension and Fileinfo MIME
- Random image filenames, image previews, safe replacement, and cleanup on replacement/deletion
- Dashboard totals for products, inventory value, average price, and low stock
- Products-per-category table, low-stock alert, and most-expensive-product card
- Responsive navy, white, and light-gray interface

## Folder structure

```text
product_manager/
├── config.php
├── helpers.php
├── header.php
├── footer.php
├── index.php
├── create.php
├── edit.php
├── delete.php
├── dashboard.php
├── style.css
├── README.md
└── uploads/
    └── .htaccess
```

## Exercise 12 demo video

Demo video URL: **[Add your Exercise 12 demo video URL here]**
