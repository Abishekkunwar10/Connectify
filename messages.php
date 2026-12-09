<?php
session_start();

require_once 'config/database.php';

// Check whether user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$current_user_id = (int) $_SESSION['user_id'];

// Get all accepted connections
$stmt = $conn->prepare(
    "SELECT DISTINCT
        u.id,
        u.name
     FROM connection_requests cr
     INNER JOIN users u
        ON u.id = CASE
            WHEN cr.sender_id = ? THEN cr.receiver_id
            ELSE cr.sender_id
        END
     WHERE (cr.sender_id = ? OR cr.receiver_id = ?)
       AND cr.status = 'accepted'
     ORDER BY u.name ASC"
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

    <title>Messages - Connectify</title>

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
            margin: 15px 0;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .chat-link {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        .back-link {
            color: #2563eb;
            text-decoration: none;
        }
    </style>

</head>

<body>

<div class="container">

    <h1>My Messages</h1>

    <p>Chat with your connections on Connectify.</p>

    <p>
        <a class="back-link" href="dashboard.php">
            Back to Dashboard
        </a>
    </p>

    <?php if (empty($connections)): ?>

        <p>
            You don't have any connections to chat with yet.
        </p>

    <?php else: ?>

        <?php foreach ($connections as $user): ?>

            <div class="user-card">

                <h2>
                    <?= htmlspecialchars($user['name']) ?>
                </h2>

                <a
                    class="chat-link"
                    href="chat.php?user_id=<?= (int) $user['id'] ?>"
                >
                    Open Chat
                </a>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>
</html>