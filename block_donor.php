<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Get donor's user_id from donor table
    $getUser = $conn->prepare("SELECT user_id FROM donor WHERE id=?");
    $getUser->bind_param("i", $id);
    $getUser->execute();
    $getUser->bind_result($userId);
    $getUser->fetch();
    $getUser->close();

    if ($userId) {
        // Delete donor record
        $delDonor = $conn->prepare("DELETE FROM donor WHERE id=?");
        $delDonor->bind_param("i", $id);
        $delDonor->execute();
        $delDonor->close();

        // Delete corresponding user record where role='donor'
        $delUser = $conn->prepare("DELETE FROM users WHERE user_id=? AND role='donor'");
        $delUser->bind_param("i", $userId);
        $delUser->execute();
        $delUser->close();

        echo "<script>
                alert('✅ Donor removed successfully');
                window.location.href = 'view_donors.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('❌ Donor not found');
                window.location.href = 'view_donors.php';
              </script>";
        exit;
    }
} else {
    echo "<script>
            alert('⚠️ Invalid request');
            window.location.href = 'view_donors.php';
          </script>";
    exit;
}
