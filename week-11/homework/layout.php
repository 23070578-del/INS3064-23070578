<?php
$title = $title ?? 'Contact Manager';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <header>
        <h1>Contact Manager</h1>
        <nav>
            <a href="?route=index">Home</a>
            <a href="?route=create">Add Contact</a>
        </nav>
    </header>

    <main class="container">
        <?= $content ?>
    </main>

    <footer>
        <p>INS3064 - Week 11 Contact Manager</p>
    </footer>

</body>
</html>
