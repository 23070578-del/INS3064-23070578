
<?php
session_start();

$validUser = "admin";
$validPass = "123456";

if (!isset($_SESSION["attempts"])) {
    $_SESSION["attempts"] = 0;
}

if (isset($_GET["reset"])) {
    $_SESSION["attempts"] = 0;
    unset($_SESSION["logged_in"]);
    header("Location: login.php");
    exit;
}

$message = "";
$messageType = "";

$isLocked = $_SESSION["attempts"] >= 3;

if ($_SERVER["REQUEST_METHOD"] === "POST" && !$isLocked) {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === $validUser && $password === $validPass) {
        $_SESSION["attempts"] = 0;
        $_SESSION["logged_in"] = true;

        $message = "Login successful! Welcome, " . $validUser . ".";
        $messageType = "success";
    } else {
        $_SESSION["attempts"]++;

        $remaining = 3 - $_SESSION["attempts"];

        if ($remaining <= 0) {
            $message = "Your account is locked after 3 failed attempts.";
        } else {
            $message = "Incorrect username or password. "
                     . $remaining . " attempt(s) remaining.";
        }

        $messageType = "error";
    }

    $isLocked = $_SESSION["attempts"] >= 3;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login System | Exercise 03</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #dbeafe, #f3e8ff);
            color: #1e293b;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 34px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(30, 41, 59, .12);
        }

        h1 { margin-top: 0; color: #6d28d9; }
        .subtitle { color: #64748b; }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 15px;
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 13px;
            border: 0;
            border-radius: 9px;
            background: #7c3aed;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .notice {
            margin-top: 18px;
            padding: 14px;
            border-radius: 9px;
            line-height: 1.5;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .info {
            margin-top: 20px;
            padding: 14px;
            background: #f1f5f9;
            border-radius: 9px;
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }

        .reset {
            display: block;
            margin-top: 18px;
            text-align: center;
            color: #6d28d9;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>
<div class="login-card">
    <h1>Welcome Back</h1>
    <p class="subtitle">Please enter your login information.</p>

    <?php if ($message !== ""): ?>
        <div class="notice <?= htmlspecialchars($messageType) ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"]): ?>
        <div class="notice success">
            You are currently logged in successfully.
        </div>
    <?php endif; ?>

    <?php if ($isLocked): ?>
        <div class="notice error">
            Login is locked. Please reset the attempts to try again.
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            placeholder="Enter username"
            required
            <?= $isLocked ? "disabled" : "" ?>
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter password"
            required
            <?= $isLocked ? "disabled" : "" ?>
        >

        <button type="submit" <?= $isLocked ? "disabled" : "" ?>>
            Login
        </button>
    </form>

    <div class="info">
        <strong>Login attempts:</strong> <?= (int)$_SESSION["attempts"] ?> / 3
        <br>
        <strong>Demo username:</strong> admin
        <br>
        <strong>Demo password:</strong> 123456
    </div>

    <a class="reset" href="login.php?reset=1">Reset Attempts</a>
</div>
</body>
</html>
