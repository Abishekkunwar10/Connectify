
<?php
session_start();

require_once 'config/database.php';

// Make sure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Accept POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: my_requests.php");
    exit;
}

$current_user_id = (int) $_SESSION['user_id'];

$request_id = filter_input(
    INPUT_POST,
    'request_id',
    FILTER_VALIDATE_INT
);

$action = $_POST['action'] ?? '';

if (
    !$request_id ||
    !in_array($action, ['accept', 'reject'], true)
) {
    header("Location: my_requests.php");
    exit;
}

$new_status = ($action === 'accept')
    ? 'accepted'
    : 'rejected';

// Update only a pending request addressed to this user
$stmt = $conn->prepare(
    "UPDATE connection_requests
     SET status = ?
     WHERE id = ?
       AND receiver_id = ?
       AND status = 'pending'"
);

$stmt->bind_param(
    "sii",
    $new_status,
    $request_id,
    $current_user_id
);

$stmt->execute();
$stmt->close();

header("Location: my_requests.php");
exit;
?>
