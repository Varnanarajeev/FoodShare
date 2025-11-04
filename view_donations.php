<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'ngo') {
    header('Location: ngo_login.php');
    exit();
}

include 'db.php';
$ngoId = $_SESSION['user_id'];

// --- Pagination Logic ---
$itemsPerPage = 5;
$currentPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($currentPage < 1) $currentPage = 1;

// Get total number of donations for pagination
$totalItemsSql = "SELECT COUNT(*) AS count FROM donations WHERE status = 'Pending' AND ngo_id IS NULL";
$totalItemsResult = $conn->query($totalItemsSql);
$totalItems = $totalItemsResult->fetch_assoc()['count'] ?? 0;

$totalPages = ceil($totalItems / $itemsPerPage);
$offset = ($currentPage - 1) * $itemsPerPage;

// Query to Fetch All Available Donations for the List with pagination
$sqlDonations = "SELECT d.*, n.first_name, n.last_name, n.donor_type FROM donations d
                 JOIN donor n ON d.donor_id = n.user_id
                 WHERE d.status = 'Pending' AND d.ngo_id IS NULL 
                 ORDER BY d.created_at DESC
                 LIMIT ? OFFSET ?";
$donationsStmt = $conn->prepare($sqlDonations);
$donationsStmt->bind_param("ii", $itemsPerPage, $offset);
$donationsStmt->execute();
$donationsResult = $donationsStmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Donations - FoodShare</title>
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
                    <li><a href="view_donations.php" class="active">View Donations</a></li>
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
                <h1>Available Donations</h1>
                <p>Browse and accept food donations from local donors</p>
            </div>

            <div class="donations-grid">
                <?php if ($donationsResult && $donationsResult->num_rows > 0): ?>
                    <?php while ($donation = $donationsResult->fetch_assoc()): ?>
                        <div class="donation-card <?= (date('Y-m-d') == $donation['expiry_date']) ? 'urgent' : '' ?>">
                            <div class="donation-header">
                                <div class="donation-type">
                                    <?php
                                    $icon = '';
                                    switch ($donation['food_type']) {
                                        case 'cooked':
                                            $icon = '🍛';
                                            break;
                                        case 'raw':
                                            $icon = '🥕';
                                            break;
                                        case 'packaged':
                                            $icon = '📦';
                                            break;
                                        case 'fruits':
                                            $icon = '🍎';
                                            break;
                                        case 'dairy':
                                            $icon = '🥛';
                                            break;
                                        case 'bakery':
                                            $icon = '🍞';
                                            break;
                                        default:
                                            $icon = '🍽️';
                                            break;
                                    }
                                    ?>
                                    <?= $icon ?> <?= htmlspecialchars($donation['food_type']) ?>
                                </div>
                                <?php if (date('Y-m-d') == $donation['expiry_date']): ?>
                                    <div class="urgency-badge">Expires Today</div>
                                <?php else: ?>
                                    <div class="freshness-badge">Fresh</div>
                                <?php endif; ?>
                            </div>
                            <div class="donation-content">
                                <h3><?= htmlspecialchars($donation['food_type']) ?></h3>
                                <p class="donation-description"><?= htmlspecialchars($donation['description']) ?></p>
                                <div class="donation-details">
                                    <div class="detail-item">
                                        <span class="detail-label">Quantity:</span>
                                        <span class="detail-value"><?= htmlspecialchars($donation['quantity']) ?> kg/servings</span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Expires:</span>
                                        <span class="detail-value"><?= htmlspecialchars($donation['expiry_date']) ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Donor:</span>
                                        <span class="detail-value">
                                            <?= htmlspecialchars($donation['first_name'] . ' ' . $donation['last_name']) ?>
                                            (<?= htmlspecialchars($donation['donor_type']) ?>)
                                        </span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label">Distance:</span>
                                        <span class="detail-value">📍 N/A</span>
                                    </div>
                                </div>
                            </div>
                            <div class="donation-actions">
                                <a href="ngo_donation_details.php?id=<?= $donation['donation_id'] ?>" class="btn btn-primary">View Details</a>
                                <form method="POST" action="accept_donation.php" style="display:inline;">
                                    <input type="hidden" name="donation_id" value="<?= $donation['donation_id'] ?>">
                                    <button type="submit" class="btn btn-success">Accept Donation</button>
                                </form>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No available donations at the moment.</p>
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
    <script src="view-donations.js"></script>
</body>

</html>