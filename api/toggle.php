<?php
date_default_timezone_set('Asia/Kolkata');


require '../dbconnect.php';

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if auth_code is provided
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid JSON data"]);
        exit;
    }
    

        $authCode = htmlspecialchars($data['auth_code'] ?? '');

        // Fetch the current status of the vehicle
        $sqlStatus = "SELECT status, check_in_time, check_out_time FROM records WHERE auth_code = '$authCode'";
        $result = mysqli_query($conn, $sqlStatus);

        if ($result && mysqli_num_rows($result) > 0) {
            $vehicle = mysqli_fetch_assoc($result);
            $currentStatus = $vehicle['status'];

            // Determine new status and handle time updates
            if ($currentStatus == 'No-Check-in') {
                // Change to "Checked-in"
                $newStatus = 'Checked-in';
                $checkInTime = date('h:i:s A'); // Current time for check-in
                $checkOutTime = null; // No check-out time yet

                // Update the vehicle status and check-in time
                $sqlUpdate = "UPDATE records SET status = '$newStatus', check_in_time = '$checkInTime' WHERE auth_code = '$authCode'";

                if (mysqli_query($conn, $sqlUpdate)) {
                    echo json_encode(['status' => True, 'message' => 'Vehicle Checked-in']);
                } else {
                    echo json_encode(['status' =>False, 'message' => 'Error updating status to Checked-in']);
                }
            } elseif ($currentStatus == 'Checked-in') {
                // Change to "Checked-out"
                $newStatus = 'Checked-out';
                $checkOutTime = date('h:i:s A'); // Current time for check-out
                $checkOutDate = date('d/m/Y');


                // $checkInTime = $vehicle['check_in_time']; // Preserve check-in time

                // Update the vehicle status and check-out time
                $sqlUpdate = "UPDATE records SET status = '$newStatus',check_out_time = '$checkOutTime', check_out_date = '$checkOutDate', auth_code = NULL WHERE auth_code = '$authCode'";

                if (mysqli_query($conn, $sqlUpdate)) {
                    echo json_encode(['status' => True, 'message' => 'Vehicle Checked-out']);
                } else {
                    echo json_encode(['status' =>False, 'message' => 'Error updating status to Checked-out']);
                }
            } else {
                echo json_encode(['status' =>False, 'message' => 'Vehicle is already checked-out or in invalid status']);
            }
        } else {
            echo json_encode(['status' =>False, 'message' => 'No vehicle found with the provided auth code']);
        }
    } else {
        echo json_encode(['status' =>False, 'message' => 'auth_code is required']);
    }


// Close the database connection
mysqli_close($conn);
?>
