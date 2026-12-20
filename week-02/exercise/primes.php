
<?php
// Check whether a number is prime
function isPrime($n) {
    if ($n < 2) {
        return false;
    }

    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }

    return true;
}

// Find prime numbers from 1 to 100
$primes = [];

for ($number = 1; $number <= 100; $number++) {
    if (isPrime($number)) {
        $primes[] = $number;
    }
}

// Identify twin prime numbers
$twinPrimes = [];

foreach ($primes as $prime) {
    if (in_array($prime + 2, $primes)) {
        $twinPrimes[] = $prime;
        $twinPrimes[] = $prime + 2;
    }
}

$twinPrimes = array_unique($twinPrimes);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Numbers | INS3064</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ede9fe, #f0fdfa);
            min-height: 100vh;
            padding: 45px 20px;
            color: #1e293b;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.10);
        }

        header {
            text-align: center;
            margin-bottom: 28px;
        }

        h1 {
            color: #6d28d9;
            font-size: 30px;
            margin-bottom: 10px;
        }

        header p {
            color: #64748b;
        }

        .summary {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .summary-card {
            background: #f5f3ff;
            padding: 18px 30px;
            border-radius: 12px;
            text-align: center;
        }

        .summary-card strong {
            display: block;
            font-size: 28px;
            color: #6d28d9;
            margin-bottom: 5px;
        }

        .summary-card span {
            color: #64748b;
            font-size: 13px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
        }

        .number {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 17px;
            text-align: center;
            border-radius: 10px;
            font-size: 17px;
            font-weight: bold;
            color: #334155;
        }

        .twin {
            background: #dcfce7;
            border-color: #86efac;
            color: #166534;
        }

        .legend {
            margin-top: 20px;
            font-size: 13px;
            color: #64748b;
        }

        footer {
            text-align: center;
            margin-top: 28px;
            font-size: 12px;
            color: #94a3b8;
        }

        @media (max-width: 500px) {
            .container {
                padding: 22px 15px;
            }

            .grid {
                gap: 7px;
            }

            .number {
                padding: 12px 5px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>
    <main class="container">
        <header>
            <h1>Prime Numbers</h1>
            <p>Prime numbers between 1 and 100</p>
        </header>

        <section class="summary">
            <div class="summary-card">
                <strong><?php echo count($primes); ?></strong>
                <span>Total Prime Numbers</span>
            </div>
            <div class="summary-card">
                <strong>1–100</strong>
                <span>Number Range</span>
            </div>
        </section>

        <section class="grid">
            <?php foreach ($primes as $prime): ?>
                <div class="number <?php echo in_array($prime, $twinPrimes) ? 'twin' : ''; ?>">
                    <?php echo $prime; ?>
                </div>
            <?php endforeach; ?>
        </section>

        <p class="legend">
            <strong>Green:</strong> Twin prime numbers (prime pairs
            with a difference of 2).
        </p>

        <footer>
            INS3064 | Week 02 | Exercise C
        </footer>
    </main>
</body>
</html>
