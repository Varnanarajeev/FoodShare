<?php
session_start();

if (isset($_GET['accepted']) && $_GET['accepted'] == 1) {
    echo "<p style='color: green; font-weight: bold;'>Donation accepted successfully!</p>";
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'ngo') {
    header('Location: ngo_login.php');
    exit();
}
include 'db.php';

$userId = $_SESSION['user_id'];

// FIX: First, get the actual ngo_id from the ngo table using the user_id
$getNgoIdSql = "SELECT ngo_id, org_name FROM ngo WHERE user_id = ?";
$getNgoIdStmt = $conn->prepare($getNgoIdSql);
$getNgoIdStmt->bind_param("i", $userId);
$getNgoIdStmt->execute();
$ngoData = $getNgoIdStmt->get_result()->fetch_assoc();

if (!$ngoData) {
    // Handle the case where no NGO is found for the user
    header('Location: ngo_login.php');
    exit();
}
$ngoId = $ngoData['ngo_id'];
$ngoName = $ngoData['org_name'];

// Fetch available donations count (pending and not yet assigned)
$availableSql = "SELECT COUNT(*) AS count FROM donations WHERE status = 'Pending' AND ngo_id IS NULL";
$availableResult = $conn->query($availableSql);
$availableCount = $availableResult->fetch_assoc()['count'];

// This query now counts all donations accepted or collected by this NGO
$acceptedThisMonthSql = "SELECT COUNT(*) AS count FROM donations WHERE ngo_id = ? AND (status = 'Accepted' OR status = 'Collected')";
$acceptedThisMonthStmt = $conn->prepare($acceptedThisMonthSql);
$acceptedThisMonthStmt->bind_param("i", $ngoId);
$acceptedThisMonthStmt->execute();
$acceptedThisMonthResult = $acceptedThisMonthStmt->get_result();
$acceptedThisMonthCount = $acceptedThisMonthResult->fetch_assoc()['count'];

// Fetch total quantity of collected food (People Fed)
$peopleFedSql = "SELECT SUM(quantity) AS total_quantity FROM donations WHERE ngo_id = ? AND status = 'Collected'";
$peopleFedStmt = $conn->prepare($peopleFedSql);
$peopleFedStmt->bind_param("i", $ngoId);
$peopleFedStmt->execute();
$peopleFedResult = $peopleFedStmt->get_result();
$peopleFedCount = $peopleFedResult->fetch_assoc()['total_quantity'] ?? 0;

// This query now accurately counts donations that are "Accepted" and waiting for pickup.
$pendingPickupsSql = "SELECT COUNT(*) AS count FROM donations WHERE ngo_id = ? AND status = 'Accepted'";
$pendingPickupsStmt = $conn->prepare($pendingPickupsSql);
$pendingPickupsStmt->bind_param("i", $ngoId);
$pendingPickupsStmt->execute();
$pendingPickupsResult = $pendingPickupsStmt->get_result();
$pendingPickupsCount = $pendingPickupsResult->fetch_assoc()['count'];

// Fetch recent pending donations for the list
$recentAvailableSql = "SELECT donation_id, food_type, description, quantity, expiry_date, pickup_address FROM donations 
        WHERE status = 'Pending' AND ngo_id IS NULL 
        ORDER BY created_at DESC LIMIT 3";
$recentAvailableResult = $conn->query($recentAvailableSql);

