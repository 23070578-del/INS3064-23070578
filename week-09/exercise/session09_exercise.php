
<?php
/*
 * INS3064 - Week 09 Exercise
 * Student: Nguyen Thi Thao
 * Student ID: 23070578
 * Topic: Error Handling and Debugging
 */

class ValidationException extends Exception
{
    private array $errors;

    public function __construct(array $errors)
    {
        parent::__construct("Please check the form fields.");
        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}

class DatabaseException extends Exception
{
    private string $query;

    public function __construct(string $message, string $query)
    {
        parent::__construct($message);
        $this->query = $query;
    }

    public function getQuery(): string
    {
        return $this->query;
    }
}

class UserRegistrationController
{
    public function validate(array $data): void
    {
        $errors = [];

        if (empty(trim($data['username'] ?? ''))) {
            $errors['username'] = "Username is required.";
        }

        if (empty(trim($data['email'] ?? ''))) {
            $errors['email'] = "Email is required.";
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Please enter a valid email address.";
        }

        if (empty($data['password'] ?? '')) {
            $errors['password'] = "Password is required.";
        } elseif (strlen($data['password']) < 8) {
            $errors['password'] = "Password must be at least 8 characters.";
        }

        if (
            ($data['password'] ?? '') !==
            ($data['confirm_password'] ?? '')
        ) {
            $errors['confirm_password'] = "Passwords do not match.";
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    public function saveToDatabase(array $data): void
    {
        // Simulate a database error for testing.
        if (str_starts_with($data['username'], 'db_error_')) {
            throw new DatabaseException(
                "Failed to save user to database.",
                "INSERT INTO users (username, email) VALUES (?, ?)"
            );
        }
    }

    public function register(array $data): string
    {
        $this->validate($data);
        $this->saveToDatabase($data);

        return "Registration completed successfully!";
    }
}

class ErrorLogger
{
    private string $logFile;

    public function __construct(string $logFile = 'logs/app.log')
    {
        $directory = dirname($logFile);

        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $this->logFile = $logFile;
    }

    private function write(string $level, string $message): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $entry = "[$timestamp] [$level] $message" . PHP_EOL;

        file_put_contents(
            $this->logFile,
            $entry,
            FILE_APPEND | LOCK_EX
        );
    }

    public function info(string $message): void
    {
        $this->write('INFO', $message);
    }

    public function warning(string $message): void
    {
        $this->write('WARNING', $message);
    }

    public function error(string $message): void
    {
        $this->write('ERROR', $message);
    }

    public function getRecentLogs(int $limit = 5): array
    {
        if (!file_exists($this->logFile)) {
            return [];
        }

        $lines = file(
            $this->logFile,
            FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
        );

        return array_slice($lines, -$limit);
    }
}

session_start();

$logger = new ErrorLogger(__DIR__ . '/logs/app.log');

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$activeSection = $_POST['section'] ?? '';
$message = '';
$messageType = '';
$errors = [];
$processingLog = '';

/* EXERCISE A: SAFE FORM PROCESSING */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $activeSection === 'A') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $logger->info("Registration processing started.");

    try {
        if (
            $username === '' ||
            $email === '' ||
            $password === '' ||
            $confirmPassword === ''
        ) {
            throw new Exception("All fields are required.");
        }

        if (strlen($password) < 8) {
            throw new Exception(
                "Password must be at least 8 characters."
            );
        }

        if ($password !== $confirmPassword) {
            throw new Exception("Passwords do not match.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception(
                "Please enter a valid email address."
            );
        }

        if ($username === 'admin') {
            throw new Exception(
                "Username 'admin' is already taken."
            );
        }

        if (str_starts_with($username, 'error_')) {
            $logger->error("Simulated database save failure.");
            throw new Exception(
                "Failed to save user to database."
            );
        }

        $message = "Registration completed successfully!";
        $messageType = 'success';

        $logger->info("User registered: " . $username);

    } catch (Exception $e) {
        $message = $e->getMessage();
        $messageType = 'error';

        if (
            $message !== "Failed to save user to database."
        ) {
            $logger->warning(
                "Registration validation failed: " . $message
            );
        }

    } finally {
        $processingLog = "Processing attempt completed";
    }
}

