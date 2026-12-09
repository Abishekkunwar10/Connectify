<?php
session_start();

require_once 'config/database.php';

// Check whether user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Accept POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: messages.php");
    exit;
}

$current_user_id = (int) $_SESSION['user_id'];

// Get receiver ID
$receiver_id = filter_input(
    INPUT_POST,
    'receiver_id',
    FILTER_VALIDATE_INT
);

// Get and validate message
$message = trim($_POST['message'] ?? '');

if (
    !$receiver_id ||
    $receiver_id === $current_user_id ||
    $message === '' ||
    mb_strlen($message) > 5000
) {
    header("Location: messages.php");
    exit;
}

// Verify that users are connected
$stmt = $conn->prepare(
    "SELECT id
     FROM connection_requests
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
    $receiver_id,
    $receiver_id,
    $current_user_id
);

$stmt->execute();

$connection = $stmt->get_result()->fetch_assoc();

$stmt->close();

if (!$connection) {
    die("You can only message accepted connections.");
}

// Store message in database
$stmt = $conn->prepare(
    "INSERT INTO messages
     (sender_id, receiver_id, message)
     VALUES (?, ?, ?)"
);

$stmt->bind_param(
    "iis",
    $current_user_id,
    $receiver_id,
    $message
);

if ($stmt->execute()) {
    $stmt->close();

    header("Location: chat.php?user_id=" . $receiver_id);
    exit;
}

$stmt->close();

die("Unable to send message. Please try again.");

?>