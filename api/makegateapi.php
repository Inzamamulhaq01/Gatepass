<?php
require '../dbconnect.php';
// Set timezone
date_default_timezone_set('Asia/Kolkata');


function generateRecordId(): string
{
    $dateTime = new DateTime();
    $dateTimePart = $dateTime->format(format:'YmdHis');
    $randomLetters = substr(string:str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz"),offset:0,length:4);
    return $dateTimePart . $randomLetters;
}

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the raw POST data and decode the JSON
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid JSON data"]);
        exit;
    }

    // Collect data for employees
    $companyID = htmlspecialchars($data['companyID'] ?? '');
    $employeeName = htmlspecialchars($data['employeeName'] ?? '');
    $phoneNumber = htmlspecialchars($data['phoneNumber'] ?? '');
    $companyName = htmlspecialchars($data['companyName'] ?? '');

    // Collect data for vehicles
    $vehicleNumber = htmlspecialchars($data['vehicleNumber'] ?? '');
    $vehicleType = htmlspecialchars($data['vehicleType'] ?? '');
    $goodsType = htmlspecialchars($data['goodsType'] ?? '');
    $goodsQuantity = htmlspecialchars($data['goodsQuantity'] ?? '');
    $goodsDesc = htmlspecialchars($data['goodsDesc'] ?? '');
    $driverName = htmlspecialchars($data['driverName'] ?? '');
    $driverPhoneNumber = htmlspecialchars($data['driverPhoneNumber'] ?? '');
    $checkInDate = htmlspecialchars($data['checkInDate'] ?? ''); // User-entered date

    // Generate the current time for check-in
    $pass_at = date('d/m/Y');
    $pass_at =$pass_at." ".date('h:i:s A'); // Current time in HH:MM:SS format

    // Generate a unique auth code
    $timestamp = time();
    $randomString = bin2hex(random_bytes(8));
    $authCode = md5($vehicleNumber . $timestamp . $randomString);
    $record_id = generateRecordId();

  

    try {
 
        $sqlVehicle = "INSERT INTO records (
                            record_id,
                           company_id,
                           name,
                            phone_number,
                            company_name,
                           vehicle_number,
                           vehicle_type,
                           goods_type,
                           goods_quantity,
                           goods_desc,
                           status,
                           auth_code,
                           check_in_date,
                           driver_name,
                           driver_phone_number,
                           pass_at
                       ) VALUES (
                            '$record_id',
                           '$companyID',
                           '$employeeName',
                            '$phoneNumber',
                            '$companyName',
                           '$vehicleNumber',
                           '$vehicleType',
                           '$goodsType',
                           '$goodsQuantity',
                           '$goodsDesc',
                           'No-Check-in',
                           '$authCode',
                           '$checkInDate',
                           '$driverName',
                           '$driverPhoneNumber',
                           '$pass_at'
                       )";

        if (!mysqli_query($conn, $sqlVehicle)) {
            throw new Exception("Error inserting into vehicles table: " . mysqli_error($conn));
        }

        // Commit the transaction
        mysqli_commit($conn);

        // Return success response
        http_response_code(200);
        echo json_encode(["status" => True, "authCode" => $authCode]);
    } catch (Exception $e) {
        // Rollback the transaction on error
        // mysqli_rollback($conn);
        // http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
    }
} else {
    // Handle invalid request methods
    http_response_code(405);
    echo json_encode(["error" => "Invalid request method. Use POST."]);
}

// Close the database connection
mysqli_close($conn);
?>
