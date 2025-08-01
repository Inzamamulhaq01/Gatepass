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
    <title>Details</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <style>
        body {
            zoom: 75%;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }

        /* Navbar Styling */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
        }

        nav .logo {
            display: flex;
            align-items: center;
        }

        nav .logo img {
            height: 40px;
            margin-right: 10px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        /* Back Button Styling */
        .back-button {
            display: inline-block;
            margin: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .back-button:hover {
            background-color: #0056b3;
        }

        /* Grid Layout for Tables */
        .grid-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr); /* Two columns layout */
    gap: 20px;
    padding: 20px;
    max-width: 1200px;
    margin: auto;
}

        /* Table Styling */
        .table-container {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #f7f7f7;
            font-weight: bold;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav>
        <div class="logo">
            <img src="mabif-logo.png" alt="Logo">
            <span>MABIF Admin Panel</span>
        </div>
        <div>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <!-- Back Button -->
    <a href="javascript:history.back()" class="back-button">← Back</a>

    <!-- Table Grid -->
    <div class="grid-container">
        <!-- Company Details -->
        <div class="table-container">
            <h2>Company Details</h2>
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
        <div class="table-container">
            <h2>Vehicle Details</h2>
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
        <div class="table-container">
            <h2>Goods Details</h2>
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
        <div class="table-container">
            <h2>Entry Details</h2>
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
    </div>

    <footer>
        &copy; 2025 Mabif GatePass System, Developed By <a target="_blank"  href="https://dreamyoursinfotech.com/"> Dream Yours Infotech.</a>
    </footer>
</body>
</html>
