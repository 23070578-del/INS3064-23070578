
<?php
$result = null;
$error = "";
$number1 = "";
$number2 = "";
$operation = "+";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $number1 = trim($_POST["number1"] ?? "");
    $number2 = trim($_POST["number2"] ?? "");
    $operation = $_POST["operation"] ?? "+";

    if ($number1 === "" || $number2 === "") {
        $error = "Please enter both numbers.";
    } elseif (!is_numeric($number1) || !is_numeric($number2)) {
        $error = "Both inputs must be valid numbers.";
    } elseif (!in_array($operation, ["+", "-", "*", "/"], true)) {
        $error = "Please select a valid operation.";
    } elseif ($operation === "/" && (float)$number2 == 0.0) {
        $error = "Division by zero is not allowed.";
    } else {
        $a = (float)$number1;
        $b = (float)$number2;

        switch ($operation) {
            case "+":
                $result = $a + $b;
                break;
            case "-":
                $result = $a - $b;
                break;
            case "*":
                $result = $a * $b;
                break;
            case "/":
                $result = $a / $b;
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Calculator | Exercise 03</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #dbeafe, #ede9fe);
            color: #1e293b;
        }

        .calculator {
            width: 100%;
            max-width: 440px;
            padding: 32px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(30, 41, 59, .12);
        }

        h1 { margin-top: 0; color: #4338ca; }
        p { color: #64748b; }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 16px;
        }

        button {
            width: 100%;
            margin-top: 24px;
            padding: 14px;
            border: 0;
            border-radius: 9px;
            background: #4f46e5;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover { background: #4338ca; }

        .result, .error {
            margin-top: 22px;
            padding: 16px;
            border-radius: 10px;
            line-height: 1.6;
        }

        .result {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>
<div class="calculator">
    <h1>PHP Calculator</h1>
    <p>Enter two numbers and choose an operation.</p>

    <form method="POST" action="">
        <label for="number1">First Number</label>
        <input
            type="number"
            step="any"
            id="number1"
            name="number1"
            value="<?= htmlspecialchars($number1) ?>"
            required
        >

        <label for="operation">Operation</label>
        <select id="operation" name="operation">
            <option value="+" <?= $operation === "+" ? "selected" : "" ?>>Addition (+)</option>
            <option value="-" <?= $operation === "-" ? "selected" : "" ?>>Subtraction (-)</option>
            <option value="*" <?= $operation === "*" ? "selected" : "" ?>>Multiplication (×)</option>
            <option value="/" <?= $operation === "/" ? "selected" : "" ?>>Division (÷)</option>
        </select>

        <label for="number2">Second Number</label>
        <input
            type="number"
            step="any"
            id="number2"
            name="number2"
            value="<?= htmlspecialchars($number2) ?>"
            required
        >

        <button type="submit">Calculate</button>
    </form>

    <?php if ($error !== ""): ?>
        <div class="error">
            <strong>Error:</strong> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($result !== null): ?>
        <div class="result">
            <strong>Calculation Result</strong>
            <h2>
                <?= htmlspecialchars($number1) ?>
                <?= htmlspecialchars($operation) ?>
                <?= htmlspecialchars($number2) ?>
                =
                <?= htmlspecialchars((string)$result) ?>
            </h2>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
