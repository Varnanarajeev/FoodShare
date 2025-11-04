<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FoodShare</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* --- Revised CSS for Dropdown Menu (Enhanced Styling) --- */
        .login-options {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 25px;
        }

        /* Styling for the overall form container and header */
        .auth-form {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .auth-header h1 {
            color: #2e7d32;
            font-size: 32px;
            margin-bottom: 5px;
        }

        .auth-header h2 {
            color: #333;
            margin-top: 10px;
            margin-bottom: 5px;
        }

        .auth-header p {
            color: #666;
            margin-bottom: 25px;
        }


        /* --- Dropdown Styling --- */
        .role-dropdown {
            width: 100%;
            padding: 15px 20px;
            font-size: 18px;
            font-weight: 500;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: white;

            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            cursor: pointer;
            color: #444;

            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%232e7d32'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 18px;

            transition: border-color 0.3s, box-shadow 0.3s, color 0.3s;
            /* Added color transition */
        }

        /* --- FIX: Green Hover Effect Applied Here --- */
        .role-dropdown:hover {
            border-color: #2e7d32;
            /* Main green border on hover */
            color: #2e7d32;
            /* Make the text green on hover */
            box-shadow: 0 4px 10px rgba(46, 125, 50, 0.2);
            /* Soft green shadow on hover */
        }

        .role-dropdown:focus {
            border-color: #2e7d32;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.3);
            outline: none;
        }

        .dropdown-submit {
            width: 100%;
        }

        /* Styling for footer links */
        .auth-footer p a {
            color: #2e7d32;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer p a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <div class="auth-form">
            <div class="auth-header">
                <h1>🍽️ FoodShare</h1>
                <h2>Choose Your Login</h2>
                <p>Select your account type to continue</p>
            </div>

            <div class="login-options">
                <select id="loginRole" class="role-dropdown">
                    <option value="" disabled selected>Select your account type</option>
                    <option value="donor_login.php">Donor</option>
                    <option value="ngo_login.php">NGO</option>
                    <option value="admin_login.php">Admin</option>
                </select>
                <button onclick="redirectToLogin()" class="btn btn-primary btn-full dropdown-submit">Continue</button>
            </div>

            <div class="auth-footer">
                <p>Don't have an account? <a href="donor_register.php">Register as Donor</a> | <a href="ngo_register.php">Register as NGO</a></p>
                <p>Return to <a href="index.php">Homepage</a></p>
            </div>
        </div>
        <div class="auth-image">
            <img src="https://images.pexels.com/photos/6995244/pexels-photo-6995244.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Community helping" />
        </div>
    </div>

    <script>
        function redirectToLogin() {
            const select = document.getElementById('loginRole');
            const url = select.value;
            // Only redirect if an option other than the disabled/selected one is chosen
            if (url) {
                window.location.href = url;
            } else {
                alert('Please select an account type to continue.');
            }
        }
    </script>
    <script src="main.js"></script>
</body>

</html>