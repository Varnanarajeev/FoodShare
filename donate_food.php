<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'donor') {
        http_response_code(403);
        echo "Unauthorized";
        exit;
    }

    $donorId = $_SESSION['user_id'];
    $foodType = $_POST['foodType'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity'];
    $expiryDate = $_POST['expiryDate'];
    $pickupAddress = $_POST['pickupAddress'];
    $pickupDate = $_POST['pickupDate'];
    $pickupTime = $_POST['pickupTime'];
    $contactPerson = $_POST['contactPerson'];
    $contactPhone = $_POST['contactPhone'];
    $specialInstructions = $_POST['specialInstructions'] ?? '';

    // Handle optional image
    $foodImagePath = null;
    if (isset($_FILES['foodImage']) && $_FILES['foodImage']['error'] === UPLOAD_ERR_OK) {
        $imageName = time() . '_' . basename($_FILES['foodImage']['name']);
        $targetPath = 'uploads/' . $imageName;
        if (move_uploaded_file($_FILES['foodImage']['tmp_name'], $targetPath)) {
            $foodImagePath = $targetPath;
        }
    }

    $stmt = $conn->prepare("INSERT INTO donations (
        donor_id, food_type, description, quantity, expiry_date, food_image,
        pickup_address, pickup_date, pickup_time, contact_person,
        contact_phone, special_instructions
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "ississssssss",
        $donorId,
        $foodType,
        $description,
        $quantity,
        $expiryDate,
        $foodImagePath,
        $pickupAddress,
        $pickupDate,
        $pickupTime,
        $contactPerson,
        $contactPhone,
        $specialInstructions
    );

    if ($stmt->execute()) {
        echo "<script>alert('Donation submitted successfully!'); window.location.href='donor_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate Food - FoodShare</title>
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
                    <li><a href="donor_dashboard.php">Dashboard</a></li>
                    <li><a href="donate_food.php" class="active">Donate Food</a></li>
                    <li><a href="donation_history.php">History</a></li>
                    <li><a href="donor_profile.php">Profile</a></li>
                    <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1>Donate Food</h1>
                <p>Share your surplus food with those who need it most</p>
            </div>

            <div class="donation-form-container">
                <div class="form-progress">
                    <div class="progress-step active">
                        <div class="step-number">1</div>
                        <span>Food Details</span>
                    </div>
                    <div class="progress-step">
                        <div class="step-number">2</div>
                        <span>Pickup Info</span>
                    </div>
                    <div class="progress-step">
                        <div class="step-number">3</div>
                        <span>Review</span>
                    </div>
                </div>

                <form class="form donation-form" id="donationForm" enctype="multipart/form-data" method="POST" action="">
                    <div class="form-step active" id="step1">
                        <h2>Food Information</h2>

                        <div class="form-group">
                            <label for="foodType">Food Type</label>
                            <select id="foodType" name="foodType" required>
                                <option value="">Select food type</option>
                                <option value="cooked">Cooked Food</option>
                                <option value="raw">Raw Ingredients</option>
                                <option value="packaged">Packaged Food</option>
                                <option value="fruits">Fruits & Vegetables</option>
                                <option value="dairy">Dairy Products</option>
                                <option value="bakery">Bakery Items</option>
                                <option value="beverages">Beverages</option>
                                <option value="snacks">Snacks</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="description">Food Description</label>
                            <textarea id="description" name="description" rows="4" required placeholder="Describe the food items, ingredients, preparation method, etc."></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="quantity">Quantity (servings/kg)</label>
                                <input type="number" id="quantity" name="quantity" min="1" required>
                            </div>
                            <div class="form-group">
                                <label for="expiryDate">Expiry Date</label>
                                <input type="date" id="expiryDate" name="expiryDate" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="foodImage">Food Photo (Optional)</label>
                            <input type="file" id="foodImage" name="foodImage" accept="image/*">
                            <small>Upload a photo to help NGOs better understand your donation</small>
                        </div>

                        <div class="form-navigation">
                            <button type="button" class="btn btn-primary" onclick="nextStep()">Next Step</button>
                        </div>
                    </div>

                    <div class="form-step" id="step2">
                        <h2>Pickup Information</h2>

                        <div class="form-group">
                            <label for="pickupAddress">Pickup Address</label>
                            <textarea id="pickupAddress" name="pickupAddress" rows="3" required placeholder="Enter the complete pickup address"></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="pickupDate">Preferred Pickup Date</label>
                                <input type="date" id="pickupDate" name="pickupDate" required>
                            </div>
                            <div class="form-group">
                                <label for="pickupTime">Preferred Pickup Time</label>
                                <input type="time" id="pickupTime" name="pickupTime" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="contactPerson">Contact Person</label>
                            <input type="text" id="contactPerson" name="contactPerson" required placeholder="Name of person available for pickup">
                        </div>

                        <div class="form-group">
                            <label for="contactPhone">Contact Phone</label>
                            <input type="tel" id="contactPhone" name="contactPhone" required placeholder="Phone number for pickup coordination">
                        </div>

                        <div class="form-group">
                            <label for="specialInstructions">Special Instructions (Optional)</label>
                            <textarea id="specialInstructions" name="specialInstructions" rows="3" placeholder="Any special instructions for pickup (parking, building access, etc.)"></textarea>
                        </div>

                        <div class="form-navigation">
                            <button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>
                            <button type="button" class="btn btn-primary" onclick="nextStep()">Review Donation</button>
                        </div>
                    </div>

                    <div class="form-step" id="step3">
                        <h2>Review Your Donation</h2>

                        <div class="donation-review">
                            <div class="review-section">
                                <h3>Food Details</h3>
                                <div class="review-item">
                                    <span class="review-label">Type:</span>
                                    <span class="review-value" id="reviewFoodType">-</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Description:</span>
                                    <span class="review-value" id="reviewDescription">-</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Quantity:</span>
                                    <span class="review-value" id="reviewQuantity">-</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Expiry Date:</span>
                                    <span class="review-value" id="reviewExpiryDate">-</span>
                                </div>
                            </div>

                            <div class="review-section">
                                <h3>Pickup Information</h3>
                                <div class="review-item">
                                    <span class="review-label">Address:</span>
                                    <span class="review-value" id="reviewPickupAddress">-</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Date & Time:</span>
                                    <span class="review-value" id="reviewPickupDateTime">-</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Contact:</span>
                                    <span class="review-value" id="reviewContact">-</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group checkbox-group">
                            <input type="checkbox" id="confirmDonation" name="confirmDonation" required>
                            <label for="confirmDonation">I confirm that the food is safe for consumption and all information provided is accurate</label>
                        </div>

                        <div class="form-navigation">
                            <button type="button" class="btn btn-secondary" onclick="prevStep()">Previous</button>
                            <button type="submit" class="btn btn-primary">Submit Donation</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="main.js"></script>
    <script src="donate-food.js"></script>

</body>

</html>