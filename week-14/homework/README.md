# INS3064 – Homework 14: Security Audit and Hardening

## 1. Project Overview

This homework improves the security of the Product Management System developed in previous weeks.

The main purpose is to identify security vulnerabilities and implement security measures to protect user accounts, product data, and uploaded files.

## 2. Technologies Used

- PHP 8
- MySQL
- PDO
- HTML5
- CSS3
- JavaScript
- XAMPP

## 3. Security Features

### 3.1 CSRF Protection

- Implemented CSRF tokens for forms.
- Validates CSRF tokens before processing POST requests.
- Returns HTTP 403 when a token is missing or invalid.

### 3.2 XSS Protection

- Uses `htmlspecialchars()` to escape dynamic output.
- Protects pages from Cross-Site Scripting attacks.

### 3.3 SQL Injection Protection

- Uses PDO prepared statements.
- Disables emulated prepared statements.

### 3.4 Security Headers

- Adds security-related HTTP response headers.
- Helps protect against common browser-based attacks.

### 3.5 Login Rate Limiting

- Limits failed login attempts.
- Allows a maximum of 5 failed attempts within 15 minutes.

### 3.6 Secure File Upload

- Allows supported image formats.
- Checks file extensions and MIME types.
- Limits uploaded files to 2 MB.
- Generates random filenames.
- Protects the upload directory.

### 3.7 Session and Authentication Security

- Uses password hashing and verification.
- Regenerates session IDs after login.
- Supports secure logout and session cleanup.
- Protects authenticated pages.

## 4. Project Structure

```text
product_app/
├── app/
│   ├── controllers/
│   ├── core/
│   ├── models/
│   └── views/
├── config/
├── controllers/
├── models/
├── sql/
├── storage/
├── views/
├── public/
│   └── uploads/
├── SECURITY_CHECKLIST.md
└── README.md
```

## 5. Database Configuration

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin.
3. Select the `product_management` database.
4. Check the database connection settings in the project configuration.

Default local XAMPP settings:

- Host: `localhost`
- Database: `product_management`
- Username: `root`
- Password: Empty

## 6. How to Run

1. Copy the project into:

   `C:\xampp2\htdocs\INS3064\product_app`

2. Start Apache and MySQL in XAMPP.
3. Open the project in your browser using the correct application entry point.

## 7. Security Testing Checklist

- [ ] Test valid and invalid CSRF tokens.
- [ ] Test that invalid POST requests return HTTP 403.
- [ ] Check XSS output escaping.
- [ ] Review PDO prepared statements.
- [ ] Check security response headers.
- [ ] Test login rate limiting.
- [ ] Test image upload validation.
- [ ] Check authentication and session protection.
- [ ] Review `SECURITY_CHECKLIST.md`.

## 8. Security Documentation

The `SECURITY_CHECKLIST.md` file contains the security audit checklist and implemented security measures.

## 9. Conclusion

Homework 14 focuses on improving application security.

The project implements CSRF protection, XSS prevention, SQL injection protection, login rate limiting, secure file uploads, and session security.

These improvements help make the Product Management System safer and more reliable.

## 10. Video Demonstration

YouTube Video:https://youtu.be/2h6lGg9rt3A
