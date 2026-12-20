
<?php
$name = "Nguyen Thi Thao";
$age = "21";
$hobbies = array("Listening to music", "Reading books", "Learning new skills");

$currentDate = date("d/m/Y");
$currentTime = date("H:i:s");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Info</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #333;
            text-align: center;
        }

        h2 {
            color: #444;
        }

        p, li {
            font-size: 16px;
            line-height: 1.6;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>My Personal Info</h1>

        <h2>Personal Information</h2>

        <p>Name: <?php echo $name; ?></p>
        <p>Age: <?php echo $age; ?></p>

        <h2>My Hobbies</h2>

        <ul>
            <?php
            foreach ($hobbies as $hobby) {
                echo "<li>" . $hobby . "</li>";
            }
            ?>
        </ul>

        <h2>Current Date and Time</h2>

        <p>Date: <?php echo $currentDate; ?></p>
        <p>Time: <?php echo $currentTime; ?></p>
    </div>
</body>
</html>
