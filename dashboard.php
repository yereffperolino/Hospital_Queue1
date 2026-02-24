<?php
include "config.php";
checkLogin();

$currentServing = 5;
$yourQueue = rand(6, 15);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hospital Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Welcome, <?php echo $_SESSION["user"]; ?>!</h2>

    <div class="dashboard-info">
        <p><strong>Current Serving Number:</strong> <?php echo $currentServing; ?></p>
        <p><strong>Your Queue Number:</strong> <?php echo $yourQueue; ?></p>

        <?php
        if ($yourQueue == $currentServing) {
            echo "<p class='success'>It's your turn!</p>";
        } else {
            echo "<p class='error'>Please wait for your number.</p>";
        }
        ?>
    </div>

    <br>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>