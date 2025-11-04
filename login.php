<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Method not allowed');
}

$input = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (!isset($input['email']) || !isset($input['password']) || !isset($input['userType'])) {
    sendResponse(false, 'Email, password, and user type are required');
}

// Validate email
if (!validateEmail($input['email'])) {
    sendResponse(false, 'Invalid email format');
}

// Validate user type
if (!in_array($input['role'], ['donor', 'ngo', 'admin'])) {
    sendResponse(false, 'Invalid user type');
}

try {
    // For admin login, check against hardcoded credentials
    if ($input['role'] === 'admin') {
        if ($input['email'] === 'admin@foodshare.com' && $input['password'] === 'Varnanar') {
            $_SESSION['id'] = 1;

            sendResponse(true, 'Login successful', [
                'user' => [
                    'id' => 1,
                    'email' => 'admin@foodshare.com'
                ]
            ]);
        } else {
            sendResponse(false, 'Invalid admin credentials');
        }
    } else {
        // For donor and NGO users, check database
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = ?");
        $stmt->execute([$input['email'], $input['role']]);
        $user = $stmt->fetch();

        if (!$user) {
            sendResponse(false, 'User not found');
        }

        if (!verifyPassword($input['password'], $user['password_hash'])) {
            sendResponse(false, 'Invalid password');
        }

        if ($user['status'] !== 'active') {
            if ($user['status'] === 'pending') {
                sendResponse(false, 'Account is pending approval');
            } else {
                sendResponse(false, 'Account is blocked');
            }
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        // Update last login
        $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);

        // Log activity
        logActivity($user['id'], 'user_login', 'User logged in');

        sendResponse(true, 'Login successful', [
            'user' => [
                'id' => $user['id'],
                'email' => $user['email'],
                'firstName' => $user['first_name'],
                'lastName' => $user['last_name'],
                'phone' => $user['phone'],
                'address' => $user['address'],
                'type' => $user['role']
            ]
        ]);
    }
} catch (Exception $e) {
    sendResponse(false, 'Login failed: ' . $e->getMessage());
}
