<?php
session_start();

include 'db.php'; // This file connects to your database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows == 1) {
        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin['password'])) {
            // Password matched
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];

            // Optional: remember me logic (set a cookie)
            if (!empty($_POST['remember'])) {
                setcookie("admin_email", $email, time() + (86400 * 30), "/");
            }

            header("Location: admin_dashboard.php"); // Redirect to admin dashboard
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Admin not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - FoodShare</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-form">
            <div class="auth-header">
                <h1>🍽️ FoodShare</h1>
                <h2>Admin Access</h2>
                <p>Secure login for system administrators</p>
            </div>

            <form method="POST" action="admin_login_process.php" class="form" id="adminLoginForm">
                <div class="form-group">
                    <label for="email">Admin Email</label>
                    <input type="email" id="email" name="email" required placeholder="admin@foodshare.com">
                </div>

                <div class="form-group">
                    <label for="password">Admin Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group checkbox-group">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember this session</label>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Access Admin Panel</button>
            </form>

            <div class="auth-links">
                <a href="forgot_password.php">Forgot admin password?</a>
            </div>

            <div class="auth-footer">
                <p>Not an admin? <a href="donor_login.php">Donor Login</a> | <a href="ngo_login.php">NGO Login</a></p>
                <p>Return to <a href="index.php">Homepage</a></p>
            </div>

            <div class="admin-notice">
                <p><strong>⚠️ Authorized Personnel Only</strong></p>
                <p>This area is restricted to FoodShare administrators. Unauthorized access is prohibited.</p>
            </div>
        </div>

        <div class="auth-image">
            <img src="https://images.pexels.com/photos/4099354/pexels-photo-4099354.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Admin dashboard" />
        </div>
    </div>

    <script src="main.js"></script>
    <script src="auth.js"></script>
</body>

</html>