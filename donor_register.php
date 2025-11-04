<?php
session_start();
include 'db.php'; // Assumes this sets $conn = new mysqli(...)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = $_POST['firstName'];
    $lastName  = $_POST['lastName'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $address   = $_POST['address'];
    $donorType = $_POST['donorType'];
    $password  = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    if ($password !== $confirmPassword) {
        echo "<script>alert('Passwords do not match.');</script>";
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Insert into Users table
        $stmt1 = $conn->prepare("INSERT INTO Users (email, password_hash, role) VALUES (?, ?, 'donor')");
        $stmt1->bind_param("ss", $email, $passwordHash);

        if ($stmt1->execute()) {
            $user_id = $conn->insert_id;

            // Insert into Donor table
            $stmt2 = $conn->prepare("INSERT INTO Donor (user_id, first_name, last_name, phone, address, donor_type) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt2->bind_param("isssss", $user_id, $firstName, $lastName, $phone, $address, $donorType);

            if ($stmt2->execute()) {
                echo "<script>alert('Donor account created successfully!'); window.location.href='donor_login.php';</script>";
            } else {
                echo "<script>alert('Donor profile creation failed: " . $stmt2->error . "');</script>";
            }
        } else {
            echo "<script>alert('User creation failed: " . $stmt1->error . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Registration - FoodShare</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="auth-container">
        <div class="auth-form">
            <div class="auth-header">
                <h1>🍽️ FoodShare</h1>
                <h2>Join as a Donor</h2>
                <p>Start making a difference by donating surplus food to those in need</p>
            </div>

            <form method="POST" class="form" id="donorRegisterForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="firstName">First Name</label>
                        <input type="text" id="firstName" name="firstName" required>
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name</label>
                        <input type="text" id="lastName" name="lastName" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="3" required placeholder="Enter your full address for pickup coordination"></textarea>
                </div>

                <div class="form-group">
                    <label for="donorType">Donor Type</label>
                    <select id="donorType" name="donorType" required>
                        <option value="">Select donor type</option>
                        <option value="individual">Individual/Household</option>
                        <option value="restaurant">Restaurant</option>
                        <option value="catering">Catering Service</option>
                        <option value="grocery">Grocery Store</option>
                        <option value="bakery">Bakery</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" id="confirmPassword" name="confirmPassword" required>
                    </div>
                </div>

                <div class="form-group checkbox-group">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">I agree to the <a href="terms.php">Terms & Conditions</a> and <a href="privacy.php">Privacy Policy</a></label>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Create Donor Account</button>
            </form>

            <div class="auth-footer">
                <p>Already have an account? <a href="donor_login.php">Login here</a></p>
                <p>Want to join as an NGO? <a href="ngo_register.php">Register as NGO</a></p>
            </div>
        </div>

        <div class="auth-image">
            <img src="https://images.pexels.com/photos/6995247/pexels-photo-6995247.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Food donation" />
        </div>
    </div>

    <script src="main.js"></script>
    <script src="auth.js"></script>
</body>

</html>