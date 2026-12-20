
<?php
// Sample data
$height = 1.65;
$weight = 60;

// Calculate BMI
$bmi = 0;
$category = "";
$error = "";

if ($height > 0 && $weight > 0) {
    $bmi = round($weight / ($height * $height), 2);

    // Determine BMI category
    if ($bmi < 18.5) {
        $category = "Underweight";
    } elseif ($bmi < 25) {
        $category = "Normal weight";
    } elseif ($bmi < 30) {
        $category = "Overweight";
    } else {
        $category = "Obese";
    }
} else {
    $error = "Height and weight must be greater than zero.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator | INS3064</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e0e7ff, #f0f9ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: #1e293b;
        }

        .container {
            width: 100%;
            max-width: 520px;
            background: #ffffff;
            border-radius: 20px;
            padding: 38px;
            box-shadow: 0 15px 40px rgba(30, 41, 59, 0.12);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .icon {
            font-size: 42px;
            margin-bottom: 12px;
        }

        h1 {
            font-size: 28px;
            color: #1e3a8a;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
        }

        .result {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 18px;
        }

        .result-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .result-row:last-child {
            border-bottom: none;
        }

        .result-label {
            color: #64748b;
        }

        .result-value {
            font-weight: bold;
            color: #1e293b;
        }

        .bmi-value {
            text-align: center;
            padding: 22px;
            background: #eff6ff;
            border-radius: 14px;
            margin-bottom: 18px;
        }

        .bmi-value span {
            display: block;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .bmi-value strong {
            font-size: 42px;
            color: #2563eb;
        }

        .category {
            text-align: center;
            padding: 15px;
            border-radius: 12px;
            background: #dcfce7;
            color: #166534;
            font-weight: bold;
        }

        .error {
            padding: 15px;
            border-radius: 12px;
            background: #fee2e2;
            color: #991b1b;
            text-align: center;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: #94a3b8;
        }

        @media (max-width: 480px) {
            .container {
                padding: 25px 20px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <main class="container">
        <header class="header">
            <div class="icon">📊</div>
            <h1>BMI Calculator</h1>
            <p class="subtitle">Body Mass Index Calculation</p>
        </header>

        <?php if ($error !== ""): ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php else: ?>

            <section class="result">
                <div class="result-row">
                    <span class="result-label">Height</span>
                    <span class="result-value">
                        <?php echo number_format($height, 2); ?> m
                    </span>
                </div>

                <div class="result-row">
                    <span class="result-label">Weight</span>
                    <span class="result-value">
                        <?php echo number_format($weight, 1); ?> kg
                    </span>
                </div>
            </section>

            <section class="bmi-value">
                <span>Your BMI Result</span>
                <strong><?php echo number_format($bmi, 2); ?></strong>
            </section>

            <div class="category">
                Category: <?php echo htmlspecialchars($category); ?>
            </div>

        <?php endif; ?>

        <footer class="footer">
            INS3064 | Week 02 | Exercise A
        </footer>
    </main>
</body>
</html>
