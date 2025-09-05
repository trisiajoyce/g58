<?php
session_start();

$validUsername = "Cash";
$validPassword = "Admin";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $validUsername && $password === $validPassword) {
        $_SESSION['loggedin'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashier Login</title>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>CASHIER LOGIN</h2>
            <link rel="stylesheet" href="assets/styles_login.css">
        </div>
        <?php if (isset($error))
            echo "<p class='error'>$error</p>"; ?>
        <form method="POST" action="">
            <label for="username">USERNAME:</label>
            <input type="text" id="username" name="username" placeholder="Enter Username" required>

            <label for="password">PASSWORD:</label>
            <input type="password" id="password" name="password" placeholder="Enter Password" required>

            <button type="submit">LOGIN</button>
        </form>
    </div>
</body>

</html>