<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: admin_login.php');
    exit();
}
include 'db.php';

// Handle Approve action
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['approve'])) {
    $regNumber = $_POST['reg_number'];
    $updateSql = "UPDATE NGO SET is_verified = 1 WHERE reg_number = ?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param("s", $regNumber);
    $stmt->execute();
}

// Fetch unverified NGOs
$sql = "SELECT org_name, reg_number, phone, address, created_at FROM NGO WHERE is_verified = 0 ORDER BY created_at DESC";
$result = $conn->query($sql);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View NGOs - FoodShare Admin</title>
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
                    <li><a href="admin_dashboard.php">Dashboard</a></li>
                    <li><a href="view_donors.php">Donors</a></li>
                    <li><a href="view_ngos.php" class="active">NGOs</a></li>
                    <li><a href="view_all_donations.php">Donations</a></li>
                    <li><a href="admin_logout.php" class="btn btn-secondary">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1>Pending NGO Approvals</h1>
                <p>Review and approve NGO registrations to allow access.</p>
            </div>

            <?php if ($result->num_rows > 0): ?>
                <div class="admin-section">
                    <?php while ($ngo = $result->fetch_assoc()): ?>
                        <div class="pending-item urgent">
                            <div class="pending-info">
                                <h3><?= htmlspecialchars($ngo['org_name']) ?></h3>
                                <p><strong>Reg No:</strong> <?= htmlspecialchars($ngo['reg_number']) ?></p>
                                <p><strong>Phone:</strong> <?= htmlspecialchars($ngo['phone']) ?></p>
                                <p><strong>Address:</strong> <?= htmlspecialchars($ngo['address']) ?></p>
                                <p><strong>Submitted:</strong> <?= date("M j, Y", strtotime($ngo['created_at'])) ?></p>
                            </div>
                            <form method="POST" class="pending-actions">
                                <input type="hidden" name="reg_number" value="<?= htmlspecialchars($ngo['reg_number']) ?>">
                                <button type="submit" name="approve" class="btn btn-primary">Approve</button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p>No pending NGO registrations found.</p>
            <?php endif; ?>
        </div>
    </main>


    <div class="ngos-filters">
        <div class="filter-row">
            <div class="filter-group">
                <label for="statusFilter">Status:</label>
                <select id="statusFilter" name="statusFilter">
                    <option value="all">All Status</option>
                    <option value="pending">Pending Approval</option>
                    <option value="active">Active</option>
                    <option value="blocked">Blocked</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="typeFilter">Organization Type:</label>
                <select id="typeFilter" name="typeFilter">
                    <option value="all">All Types</option>
                    <option value="ngo">NGO</option>
                    <option value="charity">Charity</option>
                    <option value="foundation">Foundation</option>
                    <option value="shelter">Shelter</option>
                    <option value="food_bank">Food Bank</option>
                    <option value="community_center">Community Center</option>
                    <option value="religious">Religious Org</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="applicationDateFilter">Application Date:</label>
                <select id="applicationDateFilter" name="applicationDateFilter">
                    <option value="all">All Time</option>
                    <option value="week">Last Week</option>
                    <option value="month">Last Month</option>
                    <option value="quarter">Last 3 Months</option>
                </select>
            </div>

            <div class="filter-group">
                <input type="text" id="searchFilter" placeholder="Search NGOs..." />
            </div>

            <div class="filter-group">
                <button class="btn btn-primary">Export Data</button>
            </div>
        </div>
    </div>

    <div class="ngos-stats">
        <div class="stat-card">
            <h3>156</h3>
            <p>Total NGOs</p>
        </div>
        <div class="stat-card urgent">
            <h3>12</h3>
            <p>Pending Approval</p>
        </div>
        <div class="stat-card">
            <h3>134</h3>
            <p>Active NGOs</p>
        </div>
        <div class="stat-card">
            <h3>10</h3>
            <p>Blocked/Rejected</p>
        </div>
    </div>

    <div class="pending-approvals">
        <div class="section-header">
            <h2>Pending Approvals</h2>
            <span class="pending-count">12 applications</span>
        </div>

        <div class="approval-cards">
            <div class="approval-card urgent">
                <div class="approval-header">
                    <div class="org-info">
                        <h3>Community Kitchen</h3>
                        <p>Registration #NGO-2024-015</p>
                    </div>
                    <div class="application-date">
                        <span>Applied 3 days ago</span>
                        <span class="urgency-badge">Urgent</span>
                    </div>
                </div>
                <div class="approval-content">
                    <div class="org-details">
                        <p><strong>Type:</strong> Community Center</p>
                        <p><strong>Contact:</strong> Sarah Wilson - sarah@communitykitchen.org</p>
                        <p><strong>Phone:</strong> +1234567890</p>
                        <p><strong>Address:</strong> 456 Community St, Food City, FC 12345</p>
                        <p><strong>Beneficiaries:</strong> 501-1000 people</p>
                    </div>
                    <div class="org-description">
                        <h4>Organization Description</h4>
                        <p>Community Kitchen serves hot meals to homeless individuals and low-income families in the downtown area. We operate a soup kitchen 6 days a week and provide food packages to families in need.</p>
                    </div>
                </div>
                <div class="approval-actions">
                    <button class="btn btn-success" onclick="approveNGO('NGO-2024-015')">Approve</button>
                    <button class="btn btn-danger" onclick="rejectNGO('NGO-2024-015')">Reject</button>
                    <button class="btn btn-secondary" onclick="viewNGODetails('NGO-2024-015')">View Full Details</button>
                    <button class="btn btn-secondary" onclick="requestMoreInfo('NGO-2024-015')">Request More Info</button>
                </div>
            </div>

            <div class="approval-card">
                <div class="approval-header">
                    <div class="org-info">
                        <h3>Hope Foundation</h3>
                        <p>Registration #NGO-2024-016</p>
                    </div>
                    <div class="application-date">
                        <span>Applied 2 days ago</span>
                    </div>
                </div>
                <div class="approval-content">
                    <div class="org-details">
                        <p><strong>Type:</strong> Foundation</p>
                        <p><strong>Contact:</strong> Michael Chen - michael@hopefoundation.org</p>
                        <p><strong>Phone:</strong> +1234567891</p>
                        <p><strong>Address:</strong> 789 Hope Ave, Food City, FC 12345</p>
                        <p><strong>Beneficiaries:</strong> 1000+ people</p>
                    </div>
                    <div class="org-description">
                        <h4>Organization Description</h4>
                        <p>Hope Foundation focuses on providing food assistance to elderly citizens and disabled individuals who cannot access traditional food banks. We offer home delivery services and specialized nutrition programs.</p>
                    </div>
                </div>
                <div class="approval-actions">
                    <button class="btn btn-success" onclick="approveNGO('NGO-2024-016')">Approve</button>
                    <button class="btn btn-danger" onclick="rejectNGO('NGO-2024-016')">Reject</button>
                    <button class="btn btn-secondary" onclick="viewNGODetails('NGO-2024-016')">View Full Details</button>
                    <button class="btn btn-secondary" onclick="requestMoreInfo('NGO-2024-016')">Request More Info</button>
                </div>
            </div>

            <div class="approval-card">
                <div class="approval-header">
                    <div class="org-info">
                        <h3>Helping Hands Shelter</h3>
                        <p>Registration #NGO-2024-017</p>
                    </div>
                    <div class="application-date">
                        <span>Applied 1 day ago</span>
                    </div>
                </div>
                <div class="approval-content">
                    <div class="org-details">
                        <p><strong>Type:</strong> Shelter</p>
                        <p><strong>Contact:</strong> Lisa Rodriguez - lisa@helpinghands.org</p>
                        <p><strong>Phone:</strong> +1234567892</p>
                        <p><strong>Address:</strong> 321 Shelter Rd, Food City, FC 12345</p>
                        <p><strong>Beneficiaries:</strong> 251-500 people</p>
                    </div>
                    <div class="org-description">
                        <h4>Organization Description</h4>
                        <p>Helping Hands Shelter provides temporary housing and meals for homeless families and individuals. We operate a 50-bed facility and serve three meals daily to residents and walk-in guests.</p>
                    </div>
                </div>
                <div class="approval-actions">
                    <button class="btn btn-success" onclick="approveNGO('NGO-2024-017')">Approve</button>
                    <button class="btn btn-danger" onclick="rejectNGO('NGO-2024-017')">Reject</button>
                    <button class="btn btn-secondary" onclick="viewNGODetails('NGO-2024-017')">View Full Details</button>
                    <button class="btn btn-secondary" onclick="requestMoreInfo('NGO-2024-017')">Request More Info</button>
                </div>
            </div>
        </div>
    </div>

    <div class="active-ngos">
        <div class="section-header">
            <h2>Active NGOs</h2>
        </div>

        <div class="ngos-table">
            <table>
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="selectAllNGOs">
                        </th>
                        <th>Organization</th>
                        <th>Type</th>
                        <th>Contact</th>
                        <th>Donations Received</th>
                        <th>Approved Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <input type="checkbox" class="ngo-checkbox" data-id="1">
                        </td>
                        <td>
                            <div class="ngo-info">
                                <div class="ngo-avatar">CFB</div>
                                <div class="ngo-details">
                                    <h4>Community Food Bank</h4>
                                    <p>ID: #NGO001</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="org-type food-bank">Food Bank</span>
                        </td>
                        <td>
                            <div class="contact-info">
                                <p>info@communityfoodbank.org</p>
                                <p>+1234567890</p>
                            </div>
                        </td>
                        <td>
                            <div class="donation-stats">
                                <strong>156</strong> donations<br>
                                <small>3,200 people fed</small>
                            </div>
                        </td>
                        <td>Aug 15, 2023</td>
                        <td>
                            <span class="status-badge status-active">Active</span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-primary" onclick="viewNGO(1)">View</button>
                                <button class="btn btn-sm btn-secondary" onclick="editNGO(1)">Edit</button>
                                <button class="btn btn-sm btn-danger" onclick="blockNGO(1)">Block</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="checkbox" class="ngo-checkbox" data-id="2">
                        </td>
                        <td>
                            <div class="ngo-info">
                                <div class="ngo-avatar">HH</div>
                                <div class="ngo-details">
                                    <h4>Helping Hands NGO</h4>
                                    <p>ID: #NGO002</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="org-type ngo">NGO</span>
                        </td>
                        <td>
                            <div class="contact-info">
                                <p>contact@helpinghands.org</p>
                                <p>+1234567891</p>
                            </div>
                        </td>
                        <td>
                            <div class="donation-stats">
                                <strong>89</strong> donations<br>
                                <small>1,780 people fed</small>
                            </div>
                        </td>
                        <td>Sep 22, 2023</td>
                        <td>
                            <span class="status-badge status-active">Active</span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-primary" onclick="viewNGO(2)">View</button>
                                <button class="btn btn-sm btn-secondary" onclick="editNGO(2)">Edit</button>
                                <button class="btn btn-sm btn-danger" onclick="blockNGO(2)">Block</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="checkbox" class="ngo-checkbox" data-id="3">
                        </td>
                        <td>
                            <div class="ngo-info">
                                <div class="ngo-avatar">HS</div>
                                <div class="ngo-details">
                                    <h4>Hope Shelter</h4>
                                    <p>ID: #NGO003</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="org-type shelter">Shelter</span>
                        </td>
                        <td>
                            <div class="contact-info">
                                <p>admin@hopeshelter.org</p>
                                <p>+1234567892</p>
                            </div>
                        </td>
                        <td>
                            <div class="donation-stats">
                                <strong>67</strong> donations<br>
                                <small>1,340 people fed</small>
                            </div>
                        </td>
                        <td>Oct 10, 2023</td>
                        <td>
                            <span class="status-badge status-active">Active</span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-primary" onclick="viewNGO(3)">View</button>
                                <button class="btn btn-sm btn-secondary" onclick="editNGO(3)">Edit</button>
                                <button class="btn btn-sm btn-danger" onclick="blockNGO(3)">Block</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="checkbox" class="ngo-checkbox" data-id="4">
                        </td>
                        <td>
                            <div class="ngo-info">
                                <div class="ngo-avatar">CC</div>
                                <div class="ngo-details">
                                    <h4>Care Center Foundation</h4>
                                    <p>ID: #NGO004</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="org-type foundation">Foundation</span>
                        </td>
                        <td>
                            <div class="contact-info">
                                <p>info@carecenter.org</p>
                                <p>+1234567893</p>
                            </div>
                        </td>
                        <td>
                            <div class="donation-stats">
                                <strong>43</strong> donations<br>
                                <small>860 people fed</small>
                            </div>
                        </td>
                        <td>Nov 5, 2023</td>
                        <td>
                            <span class="status-badge status-active">Active</span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-primary" onclick="viewNGO(4)">View</button>
                                <button class="btn btn-sm btn-secondary" onclick="editNGO(4)">Edit</button>
                                <button class="btn btn-sm btn-danger" onclick="blockNGO(4)">Block</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="pagination">
        <button class="pagination-btn" disabled>Previous</button>
        <span class="pagination-info">Page 1 of 34</span>
        <button class="pagination-btn">Next</button>
    </div>


    </div>
    </main>

    <!-- NGO Details Modal -->
    <div id="ngoModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>NGO Details</h2>
                <button class="modal-close" onclick="hideModal('ngoModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div id="ngoDetails">
                    <!-- NGO details will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Approval Modal -->
    <div id="approvalModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>NGO Approval</h2>
                <button class="modal-close" onclick="hideModal('approvalModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="approvalForm">
                    <div class="form-group">
                        <label for="approvalComments">Admin Comments (Optional)</label>
                        <textarea id="approvalComments" name="approvalComments" rows="4" placeholder="Add any comments or notes about this approval..."></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-success" onclick="confirmApproval()">Confirm Approval</button>
                        <button type="button" class="btn btn-secondary" onclick="hideModal('approvalModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="main.js"></script>
    <script src="admin.js"></script>
</body>

</html>