/* EXERCISE B: CUSTOM EXCEPTIONS */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $activeSection === 'B') {
    $controller = new UserRegistrationController();

    try {
        $message = $controller->register($_POST);
        $messageType = 'success';

    } catch (ValidationException $e) {
        $errors = $e->getErrors();
        $message = $e->getMessage();
        $messageType = 'error';

    } catch (DatabaseException $e) {
        $message = $e->getMessage();
        $messageType = 'error';

        // Display the simulated query for this exercise.
        $errors['database'] = "Query: " . $e->getQuery();

    } catch (Exception $e) {
        $message = "An unexpected error occurred.";
        $messageType = 'error';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 09 - Error Handling and Debugging</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: #1d4ed8;
        }

        .subtitle {
            text-align: center;
            color: #6b7280;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        h2 {
            margin-top: 0;
            color: #1d4ed8;
        }

        label {
            display: block;
            margin: 14px 0 6px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
        }

        button {
            margin-top: 18px;
            padding: 11px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .message {
            padding: 13px;
            border-radius: 6px;
            margin: 15px 0;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .warning {
            background: #fef3c7;
            color: #92400e;
        }

        .log-entry {
            background: #f3f4f6;
            padding: 9px;
            margin: 7px 0;
            border-radius: 5px;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .small {
            color: #6b7280;
            font-size: 13px;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Week 09: Error Handling and Debugging</h1>
    <p class="subtitle">
        INS3064 - Nguyen Thi Thao - 23070578
    </p>

    <!-- EXERCISE A -->
    <section class="card">
        <h2>Exercise A: Safe Form Processing</h2>
        <p>Test try, catch and finally with a registration form.</p>

        <?php if ($activeSection === 'A' && $message !== ''): ?>
            <div class="message <?= escape($messageType) ?>">
                <?= escape($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="section" value="A">

            <label>Username</label>
            <input
                type="text"
                name="username"
                value="<?= escape($_POST['username'] ?? '') ?>"
            >

            <label>Email</label>
            <input
                type="text"
                name="email"
                value="<?= escape($_POST['email'] ?? '') ?>"
            >

            <label>Password</label>
            <input type="password" name="password">

            <label>Confirm Password</label>
            <input type="password" name="confirm_password">

            <button type="submit">Register - Exercise A</button>
        </form>

        <?php if ($processingLog !== ''): ?>
            <div class="message warning">
                <?= escape($processingLog) ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- EXERCISE B -->
    <section class="card">
        <h2>Exercise B: Custom Exceptions</h2>
        <p>
            Test ValidationException and DatabaseException
            using a registration controller.
        </p>

        <?php if ($activeSection === 'B' && $message !== ''): ?>
            <div class="message <?= escape($messageType) ?>">
                <?= escape($message) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="message error">
                <?php foreach ($errors as $error): ?>
                    <p><?= escape($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="section" value="B">

            <label>Username</label>
            <input
                type="text"
                name="username"
                value="<?= $activeSection === 'B' ? escape($_POST['username'] ?? '') : '' ?>"
            >

            <label>Email</label>
            <input
                type="text"
                name="email"
                value="<?= $activeSection === 'B' ? escape($_POST['email'] ?? '') : '' ?>"
            >

            <label>Password</label>
            <input type="password" name="password">

            <label>Confirm Password</label>
            <input type="password" name="confirm_password">

            <button type="submit">Register - Exercise B</button>
        </form>
    </section>

    <!-- EXERCISE C -->
    <section class="card">
        <h2>Exercise C: Error Logger (Bonus)</h2>
        <p>
            The logger records registration events with timestamps
            and INFO, WARNING or ERROR levels.
        </p>

        <?php
        $recentLogs = $logger->getRecentLogs(5);
        ?>

        <?php if (empty($recentLogs)): ?>
            <p class="small">No log entries yet. Submit the Exercise A form to create logs.</p>
        <?php else: ?>
            <?php foreach ($recentLogs as $log): ?>
                <?php
                if (strpos($log, '[ERROR]') !== false) {
                    $logClass = 'error';
                } elseif (strpos($log, '[WARNING]') !== false) {
                    $logClass = 'warning';
                } else {
                    $logClass = 'success';
                }
                ?>
                <div class="log-entry <?= escape($logClass) ?>">
                    <?= escape($log) ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <p class="small">Log file: logs/app.log</p>
    </section>

</div>
</body>
</html>
