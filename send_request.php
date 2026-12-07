
<?php
session_start();

require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: find_connections.php");
    exit;
}

$sender_id = (int) $_SESSION['user_id'];
$receiver_id = filter_input(
    INPUT_POST,
    'receiver_id',
    FILTER_VALIDATE_INT
);

if (!$receiver_id || $receiver_id === $sender_id) {
    header("Location: find_connections.php");
    exit;
}

// Confirm that the receiver exists
$stmt = $conn->prepare(
    "SELECT id FROM users WHERE id = ?"
);
$stmt->bind_param("i", $receiver_id);
$stmt->execute();
$receiver_exists = $stmt->get_result()->num_rows > 0;
$stmt->close();

if (!$receiver_exists) {
    header("Location: find_connections.php");
    exit;
}

// Prevent duplicate requests and requests between
// users who already have a pending request or connection.
$stmt = $conn->prepare(
    "SELECT id FROM connection_requests
     WHERE (sender_id = ? AND receiver_id = ?)
        OR (sender_id = ? AND receiver_id = ?)
     LIMIT 1"
);

$stmt->bind_param(
    "iiii",
    $sender_id,
    $receiver_id,
    $receiver_id,
    $sender_id
);

$stmt->execute();
$already_requested = $stmt->get_result()->num_rows > 0;
$stmt->close();

if (!$already_requested) {
    $stmt = $conn->prepare(
        "INSERT INTO connection_requests
         (sender_id, receiver_id, status)
         VALUES (?, ?, 'pending')"
    );

    $stmt->bind_param("ii", $sender_id, $receiver_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: find_connections.php");
exit;
?>
