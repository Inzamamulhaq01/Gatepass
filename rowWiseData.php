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
        /* General Table Styling */
        .table-container {
            margin: 20px 0;
            overflow-x: auto; /* Enables horizontal scrolling for small screens */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 14px;
        }

        th, td {
            text-align: center;
            padding: 8px 12px;
            border: 1px solid #ddd;
        }

        th {
            background-color: #f4f4f4;
            font-weight: bold;
        }

        td {
            background-color: #fff;
        }

        /* Responsive Design for Small Screens */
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
    <h1>Company Details</h1>
    <div class="table-container">
        <table id="companyDetailsTable" class="display">
            <thead>
                <tr>
                    <th>Company ID</th>
                    <th>Company Name</th>
                    <th>Employee Name</th>
                    <th>Employee Phone</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($data)) {
                    foreach ($data as $row) {
                        echo "<tr>";
                        echo "<td>{$row['company_id']}</td>";
                        echo "<td>{$row['company_name']}</td>";
                        echo "<td>{$row['employee_name']}</td>";
                        echo "<td>{$row['employee_phone']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No detailed information available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Vehicle Details -->
    <h1>Vehicle Details</h1>
    <div class="table-container">
        <table id="vehicleDetailsTable" class="display">
            <thead>
                <tr>
                    <th>Vehicle Number</th>
                    <th>Vehicle Type</th>
                    <th>Driver Name</th>
                    <th>Driver Phone</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($data)) {
                    foreach ($data as $row) {
                        echo "<tr>";
                        echo "<td>{$row['vehicle_number']}</td>";
                        echo "<td>{$row['vehicle_type']}</td>";
                        echo "<td>{$row['driver_name']}</td>";
                        echo "<td>{$row['driver_phone_number']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No vehicle details available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Goods Details -->
    <h1>Goods Details</h1>
    <div class="table-container">
        <table class="display">
            <thead>
                <tr>
                    <th>Goods Type</th>
                    <th>Goods Quantity</th>
                    <th>Goods Description</th>
                    <th>Current Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($data)) {
                    foreach ($data as $row) {
                        echo "<tr>";
                        echo "<td>{$row['goods_type']}</td>";
                        echo "<td>{$row['goods_quantity']}</td>";
                        echo "<td>{$row['goods_desc']}</td>";
                        echo "<td>{$row['status']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No Goods details available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Entry Details -->
    <h1>Entry Details</h1>
    <div class="table-container">
        <table class="display">
            <thead>
                <tr>
                    <th>Check-in Date</th>
                    <th>Check-in Time</th>
                    <th>Check-out Date</th>
                    <th>Check-out Time</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($data)) {
                    foreach ($data as $row) {
                        echo "<tr>";
                        echo "<td>{$row['check_in_date']}</td>";
                        echo "<td>{$row['check_in_time']}</td>";
                        echo "<td>{$row['check_out_date']}</td>";
                        echo "<td>{$row['check_out_time']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No Entry details available</td></tr>";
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
