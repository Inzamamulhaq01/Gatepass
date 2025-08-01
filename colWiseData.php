<?php

require 'dbconnect.php';

$record_id = $_GET['record_id'] ?? null;

if ($record_id) {
    // Query to retrieve detailed information for the specific record_id
    $sql = "SELECT 
                company_id,
                name AS employee_name,
                phone_number AS employee_phone,
                company_name,
                vehicle_number,
                vehicle_type,
                goods_type,
                goods_quantity,
                goods_desc,
                status,
                check_in_date,
                check_out_date,
                check_in_time,
                check_out_time,
                driver_name,
                driver_phone_number
            FROM 
                records 
            WHERE 
                record_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $record_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch all rows into an array for reuse in multiple tables
    $data = $result->fetch_all(MYSQLI_ASSOC);
} else {
    die("Invalid Record ID");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details for Record ID: <?= htmlspecialchars($record_id) ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <style>
        /* General Table Styling for Single Row */
        .table-container {
            margin: 20px auto;
            max-width: 600px; /* Restrict table width */
            overflow-x: auto;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            text-align: left;
            padding: 8px 10px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f7f7f7;
            font-weight: bold;
        }

        td {
            background-color: #fff;
        }

        /* Remove last row's border */
        tbody tr:last-child td {
            border-bottom: none;
        }

        /* Add spacing between tables */
        .table-container + .table-container {
            margin-top: 20px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            table {
                font-size: 12px;
            }
            th, td {
                padding: 6px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav>
        <div class="logo">
            <img src="mabif-logo.png" alt="Logo">
            <span>Admin Panel</span>
        </div>
        <div>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <!-- Company Details -->
    <center><h2>Company Details</h2></center>
    <div class="table-container">
        <table>
            <tbody>
                <?php
                if (!empty($data)) {
                    $row = $data[0];
                    echo "<tr><th>Company ID</th><td>{$row['company_id']}</td></tr>";
                    echo "<tr><th>Company Name</th><td>{$row['company_name']}</td></tr>";
                    echo "<tr><th>Employee Name</th><td>{$row['employee_name']}</td></tr>";
                    echo "<tr><th>Employee Phone</th><td>{$row['employee_phone']}</td></tr>";
                } else {
                    echo "<tr><td colspan='2'>No detailed information available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Vehicle Details -->
    <center><h2>Vehicle Details</h2></center>
    <div class="table-container">
        <table>
            <tbody>
                <?php
                if (!empty($data)) {
                    $row = $data[0];
                    echo "<tr><th>Vehicle Number</th><td>{$row['vehicle_number']}</td></tr>";
                    echo "<tr><th>Vehicle Type</th><td>{$row['vehicle_type']}</td></tr>";
                    echo "<tr><th>Driver Name</th><td>{$row['driver_name']}</td></tr>";
                    echo "<tr><th>Driver Phone</th><td>{$row['driver_phone_number']}</td></tr>";
                } else {
                    echo "<tr><td colspan='2'>No vehicle details available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Goods Details -->
    <center><h2>Goods Details</h2></center>
    <div class="table-container">
        <table>
            <tbody>
                <?php
                if (!empty($data)) {
                    $row = $data[0];
                    echo "<tr><th>Goods Type</th><td>{$row['goods_type']}</td></tr>";
                    echo "<tr><th>Goods Quantity</th><td>{$row['goods_quantity']}</td></tr>";
                    echo "<tr><th>Goods Description</th><td>{$row['goods_desc']}</td></tr>";
                    echo "<tr><th>Status</th><td>{$row['status']}</td></tr>";
                } else {
                    echo "<tr><td colspan='2'>No goods details available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Entry Details -->
    <center><h2>Entry Details</h2></center>
    <div class="table-container">
        <table>
            <tbody>
                <?php
                if (!empty($data)) {
                    $row = $data[0];
                    echo "<tr><th>Check-in Date</th><td>{$row['check_in_date']}</td></tr>";
                    echo "<tr><th>Check-in Time</th><td>{$row['check_in_time']}</td></tr>";
                    echo "<tr><th>Check-out Date</th><td>{$row['check_out_date']}</td></tr>";
                    echo "<tr><th>Check-out Time</th><td>{$row['check_out_time']}</td></tr>";
                } else {
                    echo "<tr><td colspan='2'>No entry details available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <footer>
        &copy; 2025 Mabif GatePass System, Developed By <a href="https://dreamyoursinfotech.com/"> Dream Yours Infotech.</a>
    </footer>
</body>
</html>

