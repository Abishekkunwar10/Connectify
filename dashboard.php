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
   <link rel="stylesheet" href="dashboard.css">
</head>

<body>

    <h1>Welcome to Connectify, <?php echo htmlspecialchars($username); ?>!</h1>

    <p>You are successfully logged in.</p>

    <hr>

    <h2>Connectify Dashboard</h2>

    <p>What would you like to do?</p>
<div class="dashboard-container">
    <a href="profile.php" class="dashboard-btn">My Profile</a>
    

    <a href="find_connections.php" class="dashboard-btn">Find Connections</a>
    

    <a href="my_requests.php" class="dashboard-btn">My Requests</a>
    

    <a href="my_connections.php" class="dashboard-btn">My Connections</a>
    

    <a href="messages.php" class="dashboard-btn">Messages</a>
    

    <a href="logout.php" class="dashboard-btn">Logout</a>
    <a href="change_password.php" class="dashboard-btn">Change password</a>
</div>
</body>
</html>