
<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once "config/database.php";

$user_id = (int) $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'User';

$bio = "";
$interests = "";
$message = "";

// Save or update profile
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bio = trim($_POST['bio'] ?? '');
    $interests = trim($_POST['interests'] ?? '');

    $stmt = $conn->prepare(
        "INSERT INTO profiles (user_id, bio, interests)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE
         bio = VALUES(bio),
         interests = VALUES(interests)"
    );

    if ($stmt) {
        $stmt->bind_param("iss", $user_id, $bio, $interests);

        if ($stmt->execute()) {
            $message = "Profile saved successfully!";
        } else {
            $message = "Unable to save your profile. Please try again.";
        }

        $stmt->close();
    } else {
        $message = "Unable to prepare the profile update.";
    }
}

// Load the user's existing profile
$stmt = $conn->prepare(
    "SELECT bio, interests FROM profiles WHERE user_id = ?"
);

if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($saved_bio, $saved_interests);

    if ($stmt->fetch()) {
        $bio = $saved_bio ?? "";
        $interests = $saved_interests ?? "";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Connectify</title>
</head>
<body>

    <h1>My Connectify Profile</h1>

    <p>
        Welcome,
        <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>!
    </p>

    <?php if ($message !== ""): ?>
        <p>
            <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>

    <form action="profile.php" method="post">

        <label for="bio">About Me:</label><br>
        <textarea
            id="bio"
            name="bio"
            rows="5"
            cols="40"
            maxlength="2000"
            placeholder="Tell others a little about yourself..."
        ><?php echo htmlspecialchars($bio, ENT_QUOTES, 'UTF-8'); ?></textarea>

        <br><br>

        <label for="interests">My Interests:</label><br>
        <input
            type="text"
            id="interests"
            name="interests"
            maxlength="1000"
            value="<?php echo htmlspecialchars($interests, ENT_QUOTES, 'UTF-8'); ?>"
            placeholder="e.g. Music, Travel, Technology"
        >

        <br><br>

        <button type="submit" name="save_profile">
            Save Profile
        </button>

    </form>

    <br>
    <a href="dashboard.php">Back to Dashboard</a>

</body>
</html>