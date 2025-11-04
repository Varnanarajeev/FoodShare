<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'ngo') {
    header('Location: ngo_login.php');
    exit();
}

include 'db.php';
$userId = $_SESSION['user_id'];

// Get the actual ngo_id from the ngo table using the user_id
$getNgoIdSql = "SELECT ngo_id FROM ngo WHERE user_id = ?";
$getNgoIdStmt = $conn->prepare($getNgoIdSql);
$getNgoIdStmt->bind_param("i", $userId);
$getNgoIdStmt->execute();
$ngoData = $getNgoIdStmt->get_result()->fetch_assoc();

if (!$ngoData) {
    header('Location: ngo_login.php');
    exit();
}
$ngoId = $ngoData['ngo_id'];

// --- Pagination Logic ---
$itemsPerPage = 5;
$currentPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($currentPage < 1) $currentPage = 1;

// Get total number of donations for pagination
$totalItemsSql = "SELECT COUNT(*) AS count FROM donations WHERE ngo_id = ? AND (status = 'Accepted' OR status = 'Collected')";
$totalItemsStmt = $conn->prepare($totalItemsSql);
$totalItemsStmt->bind_param("i", $ngoId);
$totalItemsStmt->execute();
$totalItems = $totalItemsStmt->get_result()->fetch_assoc()['count'] ?? 0;

$totalPages = ceil($totalItems / $itemsPerPage);
$offset = ($currentPage - 1) * $itemsPerPage;

// --- Fetch Accepted Donations for the list, ordered by creation date with pagination ---
$acceptedDonationsSql = "SELECT d.*, n.first_name, n.last_name, n.donor_type FROM donations d
                          LEFT JOIN donor n ON d.donor_id = n.user_id
                          WHERE d.ngo_id = ? AND (d.status = 'Accepted' OR d.status = 'Collected')
                          ORDER BY d.created_at DESC
                          LIMIT ? OFFSET ?";
$acceptedDonationsStmt = $conn->prepare($acceptedDonationsSql);
$acceptedDonationsStmt->bind_param("iii", $ngoId, $itemsPerPage, $offset);
$acceptedDonationsStmt->execute();
$acceptedDonationsResult = $acceptedDonationsStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accepted Donations - FoodShare</title>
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
                    <li><a href="ngo_dashboard.php">Dashboard</a></li>
                    <li><a href="view_donations.php">View Donations</a></li>
                    <li><a href="accepted_donations.php" class="active">Accepted</a></li>
                    <li><a href="ngo_profile.php">Profile</a></li>
                    <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1>Accepted Donations</h1>
                <p>Manage your accepted donations and coordinate pickups</p>
            </div>

            <div class="accepted-donations-list">
                <?php if ($acceptedDonationsResult && $acceptedDonationsResult->num_rows > 0): ?>
                    <?php while ($donation = $acceptedDonationsResult->fetch_assoc()): ?>
                        <?php if ($donation['status'] === 'Accepted'): ?>
                            <div class="accepted-donation-card urgent">
                                <div class="donation-status">
                                    <span class="status-badge status-urgent">Pickup Today</span>
                                </div>
                                <div class="donation-info">
                                    <h3><?= htmlspecialchars($donation['food_type']) ?></h3>
                                    <p class="donation-description"><?= htmlspecialchars($donation['description']) ?></p>
                                    <div class="donation-meta">
                                        <span class="meta-item">📦 <?= htmlspecialchars($donation['quantity']) ?> units</span>
                                        <span class="meta-item">🏪 <?= htmlspecialchars($donation['first_name'] . ' ' . $donation['last_name']) ?></span>
                                    </div>
                                </div>
                                <div class="pickup-details">
                                    <div class="pickup-info">
                                        <h4>Pickup Information</h4>
                                        <p><strong>Date:</strong> <?= htmlspecialchars($donation['pickup_date']) ?></p>
                                        <p><strong>Time:</strong> <?= htmlspecialchars($donation['pickup_time']) ?></p>
                                        <p><strong>Address:</strong> <?= htmlspecialchars($donation['pickup_address']) ?></p>
                                        <p><strong>Contact:</strong> <?= htmlspecialchars($donation['contact_person']) ?> - <?= htmlspecialchars($donation['contact_phone']) ?></p>
                                    </div>
                                    <div class="pickup-actions">
                                        <form method="POST" action="mark_as_collected.php" style="display:inline;">
                                            <input type="hidden" name="donation_id" value="<?= $donation['donation_id'] ?>">
                                            <button type="submit" class="btn btn-primary">Mark as Collected</button>
                                        </form>
                                        <a href="tel:<?= htmlspecialchars($donation['contact_phone']) ?>" class="btn btn-secondary">Contact Donor</a>
                                    </div>
                                </div>
                            </div>
                        <?php elseif ($donation['status'] === 'Collected'): ?>
                            <div class="accepted-donation-card collected">
                                <div class="donation-status">
                                    <span class="status-badge status-collected">Collected</span>
                                    <span class="collection-date">✅ <?= htmlspecialchars($donation['updated_at'] ?? $donation['created_at']) ?></span>
                                </div>
                                <div class="donation-info">
                                    <h3><?= htmlspecialchars($donation['food_type']) ?></h3>
                                    <p class="donation-description"><?= htmlspecialchars($donation['description']) ?></p>
                                    <div class="donation-meta">
                                        <span class="meta-item">📦 <?= htmlspecialchars($donation['quantity']) ?> units</span>
                                        <span class="meta-item">🏪 <?= htmlspecialchars($donation['first_name'] . ' ' . $donation['last_name']) ?></span>
                                    </div>
                                </div>
                                <div class="collection-summary">
                                    <div class="collection-info">
                                        <h4>Collection Summary</h4>
                                        <p><strong>Collected:</strong> <?= htmlspecialchars($donation['updated_at'] ?? $donation['created_at']) ?></p>
                                        <p><strong>Status:</strong> Successfully collected and distributed.</p>
                                    </div>
                                    <div class="collection-actions">
                                        <a href="ngo_donation_details.php?id=<?= $donation['donation_id'] ?>" class="btn btn-secondary">View Details</a>
                                        <button class="btn btn-secondary">Leave Feedback</button>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No accepted or collected donations yet.</p>
                <?php endif; ?>
            </div>

            <div class="pagination">
                <a href="?page=<?= $currentPage - 1 ?>" class="pagination-btn <?= ($currentPage <= 1) ? 'disabled' : '' ?>">Previous</a>
                <span class="pagination-info">Page <?= $currentPage ?> of <?= $totalPages ?></span>
                <a href="?page=<?= $currentPage + 1 ?>" class="pagination-btn <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">Next</a>
            </div>
        </div>
    </main>

    <script src="main.js"></script>
    <script src="accepted-donations.js"></script>
</body>

</html>