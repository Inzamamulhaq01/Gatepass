<?php
require '../dbconnect.php';

// Check if the request method is GET
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check if auth_code is provided
    if (isset($_GET['auth_code']) && !empty($_GET['auth_code'])) {
        $authCode = htmlspecialchars($_GET['auth_code']); // Sanitize the input

        // Query to join employees and vehicles tables, filtered by auth_code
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
                    auth_code,
                    check_in_date,
                    check_in_time,
                    check_out_date,
                    check_out_time,
                    driver_name,
                    driver_phone_number
                FROM
                    records 
                WHERE 
                    auth_code = '$authCode'";

        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $data = [];

            // Fetch the rows as an associative array
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }

            // Return the data as JSON
            header('Content-Type: application/json');
            echo json_encode(['status' => True, 'data' => $data]);
        } else {
            // If no data is found or error in query
            header('Content-Type: application/json');
            echo json_encode(['status' => False, 'message' => 'No data found for the provided auth code']);
        }
    } else {
        // Handle missing or empty auth_code
        header('Content-Type: application/json');
        echo json_encode(['status' => False, 'message' => 'auth_code parameter is required']);
    }
}

// Close the database connection
mysqli_close($conn);
?>
