<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: admin_login.php');
    exit();
}

include 'db.php'; // Ensure your database connection file is correctly included

// Initialize filter variables from GET request
$statusFilter = $_GET['statusFilter'] ?? 'all';
$foodTypeFilter = $_GET['foodTypeFilter'] ?? 'all';
$donorTypeFilter = $_GET['donorTypeFilter'] ?? 'all'; // Currently not used in SQL WHERE clause logic, but included in form
$dateFilter = $_GET['dateFilter'] ?? 'all';

// --- STATS CALCULATION ---
// --- STATS CALCULATION ---
$statSql = "
    SELECT 
        COUNT(CASE WHEN LOWER(status) = 'collected' THEN 1 END) AS collected_count,
        COUNT(CASE WHEN LOWER(status) = 'pending' THEN 1 END) AS pending_count,
        COUNT(CASE WHEN LOWER(status) IN ('expired', 'cancelled', 'reported') THEN 1 END) AS issue_count,
        COUNT(*) AS total_donations
    FROM donations
";
$statResult = $conn->query($statSql);
$stats = $statResult->fetch_assoc();

// Store stats for display
$total_donations = $stats['total_donations'] ?? 0;
$collected_count = $stats['collected_count'] ?? 0;
$pending_count = $stats['pending_count'] ?? 0;
$issue_count = $stats['issue_count'] ?? 0;

// --- DONATIONS TABLE QUERY ---
$sql_donations = "
    SELECT d.donation_id, d.food_type, d.description, d.quantity, d.created_at, d.status, d.expiry_date,
           dr.first_name AS donor_name, dr.donor_type, 
           n.org_name AS ngo_name
    FROM donations d
    JOIN donor dr ON dr.user_id = d.donor_id
    LEFT JOIN ngo n ON n.user_id = d.ngo_id
    WHERE 1=1 
";

// Applying Filters
// Applying Filters
if ($statusFilter !== 'all') {
    // REVISED: Use LOWER() here too for case-insensitive filtering
    $sql_donations .= " AND LOWER(d.status) = '" . $conn->real_escape_string($statusFilter) . "'";
}
// ... rest of filters ...
if ($foodTypeFilter !== 'all') {
    $sql_donations .= " AND d.food_type = '" . $conn->real_escape_string($foodTypeFilter) . "'";
}
// Basic Date filter implementation
if ($dateFilter === 'today') {
    $sql_donations .= " AND DATE(d.created_at) = DATE(NOW())";
} elseif ($dateFilter === 'week') {
    $sql_donations .= " AND d.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
} elseif ($dateFilter === 'month') {
    $sql_donations .= " AND d.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
} elseif ($dateFilter === 'quarter') {
    $sql_donations .= " AND d.created_at >= DATE_SUB(NOW(), INTERVAL 90 DAY)";
}


$sql_donations .= " ORDER BY d.created_at DESC LIMIT 50";

