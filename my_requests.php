
<?php
session_start();

require_once 'config/database.php';

// Make sure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$current_user_id = (int) $_SESSION['user_id'];

// Get incoming connection requests
$stmt = $conn->prepare(
    "SELECT
        cr.id AS request_id,
        cr.sender_id,
        cr.status,
        cr.created_at,
        u.name,
        p.bio,
        p.interests
     FROM connection_requests cr
     INNER JOIN users u ON cr.sender_id = u.id
     LEFT JOIN profiles p ON u.id = p.user_id
     WHERE cr.receiver_id = ?
       AND cr.status = 'pending'
     ORDER BY cr.created_at DESC"
);

$stmt->bind_param("i", $current_user_id);
$stmt->execute();

$result = $stmt->get_result();
$requests = [];

while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Requests - Connectify</title>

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

        .request-card {
            background: white;
            padding: 20px;
            margin: 18px 0;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .bio, .interests {
            color: #555;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        button {
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: white;
        }

        .accept {
            background: #16803c;
        }

        .reject {
            background: #dc2626;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>My Connection Requests</h1>

    <p>People who want to connect with you.</p>

    <p>
        <a href="dashboard.php">Back to Dashboard</a>
    </p>

    <?php if (empty($requests)): ?>

        <p>You have no pending connection requests.</p>

    <?php else: ?>

        <?php foreach ($requests as $request): ?>

            <div class="request-card">

                <h2>
                    <?= htmlspecialchars($request['name']) ?>
                </h2>

                <p class="bio">
                    <?= htmlspecialchars($request['bio'] ?? '') ?>
                </p>

                <p class="interests">
                    <strong>Interests:</strong>
                    <?= htmlspecialchars($request['interests'] ?? '') ?>
                </p>

                <p>
                    <strong>Request status:</strong> Pending
                </p>

                <div class="actions">

                    <form action="respond_request.php"
                          method="POST">

                        <input type="hidden"
                               name="request_id"
                               value="<?= (int) $request['request_id'] ?>">

                        <input type="hidden"
                               name="action"
                               value="accept">

                        <button class="accept" type="submit">
                            Accept
                        </button>
                    </form>

                    <form action="respond_request.php"
                          method="POST">

                        <input type="hidden"
                               name="request_id"
                               value="<?= (int) $request['request_id'] ?>">

                        <input type="hidden"
                               name="action"
                               value="reject">

                        <button class="reject" type="submit">
                            Reject
                        </button>
                    </form>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>
</body>
</html>
