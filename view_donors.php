<?php
session_start();

// Restrict access to admins only
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: admin_login.php');
    exit();
}

include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Donors - FoodShare Admin</title>
    <link rel="stylesheet" href="style.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f5f7;
            margin: 0;
            padding: 0;
            color: #222;
        }

        header.header {
            background: #fff;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 15px 0;
        }

        .header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }

        .logo h1 a {
            text-decoration: none;
            color: #2e7d32;
            font-weight: 700;
        }

        .nav-list {
            list-style: none;
            display: flex;
            gap: 25px;
            margin: 0;
            padding: 0;
        }

        .nav-list a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-list a.active {
            color: #2e7d32;
            font-weight: 600;
        }

        .nav-list a:hover {
            color: #4caf50;
        }

        /* Dashboard Layout */
        .dashboard {
            padding: 100px 0 40px;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }

        /* Donor Management Header */
        .dashboard-header {
            text-align: center;
            margin-bottom: 35px;
            background: linear-gradient(135deg, #2e7d32 0%, #43a047 50%, #66bb6a 100%);
            color: #fff;
            padding: 40px 25px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(46, 125, 50, 0.2);
        }

        .dashboard-header h1 {
            margin-bottom: 8px;
            font-size: 45px;
            font-weight: 700;
            letter-spacing: 0.5px;
            /* Changed color for contrast */
            color: #ffffff;
        }

        .dashboard-header p {
            margin: 0;
            font-size: 20px;
            font-weight: 400;
            opacity: 0.9;
            /* Changed color for contrast */
            color: #ffffff;
        }

        /* Table Styling */
        .donors-table {
            background: #ffffffb0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            backdrop-filter: blur(6px);
            width: 100%;
            margin-top: 20px;
        }

        .donors-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .donors-table thead {
            background: #f7f9fa;
            text-transform: uppercase;
            color: #333;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .donors-table th,
        .donors-table td {
            padding: 18px 22px;
            text-align: left;
            border-bottom: 1px solid #ececec;
        }

        .donors-table tbody tr:hover {
            background-color: #f1f9f3;
            transition: 0.2s;
        }

        .donor-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .donor-avatar {
            background-color: #43a047;
            color: white;
            font-weight: 600;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            text-transform: uppercase;
            box-shadow: 0 2px 5px rgba(67, 160, 71, 0.3);
        }

        .donor-details h4 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
            color: #222;
        }

        .donor-details p {
            margin: 3px 0 0;
            font-size: 13px;
            color: #666;
        }

        .donor-type {
            padding: 7px 14px;
            border-radius: 25px;
            font-size: 12px;
            color: #fff;
            text-transform: uppercase;
            font-weight: 600;
        }

        .donor-type.individual {
            background: #2196f3;
        }

        .donor-type.restaurant {
            background: #ff9800;
        }

        .donor-type.catering {
            background: #9c27b0;
            color: #fff;
            /* FIX APPLIED HERE for readability */
        }

        .donor-type.grocery {
            background: #4caf50;
        }

        .donor-type.bakery {
            background: #795548;
        }

        .donor-type.other {
            background: #607d8b;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-sm {
            padding: 7px 14px;
            font-size: 13px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .btn-primary {
            background: #2e7d32;
            color: #fff;
        }

        .btn-danger {
            background: #e53935;
            color: #fff;
        }

        .btn-primary:hover {
            background: #256628;
            transform: translateY(-2px);
        }

        .btn-danger:hover {
            background: #c62828;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {

            .donors-table th,
            .donors-table td {
                padding: 12px;
                font-size: 13px;
            }

            .donor-avatar {
                width: 38px;
                height: 38px;
                font-size: 14px;
            }

            .action-buttons {
                flex-direction: column;
                align-items: start;
            }
        }
    </style>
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
                    <li><a href="view_donors.php" class="active">Donors</a></li>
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
                <h1>Donor Management</h1>
                <p>View and manage all registered donors on the platform</p>
            </div>

            <div class="donors-table">
                <table>
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectAll"></th>
                            <th>Donor Info</th>
                            <th>Type</th>
                            <th>Contact</th>
                            <th>Donations</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "
                            SELECT d.id, d.first_name, d.donor_type, d.phone, u.user_id AS user_id,
                                   IFNULL(SUM(ds.quantity), 0) AS total_quantity
                            FROM donor d
                            JOIN users u ON u.user_id = d.user_id AND u.role = 'donor'
                            LEFT JOIN donations ds ON ds.donor_id = d.user_id
                            GROUP BY d.id
                            ORDER BY d.id DESC";

                        $result = $conn->query($sql);

                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $initials = strtoupper(substr($row['first_name'], 0, 2));

                                echo "<tr>
                                    <td><input type='checkbox' class='donor-checkbox' data-id='{$row['id']}'></td>
                                    <td>
                                        <div class='donor-info'>
                                            <div class='donor-avatar'>{$initials}</div>
                                            <div class='donor-details'>
                                                <h4>{$row['first_name']}</h4>
                                                <p>ID: #U{$row['user_id']}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class='donor-type {$row['donor_type']}'>{$row['donor_type']}</span></td>
                                    <td>
                                        <div class='contact-info'>
                                            <p>{$row['phone']}</p>
                                        </div>
                                    </td>
                                    <td>
                                        <div class='donation-stats'>
                                            <strong>{$row['total_quantity']}</strong> items donated
                                        </div>
                                    </td>
                                    <td>
                                        <div class='action-buttons'>
                                            <button class='btn btn-sm btn-primary' onclick='viewDonor({$row['id']})'>View</button>
                                            <button class='btn btn-sm btn-danger' onclick='blockDonor({$row['id']})'>Block</button>
                                        </div>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>No donors found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        function blockDonor(id) {
            if (confirm("Are you sure you want to block this donor?")) {
                window.location.href = "block_donor.php?id=" + id;
            }
        }
    </script>

</body>

</html>