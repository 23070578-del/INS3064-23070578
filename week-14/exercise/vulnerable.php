<?php
/*
INTENTIONALLY VULNERABLE COURSEWORK EXAMPLE
Do not execute or deploy this file.
It demonstrates common security mistakes for Exercise C.
*/
http_response_code(403);
exit('This intentionally vulnerable learning example is disabled.');

// Issue 1: login SQL is built directly from user input.
$userInput = $_POST['username'];
$passwordInput = $_POST['password'];
$loginQuery = "SELECT * FROM users WHERE username = '" . $userInput . "'";
$loginRow = $pdo->query($loginQuery)->fetch();

// Issue 2: duplicate-user checks use SQL string interpolation.
$checkUserQuery = "SELECT id FROM users WHERE username = '$userInput'";
$checkEmailQuery = "SELECT id FROM users WHERE email = '" . $_POST['email'] . "'";
$userExists = $pdo->query($checkUserQuery)->fetch();
$emailExists = $pdo->query($checkEmailQuery)->fetch();

// Issue 3: registration inserts user input directly into SQL.
$plainPassword = $_POST['password'];
$insertQuery = "INSERT INTO users (username, email, password_hash)
                VALUES ('$userInput', '" . $_POST['email'] . "', '$plainPassword')";
$pdo->exec($insertQuery);

// Issue 4: plaintext passwords are stored in the database.
$storedPassword = $plainPassword;

// Issue 5: login compares a plaintext password instead of using password_verify().
$passwordMatches = ($loginRow['password_hash'] === $passwordInput);

// Issue 6: successful login does not regenerate the session ID.
$_SESSION['user_id'] = $loginRow['id'];
$_SESSION['username'] = $loginRow['username'];

// Issue 7: detailed login failures reveal whether a username exists.
if (!$passwordMatches) {
    echo 'Login failed: no account matches that username.';
}

// Issue 8: the registration form has no CSRF token.
echo '<form method="POST" action="register.php">';
echo '<input name="username"><input name="email"><input name="password">';

// Issue 9: the login form has no CSRF token or server-side validation.
echo '<form method="POST" action="login.php">';
echo '<input name="username"><input name="password">';

// Issue 10: the upload form and handler do not validate CSRF.
echo '<form method="POST" enctype="multipart/form-data" action="upload.php">';
echo '<input type="file" name="product_image">';

// Issue 11: usernames are rendered without output encoding.
echo '<p>Welcome ' . $loginRow['username'] . '</p>';

// Issue 12: email values are rendered directly into HTML.
echo '<p>Email: ' . $loginRow['email'] . '</p>';

// Issue 13: database or validation errors are displayed directly.
try {
    $pdo->query($insertQuery);
} catch (Exception $exception) {
    echo $exception->getMessage();
}

// Issue 14: uploads trust the browser-provided MIME type.
$clientMime = $_FILES['product_image']['type'];

// Issue 15: uploads have no size limit or temporary-file validation.
$uploadedPath = move_uploaded_file(
    $_FILES['product_image']['tmp_name'],
    'uploads/' . $_FILES['product_image']['name']
);

// Issue 16: the original uploaded filename is used as the stored filename.
$storedName = $_FILES['product_image']['name'];

// Issue 17: an arbitrary file path is accepted and read from the request.
$requestedFile = $_GET['file'];
readfile('uploads/' . $requestedFile);
