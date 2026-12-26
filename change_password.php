<?php

session_start();

require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $current_password = $_POST['current_password'];

    $new_password = $_POST['new_password'];

    $confirm_password = $_POST['confirm_password'];

    $user_id = $_SESSION['user_id'];
    $sql = "SELECT password FROM users WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $user_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
if (!$user || !password_verify($current_password, $user['password'])) {

    $message = "Current password is incorrect.";

}
 else {

    if ($new_password !== $confirm_password) {

        $message = "New passwords do not match.";

    }

else {

    $hashed_password = password_hash(
        $new_password,
        PASSWORD_DEFAULT
    );

    $update_sql = "UPDATE users SET password = ? WHERE id = ?";

$update_stmt = mysqli_prepare($conn, $update_sql);

mysqli_stmt_bind_param(
    $update_stmt,
    "si",
    $hashed_password,
    $user_id
);

if (mysqli_stmt_execute($update_stmt)) {

    $message = "Password changed successfully.";

} else {

    $message = "Password could not be changed.";

}

mysqli_stmt_close($update_stmt);
}
 }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Change Password - Connectify</title>
    <style>
/* Style the page background and default font */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 0;
}
/* Style the main container */
.container {
    width: 400px;
    margin: 80px auto;
    padding: 30px;
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}
/* Style the page heading */
h1 {
    text-align: center;
    color: #333333;
    margin-bottom: 25px;
    font-size: 26px;
}
/* Style form labels */
label {
    display: block;
    margin-bottom: 8px;
    color: #333333;
    font-weight: bold;
}
/* Style password input fields */
input {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: 1px solid #cccccc;
    border-radius: 6px;
    box-sizing: border-box;
    font-size: 15px;
}
/* Style the change password button */
button {
    width: 100%;
    padding: 12px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

/* Change button color when hovering */
button:hover {
    background-color: #0056b3;
}
/* Style success and error messages */
.form-message {
    text-align: center;
    margin-top: 15px;
    padding: 10px;
    border-radius: 5px;
    background-color: #e8f5e9;
    color: #2e7d32;
}
/* Style the dashboard link */
a {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #007bff;
    text-decoration: none;
    font-weight: bold;
}
/* Change link color when hovering */
a:hover {
    color: #0056b3;
    text-decoration: underline;
}
/* Make the container responsive on small screens */
@media (max-width: 500px) {
    .container {
        width: 90%;
        margin: 40px auto;
        padding: 20px;
        box-sizing: border-box;
    }
}


</style>
</head>

<body>

    <div class="container">

        <h1>Change Password</h1>
        <form action="" method="POST">

    <label>Current Password</label>
    <input
        type="password"
        name="current_password"
        placeholder="Enter current password"
        required
    >

    <label>New Password</label>
    <input
        type="password"
        name="new_password"
        placeholder="Enter new password"
        required
    >

    <label>Confirm New Password</label>
    <input
        type="password"
        name="confirm_password"
        placeholder="Confirm new password"
        required
    >

    <button type="submit" name="change_password">
        Change Password
    </button>

</form>
<?php if (!empty($message)) { ?>

    <p class="form-message">
        <?php echo htmlspecialchars($message); ?>
    </p>

<?php } ?>
<p>
    <a href="dashboard.php">Back to Dashboard</a>
</p>

    </div>

</body>
</html>