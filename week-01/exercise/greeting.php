
<?php
/*
 * Name: Nguyen Thi Thao
 * Student ID: 23070578
 * Date: 20 December 2026
 */

$currentHour = (int) date("G");

if ($currentHour < 12) {
    $greeting = "Good morning!";
} elseif ($currentHour < 18) {
    $greeting = "Good afternoon!";
} else {
    $greeting = "Good evening!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time-based Greeting</title>
</head>
<body>
    <h1>Time-based Greeting</h1>

    <p><?php echo $greeting; ?></p>

    <p>Current hour: <?php echo $currentHour; ?></p>
</body>
</html>
