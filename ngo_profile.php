<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'ngo') {
    header('Location: ngo_login.php');
    exit();
}

require_once 'db.php'; // Make sure this points to your DB connection

$user_id = $_SESSION['user_id'];

// Fetch NGO data
$sql = "SELECT * FROM ngo WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$ngo = $result->fetch_assoc();

if (!$ngo) {
    die("NGO profile not found.");
}

// Handle update (simplified for org info only)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orgName = $_POST['orgName'];
    $regNumber = $_POST['regNumber'];
    $orgType = $_POST['orgType'];
    $description = $_POST['description'];
    $website = $_POST['website'];
    $serviceArea = $_POST['serviceArea'];
    $beneficiaries = $_POST['beneficiaries'];

    $sqlUpdate = "UPDATE ngo SET org_name=?, reg_number=?, org_type=?, description=?, website=?, service_area=?, beneficiaries=? WHERE user_id=?";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->bind_param("sssssssi", $orgName, $regNumber, $orgType, $description, $website, $serviceArea, $beneficiaries, $user_id);
    $stmtUpdate->execute();

    // Refresh data
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $ngo = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGO Profile - FoodShare</title>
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
                    <li><a href="accepted_donations.php">Accepted</a></li>
                    <li><a href="ngo_profile.php" class="active">Profile</a></li>
                    <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1>Organization Profile</h1>
                <p>Manage your organization's information and settings</p>
            </div>

            <div class="profile-container">
                <div class="profile-sidebar">
                    <div class="org-logo">
                        <div class="logo-placeholder">
                            <span><?= strtoupper(substr($ngo['org_name'], 0, 3)) ?></span>
                        </div>

                    </div>
                    <div class="org-stats">
                        <h3>Organization Impact</h3>
                        <div class="stat-item">
                            <span class="stat-label">Total Donations Received</span>
                            <span class="stat-value">156</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">People Fed</span>
                            <span class="stat-value">3,200</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Member Since</span>
                            <span class="stat-value"><?= date('M Y', strtotime($ngo['created_at'])) ?></span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-label">Verification Status</span>
                            <?php if ($ngo['is_verified']) : ?>
                                <span class="stat-value verified">✅ Verified</span>
                            <?php else : ?>
                                <span class="stat-value unverified">⏳ Pending Verification</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="profile-content">
                    <div class="profile-section">
                        <h2>Organization Information</h2>
                        <form class="form" method="POST" id="orgInfoForm">
                            <div class="form-group">
                                <label for="orgName">Organization Name</label>
                                <input type="text" id="orgName" name="orgName" value="<?= htmlspecialchars($ngo['org_name']) ?>" required>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="regNumber">Registration Number</label>
                                    <input type="text" id="regNumber" name="regNumber" value="<?= htmlspecialchars($ngo['reg_number']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="orgType">Organization Type</label>
                                    <select id="orgType" name="orgType" required>
                                        <?php
                                        $types = [
                                            "food_bank" => "Food Bank",
                                            "ngo" => "Non-Governmental Organization",
                                            "charity" => "Charity",
                                            "foundation" => "Foundation",
                                            "shelter" => "Shelter",
                                            "community_center" => "Community Center",
                                            "religious" => "Religious Organization",
                                            "other" => "Other"
                                        ];
                                        foreach ($types as $key => $label) {
                                            $selected = $ngo['org_type'] === $key ? 'selected' : '';
                                            echo "<option value='$key' $selected>$label</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="description">Organization Description</label>
                                <textarea id="description" name="description" rows="4" required><?= htmlspecialchars($ngo['description']) ?></textarea>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="website">Website</label>
                                    <input type="url" id="website" name="website" value="<?= htmlspecialchars($ngo['website']) ?>">
                                </div>
                                <div class="form-group">
                                    <label for="serviceArea">Service Area</label>
                                    <input type="text" id="serviceArea" name="serviceArea" value="<?= htmlspecialchars($ngo['service_area']) ?>" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="beneficiaries">Number of Beneficiaries</label>
                                <select id="beneficiaries" name="beneficiaries" required>
                                    <?php
                                    $ranges = ["1-50", "51-100", "101-250", "251-500", "501-1000", "1000+"];
                                    foreach ($ranges as $range) {
                                        $selected = $ngo['beneficiaries'] === $range ? 'selected' : '';
                                        echo "<option value='$range' $selected>$range people</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Organization Info</button>
                        </form>
                    </div>
                    <!-- Keep other sections as is or adapt similarly -->
                </div>
            </div>
        </div>
    </main>
    <script src="main.js"></script>
    <script src="ngo.js"></script>
</body>

</html>