// Fetch pending pickups for the list
$recentPickupsSql = "SELECT donation_id, food_type, quantity, expiry_date FROM donations WHERE ngo_id = ? AND status = 'Accepted' ORDER BY created_at DESC LIMIT 3";
$recentPickupsStmt = $conn->prepare($recentPickupsSql);
$recentPickupsStmt->bind_param("i", $ngoId);
$recentPickupsStmt->execute();
$recentPickupsResult = $recentPickupsStmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGO Dashboard - FoodShare</title>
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
                    <li><a href="ngo_dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="view_donations.php">View Donations</a></li>
                    <li><a href="accepted_donations.php">Accepted</a></li>
                    <li><a href="ngo_profile.php">Profile</a></li>
                    <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1 id="orgGreeting">Welcome, <?= htmlspecialchars($ngoName) ?>!</h1>
                <p>Manage food donations and help feed your community</p>
            </div>

            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div class="stat-info">
                        <h3><?= $availableCount ?></h3>
                        <p>Available Donations</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-info">
                        <h3><?= $acceptedThisMonthCount ?></h3>
                        <p>Accepted This Month</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-info">
                        <h3><?= $peopleFedCount ?></h3>
                        <p>People Fed</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⏰</div>
                    <div class="stat-info">
                        <h3><?= $pendingPickupsCount ?></h3>
                        <p>Pending Pickups</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-content">
                <div class="dashboard-grid">
                    <div class="dashboard-section">
                        <div class="section-header">
                            <h2>Recent Available Donations</h2>
                            <a href="available_donations.php" class="btn btn-secondary">View All</a>
                        </div>
                        <div class="donations-list">
                            <?php if ($recentAvailableResult && $recentAvailableResult->num_rows > 0): ?>
                                <?php while ($row = $recentAvailableResult->fetch_assoc()): ?>
                                    <div class="donation-item">
                                        <div class="donation-info">
                                            <h3><?= htmlspecialchars($row['food_type']) ?></h3>
                                            <p><?= htmlspecialchars($row['quantity']) ?> units • Expires: <?= htmlspecialchars($row['expiry_date']) ?></p>
                                            <p><?= htmlspecialchars($row['description']) ?></p>
                                            <p><strong>Pickup Address:</strong> <?= htmlspecialchars($row['pickup_address']) ?></p>
                                            <span class="status-badge status-pending">Pending</span>
                                        </div>
                                        <div class="donation-actions">
                                            <a href="ngo_donation_details.php?id=<?= $row['donation_id'] ?>" class="btn btn-primary">View Details</a>
                                            <form method="POST" action="accept_donation.php" style="display:inline;">
                                                <input type="hidden" name="donation_id" value="<?= $row['donation_id'] ?>">
                                                <button type="submit" class="btn btn-success">Accept</button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p>No pending donations at the moment.</p>
                            <?php endif; ?>
                        </div>
                    </div>


                    <div class="dashboard-section">
                        <div class="section-header">
                            <h2>Pending Pickups</h2>
                        </div>
                        <div class="donations-list">
                            <?php if ($recentPickupsResult && $recentPickupsResult->num_rows > 0): ?>
                                <?php while ($pickup = $recentPickupsResult->fetch_assoc()): ?>
                                    <div class="donation-item">
                                        <div class="donation-info">
                                            <h3><?= htmlspecialchars($pickup['food_type']) ?></h3>
                                            <p><?= htmlspecialchars($pickup['quantity']) ?> units • Expires: <?= htmlspecialchars($pickup['expiry_date']) ?></p>
                                            <span class="status-badge status-accepted">Accepted</span>
                                        </div>
                                        <div class="donation-actions">
                                            <a href="ngo_donation_details.php?id=<?= $pickup['donation_id'] ?>" class="btn btn-primary">View Details</a>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p>No pending pickups at the moment.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="dashboard-section">
                        <div class="section-header">
                            <h2>Quick Actions</h2>
                        </div>
                        <div class="quick-actions">
                            <a href="view_donations.php" class="action-card">
                                <div class="action-icon">🔍</div>
                                <h3>Browse Donations</h3>
                                <p>Find available food donations</p>
                            </a>
                            <a href="accepted_donations.php" class="action-card">
                                <div class="action-icon">📋</div>
                                <h3>Manage Pickups</h3>
                                <p>Track accepted donations</p>
                            </a>
                            <a href="ngo_profile.php" class="action-card">
                                <div class="action-icon">⚙️</div>
                                <h3>Update Profile</h3>
                                <p>Manage organization info</p>
                            </a>
                            <a href="reports.php" class="action-card">
                                <div class="action-icon">📊</div>
                                <h3>View Reports</h3>
                                <p>Track your impact</p>
                            </a>
                        </div>
                    </div>

                    <div class="dashboard-section">
                        <div class="section-header">
                            <h2>Monthly Impact</h2>
                        </div>
                        <div class="impact-chart">
                            <div class="chart-placeholder">
                                <h3>Donations Accepted This Month</h3>
                                <div class="chart-bars">
                                    <div class="chart-bar" style="height: 70%">
                                        <span>Week 1</span>
                                    </div>
                                    <div class="chart-bar" style="height: 85%">
                                        <span>Week 2</span>
                                    </div>
                                    <div class="chart-bar" style="height: 90%">
                                        <span>Week 3</span>
                                    </div>
                                    <div class="chart-bar" style="height: 60%">
                                        <span>Week 4</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </main>

    <script src="main.js"></script>
    <script src="ngo.js"></script>
</body>

</html>