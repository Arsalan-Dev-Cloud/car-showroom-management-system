<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome to the Car Showroom, <?php echo $_SESSION['user']; ?>!</h2>
    <a href="logout.php">Logout</a>
</body>
</html>
