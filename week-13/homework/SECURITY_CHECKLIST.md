# Security Checklist

## 1. CSRF Protection

- [x] Token generated per session — `app/core/Csrf.php`
- [x] Token embedded in all forms — `app/views/`, `views/`, `views/layout.php`
- [x] Token validated on all POST requests — `public/index.php`

## 2. XSS Prevention

- [x] Dynamic output escaped with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` — controller-provided `$escape` helpers and audited views
- [x] Audited view files:
  - `app/views/auth/login.php`
  - `app/views/auth/register.php`
  - `app/views/user/profile.php`
  - `app/views/user/change-password.php`
  - `views/layout.php`
  - `views/dashboard/index.php`
  - `views/categories/create.php`
  - `views/categories/edit.php`
  - `views/categories/index.php`
  - `views/products/create.php`
  - `views/products/edit.php`
  - `views/products/index.php`
  - `views/products/view.php`

## 3. SQL Injection Prevention

- [x] All application queries use PDO prepared statements
- [x] PDO emulate prepares disabled — `config/database.php`
- [x] Verified models and queries:
  - `app/models/UserModel.php` — user lookup, registration, profile, password, and remember-token queries
  - `models/CategoryModel.php` — category CRUD queries
  - `models/ProductModel.php` — filtered product queries and product CRUD
  - `models/DashboardModel.php` — dashboard summary query
- [x] User/model values are supplied as bound parameters or `execute()` parameters

## 4. Security Headers

- [x] `X-Content-Type-Options: nosniff` — `public/index.php`
- [x] `X-Frame-Options: DENY` — `public/index.php`
- [x] `X-XSS-Protection: 1; mode=block` — `public/index.php`
- [x] `Referrer-Policy: strict-origin-when-cross-origin` — `public/index.php`
- [x] `Content-Security-Policy` — `public/index.php`

## 5. Rate Limiting

- [x] Maximum 5 attempts per 15 minutes — `app/core/RateLimiter.php`
- [x] Lockout message displayed — `app/controllers/AuthController.php`
- [x] Counter resets on successful login — `app/controllers/AuthController.php`
- [x] Expired entries are excluded when read and block state is checked
- [x] File storage is outside `public/`; `storage/ratelimit/.htaccess` denies web access

## 6. File Upload Security

- [x] Extension allowlist for JPG, JPEG, PNG, and GIF — `controllers/ProductController.php`
- [x] MIME validation using `finfo_file()` — `controllers/ProductController.php`
- [x] Image verification using `getimagesize()` — `controllers/ProductController.php`
- [x] Maximum 2 MB validation
- [x] Randomized 32-character hexadecimal filenames
- [x] Upload directory protected — `public/uploads/.htaccess`

## 7. Authentication Security

- [x] `password_hash()` with `PASSWORD_DEFAULT` — `app/controllers/AuthController.php`
- [x] Password verification uses `password_verify()` — `app/controllers/AuthController.php`
- [x] `session_regenerate_id(true)` on login and remember-me restoration — `app/core/Auth.php`
- [x] Session inactivity timeout of 30 minutes — `app/core/Auth.php`
- [x] Remember-me tokens generated securely and only SHA-256 hashes stored — `app/core/Auth.php`, `app/models/UserModel.php`
- [x] Remember-me and session cookies use HttpOnly and SameSite; Secure is enabled for HTTPS contexts
- [x] Logout clears session and remember-me cookie/token

## 8. Additional Measures

- [x] User-facing errors do not expose database or PHP internals
- [x] Database credentials remain in `config/database.php`
- [x] `display_errors` is disabled in `public/index.php`
- [ ] Database credentials should be moved to environment variables before production deployment
- [ ] HTTPS and certificate setup are local-environment dependent
