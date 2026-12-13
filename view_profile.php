<?php
session_start();

require_once 'config/database.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Get the logged-in user's ID
$current_user_id = (int) $_SESSION['user_id'];

// Get the profile ID from URL
$profile_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$profile_id || $profile_id === $current_user_id) {
    header("Location: search_users.php");
    exit;
}

// Fetch selected user's information
$stmt = $conn->prepare(
    "SELECT u.id, u.name, p.bio, p.interests
     FROM users u
     LEFT JOIN profiles p ON u.id = p.user_id
     WHERE u.id = ?"
);

$stmt->bind_param("i", $profile_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

if (!$user) {
    echo "User not found.";
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - Connectify</title>
</head>
<body>

    <h1>User Profile</h1>

    <h2>
        <?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?>
    </h2>

    <h3>About Me</h3>
    <p>
        <?php echo htmlspecialchars($user['bio'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
    </p>

    <h3>Interests</h3>
    <p>
        <?php echo htmlspecialchars($user['interests'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
    </p>

    <br>

    <a href="search_users.php">Back to Search</a>

</body>
</html>