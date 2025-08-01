<?php

require '../dbconnect.php'; // Database connection
require '../vendor/autoload.php'; // PhpSpreadsheet

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls; // Use Xls writer for Excel5 format

date_default_timezone_set('Asia/Kolkata'); // Set timezone
// Retrieve and validate date inputs
// Retrieve and validate date inputs
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

// Validate date inputs
if (!$start_date || !$end_date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date)) {
    die("Please provide valid start and end dates in the format YYYY-MM-DD.");
}

// Append time to the start and end dates to ensure the full range is covered
$start_datetime = $start_date . ' 00:00:00';
$end_datetime = $end_date . ' 23:59:59';




// $updateQuery = "SELECT 
//                     company_id,
//                     name AS employee_name,
//                     phone_number AS employee_phone,
//                     company_name,
//                     vehicle_number,
//                     vehicle_type,
//                     goods_type,
//                     goods_quantity,
//                     status,
//                     check_in_date,
//                     check_out_date,
//                     driver_name,
//                     driver_phone_number
//                 FROM
//                     records r 
              
//                 WHERE 
//                     created_at BETWEEN '$startDate' AND '$endDate'";


// SQL query with parameterized inputs to prevent SQL injection
                $sql ="SELECT 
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
                    driver_phone_number,
                    created_at
                FROM
                    records
                WHERE
                    created_at BETWEEN ? AND ?"; // Use ? placeholders for parameters

$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $start_datetime, $end_datetime); // Bind the parameters as strings ('ss')
$stmt->execute();
$result = $stmt->get_result();


// Export logic if requested
if (isset($_GET['export'])) {
  
    if ($result->num_rows > 0) {
        // Prevent output buffer contamination
        ob_end_clean();

        // Create a new Spreadsheet object
        $objXLS = new Spreadsheet();

        // Set the title of the active sheet
        $objXLS->getActiveSheet()->setTitle('Test Stats');

        // Set the column headers
        $objXLS->getActiveSheet()->setCellValue('A1', 'Company ID');
        $objXLS->getActiveSheet()->setCellValue('B1', 'Employee Name');
        $objXLS->getActiveSheet()->setCellValue('C1', 'Employee Phone');
        $objXLS->getActiveSheet()->setCellValue('D1', 'Company Name');
        $objXLS->getActiveSheet()->setCellValue('E1', 'Vehicle Number');
        $objXLS->getActiveSheet()->setCellValue('F1', 'Vehicle Type');
        $objXLS->getActiveSheet()->setCellValue('G1', 'Goods Type');
        $objXLS->getActiveSheet()->setCellValue('H1', 'Goods Quantity');
        $objXLS->getActiveSheet()->setCellValue('I1', 'Status');
        $objXLS->getActiveSheet()->setCellValue('J1', 'Check-in Date');
        $objXLS->getActiveSheet()->setCellValue('K1', 'Check-out Date');
        $objXLS->getActiveSheet()->setCellValue('L1', 'Driver Name');
        $objXLS->getActiveSheet()->setCellValue('M1', 'Driver Phone');
        $objXLS->getActiveSheet()->setCellValue('N1', 'Pass Created At');


        // Auto-size columns
        $objXLS->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $objXLS->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $objXLS->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $objXLS->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $objXLS->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $objXLS->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $objXLS->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $objXLS->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $objXLS->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $objXLS->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $objXLS->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $objXLS->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $objXLS->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
        $objXLS->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);


        // Populate rows with data from the result
        $rowCount = 2; // Start from row 2
        while ($row = $result->fetch_assoc()) {
            $objXLS->getActiveSheet()->setCellValue('A' . $rowCount, $row['company_id']);
            $objXLS->getActiveSheet()->setCellValue('B' . $rowCount, $row['employee_name']);
            $objXLS->getActiveSheet()->setCellValue('C' . $rowCount, $row['employee_phone']);
            $objXLS->getActiveSheet()->setCellValue('D' . $rowCount, $row['company_name']);
            $objXLS->getActiveSheet()->setCellValue('E' . $rowCount, $row['vehicle_number']);
            $objXLS->getActiveSheet()->setCellValue('F' . $rowCount, $row['vehicle_type']);
            $objXLS->getActiveSheet()->setCellValue('G' . $rowCount, $row['goods_type']);
            $objXLS->getActiveSheet()->setCellValue('H' . $rowCount, $row['goods_quantity']);
            $objXLS->getActiveSheet()->setCellValue('I' . $rowCount, $row['status']);
            $objXLS->getActiveSheet()->setCellValue('J' . $rowCount, $row['check_in_date']);
            $objXLS->getActiveSheet()->setCellValue('K' . $rowCount, $row['check_out_date']);
            $objXLS->getActiveSheet()->setCellValue('L' . $rowCount, $row['driver_name']);
            $objXLS->getActiveSheet()->setCellValue('M' . $rowCount, $row['driver_phone_number']);
            $objXLS->getActiveSheet()->setCellValue('N' . $rowCount, $row['created_at']);

            $rowCount++;
        }

        // Export the file using the Excel5 (Xls) writer
        $objWriter = new Xls($objXLS);

        // Set headers for file download
        $fileName = "records_from_{$start_date}_to_{$end_date}.xls";
        header('Content-Type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=\"$fileName\"");
        header('Cache-Control: max-age=0');

        // Save the file to output (browser)
        $objWriter->save('php://output');
        exit;
    } else {
        echo "No data found for the selected date range.";
        exit;
    }
}

// Close resources
$stmt->close();
$conn->close();

?>
