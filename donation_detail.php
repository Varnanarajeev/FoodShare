<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'donor') {
    header('Location: donor_login.php');
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Donation ID is required.";
    exit();
}

include 'db.php';

$donationId = intval($_GET['id']);
$sql = "SELECT * FROM donations WHERE donation_id = ? AND donor_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $donationId, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Donation not found or access denied.";
    exit();
}

$donation = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Donation Details - FoodShare</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .donation-detail-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            margin-top: 30px;
        }

        .donation-detail-container h2 {
            margin-bottom: 10px;
            color: #333;
        }

        .donation-section {
            margin-bottom: 20px;
        }

        .donation-section h3 {
            color: #555;
            margin-bottom: 10px;
            font-size: 1.2em;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }

        .donation-section p {
            margin: 6px 0;
            color: #333;
        }

        .donation-image img {
            max-width: 100%;
            max-height: 300px;
            border-radius: 10px;
            margin-top: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .btn-back {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            padding: 10px 20px;
            background-color: #6c757d;
            color: white;
            border-radius: 6px;
            transition: background-color 0.2s ease;
        }

        .btn-back:hover {
            background-color: #5a6268;
        }
    </style>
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
                    <li><a href="donor_profile.php">Profile</a></li>
                    <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1>Donation Details</h1>
                <p>Full overview of your donated item</p>
            </div>

            <div class="donation-detail-container">

                <div class="donation-section">
                    <h3>🧾 Food Information</h3>
                    <p><strong>Type:</strong> <?= htmlspecialchars($donation['food_type']) ?></p>
                    <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($donation['description'])) ?></p>
                    <p><strong>Quantity:</strong> <?= htmlspecialchars($donation['quantity']) ?> units</p>
                    <p><strong>Expiry Date:</strong> <?= htmlspecialchars($donation['expiry_date']) ?></p>
                    <p><strong>Status:</strong> <?= htmlspecialchars($donation['status'] ?? 'Pending') ?></p>
                </div>

                <div class="donation-section">
                    <h3>🚚 Pickup Details</h3>
                    <p><strong>Address:</strong> <?= htmlspecialchars($donation['pickup_address']) ?></p>
                    <p><strong>Date & Time:</strong> <?= htmlspecialchars($donation['pickup_date']) ?> at <?= htmlspecialchars($donation['pickup_time']) ?></p>
                    <p><strong>Contact Person:</strong> <?= htmlspecialchars($donation['contact_person']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($donation['contact_phone']) ?></p>
                    <?php if (!empty($donation['special_instructions'])): ?>
                        <p><strong>Instructions:</strong> <?= nl2br(htmlspecialchars($donation['special_instructions'])) ?></p>
                    <?php endif; ?>
                </div>

                <?php if (!empty($donation['food_image'])): ?>
                    <div class="donation-section donation-image">
                        <h3>📷 Food Image</h3>
                        <img src="<?= htmlspecialchars($donation['food_image']) ?>" alt="Food Image">
                    </div>
                <?php endif; ?>

                <a href="donor_dashboard.php" class="btn-back">← Back to Dashboard</a>

            </div>
        </div>
    </main>

</body>

</html>