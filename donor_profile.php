<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'donor') {
    header('Location: donor_login.php');
    exit();
}

include 'db.php';

$userId = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $donorType = trim($_POST['donor_type']);

    if ($firstName && $lastName && $phone && $address && $donorType) {
        $update = $conn->prepare("UPDATE donor SET first_name = ?, last_name = ?, phone = ?, address = ?, donor_type = ? WHERE user_id = ?");
        $update->bind_param("sssssi", $firstName, $lastName, $phone, $address, $donorType, $userId);
        if ($update->execute()) {
            $success = "Profile updated successfully.";
        } else {
            $error = "Failed to update profile.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}

// Fetch donor info
$stmt = $conn->prepare("SELECT first_name, last_name, phone, address, donor_type FROM donor WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$donor = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Donor Profile - FoodShare</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="header">
        <div class="container">
            <div class="logo">
                <h1><a href="index.php">🍽️ FoodShare</a></h1>
            </div>
            <nav class="nav">
                <ul class="nav-list">
                    <li><a href="donor_dashboard.php">Dashboard</a></li>
                    <li><a href="donate_food.php">Donate Food</a></li>
                    <li><a href="donation_history.php">History</a></li>
                    <li><a href="donor_profile.php" class="active">Profile</a></li>
                    <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1>Donor Profile</h1>
                <p>Manage your donor account details</p>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php elseif ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="profile-card">
                <form method="POST">
                    <div class="form-section">
                        <div class="form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" name="first_name" id="first_name" value="<?= htmlspecialchars($donor['first_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" name="last_name" id="last_name" value="<?= htmlspecialchars($donor['last_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($donor['phone']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <textarea name="address" id="address" required><?= htmlspecialchars($donor['address']) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="donor_type">Donor Type</label>
                            <select name="donor_type" id="donor_type" required>
                                <option value="individual" <?= $donor['donor_type'] === 'individual' ? 'selected' : '' ?>>Individual</option>
                                <option value="restaurant" <?= $donor['donor_type'] === 'restaurant' ? 'selected' : '' ?>>Restaurant</option>
                                <option value="organization" <?= $donor['donor_type'] === 'organization' ? 'selected' : '' ?>>Organization</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="main.js"></script>
</body>

</html>