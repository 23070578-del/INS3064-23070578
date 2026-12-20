# Security Audit: 17 Vulnerabilities

The intentionally vulnerable example is [vulnerable.php](vulnerable.php). It is disabled and must not be executed. The fixes are demonstrated in [secure_version.php](secure_version.php).

| # | Exact line(s) | Vulnerability type | Security risk | Fix in secure_version.php |
|---|---|---|---|---|
| 1 | 13-14 | SQL injection | Direct user input is concatenated into the login query, allowing query manipulation. | Lines 142-149 use a PDO prepared statement and a `:username` parameter. |
| 2 | 17-20 | SQL injection | Duplicate username/email checks interpolate POST values into SQL. | Lines 101-106 use one prepared statement with named parameters for duplicate checks. |
| 3 | 24-26 | SQL injection | Registration inserts username, email, and password through unsafely constructed SQL. | Lines 107-116 insert all values with named PDO parameters. |
| 4 | 28-29 | Plaintext password storage | A password is stored without hashing, exposing users if the table is compromised. | Lines 113-115 use `password_hash(..., PASSWORD_DEFAULT)`. |
| 5 | 31-32 | Weak password verification | Direct plaintext comparison does not verify a securely hashed password. | Lines 146-147 use `password_verify()`. |
| 6 | 34-36 | Missing session fixation protection | Logging in without regenerating the session ID allows fixation attacks. | Lines 148-152 call `session_regenerate_id(true)` before storing the authenticated session. |
| 7 | 38-41 | Login account disclosure | A username-specific message distinguishes valid and invalid accounts. | Lines 146-147 return the generic message “Invalid username or password.” |
| 8 | 43-45 | CSRF | Registration forms and handlers have no CSRF token or validation. | Lines 79-82 validate the token; lines 95-98, 126-129, and 155-158 render hidden CSRF fields. |
| 9 | 47-49 | CSRF and validation | Login forms have no CSRF protection or request validation. | Lines 79-82 validate POST tokens before login processing. |
| 10 | 51-53 | CSRF on file upload | Upload submissions can be forged. | Lines 79-82 and 153-158 validate CSRF before upload processing. |
| 11 | 55-56 | Cross-site scripting (XSS) | Username output is inserted directly into HTML. | Lines 193-194 and `escapeOutput()` at lines 25-28 escape dynamic text. |
| 12 | 58-59 | Cross-site scripting (XSS) | Email output is inserted directly into HTML. | Dynamic output uses `escapeOutput()` and `htmlspecialchars()`. |
| 13 | 61-65 | Sensitive error disclosure | Raw database exception messages may reveal schema or server information. | Lines 51-54 log database errors and display a generic 500 response. |
| 14 | 68-69 | Untrusted upload MIME data | `$_FILES['type']` is browser-controlled and cannot verify file content. | Lines 169-174 use `finfo_file()` and an allowlist of real MIME types. |
| 15 | 71-75 | Unsafe upload size/path handling | There is no size limit or real temporary-file validation. | Lines 162-166 validate `is_uploaded_file()` and the 2 MB limit. |
| 16 | 77-78 | Path traversal/original filename reuse | The original filename is used as the stored name and may contain unsafe characters. | Lines 175-177 generate `bin2hex(random_bytes(16))` with an approved extension. |
| 17 | 80-82 | Arbitrary file read/path traversal | A request parameter is appended to an upload directory and passed to `readfile()`. | The `action=view` route in `secure_version.php` requires authentication and validates an integer file ID. It uses a prepared metadata lookup, fixed filename validation, an allowlist, and `readfile()` only for the resolved upload file. |

## Audit result

- Vulnerabilities 1-16 are fixed in `secure_version.php`.
- Vulnerability 17 has matching safe restriction patterns in both `secure_app/view_file.php` and the `action=view` route in `secure_version.php`: authentication, integer ID validation, prepared metadata lookup, fixed filename validation, and `readfile()` only for a resolved upload-directory file.
