<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Connectify</title>
</head>

<body>

    <h1>Welcome to Connectify, <?php echo htmlspecialchars($username); ?>!</h1>

    <p>You are successfully logged in.</p>

    <hr>

    <h2>Connectify Dashboard</h2>

    <p>What would you like to do?</p>

    <a href="#">My Profile</a>
    <br><br>

    <a href="#">Find Connections</a>
    <br><br>

    <a href="#">My Requests</a>
    <br><br>

    <a href="#">Messages</a>
    <br><br>

    <a href="logout.php">Logout</a>

</body>
</html>