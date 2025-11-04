<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: admin_login.php');
    exit();
}

include 'db.php';

// --- Fetch Summary Stats ---
// Total Users
$totalUsersSql = "SELECT COUNT(*) AS count FROM users";
$totalUsersResult = $conn->query($totalUsersSql);
$totalUsers = $totalUsersResult->fetch_assoc()['count'] ?? 0;

// Total Donations
$totalDonationsSql = "SELECT COUNT(*) AS count FROM donations";
$totalDonationsResult = $conn->query($totalDonationsSql);
$totalDonations = $totalDonationsResult->fetch_assoc()['count'] ?? 0;

// Successful Matches (Donations that have been accepted)
$successfulMatchesSql = "SELECT COUNT(*) AS count FROM donations WHERE status = 'Accepted'";
$successfulMatchesResult = $conn->query($successfulMatchesSql);
$successfulMatches = $successfulMatchesResult->fetch_assoc()['count'] ?? 0;

// Pending NGO Approvals
$pendingCountSql = "SELECT COUNT(*) AS pending FROM ngo WHERE is_verified = 0";
$pendingCountResult = $conn->query($pendingCountSql);
$pendingCount = $pendingCountResult->fetch_assoc()['pending'] ?? 0;

// Fetch pending NGOs for the list
$sqlPendingNGOs = "SELECT org_name, reg_number, created_at FROM ngo WHERE is_verified = 0 ORDER BY created_at DESC LIMIT 3";
$resultPending = $conn->query($sqlPendingNGOs);

// Fetch recent activity (e.g., recent donations)
$recentDonationsSql = "SELECT d.donation_id, d.food_type, d.quantity, d.created_at, n.first_name, n.last_name, n.donor_type FROM donations d
                       LEFT JOIN donor n ON d.donor_id = n.user_id
                       ORDER BY d.created_at DESC LIMIT 4";
$recentDonationsResult = $conn->query($recentDonationsSql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FoodShare</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="dashboard.css">
</head>

<body>
    <header class="header">
        <div class="container">
            <div class="logo">
                <h1><a href="index.php">🍽️ FoodShare</a></h1>
            </div>
            <nav class="nav">
                <ul class="nav-list">
                    <li><a href="admin_dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="view_donors.php">Donors</a></li>
                    <li><a href="view_ngos.php">NGOs</a></li>
                    <li><a href="view_all_donations.php">Donations</a></li>
                    <li><a href="admin_logout.php" class="btn btn-secondary">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1>Admin Dashboard</h1>
                <p>Manage the FoodShare platform and monitor system activity</p>
            </div>

            <div class="admin-stats">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-info">
                        <h3><?= $totalUsers ?></h3>
                        <p>Total Users</p>
                        <small>+127 this month</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🍽️</div>
                    <div class="stat-info">
                        <h3><?= $totalDonations ?></h3>
                        <p>Total Donations</p>
                        <small>+89 this week</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-info">
                        <h3><?= $successfulMatches ?></h3>
                        <p>Successful Matches</p>
                        <small>80% success rate</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⚠️</div>
                    <div class="stat-info">
                        <h3><?= $pendingCount ?></h3>
                        <p>Pending Approvals</p>
                        <small>NGO applications</small>
                    </div>
                </div>
            </div>

            <div class="admin-content">
                <div class="admin-grid">
                    <div class="admin-section">
                        <div class="section-header">
                            <h2>Recent Activity</h2>
                            <a href="view_all_donations.php" class="btn btn-secondary btn-sm">View All</a>
                        </div>
                        <div class="activity-list">
                            <?php if ($recentDonationsResult && $recentDonationsResult->num_rows > 0): ?>
                                <?php while ($donation = $recentDonationsResult->fetch_assoc()): ?>
                                    <div class="activity-item">
                                        <div class="activity-icon donation">🍽️</div>
                                        <div class="activity-info">
                                            <h4>New Donation Posted</h4>
                                            <p><?= htmlspecialchars($donation['first_name'] . ' ' . $donation['last_name']) ?> posted <?= htmlspecialchars($donation['quantity']) ?> servings of <?= htmlspecialchars($donation['food_type']) ?></p>
                                            <span class="activity-time"><?= date("M j, Y h:i A", strtotime($donation['created_at'])) ?></span>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p>No recent donations found.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="admin-section">
                        <div class="section-header">
                            <h2>Pending Actions</h2>
                            <span class="pending-count"><?= $pendingCount ?></span>
                        </div>
                        <div class="pending-list">
                            <?php if ($resultPending && $resultPending->num_rows > 0): ?>
                                <?php while ($ngo = $resultPending->fetch_assoc()): ?>
                                    <div class="pending-item urgent">
                                        <div class="pending-info">
                                            <h4>NGO Application Review</h4>
                                            <p><?= htmlspecialchars($ngo['org_name']) ?> - Registration #<?= htmlspecialchars($ngo['reg_number']) ?></p>
                                            <span class="pending-time">Submitted on <?= date("M j, Y", strtotime($ngo['created_at'])) ?></span>
                                        </div>
                                        <div class="pending-actions">
                                            <a href="review_ngo.php?reg=<?= urlencode($ngo['reg_number']) ?>" class="btn btn-sm btn-primary">Review</a>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="pending-item">
                                    <p>No pending NGO applications.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-section">
                <div class="section-header">
                    <h2>Quick Actions</h2>
                </div>
                <div class="quick-actions">
                    <a href="view_ngos.php" class="action-card">
                        <div class="action-icon">🏢</div>
                        <h3>Approve NGOs</h3>
                        <p>Review pending applications</p>
                        <span class="action-badge"><?= $pendingCount ?> pending</span>
                    </a>
                    <a href="view_all_donations.php" class="action-card">
                        <div class="action-icon">📊</div>
                        <h3>Monitor Donations</h3>
                        <p>Track all platform activity</p>
                    </a>
                    <a href="view_donors.php" class="action-card">
                        <div class="action-icon">👥</div>
                        <h3>Manage Users</h3>
                        <p>View and manage all users</p>
                    </a>
                </div>
            </div>
    </main>

    <script src="main.js"></script>
    <script src="admin.js"></script>
</body>

</html>