
<?php
$errors = [];
$success = false;

$fullName = "";
$email = "";
$phone = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Validate full name
    if ($fullName === "") {
        $errors[] = "Full Name is required.";
    } elseif (mb_strlen($fullName) < 2) {
        $errors[] = "Full Name must contain at least 2 characters.";
    }

    // Validate email
    if ($email === "") {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Validate Vietnamese phone number
    if ($phone === "") {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match("/^0[0-9]{9,10}$/", $phone)) {
        $errors[] = "Phone must start with 0 and contain 10–11 digits.";
    }

    // Validate message
    if ($message === "") {
        $errors[] = "Message is required.";
    } elseif (mb_strlen($message) < 10) {
        $errors[] = "Message must contain at least 10 characters.";
    }

    $success = empty($errors);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form | Exercise 03</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 40px 16px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e0f2fe, #eef2ff);
            color: #1e293b;
        }

        .container {
            max-width: 620px;
            margin: auto;
            padding: 32px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, .10);
        }

        h1 { margin-top: 0; color: #1d4ed8; }
        .subtitle { color: #64748b; margin-bottom: 26px; }

        label {
            display: block;
            margin: 17px 0 7px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 15px;
        }

        textarea { min-height: 120px; resize: vertical; }

        input:focus, textarea:focus {
            outline: 2px solid #93c5fd;
            border-color: #2563eb;
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 14px;
            border: 0;
            border-radius: 9px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover { background: #1d4ed8; }

        .message-box {
            padding: 14px 16px;
            margin-bottom: 20px;
            border-radius: 9px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .submitted-data {
            line-height: 1.8;
            overflow-wrap: anywhere;
        }
    </style>
</head>

<body>
<div class="container">
    <h1>Contact Us</h1>
    <p class="subtitle">Please complete the form below to send us a message.</p>

    <?php if (!empty($errors)): ?>
        <div class="message-box error">
            <strong>Please fix the following errors:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="message-box success">
            <strong>Your message has been submitted successfully!</strong>
        </div>

        <div class="submitted-data">
            <p><strong>Full Name:</strong> <?= htmlspecialchars($fullName) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
            <p><strong>Message:</strong><br>
                <?= nl2br(htmlspecialchars($message)) ?>
            </p>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="full_name">Full Name</label>
        <input
            type="text"
            id="full_name"
            name="full_name"
            value="<?= htmlspecialchars($fullName) ?>"
            required
        >

        <label for="email">Email Address</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($email) ?>"
            required
        >

        <label for="phone">Phone Number</label>
        <input
            type="tel"
            id="phone"
            name="phone"
            value="<?= htmlspecialchars($phone) ?>"
            required
        >

        <label for="message">Message</label>
        <textarea
            id="message"
            name="message"
            required
        ><?= htmlspecialchars($message) ?></textarea>

        <button type="submit">Submit Message</button>
    </form>
</div>
</body>
</html>
