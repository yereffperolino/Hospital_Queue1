<?php
include "config.php";

$message = "";

if (isset($_GET["registered"])) {
    $message = "Registration successful! Please login.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $users = file("users.txt", FILE_IGNORE_NEW_LINES);

    foreach ($users as $user) {

        list($fullname, $storedEmail, $storedPassword) = explode("|", $user);
        
        if ($storedEmail == $email && password_verify($password, $storedPassword)) {

            $_SESSION["user"] = $fullname;

            if (isset($_POST["remember"])) {
                setcookie("remember_email", $email, time() + (86400 * 7));
            }
            header("Location: dashboard.php");
            exit();
        }
    }

    $message = "Invalid email or password.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hospital Queue - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Hospital Queue Login</h2>

    <?php if (!empty($message)): ?>
        <p class="<?php echo isset($_GET['registered']) ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="email"
            value="<?php echo isset($_COOKIE['remember_email']) ? $_COOKIE['remember_email'] : ''; ?>"
            placeholder="Email">

        <input type="password" name="password" placeholder="Password">

        <label>
            <input type="checkbox" name="remember"> Remember Me </label>
        <button type="submit">Login</button>
    </form>

    <p style="text-align:center;">No account? <a href="signup.php">Register here</a></p>
</div>

</body>
</html>