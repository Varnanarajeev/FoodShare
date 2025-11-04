<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'donor') {
    header('Location: donor_login.php');
    exit();
}

include 'db.php';

$donorId = $_SESSION['user_id'];

// Handle filters
$statusFilter = $_GET['status'] ?? '';
$dateFilter = $_GET['date'] ?? '';

// Stats Queries
$totalQuery = $conn->prepare("SELECT COUNT(*) FROM donations WHERE donor_id = ?");
$totalQuery->bind_param("i", $donorId);
$totalQuery->execute();
$totalQuery->bind_result($totalDonations);
$totalQuery->fetch();
$totalQuery->close();

$collectedQuery = $conn->prepare("SELECT COUNT(*) FROM donations WHERE donor_id = ? AND status = 'Collected'");
$collectedQuery->bind_param("i", $donorId);
$collectedQuery->execute();
$collectedQuery->bind_result($collectedDonations);
$collectedQuery->fetch();
$collectedQuery->close();

$pendingQuery = $conn->prepare("SELECT COUNT(*) FROM donations WHERE donor_id = ? AND status = 'Pending'");
$pendingQuery->bind_param("i", $donorId);
$pendingQuery->execute();
$pendingQuery->bind_result($pendingDonations);
$pendingQuery->fetch();
$pendingQuery->close();

$peopleFedQuery = $conn->prepare("SELECT SUM(quantity) FROM donations WHERE donor_id = ? AND status = 'Collected'");
$peopleFedQuery->bind_param("i", $donorId);
$peopleFedQuery->execute();
$peopleFedQuery->bind_result($peopleFed);
$peopleFedQuery->fetch();
$peopleFedQuery->close();
$peopleFed = $peopleFed ?? 0;

// Main query with filters
$sql = "SELECT d.*, n.org_name 
        FROM donations d 
        LEFT JOIN ngo n ON d.ngo_id = n.ngo_id 
        WHERE d.donor_id = ?";

$params = [$donorId];
$types = "i";

if (!empty($statusFilter)) {
    $sql .= " AND d.status = ?";
    $types .= "s";
    $params[] = $statusFilter;
}

if (!empty($dateFilter)) {
    $sql .= " AND DATE(d.created_at) = ?";
    $types .= "s";
    $params[] = $dateFilter;
}

$sql .= " ORDER BY d.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Donation History - FoodShare</title>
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
                    <li><a href="donation_history.php" class="active">History</a></li>
                    <li><a href="donor_profile.php">Profile</a></li>
                    <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="dashboard">
        <div class="container">

            <div class="dashboard-header">
                <h1>Donation History</h1>
                <p>Track all your donations and their status</p>
            </div>

            <!-- Summary Cards -->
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
                        <h3><?= $collectedDonations ?></h3>
                        <p>Collected</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-info">
                        <h3><?= $pendingDonations ?></h3>
                        <p>Pending</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-info">
                        <h3><?= $peopleFed ?></h3>
                        <p>People Fed</p>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="dashboard-section">
                <form method="GET" class="filter-form" style="margin-bottom: 20px;">
                    <label for="status">Status:</label>
                    <select name="status" id="status">
                        <option value="">All</option>
                        <option value="Pending" <?= $statusFilter == 'Pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="Accepted" <?= $statusFilter == 'Accepted' ? 'selected' : '' ?>>Accepted</option>
                        <option value="Collected" <?= $statusFilter == 'Collected' ? 'selected' : '' ?>>Collected</option>
                    </select>

                    <label for="date">Date:</label>
                    <input type="date" name="date" id="date" value="<?= htmlspecialchars($dateFilter) ?>">

                    <button type="submit" class="btn btn-primary">Filter</button>
                </form>

                <!-- Donation Table -->
                <?php if ($result->num_rows > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Food Type</th>
                                <th>Description</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>NGO</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= date('Y-m-d', strtotime($row['created_at'])) ?></td>
                                    <td><?= htmlspecialchars($row['food_type']) ?></td>
                                    <td><?= htmlspecialchars($row['description']) ?></td>
                                    <td><?= htmlspecialchars($row['quantity']) ?></td>
                                    <td><span class="status-badge status-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></td>
                                    <td><?= $row['org_name'] ?? 'Not Assigned' ?></td>
                                    <td><a href="donation_detail.php?id=<?= $row['donation_id'] ?>" class="btn btn-sm btn-primary">Details</a></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No donations found for the selected filters.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="main.js"></script>
</body>

</html>