# Exercise 14 - PHP Security Methods

## Project overview

This beginner coursework project demonstrates secure login, secure file uploads, and a security audit. It is completely separate from the Week 14 homework and any previous assignment.

The exercise uses the database `secure_app`.

## Requirements

- XAMPP with Apache
- PHP 8
- MySQL or MariaDB
- PHP PDO MySQL support
- PHP Fileinfo support
- A browser

## Database setup

1. Start Apache and MySQL.
2. Open `http://localhost/phpmyadmin`.
3. Import `sql.sql` from this exercise folder.
4. Alternatively, run the SQL file through MySQL.

The setup creates the `users` and `uploaded_files` tables.

## How to run Exercise A

1. Open `http://localhost/INS3064/week-14/exercise/secure_app/register.php`.
2. Register a new account.
3. Open `http://localhost/INS3064/week-14/exercise/secure_app/login.php`.
4. Log in and open the dashboard.

Exercise A files are in `secure_app/`.

## How to run Exercise B

1. Sign in first.
2. Open `http://localhost/INS3064/week-14/exercise/secure_app/uploads_form.php`.
3. Upload a valid JPEG, PNG, GIF, or WebP image no larger than 2 MB.
4. Stored files are kept in `secure_app/secure_uploads/`.
5. Metadata and file IDs can be used with `view_file.php?id=1`.

Direct access to the upload directory is denied by `.htaccess`.

## Exercise C explanation

`vulnerable.php` is intentionally disabled and is only a labelled learning example. It must not be executed or deployed.

`security_audit.md` lists all 17 issues and maps each issue to exact lines in `vulnerable.php`.

`secure_version.php` demonstrates the corrected beginner-friendly login, registration, CSRF, database, output escaping, and upload patterns.

## Main project structure

```text
week-14/exercise/
├── secure_app/
│   ├── config.php
│   ├── login.php
│   ├── register.php
│   ├── dashboard.php
│   ├── logout.php
│   ├── uploads_form.php
│   ├── uploads_handler.php
│   ├── view_file.php
│   ├── style.css
│   └── secure_uploads/
│       └── .htaccess
├── vulnerable.php
├── security_audit.md
├── secure_version.php
├── sql.sql
└── README.md
```

## Security features implemented

- Session-based CSRF tokens and `hash_equals()` validation
- Password hashing with `PASSWORD_DEFAULT`
- Password verification with `password_verify()`
- Session ID regeneration after login
- PDO prepared statements
- Emulated prepared statements disabled
- Output escaping with `htmlspecialchars()`
- Authentication checks on protected pages
- 2 MB upload limit
- Real MIME validation with `finfo_file()`
- Image validation with `getimagesize()`
- Extension/MIME matching
- Random stored filenames
- Protected upload directory
- Authenticated file metadata viewing
- Central security headers in the secure application

## Testing instructions

1. Import `sql.sql`.
2. Register a valid account.
3. Attempt duplicate registration.
4. Log in with valid and invalid credentials.
5. Open the dashboard and verify the username and email.
6. Open a protected page in a logged-out browser session and confirm it redirects to login.
7. Upload valid and invalid files.
8. Try direct access to `secure_uploads/` and confirm denial.
9. Open `view_file.php` with a valid ID while authenticated.
10. Open `vulnerable.php` and confirm it returns HTTP 403 and does not process vulnerable code.
11. Inspect `security_audit.md` for all 17 numbered issues.
12. Run PHP syntax checks with XAMPP's PHP executable.

## Exercise 14 demo video

**Exercise 14 demo video URL: [Add your Exercise 14 demo video URL here]**
