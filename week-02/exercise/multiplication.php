
<?php
$max = 9;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table | INS3064</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e0f2fe, #eef2ff);
            min-height: 100vh;
            padding: 45px 20px;
            color: #1e293b;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.10);
        }

        header {
            text-align: center;
            margin-bottom: 30px;
        }

        h1 {
            color: #1e40af;
            font-size: 30px;
            margin-bottom: 10px;
        }

        header p {
            color: #64748b;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
            text-align: center;
        }

        th {
            background: #2563eb;
            color: white;
            padding: 15px 10px;
        }

        td {
            padding: 14px 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr:nth-child(even) {
            background: #eff6ff;
        }

        tbody tr:hover {
            background: #dbeafe;
        }

        .row-number {
            font-weight: bold;
            color: #1d4ed8;
        }

        .special {
            background: #fef3c7;
            color: #92400e;
            font-weight: bold;
            border-radius: 6px;
        }

        .legend {
            margin-top: 20px;
            font-size: 13px;
            color: #64748b;
        }

        footer {
            text-align: center;
            margin-top: 25px;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px 12px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <main class="container">
        <header>
            <h1>Multiplication Table</h1>
            <p>Multiplication tables from 2 to 9</p>
        </header>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>×</th>
                        <?php for ($col = 2; $col <= $max; $col++): ?>
                            <th><?php echo $col; ?></th>
                        <?php endfor; ?>
                    </tr>
                </thead>

                <tbody>
                    <?php for ($row = 1; $row <= 10; $row++): ?>
                        <tr>
                            <td class="row-number">
                                <?php echo $row; ?>
                            </td>

                            <?php for ($col = 2; $col <= $max; $col++): ?>
                                <?php
                                    $result = $row * $col;
                                    $isSpecial = (
                                        $result % 10 == 0 ||
                                        (int)sqrt($result) ** 2 == $result
                                    );
                                ?>

                                <td>
                                    <span class="<?php echo $isSpecial ? 'special' : ''; ?>">
                                        <?php echo "$row × $col = $result"; ?>
                                    </span>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>

        <p class="legend">
            <strong>Note:</strong> Highlighted values are multiples of 10
            or perfect squares.
        </p>

        <footer>
            INS3064 | Week 02 | Exercise B
        </footer>
    </main>
</body>
</html>
