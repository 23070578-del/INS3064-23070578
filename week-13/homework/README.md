# INS3064 Homework 15 — Product Management System

A PHP MVC application with MySQL/MariaDB for managing categories and products. It preserves the existing CRUD, authentication, profile, password-change, remember-me, and Homework 14 security features, and adds the Homework 15 jQuery/AJAX interface and JSON API.

## Project overview

The application provides a dashboard, category management, product management, account registration and login, profile updates, password changes, optional remember-me sessions, product image uploads, and server-side validation.

## Requirements

- PHP 8 with PDO MySQL support
- PHP Fileinfo and GD/getimagesize support
- MySQL or MariaDB
- Apache through XAMPP
- A modern browser

## Installation and database setup

1. Place the project at `C:\xampp2\htdocs\INS3064\product_app`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Import `sql/schema.sql`, or create/import it through MySQL.
5. The existing database name is `product_management`.
6. Configuration is in `config/database.php`. Update the host, database, username, and password if needed.
7. The application creates the `users` table on the first request if it is missing.
8. Make `public/uploads/` writable by Apache.
9. Importing the schema again does not reset existing records or insert duplicate sample records.

## How to run locally

1. Start Apache and MySQL.
2. Open `http://localhost/INS3064/product_app/public/`.
3. Register an account.
4. Sign in with the username or email and password.

Exact local URL: `http://localhost/INS3064/product_app/public/`

## Authentication features

- Registration with username, email, password, and confirmation validation
- Password hashing with `password_hash()` and `PASSWORD_DEFAULT`
- Login verification with `password_verify()`
- Session ID regeneration after login
- 30-minute session inactivity timeout
- Remember-me login with a random token and a SHA-256 database hash
- HttpOnly and SameSite cookies; Secure is enabled automatically over HTTPS
- Profile email update
- Password change
- Logout that clears the session and remember-me state

## Homework 14 security features

- Central CSRF generation and validation for every POST request
- Escaped dynamic output in every application view
- PDO prepared statements with emulated prepares disabled
- Central security response headers
- File-based login rate limiting: maximum 5 failures in 15 minutes
- 2 MB upload limit
- JPG, JPEG, PNG, and GIF extension allowlist
- `finfo_file()` MIME validation
- `getimagesize()` image validation
- Random 32-character hexadecimal upload filenames
- Protected upload and rate-limit directories

## Homework 15 AJAX API

Protected API endpoints use the existing session authentication and CSRF token:

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/api/products` | List products; supports `search` and `category_id` query parameters |
| POST | `/api/products` | Create a product and optionally upload an image using multipart FormData |
| DELETE | `/api/products/{id}` | Delete a product |
| GET | `/api/categories` | List categories |

Query/route examples:

- `index.php?route=api&resource=products&search=mouse&category_id=1`
- `index.php?route=api&resource=categories`
- Pretty URLs such as `/public/api/products` are supported when Apache rewrite rules are enabled.

The API response format is:

```json
{
  "success": true,
  "data": {},
  "message": "Products retrieved successfully.",
  "errors": {}
}
```

Post and delete operations require the existing `csrf_token` session value. AJAX requests include `X-Requested-With: XMLHttpRequest`.

## Homework 15 AJAX features

- jQuery 3.7.1 is loaded from jsDelivr
- The product table loads through `GET /api/products`
- Add and delete operations work without a full page reload
- Search is debounced by 300 milliseconds
- Search and category filters combine
- Loading indicator and success/error notifications are shown
- Validation errors remain visible in the add-product modal
- Dynamic product values are inserted through jQuery text/attribute APIs or safely encoded
- The existing server-rendered PHP forms remain the non-JavaScript fallback

## Main project structure

```text
product_app/
├── app/
│   ├── controllers/
│   ├── core/
│   └── models/
│   └── views/
├── config/
├── controllers/
├── models/
├── public/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── app.js
│   ├── uploads/
│   └── index.php
├── sql/
├── storage/ratelimit/
├── views/
├── SECURITY_CHECKLIST.md
└── README.md
```

## Testing instructions

1. Register and sign in.
2. Create, edit, view, filter, and delete categories.
3. Create, edit, view, filter, and delete products.
4. Test valid and invalid image uploads.
5. Submit an existing POST form after removing or changing its CSRF token; the result should be HTTP 403.
6. Make five failed login attempts and verify the lockout message.
7. Sign in successfully and verify that the failed-attempt counter is reset.
8. Log out and verify that protected routes require login again.
9. Check developer tools for the configured security response headers.
10. Run PHP syntax checks:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

### Homework 15 AJAX tests

1. Sign in, open the product list, and verify that it loads through AJAX.
2. Add a product through the modal without a full-page reload.
3. Upload a valid JPEG, PNG, or GIF and verify the new thumbnail.
4. Delete a product after confirmation and verify it fades out.
5. Type in search and verify that it waits 300 milliseconds after typing stops.
6. Clear search and verify all products return.
7. Select a category and verify combined search/category filtering.
8. Submit invalid product data and verify inline validation errors.
9. Submit an invalid CSRF token directly to the API and verify HTTP 403 JSON.
10. Disable JavaScript and verify the existing PHP product forms still work.

## Homework 14 demo video

**Homework 14 demo video URL: [Add your Homework 14 demo video URL here]**

## Homework 15 demo video

**Homework 15 demo video URL: [Add your Homework 15 demo video URL here]**
