
<?php

require_once "config/database.php";

$message = "";

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if email already exists
    $check_sql = "SELECT id FROM users WHERE email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();

    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {

    $message = "An account with this email already exists.";

} elseif ($password !== $confirm_password) {

    $message = "Passwords do not match.";

} else {

        // Encrypt the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert user into database
        $sql = "INSERT INTO users (name, email, password)
                VALUES (?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $hashed_password);

        if ($stmt->execute()) {

            // Redirect after successful registration
            header("Location: login.php");
            exit();

        } else {

            $message = "Registration failed.";

        }

        $stmt->close();
    }

    $check_stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Connectify</title>

    <style>
        #password-strength {
    margin-top: 8px;
    font-size: 13px;
    font-weight: bold;
}

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f4f7fb;
            padding: 20px;
        }

        .register-container {
            width: 400px;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .logo {
            text-align: center;
            color: #2563eb;
            font-size: 32px;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 18px;
}
        
        .password-box {
    position: relative;
    width: 100%;
}

.password-box input {
    width: 100%;
    padding-right: 45px;
    box-sizing: border-box;
}

.toggle-password {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 2;
    border: none;
    background: transparent;
    font-size: 18px;
    cursor: pointer;
    color: #333;
    display: block;
}
        
        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #2563eb;
        }

        .register-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 7px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .register-btn:hover {
            background: #1d4ed8;
        }

        .message {
            padding: 10px;
            margin-bottom: 18px;
            text-align: center;
            border-radius: 6px;
            background: #fee2e2;
            color: #b91c1c;
        }

        .login {
            text-align: center;
            margin-top: 20px;
            color: #555;
        }

        .login a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .login a:hover {
            text-decoration: underline;
        }

    </style>

</head>

<body>

    <div class="register-container">

        <h1 class="logo">Connectify</h1>

        <p class="subtitle">
            Create your account and connect with people
            who share your interests.
        </p>

        <?php if ($message != ""): ?>

            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>

        <form action="register.php" method="POST">

            <div class="form-group">

                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    required
                >

            </div>

            <div class="form-group">

                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >

            </div>

           <!-- Password -->
<div class="form-group">
    <label for="password">Password</label>

    <div class="password-box">
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Create a password"
            required
        >
        <div id="password-strength"></div>

        <button type="button" class="toggle-password" data-target="password">
            👁
        </button>
    </div>
</div>

<!-- Confirm Password -->
<div class="form-group">
    <label for="confirm_password">Confirm Password</label>

    <div class="password-box">
        <input
            type="password"
            id="confirm_password"
            name="confirm_password"
            placeholder="Confirm your password"
            required
        >

        <button type="button" class="toggle-password" data-target="confirm_password">
            👁
        </button>
    </div>
</div>

            <button
                type="submit"
                name="register"
                class="register-btn"
            >
                Create Account
            </button>

        </form>

        <p class="login">

            Already have an account?

            <a href="login.php">
                Login here
            </a>

        </p>

    </div>
<script>
const toggleButtons = document.querySelectorAll(".toggle-password");

toggleButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        const targetId = button.getAttribute("data-target");
        const passwordInput = document.getElementById(targetId);

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            button.textContent = "🙈";
        } else {
            passwordInput.type = "password";
            button.textContent = "👁";
        }
    });
});
</script>
<script>
const passwordInput = document.getElementById("password");
const strengthText = document.getElementById("password-strength");

passwordInput.addEventListener("input", function () {

    const password = passwordInput.value;

    if (password.length === 0) {
        strengthText.textContent = "";
    }
    else if (password.length < 6) {
        strengthText.textContent = "Weak Password";
        strengthText.style.color = "red";
    }
    else if (password.length < 10) {
        strengthText.textContent = "Medium Password";
        strengthText.style.color = "orange";
    }
    else {
        strengthText.textContent = "Strong Password";
        strengthText.style.color = "green";
    }

});
</script>
</body>

</html>