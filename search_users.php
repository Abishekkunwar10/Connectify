<?php
session_start();

require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$current_user_id = (int) $_SESSION['user_id'];

// Get search and filter values
$search_name = trim($_GET['name'] ?? '');
$search_interest = trim($_GET['interest'] ?? '');

$name_pattern = "%" . $search_name . "%";
$interest_pattern = "%" . $search_interest . "%";

// Fetch matching users
$stmt = $conn->prepare(
    "SELECT u.id, u.name, p.bio, p.interests
     FROM users u
     LEFT JOIN profiles p ON u.id = p.user_id
     WHERE u.id != ?
       AND (? = '' OR u.name LIKE ?)
       AND (? = '' OR p.interests LIKE ?)
     ORDER BY u.name ASC"
);

$stmt->bind_param(
    "issss",
    $current_user_id,
    $search_name,
    $name_pattern,
    $search_interest,
    $interest_pattern
);

$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Search Users - Connectify</title>
</head>

<body>

    <h1>Find People on Connectify</h1>

    <p>Search for people and discover users with similar interests.</p>

    <!-- Search Form -->
    <form action="search_users.php" method="GET">

        <label for="name">Search by Name:</label><br>

        <input
            type="text"
            id="name"
            name="name"
            placeholder="Enter user name"
            value="<?php echo htmlspecialchars($search_name, ENT_QUOTES, 'UTF-8'); ?>"
        >

        <br><br>

        <label for="interest">Filter by Interest:</label><br>

        <input
            type="text"
            id="interest"
            name="interest"
            placeholder="e.g. Sports, Music, Travel"
            value="<?php echo htmlspecialchars($search_interest, ENT_QUOTES, 'UTF-8'); ?>"
        >

        <br><br>

        <button type="submit">Search</button>

        <a href="search_users.php">Clear Filters</a>

    </form>

    <hr>

    <h2>Search Results</h2>

    <?php if ($result->num_rows > 0): ?>

        <?php while ($user = $result->fetch_assoc()): ?>

            <div>

                <h3>
                    <?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?>
                </h3>

                <p>
                    <strong>Bio:</strong>
                    <?php
                    echo htmlspecialchars(
                        $user['bio'] ?? 'No bio available.',
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>
                </p>

                <p>
                    <strong>Interests:</strong>
                    <?php
                    echo htmlspecialchars(
                        $user['interests'] ?? 'No interests added.',
                        ENT_QUOTES,
                        'UTF-8'
                    );
                    ?>
                </p>

                <a href="view_profile.php?id=<?php echo (int) $user['id']; ?>">
                    View Profile
                </a>

                <hr>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No matching users found.</p>

    <?php endif; ?>

    <br>

    <a href="dashboard.php">Back to Dashboard</a>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>