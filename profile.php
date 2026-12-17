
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
    <style>
   /* Style the overall profile page */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 30px;
}

/* Style the profile form as a card */
form {
    max-width: 500px;
    margin: 30px auto;
    padding: 25px;
    background-color: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* Style the input fields and textarea */
textarea,
input[type="text"] {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
    font-size: 15px;
}

/* Allow vertical resizing of the textarea */
textarea {
    resize: vertical;
}

/* Style the Save Profile button */
button {
    width: 100%;
    padding: 12px;
    background-color: #2563eb;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

/* Change button color when the mouse hovers over it */
button:hover {
    background-color: #1d4ed8;
}

/* Center the profile page heading */
h1 {
    text-align: center;
    color: #2563eb;
    margin-top: 20px;
}

/* Center the welcome message */
body > p {
    text-align: center;
    color: #555;
    font-size: 16px;
}
/* Style the Back to Dashboard link */
.back-dashboard {
    display: block;
    margin-top: 15px;
    text-align: center;
    color: #2563eb;
    text-decoration: none;
    font-weight: bold;
}

/* Change link color when hovering */
.back-dashboard:hover {
    color: #1d4ed8;
}
</style>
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
    <a href="dashboard.php" class="back-dashboard">
    Back to Dashboard
</a>
</form>

</body>
</html>