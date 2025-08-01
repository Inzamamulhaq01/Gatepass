<?php

session_start();
if (!isset($_SESSION['username'])) {
    header('Location: adminlogin.php');
    exit;
}

require 'dbconnect.php';

// Query to retrieve all data
$sql = "SELECT 
            record_id,
            company_id,
            name AS employee_name,
            phone_number AS employee_phone,
            company_name,
            vehicle_number,
            vehicle_type,
            goods_type,
            goods_quantity,
            status,
            check_in_date,
            check_out_date,
            driver_name,
            driver_phone_number
        FROM 
            records";

$result = mysqli_query($conn, $sql);

$dataAvailable = false;
if ($result && mysqli_num_rows($result) > 0) {
    $dataAvailable = true;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Data Display</title>
    
    <link rel="stylesheet" href="style.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

    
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

    <h1>GatePass Records</h1>
    <div class="table-container">
        <table id="adminTable" class="display">
            <thead>
                <tr>
                    <th>Company ID</th>
                    <th>Company Name</th>
                    <th>Goods Type</th>
                    <th>Goods Quantity</th>
                    <th>Status</th>

                
                </tr>
            </thead>

            <tbody>
                <?php
                if ($dataAvailable) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td class='recordId'  ><a href='details.php?record_id={$row['record_id']}'>{$row['company_id']}</a></td>";
                        echo "<td>{$row['company_name']}</td>";
                        echo "<td>{$row['goods_type']}</td>";
                        echo "<td>{$row['goods_quantity']}</td>";
                        echo "<td>{$row['status']}</td>";
                        echo "</tr>";
                    }
                } else {
                    // Add a row with empty data but correct column count to prevent DataTables warning
                    echo "<tr><td colspan='5' style='text-align:center;'>No data available</td></tr>";
                }

                mysqli_close($conn);
                ?>
            </tbody>


        </table>
    </div>

    <form method="GET" action="api/excel.php">
        <label for="start_date">Start Date:</label>
        <input type="date" id="start_date" name="start_date" required>

        <label for="end_date">End Date:</label>
        <input type="date" id="end_date" name="end_date" required>

        <button type="submit" name="export" value="true">Export to Excel</button>
    </form>

    <footer>
        &copy; 2025 Mabif GatePass System, Developed By <a target="_blank" href="https://dreamyoursinfotech.com/"> Dream Yours Infotech.</a>
    </footer>

    <?php if ($dataAvailable): ?>
    <script>
        $(document).ready(function() {
            $('#adminTable').DataTable();
        });
    </script>
    <?php endif; ?>

</body>
</html>
