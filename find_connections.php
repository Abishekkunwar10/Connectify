
<?php
session_start();

require_once 'config/database.php';

// Make sure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$current_user_id = (int) $_SESSION['user_id'];

// Get the current user's interests
$stmt = $conn->prepare(
    "SELECT interests FROM profiles WHERE user_id = ?"
);
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$result = $stmt->get_result();

$current_interests = [];

if ($row = $result->fetch_assoc()) {
    $current_interests = array_filter(
        array_map(
            fn($interest) => strtolower(trim($interest)),
            explode(',', $row['interests'] ?? '')
        ),
        fn($interest) => $interest !== ''
    );
}

$current_interests = array_values(
    array_unique($current_interests)
);

$stmt->close();

// Get other users who have profiles
$stmt = $conn->prepare(
    "SELECT u.id, u.name, p.bio, p.interests
     FROM users u
     INNER JOIN profiles p ON u.id = p.user_id
     WHERE u.id != ?"
);

$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$result = $stmt->get_result();

$recommendations = [];

while ($user = $result->fetch_assoc()) {

    $user_interests = array_filter(
        array_map(
            fn($interest) => strtolower(trim($interest)),
            explode(',', $user['interests'] ?? '')
        ),
        fn($interest) => $interest !== ''
    );

    $user_interests = array_values(
        array_unique($user_interests)
    );

    // Find shared interests
    $shared_interests = array_values(
        array_intersect(
            $current_interests,
            $user_interests
        )
    );

    // Calculate Jaccard similarity
    $all_interests = array_unique(
        array_merge(
            $current_interests,
            $user_interests
        )
    );

    $total_interests = count($all_interests);

    $score = $total_interests > 0
        ? (count($shared_interests) / $total_interests) * 100
        : 0;

    $user['score'] = $score;
    $user['shared_interests'] = $shared_interests;

    $recommendations[] = $user;
}

$stmt->close();

// Sort from highest similarity to lowest
usort(
    $recommendations,
    fn($a, $b) => $b['score'] <=> $a['score']
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Find Connections - Connectify</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .user-card {
    background: white;
    padding: 25px;
    margin: 20px 0;
    border-radius: 15px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
}

/* Add a hover effect to the user card */
.user-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 22px rgba(0, 0, 0, 0.12);
    border-color: #93c5fd;
}
        /* Style the similarity score */
.score {
    color: #15803d;
    font-size: 16px;
    font-weight: bold;
    background: #dcfce7;
    padding: 8px 12px;
    border-radius: 8px;
    display: inline-block;
}

       /* Style the user's interests */
.interests {
    margin-top: 15px;
    color: #475569;
    font-size: 15px;
    line-height: 1.7;
    background: #f1f5f9;
    padding: 12px;
    border-radius: 8px;
}
/* Style shared interests */
.shared-interests {
    margin-top: 15px;
    color: #334155;
    line-height: 1.8;
}

/* Highlight common interests */
.interest-tags {
    display: inline-block;
    background: #dbeafe;
    color: #1d4ed8;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
}

/* Style empty shared interests message */
.no-shared {
    color: #94a3b8;
    font-style: italic;
    font-size: 14px;
}

        a {
            color: #2563eb;
            text-decoration: none;
        }
        /* Style the connection request button */
.connect-btn {
    background: #2563eb;
    color: white;
    padding: 11px 20px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
}

/* Add hover effect to the button */
.connect-btn:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);
}
    </style>
</head>

<body>
<div class="container">

    <h1>Find Your Connections</h1>

    <p>
        Discover people who share your interests.
    </p>

    <p>
        <a href="dashboard.php">Back to Dashboard</a>
    </p>

    <?php if (empty($current_interests)): ?>

        <p>
            Please add your interests to your profile
            before finding connections.
        </p>

        <a href="profile.php">Update Your Profile</a>

    <?php elseif (empty($recommendations)): ?>

        <p>
            No other users with profiles are available yet.
        </p>

    <?php else: ?>

        <?php foreach ($recommendations as $user): ?>

            <div class="user-card">

                <h2>
                    <?= htmlspecialchars($user['name']) ?>
                </h2>

                <p>
                    <?= htmlspecialchars($user['bio'] ?? '') ?>
                </p>

                <p class="score">
                    Similarity Score:
                    <?= number_format($user['score'], 2) ?>%
                </p>
<p class="interests">
    <strong>Interests:</strong>
    <?= htmlspecialchars($user['interests'] ?? '') ?>
</p>
                <p class="shared-interests">
    <strong>Shared Interests:</strong>

    <?php if (!empty($user['shared_interests'])): ?>

        <span class="interest-tags">
            <?= htmlspecialchars(
                implode(', ', $user['shared_interests'])
            ) ?>
        </span>

    <?php else: ?>

        <span class="no-shared">
            No shared interests yet.
        </span>

    <?php endif; ?>
</p>


                <form action="send_request.php" method="POST">
                    <input
                        type="hidden"
                        name="receiver_id"
                        value="<?= (int) $user['id'] ?>"
                    >

                    <button type="submit" class="connect-btn">
    Send Connection Request
</button>
                </form>


            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>
</body>
</html>
