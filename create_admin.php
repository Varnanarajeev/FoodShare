<?php
include 'db.php';

$email = 'admin@foodshare.com';
$hashed_password = password_hash('Varnanar', PASSWORD_DEFAULT);

$sql = "INSERT INTO admin (email, password) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $hashed_password);
$stmt->execute();

echo "Admin inserted successfully.";
