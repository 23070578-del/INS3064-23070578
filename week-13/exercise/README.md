# INS3064 Week 13 Exercise 13 — Cookies and Sessions

A beginner-friendly PHP authentication application that demonstrates account registration, password verification, PHP sessions, persistent login cookies, and role-based access control.

## Technologies

- PHP 8
- MySQL with PDO
- HTML5 and responsive CSS
- XAMPP Apache and MySQL

## Exercise A — Login system

- Register with a unique username and email address.
- Validate usernames, email addresses, password length, and password confirmation.
- Store passwords as hashes using `password_hash()`.
- Log in with a username and verify passwords with `password_verify()`.
- Regenerate the session ID after authentication.
- Protect the dashboard and display the signed-in user's name and role.
- Show one-time success and error messages.

## Exercise B — Remember Me

- The optional Remember Me setting creates a random token for 30 days.
- The browser receives the raw token in an HttpOnly, SameSite=Lax cookie.
- Only the SHA-256 token hash and its expiration are stored in the database.
- A valid token restores the session and is rotated after use.
- Logout removes the user's remembered tokens and clears the cookie.
- Cookies use `secure=false` for local HTTP testing. Set `secure=true` before deploying over HTTPS.

## Exercise C — Role-based access

- New registrations receive the `user` role.
- The seeded admin can open the Admin Panel and view account names, emails, roles, and registration dates.
- The panel shows user/admin totals and lets admins change roles using a POST form.
- Non-admin users receive a 403 Forbidden page if they request the Admin Panel.

## Database setup

The application creates the separate `auth_app` database and its `users` and `remember_tokens` tables on the first request. It seeds the demo users only if their usernames/emails are not already present.

The default XAMPP connection in `config.php` uses host `127.0.0.1`, username `root`, and an empty password. If your local MySQL credentials differ, update the connection values in `config.php`.

### Demo accounts

| Role | Username | Password |
| --- | --- | --- |
| Admin | `admin` | `admin123` |
| User | `student` | `student123` |

These are classroom demo credentials. Change them before using the application outside a local exercise.

## Run the application with XAMPP

1. Keep the project at `C:\xampp2\htdocs\INS3064\week-13\exercise\auth_app`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open **http://localhost/INS3064/week-13/exercise/auth_app/login.php**.
4. Log in using a demo account or choose **Register** to create a user account.
5. To test role management, sign in as `admin` and open **Admin Panel**.

The `auth_app` database is independent of Homework 13's `product_management` database and the other Week 12 projects.

## Main files

```text
auth_app/
├── config.php
├── register.php
├── login.php
├── dashboard.php
├── logout.php
├── admin_dashboard.php
├── unauthorized.php
├── includes/
│   ├── header.php
│   └── footer.php
├── css/
│   └── style.css
└── README.md
```

## Demo video

Exercise 13 demo video URL: **[Add your Exercise 13 demo video URL here]**
