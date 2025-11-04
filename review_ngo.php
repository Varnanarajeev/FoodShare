<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: admin_login.php');
    exit();
}

include 'db.php';

$regNumber = $_GET['reg'] ?? '';

$sql = "SELECT * FROM NGO WHERE reg_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $regNumber);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo "NGO not found.";
    exit();
}

$ngo = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['approve'])) {
    $updateSql = "UPDATE NGO SET is_verified = 1 WHERE reg_number = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("s", $regNumber);
    $updateStmt->execute();
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Review NGO - FoodShare</title>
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
                <h1>Review NGO Application</h1>
                <p>Approve or reject NGO registration request</p>
            </div>

            <div class="admin-section">
                <div class="pending-item urgent">
                    <div class="pending-info">
                        <h3><?= htmlspecialchars($ngo['org_name']) ?></h3>
                        <p><strong>Registration Number:</strong> <?= htmlspecialchars($ngo['reg_number']) ?></p>
                        <p><strong>Contact Person:</strong> <?= htmlspecialchars($ngo['contact_person']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($ngo['email']) ?></p>
                        <p><strong>Phone:</strong> <?= htmlspecialchars($ngo['phone']) ?></p>
                        <p><strong>Address:</strong> <?= htmlspecialchars($ngo['address']) ?></p>
                        <p><strong>Description:</strong> <?= htmlspecialchars($ngo['description']) ?></p>
                        <p><strong>Submitted on:</strong> <?= date("M j, Y", strtotime($ngo['created_at'])) ?></p>
                    </div>

                    <form method="POST" class="pending-actions">
                        <button type="submit" name="approve" class="btn btn-primary">Approve</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="main.js"></script>
</body>

</html>