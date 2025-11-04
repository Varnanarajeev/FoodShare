<?php
session_start();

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

        // Update the donation status to 'Collected' if it's currently 'Accepted' and belongs to this NGO
        $sql = "UPDATE donations SET status = 'Collected' WHERE donation_id = ? AND ngo_id = ? AND status = 'Accepted'";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $donationId, $ngoId);

        if ($stmt->execute()) {
            // Check if any rows were actually affected by the update
            if ($stmt->affected_rows > 0) {
                // Successful update, redirect back to the accepted donations page
                header("Location: accepted_donations.php?collected=1");
                exit();
            } else {
                echo "Error: This donation could not be marked as collected.";
            }
        } else {
            echo "Error updating donation status.";
        }
    } else {
        echo "Error: NGO not found for this user.";
    }
} else {
    echo "Invalid request.";
}
