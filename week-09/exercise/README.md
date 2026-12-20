# Week 9 Exercise

This folder contains Week 9 exercises.
# Week 09 — Exercise: Error Handling and Debugging

## Task

Build a PHP registration form application that demonstrates error handling using try-catch-finally, custom exception classes, and file-based error logging.

## Files

| File | Purpose |
|---|---|
| `session09_exercise.php` | Contains the registration form, custom exceptions, and error logger. |
| `logs/app.log` | Stores application log entries. This file is generated automatically and should not be uploaded to GitHub. |

## How to Run

1. Start Apache in XAMPP.
2. Open the project in a web browser.
3. Run the following URL:

   `http://localhost/INS3064-23070578/week-09/exercise/session09_exercise.php`

## What I Built

- A registration form with username, email, password, and password confirmation.
- Try-catch-finally error handling for form processing.
- Custom `ValidationException` and `DatabaseException` classes.
- An `ErrorLogger` class with INFO, WARNING, and ERROR log levels.
- A log display showing the latest five entries.

## What I Learned

- How to use try-catch-finally in PHP.
- How to create and handle custom exception classes.
- How to write error messages to a log file.
- How to display user-friendly error messages.

## Problems and How I Solved Them

- Tested different form inputs to check validation and exception handling.
- Checked the log file to verify that application events were recorded.

## Demo Video

[YouTube Exercise 09 Video] https://youtu.be/GP9D2_TKv0o
