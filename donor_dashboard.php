<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'donor') {
    header('Location: donor_login.php');
    exit();
}

include 'db.php';

$donorId = $_SESSION['user_id'];

// 1. Get First Name
$stmt = $conn->prepare("SELECT first_name FROM donor WHERE user_id = ?");
$stmt->bind_param("i", $donorId);
$stmt->execute();
$stmt->bind_result($firstName);
$stmt->fetch();
$stmt->close();

// 2. Get Total Donations
$totalStmt = $conn->prepare("SELECT COUNT(*) FROM donations WHERE donor_id = ?");
$totalStmt->bind_param("i", $donorId);
$totalStmt->execute();
$totalStmt->bind_result($totalDonations);
$totalStmt->fetch();
$totalStmt->close();

// 3. Get Successful Pickups
$pickupStmt = $conn->prepare("SELECT COUNT(*) FROM donations WHERE donor_id = ? AND status = 'Collected'");
$pickupStmt->bind_param("i", $donorId);
$pickupStmt->execute();
$pickupStmt->bind_result($successfulPickups);
$pickupStmt->fetch();
$pickupStmt->close();

// 4. People Fed (sum of quantity)
$peopleStmt = $conn->prepare("SELECT SUM(quantity) FROM donations WHERE donor_id = ?");
$peopleStmt->bind_param("i", $donorId);
$peopleStmt->execute();
$peopleStmt->bind_result($peopleFed);
$peopleStmt->fetch();
$peopleStmt->close();
$peopleFed = $peopleFed ?? 0;

// 5. Pending Donations
$pendingStmt = $conn->prepare("SELECT COUNT(*) FROM donations WHERE donor_id = ? AND status = 'Pending'");
$pendingStmt->bind_param("i", $donorId);
$pendingStmt->execute();
$pendingStmt->bind_result($pendingDonations);
$pendingStmt->fetch();
$pendingStmt->close();

// 6. Fetch latest 3 donations
$recentStmt = $conn->prepare("SELECT donation_id, food_type, quantity, expiry_date, status FROM donations WHERE donor_id = ? ORDER BY created_at DESC LIMIT 3");
$recentStmt->bind_param("i", $donorId);
$recentStmt->execute();
$result = $recentStmt->get_result();  // <-- THIS is what was missing

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard - FoodShare</title>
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
                    <li><a href="donor_dashboard.php" class="active">Dashboard</a></li>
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
                <h1 id="userGreeting">Welcome back, <?= htmlspecialchars($firstName) ?>!</h1>
                <p>Track your donations and make a difference in your community</p>
            </div>

            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">🍽️</div>
                    <div class="stat-info">
                        <h3><?= $totalDonations ?></h3>
                        <p>Total Donations</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-info">
                        <h3><?= $successfulPickups ?></h3>
                        <p>Successful Pickups</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-info">
                        <h3><?= $peopleFed ?></h3>
                        <p>People Fed</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⏰</div>
                    <div class="stat-info">
                        <h3><?= $pendingDonations ?></h3>
                        <p>Pending Donations</p>
                    </div>
                </div>
            </div>


            <div class="dashboard-content">
                <div class="dashboard-grid">
                    <div class="dashboard-section">
                        <div class="section-header">
                            <h2>Recent Donations</h2>
                            <a href="donation_history.php" class="btn btn-secondary">View All</a>
                        </div>
                        <div class="donations-list">
                            <div class="donations-list">
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <div class="donation-item">
                                            <div class="donation-info">
                                                <h3><?= htmlspecialchars($row['food_type']) ?></h3>
                                                <p><?= htmlspecialchars($row['quantity']) ?> units • Expires: <?= htmlspecialchars($row['expiry_date']) ?></p>
                                                <span class="status-badge status-<?= strtolower($row['status']) ?>">
                                                    <?= ucfirst($row['status']) ?>
                                                </span>
                                            </div>
                                            <div class="donation-actions">
                                                <a href="donation_detail.php?id=<?= $row['donation_id'] ?>" class="btn btn-primary">View Details</a>

                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <p>No recent donations found.</p>
                                <?php endif; ?>
                            </div>


                            <div class="dashboard-section">
                                <div class="section-header">
                                    <h2>Quick Actions</h2>
                                </div>
                                <div class="quick-actions">
                                    <a href="donate_food.php" class="action-card">
                                        <div class="action-icon">➕</div>
                                        <h3>Donate Food</h3>
                                        <p>List new food donation</p>
                                    </a>
                                    <a href="donation_history.php" class="action-card">
                                        <div class="action-icon">📊</div>
                                        <h3>View History</h3>
                                        <p>See all your donations</p>
                                    </a>
                                    <a href="donor_profile.php" class="action-card">
                                        <div class="action-icon">👤</div>
                                        <h3>Update Profile</h3>
                                        <p>Manage your information</p>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="dashboard-section">
                            <div class="section-header">
                                <h2>Impact Summary</h2>
                            </div>
                            <div class="impact-chart">
                                <div class="chart-placeholder">
                                    <h3>Monthly Donation Trends</h3>
                                    <div class="chart-bars">
                                        <div class="chart-bar" style="height: 60%">
                                            <span>Oct</span>
                                        </div>
                                        <div class="chart-bar" style="height: 80%">
                                            <span>Nov</span>
                                        </div>
                                        <div class="chart-bar" style="height: 100%">
                                            <span>Dec</span>
                                        </div>
                                        <div class="chart-bar" style="height: 45%">
                                            <span>Jan</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    </main>

    <script src="main.js"></script>
    <script src="donor.js"></script>
</body>

</html>