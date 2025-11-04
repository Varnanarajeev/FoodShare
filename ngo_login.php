<?php
session_start();
<<<<<<< HEAD
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch user by email from Users table
    $stmt = $conn->prepare("SELECT * FROM Users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && $user['role'] === 'ngo' && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_type'] = $user['role']; // Unified session variable

        // Check NGO verification status
        $stmt2 = $conn->prepare("SELECT is_verified FROM NGO WHERE user_id = ?");
        $stmt2->bind_param("i", $user['user_id']);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        $ngo = $result2->fetch_assoc();

        if ($ngo && intval($ngo['is_verified']) === 1) {
            ob_clean(); // Clear buffer to prevent header issues
            header("Location: ngo_dashboard.php");
            exit;
        } else {
            $error = "Your NGO is not yet verified by admin.";
        }
    } else {
        $error = "Invalid credentials or not registered as NGO.";
    }
}
=======
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
?>
<!DOCTYPE html>
<html lang="en">

<head>
<<<<<<< HEAD
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NGO Login - FoodShare</title>
    <link rel="stylesheet" href="style.css" />
=======
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGO Login - FoodShare</title>
    <link rel="stylesheet" href="style.css">
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
</head>

<body>
    <div class="auth-container">
        <div class="auth-form">
            <div class="auth-header">
                <h1>🍽️ FoodShare</h1>
                <h2>NGO Login</h2>
                <p>Access your dashboard to manage food donations and help your community</p>
            </div>

<<<<<<< HEAD
            <?php if (isset($error)): ?>
                <div class="error-message"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="form" id="ngoLoginForm">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required />
=======
            <form method="POST" class="form" id="ngoLoginForm">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
<<<<<<< HEAD
                    <input type="password" id="password" name="password" required />
                </div>

                <div class="form-group checkbox-group">
                    <input type="checkbox" id="remember" name="remember" />
=======
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group checkbox-group">
                    <input type="checkbox" id="remember" name="remember">
>>>>>>> 55d4736f7e6369ade24b5e70527cf50a985a041f
                    <label for="remember">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Login to Dashboard</button>
            </form>

            <div class="auth-links">
                <a href="forgot_password.php">Forgot your password?</a>
            </div>

            <div class="auth-footer">
                <p>Don't have an account? <a href="ngo_register.php">Register as NGO</a></p>
                <p>Are you a donor? <a href="donor_login.php">Donor Login</a></p>
                <p>Admin access? <a href="admin_login.php">Admin Login</a></p>
            </div>
        </div>

        <div class="auth-image">
            <img src="https://images.pexels.com/photos/6995244/pexels-photo-6995244.jpeg?auto=compress&cs=tinysrgb&w=800" alt="NGO community work" />
        </div>
    </div>

    <script src="main.js"></script>
    <script src="auth.js"></script>
</body>

</html>