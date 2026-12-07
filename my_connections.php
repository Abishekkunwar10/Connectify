
<?php
session_start();

require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$current_user_id = (int) $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT
        u.id,
        u.name,
        p.bio,
        p.interests,
        cr.created_at
     FROM connection_requests cr
     INNER JOIN users u
        ON u.id = CASE
            WHEN cr.sender_id = ? THEN cr.receiver_id
            ELSE cr.sender_id
        END
     LEFT JOIN profiles p ON p.user_id = u.id
     WHERE (cr.sender_id = ? OR cr.receiver_id = ?)
       AND cr.status = 'accepted'
     ORDER BY cr.created_at DESC"
);

$stmt->bind_param(
    "iii",
    $current_user_id,
    $current_user_id,
    $current_user_id
);

$stmt->execute();
$result = $stmt->get_result();

$connections = [];

while ($row = $result->fetch_assoc()) {
    $connections[] = $row;
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Connections - Connectify</title>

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
            padding: 20px;
            margin: 18px 0;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .interests {
            color: #555;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>My Connections</h1>

    <p>People you have connected with on Connectify.</p>

    <p>
        <a href="dashboard.php">Back to Dashboard</a>
    </p>

    <?php if (empty($connections)): ?>

        <p>You have no connections yet.</p>

    <?php else: ?>

        <?php foreach ($connections as $user): ?>

            <div class="user-card">

                <h2>
                    <?= htmlspecialchars($user['name']) ?>
                </h2>

                <p>
                    <?= htmlspecialchars($user['bio'] ?? '') ?>
                </p>

                <p class="interests">
                    <strong>Interests:</strong>
                    <?= htmlspecialchars($user['interests'] ?? '') ?>
                </p>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>
</body>
</html>
