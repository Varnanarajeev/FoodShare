<?php
session_start();

// This line was causing the redirection to fail, as it was sending output to the browser.
// The success message will now be handled by ngo_dashboard.php after a successful redirect.

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'ngo') {
    header("Location: ngo_login.php");
    exit();
}

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['donation_id'])) {
    $donationId = intval($_POST['donation_id']);
    $userId = $_SESSION['user_id'];

    // First, get the actual ngo_id from the ngo table using the user_id
    $getNgoIdSql = "SELECT ngo_id FROM ngo WHERE user_id = ?";
    $getNgoIdStmt = $conn->prepare($getNgoIdSql);
    $getNgoIdStmt->bind_param("i", $userId);
    $getNgoIdStmt->execute();
    $result = $getNgoIdStmt->get_result();

    if ($result->num_rows > 0) {
        $ngoData = $result->fetch_assoc();
        $ngoId = $ngoData['ngo_id'];

        // Now, use the correct ngo_id in the update query
        $sql = "UPDATE donations SET ngo_id = ?, status = 'Accepted' WHERE donation_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $ngoId, $donationId);

        if ($stmt->execute()) {
            // Successful update, now redirect to the dashboard with a success parameter
            header("Location: ngo_dashboard.php?accepted=1");
            exit();
        } else {
            echo "Error accepting donation.";
        }
    } else {
        echo "Error: NGO not found for this user.";
    }
} else {
    echo "Invalid request.";
}
