<?php
include "config.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];

    if (empty($fullname) || empty($email) || empty($password) || empty($confirm)) {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $data = $fullname . "|" . $email . "|" . $hashedPassword . "\n";
        file_put_contents("users.txt", $data, FILE_APPEND);
        header("Location: login.php?registered=success");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hospital Queue - Signup</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Patient Registration</h2>

    <?php
    foreach ($errors as $error) {
        echo "<p class='error'>$error</p>";
    }
    ?>

    <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name">
        <input type="text" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">
        <input type="password" name="confirm" placeholder="Confirm Password">
        <button type="submit">Sign Up</button>
    </form>

    <p style="text-align:center;">Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>