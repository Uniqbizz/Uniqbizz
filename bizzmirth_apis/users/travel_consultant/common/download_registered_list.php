<?php

require_once('../../../../vendor/autoload.php');
require '../../../../connect.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

header('Content-Type: application/json');

try {

    // ==========================================
    // 1. METHOD VALIDATION
    // ==========================================

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        http_response_code(405);

        echo json_encode([
            'success' => false,
            'message' => 'Method not allowed. Use POST.'
        ]);

        exit;
    }

    // ==========================================
    // 2. READ JSON INPUT
    // ==========================================

    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid JSON input.'
        ]);

        exit;
    }

    // ==========================================
    // 3. GET PARAMETERS
    // ==========================================

    $type = $input['type'] ?? '';
    $userId =$input['userId'];
    $startDate = $input['startDate'] ?? '';
    $endDate   = $input['endDate'] ?? '';

    if ($type !== 'cu') {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid type.'
        ]);

        exit;
    }

    // ==========================================
    // 4. PREPARE FILTERS
    // ==========================================

    $whereDate = '';

    $params = [
        ':user_id' => $userId
    ];

    $alias = 'cu';

    if (!empty($startDate) && !empty($endDate)) {

        $whereDate = "
            AND {$alias}.register_date >= :start_date
            AND {$alias}.register_date < DATE_ADD(:end_date, INTERVAL 1 DAY)
        ";

        $params[':start_date'] = $startDate;
        $params[':end_date']   = $endDate;
    }

    // ==========================================
    // 5. CUSTOMER QUERY
    // ==========================================

    $sql = "
        SELECT *
        FROM (

            SELECT
                cu.id AS row_id,
                cu.ca_customer_id AS id,

                CONCAT(cu.firstname,' ',cu.lastname) AS full_name,

                CONCAT(ta.firstname,' ',ta.lastname) AS reference_name,
                ta.ca_travelagency_id AS reference_id,

                cu.contact_no,
                cu.email,
                cu.register_date,
                cu.paid_amount AS amount,

                CASE
                    WHEN cu.status = 1 THEN 'Active'
                    WHEN cu.status = 3 THEN 'Inactive'
                    ELSE 'Rejected'
                END AS status

            FROM ca_customer cu

            INNER JOIN ca_travelagency ta
                ON cu.ta_reference_no = ta.ca_travelagency_id

            WHERE cu.ta_reference_no = :user_id
            AND cu.status IN (1,3)

            $whereDate

        ) x

        ORDER BY x.row_id DESC
    ";

    $fileName = 'Registered_Customer_List.xlsx';

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ==========================================
    // 6. CREATE EXCEL
    // ==========================================

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $headers = [
        'ID',
        'Full Name',
        'Reference Name',
        'Reference ID',
        'Contact No',
        'Email',
        'Joining Date',
        'Amount',
        'Status'
    ];

    $col = 'A';

    foreach ($headers as $header) {

        $sheet->setCellValue($col . '1', $header);
        $col++;
    }

    $row = 2;

    foreach ($data as $item) {

        $sheet->setCellValue('A'.$row, $item['id']);
        $sheet->setCellValue('B'.$row, $item['full_name']);
        $sheet->setCellValue('C'.$row, $item['reference_name']);
        $sheet->setCellValue('D'.$row, $item['reference_id']);
        $sheet->setCellValue('E'.$row, $item['contact_no']);
        $sheet->setCellValue('F'.$row, $item['email']);
        $sheet->setCellValue('G'.$row, $item['register_date']);
        $sheet->setCellValue('H'.$row, $item['amount']);
        $sheet->setCellValue('I'.$row, $item['status']);

        $row++;
    }

    // ==========================================
    // 7. AUTO SIZE COLUMNS
    // ==========================================

    foreach (range('A', 'I') as $column) {

        $sheet->getColumnDimension($column)
            ->setAutoSize(true);
    }

    // ==========================================
    // 8. EXPORT EXCEL
    // ==========================================

    // Clear JSON content type before Excel download
    header_remove('Content-Type');

    header(
        'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
    );

    header(
        'Content-Disposition: attachment; filename="'.$fileName.'"'
    );

    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');

    exit;

} catch (Exception $e) {

    http_response_code(500);

    header('Content-Type: application/json');

    echo json_encode([
        'success' => false,
        'message' => 'Database or export error occurred.',
        'error' => $e->getMessage()
    ]);

    exit;
}
?>