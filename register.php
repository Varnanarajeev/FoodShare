<?php
header("Content-Type: application/json");
require 'db.php'; // include DB connection

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'No data received']);
    exit;
}

// Extract fields
$orgName         = $data['orgName'] ?? '';
$regNumber       = $data['regNumber'] ?? '';
$orgType         = $data['orgType'] ?? '';
$description     = $data['description'] ?? '';
$website         = $data['website'] ?? null;

$contactFirst    = $data['contactFirstName'] ?? '';
$contactLast     = $data['contactLastName'] ?? '';
$position        = $data['position'] ?? '';
$email           = $data['email'] ?? '';
$phone           = $data['phone'] ?? '';
$altPhone        = $data['altPhone'] ?? null;
$address         = $data['address'] ?? '';

$serviceArea     = $data['serviceArea'] ?? '';
$beneficiaries   = $data['beneficiaries'] ?? '';
$foodTypes       = isset($data['foodTypes']) ? implode(',', $data['foodTypes']) : '';

$password        = $data['password'] ?? '';
$confirmPassword = $data['confirmPassword'] ?? '';

// Validate required fields
if (!$orgName || !$email || !$password || !$confirmPassword) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

if ($password !== $confirmPassword) {
    echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert into database
try {
    $stmt = $conn->prepare("
        INSERT INTO ngos (
            org_name, reg_number, org_type, description, website,
            contact_first_name, contact_last_name, position, email, phone, alt_phone, address,
            service_area, beneficiaries, food_types, password_hash, approved
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)
    ");

    $stmt->bind_param(
        "ssssssssssssssss",
        $orgName,
        $regNumber,
        $orgType,
        $description,
        $website,
        $contactFirst,
        $contactLast,
        $position,
        $email,
        $phone,
        $altPhone,
        $address,
        $serviceArea,
        $beneficiaries,
        $foodTypes,
        $hashedPassword
    );

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Registration successful. Pending approval.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}

$conn->close();
