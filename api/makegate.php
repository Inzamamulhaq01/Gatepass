<?php

require 'dbconnect.php';


// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data for employees
    $companyID = htmlspecialchars($_POST['companyID']);
    $employeeName = htmlspecialchars($_POST['employeeName']);
    $phoneNumber = htmlspecialchars($_POST['phoneNumber']);
    $companyName = htmlspecialchars($_POST['companyName']);

    // Collect form data for vehicles
    $vehicleNumber = htmlspecialchars($_POST['vehicleNumber']);
    $vehicleType = htmlspecialchars($_POST['vehicleType']);
    $goodsType = htmlspecialchars($_POST['goodsType']);
    $driverName = htmlspecialchars($_POST['driverName']);
    $driverPhoneNumber = htmlspecialchars($_POST['driverPhoneNumber']);
    $checkInDate = htmlspecialchars($_POST['checkInDate']); // User-entered date

    // Generate the current time for check-in
    $checkInTime = date('H:i:s'); // Current time in HH:MM:SS format

    // Generate a unique auth code
    $timestamp = time();
    $randomString = bin2hex(random_bytes(8));
    $authCode = md5($vehicleNumber . $timestamp . $randomString);

    // Start transaction to ensure consistency
    mysqli_begin_transaction($conn);

    try {
        // Insert into employees table
        // $sqlEmployee = "INSERT INTO employees (
        //                     company_id,
        //                     name,
        //                     phone_number,
        //                     company_name
        //                 ) VALUES (
        //                     '$companyID',
        //                     '$employeeName',
        //                     '$phoneNumber',
        //                     '$companyName'
        //                 )";

        // if (!mysqli_query($conn, $sqlEmployee)) {
        //     throw new Exception("Error inserting into employees table: " . mysqli_error($conn));
        // }

        // Insert into vehicles table
        $sqlVehicle = "INSERT INTO records (
                           company_id,
                           name,
                            phone_number,
                            company_name,
                           vehicle_number,
                           vehicle_type,
                           goods_type,
                           status,
                           auth_code,
                           check_in_date,
                           check_in_time,
                           driver_name,
                           driver_phone_number
                       ) VALUES (
                           '$companyID',
                           '$employeeName',
                            '$phoneNumber',
                            '$companyName',
                           '$vehicleNumber',
                           '$vehicleType',
                           '$goodsType',
                           'No-Check-in',
                           '$authCode',
                           '$checkInDate',
                           '$checkInTime',
                           '$driverName',
                           '$driverPhoneNumber'
                       )";

        if (!mysqli_query($conn, $sqlVehicle)) {
            throw new Exception("Error inserting into vehicles table: " . mysqli_error($conn));
        }

        // Commit the transaction
        mysqli_commit($conn);

        echo "Data inserted successfully into both tables. Auth Code: $authCode";
    } catch (Exception $e) {
        // Rollback the transaction on error
        mysqli_rollback($conn);
        echo $e->getMessage();
    }
}

// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle and Employee Entry Form</title>
</head>
<body>
    <form method="POST" action="">
        <!-- Employee Details -->
        <h3>Employee Details</h3>
        <label>Company ID: <input type="text" name="companyID" required></label><br>
        <label>Employee Name: <input type="text" name="employeeName" required></label><br>
        <label>Phone Number: <input type="text" name="phoneNumber" required></label><br>
        <label>Company Name: <input type="text" name="companyName" required></label><br>

        <!-- Vehicle Details -->
        <h3>Vehicle Details</h3>
        <label>Vehicle Number: <input type="text" name="vehicleNumber" required></label><br>
        <label>Vehicle Type: <input type="text" name="vehicleType" required></label><br>
        <label>Goods Type: <input type="text" name="goodsType" required></label><br>
        <label>Driver Name: <input type="text" name="driverName" required></label><br>
        <label>Driver Phone Number: <input type="text" name="driverPhoneNumber" required></label><br>
        <label>Check-in Date: <input type="date" name="checkInDate" required></label><br>

        <button type="submit">Submit</button>
    </form>
</body>
</html>
