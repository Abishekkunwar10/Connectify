<?php
session_start();

require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$current_user_id = (int) $_SESSION['user_id'];

$other_user_id = filter_input(
    INPUT_GET,
    'user_id',
    FILTER_VALIDATE_INT
);

if (!$other_user_id || $other_user_id === $current_user_id) {
    header("Location: messages.php");
    exit;
}

// Verify that both users are connected
$stmt = $conn->prepare(
    "SELECT id FROM connection_requests
     WHERE (
        (sender_id = ? AND receiver_id = ?)
        OR
        (sender_id = ? AND receiver_id = ?)
     )
     AND status = 'accepted'
     LIMIT 1"
);

$stmt->bind_param(
    "iiii",
    $current_user_id,
    $other_user_id,
    $other_user_id,
    $current_user_id
);

$stmt->execute();
$connection = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$connection) {
    die("You can only chat with accepted connections.");
}

// Get the other user's name
$stmt = $conn->prepare(
    "SELECT name FROM users WHERE id = ?"
);

$stmt->bind_param("i", $other_user_id);
$stmt->execute();

$other_user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$other_user) {
    die("User not found.");
}

// Retrieve conversation history
$stmt = $conn->prepare(
    "SELECT sender_id, message, created_at
     FROM messages
     WHERE
        (sender_id = ? AND receiver_id = ?)
        OR
        (sender_id = ? AND receiver_id = ?)
     ORDER BY created_at ASC, id ASC"
);

$stmt->bind_param(
    "iiii",
    $current_user_id,
    $other_user_id,
    $other_user_id,
    $current_user_id
);

$stmt->execute();
$result = $stmt->get_result();

$messages = [];

while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Chat - Connectify</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        .chat-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .messages {
            height: 400px;
            overflow-y: auto;
            padding: 15px;
            background: #f9fafb;
            border-radius: 8px;
        }

        .message {
            padding: 12px;
            margin: 12px 0;
            max-width: 70%;
            border-radius: 10px;
        }

        .sent {
            background: #dbeafe;
            margin-left: auto;
        }

        .received {
            background: #e5e7eb;
            margin-right: auto;
        }

        .time {
            display: block;
            font-size: 11px;
            color: #666;
            margin-top: 6px;
        }

        textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin-top: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            resize: vertical;
        }

        button {
            background: #2658c4;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
        }

        a {
            color: #4262a7;
            text-decoration: none;
        }
    </style>

</head>

<body>

<div class="container">

    <h1>Chat with <?= htmlspecialchars($other_user['name']) ?></h1>

    <p>
        <a href="messages.php">Back to Messages</a>
    </p>

    <div class="chat-box">

        <div class="messages">

            <?php if (empty($messages)): ?>

                <p>No messages yet. Start your conversation!</p>

            <?php else: ?>

                <?php foreach ($messages as $msg): ?>

                    <div class="message
                        <?= $msg['sender_id'] == $current_user_id
                            ? 'sent'
                            : 'received' ?>">

                        <?= nl2br(htmlspecialchars($msg['message'])) ?>

                        <span class="time">
                            <?= htmlspecialchars($msg['created_at']) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <form action="send_message.php" method="POST">

            <input
                type="hidden"
                name="receiver_id"
                value="<?= $other_user_id ?>"
            >

            <textarea
                name="message"
                rows="3"
                placeholder="Type your message..."
                required
            ></textarea>

            <button type="submit">Send Message</button>

        </form>

    </div>

</div>

</body>
</html>