$donations_result = $conn->query($sql_donations);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View All Donations - FoodShare Admin</title>
    <link rel="stylesheet" href="style.css">

    <style>
        /* General styling for the new stat cards */
        .donations-stats {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            flex: 1;
            padding: 20px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .stat-card h3 {
            font-size: 28px;
            margin-bottom: 5px;
            color: #2e7d32;
        }

        .stat-card p {
            font-size: 14px;
            color: #666;
            margin: 0;
        }

        /* Specific colors for status cards (you may need to match your style.css) */
        .stat-success h3 {
            color: #4CAF50;
        }

        .stat-warning h3 {
            color: #FF9800;
        }

        .stat-danger h3 {
            color: #F44336;
        }

        /* Styling for the status badges in the table */
        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            color: #fff;
            text-transform: capitalize;
        }

        .status-accepted {
            background: #2196F3;
        }

        .status-pending {
            background: #FFC107;
            color: #333;
        }

        .status-collected {
            background: #4CAF50;
        }

        .status-expired,
        .status-cancelled {
            background: #9E9E9E;
        }

        .status-reported,
        .status-under-review {
            background: #F44336;
        }

        /* Styling for the food info block */
        .food-info h4 {
            margin: 0;
            font-size: 15px;
        }

        .food-info p {
            margin: 2px 0;
            font-size: 13px;
            color: #666;
        }

        .food-info small {
            color: #f44336;
            font-weight: 500;
        }

        /* Table Row Highlights */
        tr.urgent-row {
            background-color: #ffebee;
        }

        tr.reported-row {
            background-color: #fce4ec;
        }

        /* Filter layout adjustments */
        .donations-filters {
            margin-bottom: 25px;
        }

        .filter-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: flex-end;
            /* Align the bottom of the selects/button */
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            font-size: 14px;
            margin-bottom: 5px;
            font-weight: 500;
            color: #444;
        }

        .filter-group select,
        .filter-group input[type="text"] {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .filter-group.action-group button {
            padding: 10px 15px;
        }

        /* Basic table style (assuming the rest is in style.css) */
        .donations-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .donations-table th,
        .donations-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            text-align: left;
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
                    <li><a href="admin_dashboard.php">Dashboard</a></li>
                    <li><a href="view_donors.php">Donors</a></li>
                    <li><a href="view_ngos.php">NGOs</a></li>
                    <li><a href="view_all_donations.php" class="active">Donations</a></li>
                    <li><a href="admin_logout.php" class="btn btn-secondary">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1>Donation Management</h1>
                <p>Monitor all food donations and platform activity</p>
            </div>

            <form method="GET" action="view_all_donations.php" class="donations-filters">
                <div class="filter-row">
                    <div class="filter-group">
                        <label for="statusFilter">Status:</label>
                        <select id="statusFilter" name="statusFilter">
                            <option value="all" <?= $statusFilter == 'all' ? 'selected' : '' ?>>All Status</option>
                            <option value="pending" <?= $statusFilter == 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="accepted" <?= $statusFilter == 'accepted' ? 'selected' : '' ?>>Accepted</option>
                            <option value="collected" <?= $statusFilter == 'collected' ? 'selected' : '' ?>>Collected</option>
                            <option value="expired" <?= $statusFilter == 'expired' ? 'selected' : '' ?>>Expired</option>
                            <option value="cancelled" <?= $statusFilter == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            <option value="reported" <?= $statusFilter == 'reported' ? 'selected' : '' ?>>Reported</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="foodTypeFilter">Food Type:</label>
                        <select id="foodTypeFilter" name="foodTypeFilter">
                            <option value="all" <?= $foodTypeFilter == 'all' ? 'selected' : '' ?>>All Types</option>
                            <option value="cooked" <?= $foodTypeFilter == 'cooked' ? 'selected' : '' ?>>Cooked Food</option>
                            <option value="raw" <?= $foodTypeFilter == 'raw' ? 'selected' : '' ?>>Raw Ingredients</option>
                            <option value="packaged" <?= $foodTypeFilter == 'packaged' ? 'selected' : '' ?>>Packaged Food</option>
                            <option value="fruits" <?= $foodTypeFilter == 'fruits' ? 'selected' : '' ?>>Fruits & Vegetables</option>
                            <option value="dairy" <?= $foodTypeFilter == 'dairy' ? 'selected' : '' ?>>Dairy Products</option>
                            <option value="bakery" <?= $foodTypeFilter == 'bakery' ? 'selected' : '' ?>>Bakery Items</option>
                            <option value="beverages" <?= $foodTypeFilter == 'beverages' ? 'selected' : '' ?>>Beverages</option>
                            <option value="snacks" <?= $foodTypeFilter == 'snacks' ? 'selected' : '' ?>>Snacks</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="donorTypeFilter">Donor Type:</label>
                        <select id="donorTypeFilter" name="donorTypeFilter">
                            <option value="all" <?= $donorTypeFilter == 'all' ? 'selected' : '' ?>>All Donors</option>
                            <option value="individual" <?= $donorTypeFilter == 'individual' ? 'selected' : '' ?>>Individual</option>
                            <option value="restaurant" <?= $donorTypeFilter == 'restaurant' ? 'selected' : '' ?>>Restaurant</option>
                            <option value="catering" <?= $donorTypeFilter == 'catering' ? 'selected' : '' ?>>Catering</option>
                            <option value="grocery" <?= $donorTypeFilter == 'grocery' ? 'selected' : '' ?>>Grocery Store</option>
                            <option value="bakery" <?= $donorTypeFilter == 'bakery' ? 'selected' : '' ?>>Bakery</option>
                            <option value="other" <?= $donorTypeFilter == 'other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="dateFilter">Date Range:</label>
                        <select id="dateFilter" name="dateFilter">
                            <option value="all" <?= $dateFilter == 'all' ? 'selected' : '' ?>>All Time</option>
                            <option value="today" <?= $dateFilter == 'today' ? 'selected' : '' ?>>Today</option>
                            <option value="week" <?= $dateFilter == 'week' ? 'selected' : '' ?>>Last Week</option>
                            <option value="month" <?= $dateFilter == 'month' ? 'selected' : '' ?>>Last Month</option>
                            <option value="quarter" <?= $dateFilter == 'quarter' ? 'selected' : '' ?>>Last 3 Months</option>
                        </select>
                    </div>

                    <div class="filter-group action-group">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                    </div>
                </div>
            </form>

            <div class="donations-stats">
                <div class="stat-card">
                    <h3><?= number_format($total_donations) ?></h3>
                    <p>Total Donations</p>
                </div>
                <div class="stat-card stat-success">
                    <h3><?= number_format($collected_count) ?></h3>
                    <p>Successfully Collected</p>
                </div>
                <div class="stat-card stat-warning">
                    <h3><?= number_format($pending_count) ?></h3>
                    <p>Currently Pending</p>
                </div>
                <div class="stat-card stat-danger">
                    <h3><?= number_format($issue_count) ?></h3>
                    <p>Expired/Issues</p>
                </div>
            </div>

            <div class="donations-table">
                <table>
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAllDonations">
                            </th>
                            <th>Donation ID</th>
                            <th>Food Details</th>
                            <th>Donor</th>
                            <th>NGO</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th>Date Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($donations_result && $donations_result->num_rows > 0) {
                            while ($row = $donations_result->fetch_assoc()) {
                                // Determine status class for styling
                                $status_class = strtolower(str_replace(' ', '-', $row['status']));
                                $row_class = '';

                                // Placeholder logic for highlighting urgent/reported rows
                                if ($row['status'] == 'pending' && strtotime($row['expiry_date']) < strtotime('+24 hours')) {
                                    $row_class = 'urgent-row';
                                } elseif ($row['status'] == 'reported') {
                                    $row_class = 'reported-row';
                                }

                                // Format date and NGO info
                                $date_created = date('M d, Y', strtotime($row['created_at']));
                                $time_created = date('h:i A', strtotime($row['created_at']));

                                $ngo_display = $row['ngo_name'] ? htmlspecialchars($row['ngo_name']) : 'Not yet accepted';
                                $ngo_details = $row['ngo_name'] ? "<small>Status: Accepted</small>" : '';

                                // Determine action buttons based on status
                                $action_buttons = "";
                                if ($row['status'] == 'pending') {
                                    $action_buttons = "<button class='btn btn-sm btn-primary' onclick='viewDonation({$row['donation_id']})'>View</button>
                                                       <button class='btn btn-sm btn-secondary' onclick='promoteToNGOs({$row['donation_id']})'>Promote</button>";
                                } else {
                                    $action_buttons = "<button class='btn btn-sm btn-primary' onclick='viewDonation({$row['donation_id']})'>View</button>";
                                }
                                if ($row['status'] == 'reported') {
                                    $action_buttons = "<button class='btn btn-sm btn-primary' onclick='viewDonation({$row['donation_id']})'>View</button>
                                                       <button class='btn btn-sm btn-danger' onclick='reviewReport({$row['donation_id']})'>Review</button>";
                                }


                                echo "<tr class='$row_class'>
                                    <td>
                                        <input type='checkbox' class='donation-checkbox' data-id='{$row['donation_id']}'>
                                    </td>
                                    <td>
                                        <strong>#D" . str_pad($row['donation_id'], 5, '0', STR_PAD_LEFT) . "</strong>
                                    </td>
                                    <td>
                                        <div class='food-info'>
                                            <h4>" . htmlspecialchars($row['food_type']) . "</h4>
                                            <p>" . htmlspecialchars($row['description']) . "</p>
                                            <small>Expires: " . date('M d, g:i A', strtotime($row['expiry_date'])) . "</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class='user-info'>
                                            <strong>" . htmlspecialchars($row['donor_name']) . "</strong>
                                            <small>" . htmlspecialchars($row['donor_type']) . "</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class='user-info'>
                                            <strong>{$ngo_display}</strong>
                                            {$ngo_details}
                                        </div>
                                    </td>
                                    <td>
                                        <strong>" . htmlspecialchars($row['quantity']) . "</strong>
                                    </td>
                                    <td>
                                        <span class='status-badge status-{$status_class}'>" . htmlspecialchars($row['status']) . "</span>
                                    </td>
                                    <td>{$date_created}<br><small>{$time_created}</small></td>
                                    <td>
                                        <div class='action-buttons'>
                                            {$action_buttons}
                                        </div>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='9'>No donations found matching the current criteria.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </main>

    <div id="donationModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Donation Details</h2>
                <button class="modal-close" onclick="hideModal('donationModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div id="donationDetails">
                </div>
            </div>
        </div>
    </div>

    <script src="main.js"></script>
    <script src="admin.js"></script>
</body>

</html>