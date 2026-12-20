# Week 9 Homework

This folder contains Week 9 homework assignments.
# Week 09 — Homework 09: Robust Calculator

## Task

Build a robust PHP calculator that performs arithmetic operations and handles errors using custom exception classes. The application also records errors in a log file and maintains a session-based calculation history.

## Files

| File | Purpose |
|---|---|
| `calculator.php` | Contains the calculator form, calculation logic, exception handling, error logging, and calculation history. |
| `calculator_errors.log` | Stores calculation errors. This file should not be uploaded to GitHub. |

## How to Run

1. Start Apache in XAMPP.
2. Open the project in a web browser.
3. Run the following URL:

   `http://localhost/INS3064-23070578/week-09/homework/calculator.php`

## What I Built

- A calculator form with two number inputs and an operator dropdown.
- Arithmetic operations: addition, subtraction, multiplication, division, modulo, and exponentiation.
- Custom exceptions for invalid input, invalid operators, and division by zero.
- Error logging to `calculator_errors.log`.
- Session-based calculation history.
- A Clear History button.

## What I Learned

- How to handle different types of exceptions in PHP.
- How to validate user input.
- How to log errors to a file.
- How to use PHP sessions to store calculation history.
- How to display friendly error messages.

## Problems and How I Solved Them

- Tested invalid inputs and unsupported operators.
- Checked division and modulo by zero.
- Used exception handling to prevent unexpected errors.
- Checked the error log and calculation history.

## Demo Video

[YouTube Homework 09 Video]https://youtu.be/JJ91dd_RE4g
