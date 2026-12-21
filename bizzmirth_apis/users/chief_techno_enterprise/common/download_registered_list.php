<?php

    require_once('../../../../vendor/autoload.php');
    require '../../../../connect.php';

    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

    try {
        // ==========================================
        // 1. METHOD VALIDATION
        // ==========================================

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            http_response_code(405);

            header('Content-Type: application/json');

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

            header('Content-Type: application/json');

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
        $userId =$input['user_id'];
        $startDate = $input['start_date'] ?? '';
        $endDate   = $input['end_date'] ?? '';

        $whereDate = '';
        $params = [
            ':user_id' => $userId
        ];
        $alias = '';

        switch ($type) {

            case 'st':
            case 'te':
            case 'i':
                $alias = 'ca';
                break;

            case 'tc':
                $alias = 'ta';
                break;

            case 'cu':
                $alias = 'cu';
                break;
        }

        if (!empty($startDate) && !empty($endDate)) {

            $whereDate = "
                AND {$alias}.register_date >= :start_date
                AND {$alias}.register_date < DATE_ADD(:end_date, INTERVAL 1 DAY)
            ";

            $params[':start_date'] = $startDate;
            $params[':end_date']   = $endDate;
        }
        
        /*
        |--------------------------------------------------------------------------
        | EXECUTIVE TECHNO ENTERPRISE
        |--------------------------------------------------------------------------
        */

        if ($type == 'et') {

            $sql = "
                SELECT *
                FROM (

                    SELECT
                        ca.id AS row_id,
                        ca.executive_techno_enterprise_id AS id,

                        CONCAT(ca.firstname,' ',ca.lastname) AS full_name,

                        CONCAT(
                            COALESCE(ste.firstname,''),
                            ' ',
                            COALESCE(ste.lastname,'')
                        ) AS reference_name,

                        ste.cheif_techno_enterprise_id AS reference_id,

                        ca.contact_no,
                        ca.email,
                        ca.register_date,
                        'NA' AS amount,

                        CASE
                            WHEN ca.status = 1 THEN 'Active'
                            WHEN ca.status = 3 THEN 'Inactive'
                            ELSE 'Rejected'
                        END AS status

                    FROM executive_techno_enterprise ca

                    LEFT JOIN cheif_techno_enterprise ste
                        ON ca.reference_no = ste.cheif_techno_enterprise_id

                    WHERE ca.reference_no = :user_id
                    AND ca.status IN (1,3)

                    $whereDate

                ) x

                ORDER BY x.row_id DESC
            ";

            $fileName = 'Registered_Executive_Techno_Enterprise_List.xlsx';
        }

        /*
        |--------------------------------------------------------------------------
        | SUPER TECHNO ENTERPRISE
        |--------------------------------------------------------------------------
        */

        elseif ($type == 'st') {

            $sql = "
                SELECT *
                FROM (

                    SELECT
                        ca.id AS row_id,
                        ca.super_techno_enterprise_id AS id,

                        CONCAT(ca.firstname,' ',ca.lastname) AS full_name,

                        CONCAT(
                            COALESCE(ete.firstname,''),
                            ' ',
                            COALESCE(ete.lastname,'')
                        ) AS reference_name,

                        ete.executive_techno_enterprise_id AS reference_id,

                        ca.contact_no,
                        ca.email,
                        ca.register_date,
                        'NA' AS amount,

                        CASE
                            WHEN ca.status = 1 THEN 'Active'
                            WHEN ca.status = 3 THEN 'Inactive'
                            ELSE 'Rejected'
                        END AS status

                    FROM super_techno_enterprise ca

                    INNER JOIN executive_techno_enterprise ete
                        ON ca.reference_no = ete.executive_techno_enterprise_id

                    WHERE ete.reference_no = :user_id
                    AND ca.status IN (1,3)

                    $whereDate

                ) x

                ORDER BY x.row_id DESC
            ";

            $fileName = 'Registered_Super_Techno_Enterprise_List.xlsx';
        }

        /*
        |--------------------------------------------------------------------------
        | TECHNO ENTERPRISE | FRANCHISEE
        |--------------------------------------------------------------------------
        */

        elseif ($type == 'te') {

            $sql = "
                SELECT *
                FROM (

                    SELECT
                        ca.id AS row_id,
                        ca.corporate_agency_id AS id,

                        CONCAT(ca.firstname,' ',ca.lastname) AS full_name,

                        CONCAT(
                            COALESCE(ste.firstname,''),
                            ' ',
                            COALESCE(ste.lastname,'')
                        ) AS reference_name,

                        ste.super_techno_enterprise_id AS reference_id,

                        ca.contact_no,
                        ca.email,
                        ca.register_date,
                        ca.amount,

                        CASE
                            WHEN ca.status = 1 THEN 'Active'
                            WHEN ca.status = 3 THEN 'Inactive'
                            ELSE 'Rejected'
                        END AS status

                    FROM corporate_agency ca

                    INNER JOIN super_techno_enterprise ste
                        ON ca.reference_no = ste.super_techno_enterprise_id

                    INNER JOIN executive_techno_enterprise ete
                        ON ste.reference_no = ete.executive_techno_enterprise_id

                    WHERE ete.reference_no = :user_id
                    AND ca.status IN (1,3)

                    $whereDate

                    UNION ALL

                    SELECT
                        ca.id AS row_id,
                        ca.sub_franchisee_id AS id,

                        CONCAT(ca.firstname,' ',ca.lastname) AS full_name,

                        CONCAT(
                            COALESCE(ste.firstname,''),
                            ' ',
                            COALESCE(ste.lastname,'')
                        ) AS reference_name,

                        ste.super_techno_enterprise_id AS reference_id,

                        ca.contact_no,
                        ca.email,
                        ca.register_date,
                        ca.amount,

                        CASE
                            WHEN ca.status = 1 THEN 'Active'
                            WHEN ca.status = 3 THEN 'Inactive'
                            ELSE 'Rejected'
                        END AS status

                    FROM sub_franchisee ca

                    INNER JOIN super_techno_enterprise ste
                        ON ca.reference_no = ste.super_techno_enterprise_id

                    INNER JOIN executive_techno_enterprise ete
                        ON ste.reference_no = ete.executive_techno_enterprise_id

                    WHERE ete.reference_no = :user_id
                    AND ca.status IN (1,3)

                    $whereDate

                    UNION ALL

                    SELECT
                        ca.id AS row_id,
                        ca.institution_id AS id,

                        CONCAT(ca.firstname,' ',ca.lastname) AS full_name,

                        CONCAT(
                            COALESCE(ste.firstname,''),
                            ' ',
                            COALESCE(ste.lastname,'')
                        ) AS reference_name,

                        ste.executive_techno_enterprise_id AS reference_id,

                        ca.contact_no,
                        ca.email,
                        ca.register_date,
                        ca.amount,

                        CASE
                            WHEN ca.status = 1 THEN 'Active'
                            WHEN ca.status = 3 THEN 'Inactive'
                            ELSE 'Rejected'
                        END AS status

                    FROM institution ca

                    LEFT JOIN executive_techno_enterprise ste
                        ON ca.reference_no = ste.executive_techno_enterprise_id

                    WHERE ste.reference_no = :user_id
                    AND ca.status IN (1,3)

                    $whereDate

                ) x

                ORDER BY x.row_id DESC
            ";

            $fileName = 'Registered_TE_Franchise_Institution_List.xlsx';
        }

        /*
        |--------------------------------------------------------------------------
        | Institution
        |--------------------------------------------------------------------------
        */

        elseif ($type == 'i') {

            $sql = "
                SELECT *
                FROM (

                    SELECT
                        ca.id AS row_id,
                        ca.institution_id AS id,

                        CONCAT(ca.name) AS full_name,

                        CONCAT(
                            COALESCE(ste.firstname,''),
                            ' ',
                            COALESCE(ste.lastname,'')
                        ) AS reference_name,

                        ste.executive_techno_enterprise_id AS reference_id,

                        ca.contact_no,
                        ca.email,
                        ca.register_date,
                        ca.amount,

                        CASE
                            WHEN ca.status = 1 THEN 'Active'
                            WHEN ca.status = 3 THEN 'Inactive'
                            ELSE 'Rejected'
                        END AS status

                    FROM institution ca

                    LEFT JOIN executive_techno_enterprise ste
                        ON ca.reference_no = ste.executive_techno_enterprise_id

                    WHERE ste.reference_no = :user_id
                    AND ca.status IN (1,3)

                    $whereDate

                ) x

                ORDER BY x.row_id DESC
            ";

            $fileName = 'Registered_TE_Franchise_Institution_List.xlsx';
        }

        /*
        |--------------------------------------------------------------------------
        | TRAVEL CONSULTANT
        |--------------------------------------------------------------------------
        */

        elseif ($type == 'tc') {

            $sql = "
                SELECT *
                FROM (

                    SELECT
                        ta.id AS row_id,
                        ta.ca_travelagency_id AS id,
                        CONCAT(ta.firstname,' ',ta.lastname) AS full_name,

                        CONCAT(ca.firstname,' ',ca.lastname) AS reference_name,
                        ca.corporate_agency_id AS reference_id,

                        ta.contact_no,
                        ta.email,
                        ta.register_date,
                        ta.amount,

                        CASE
                            WHEN ta.status = 1 THEN 'Active'
                            WHEN ta.status = 3 THEN 'Inactive'
                            ELSE 'Rejected'
                        END AS status

                    FROM ca_travelagency ta

                    INNER JOIN corporate_agency ca
                        ON ta.reference_no = ca.corporate_agency_id

                    INNER JOIN super_techno_enterprise ste
                        ON ca.reference_no = ste.super_techno_enterprise_id

                    INNER JOIN executive_techno_enterprise ete
                        ON ste.reference_no = ete.executive_techno_enterprise_id

                    WHERE ete.reference_no = :user_id
                    AND ta.status IN (1,3)

                    $whereDate

                    UNION ALL

                    SELECT
                        ta.id AS row_id,
                        ta.ca_travelagency_id AS id,
                        CONCAT(ta.firstname,' ',ta.lastname) AS full_name,

                        CONCAT(sf.firstname,' ',sf.lastname) AS reference_name,
                        sf.sub_franchisee_id AS reference_id,

                        ta.contact_no,
                        ta.email,
                        ta.register_date,
                        ta.amount,

                        CASE
                            WHEN ta.status = 1 THEN 'Active'
                            WHEN ta.status = 3 THEN 'Inactive'
                            ELSE 'Rejected'
                        END AS status

                    FROM ca_travelagency ta

                    INNER JOIN sub_franchisee sf
                        ON ta.reference_no = sf.sub_franchisee_id

                    INNER JOIN super_techno_enterprise ste
                        ON sf.reference_no = ste.super_techno_enterprise_id

                    INNER JOIN executive_techno_enterprise ete
                        ON ste.reference_no = ete.executive_techno_enterprise_id

                    WHERE ete.reference_no = :user_id
                    AND ta.status IN (1,3)

                    $whereDate
                     UNION ALL

                    SELECT
                        ta.id AS row_id,
                        ta.institution_branch_manager_id AS id,
                        CONCAT(ta.firstname,' ',ta.lastname) AS full_name,

                        CONCAT(sf.firstname,' ',sf.lastname) AS reference_name,
                        sf.institution_id AS reference_id,

                        ta.contact_no,
                        ta.email,
                        ta.register_date,
                        ta.amount,

                        CASE
                            WHEN ta.status = 1 THEN 'Active'
                            WHEN ta.status = 3 THEN 'Inactive'
                            ELSE 'Rejected'
                        END AS status

                    FROM institution_branch_manager ta

                    INNER JOIN institution sf
                        ON ta.reference_no = sf.institution_id

                    INNER JOIN executive_techno_enterprise ete
                        ON sf.reference_no = ete.executive_techno_enterprise_id

                    WHERE ete.reference_no = :user_id
                    AND ta.status IN (1,3)

                    $whereDate

                ) x

                ORDER BY x.row_id DESC
            ";

            $fileName = 'Registered_TC_List.xlsx';
        }

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER
        |--------------------------------------------------------------------------
        */

        elseif ($type == 'cu') {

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

                    INNER JOIN corporate_agency ca
                        ON ta.reference_no = ca.corporate_agency_id

                    INNER JOIN super_techno_enterprise ste
                        ON ca.reference_no = ste.super_techno_enterprise_id

                    INNER JOIN executive_techno_enterprise ete
                        ON ste.reference_no = ete.executive_techno_enterprise_id

                    WHERE ete.reference_no = :user_id
                    AND cu.status IN (1,3)

                    $whereDate

                    UNION ALL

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

                    INNER JOIN sub_franchisee sf
                        ON ta.reference_no = sf.sub_franchisee_id

                    INNER JOIN super_techno_enterprise ste
                        ON sf.reference_no = ste.super_techno_enterprise_id

                    INNER JOIN executive_techno_enterprise ete
                        ON ste.reference_no = ete.executive_techno_enterprise_id

                    WHERE ete.reference_no = :user_id
                    AND cu.status IN (1,3)

                    $whereDate

                    UNION ALL

                    SELECT
                        cu.id AS row_id,
                        cu.ca_customer_id AS id,

                        CONCAT(cu.firstname,' ',cu.lastname) AS full_name,

                        CONCAT(ta.firstname,' ',ta.lastname) AS reference_name,
                        ta.institution_branch_manager_id AS reference_id,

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

                    INNER JOIN institution_branch_manager ta
                        ON cu.ta_reference_no = ta.institution_branch_manager_id

                    INNER JOIN institution sf
                        ON ta.reference_no = sf.institution_id

                    INNER JOIN executive_techno_enterprise ete
                        ON sf.reference_no = ete.executive_techno_enterprise_id

                    WHERE ete.reference_no = :user_id
                    AND cu.status IN (1,3)

                    $whereDate

                ) x

                ORDER BY x.row_id DESC
            ";

            $fileName = 'Registered_Customer_List.xlsx';
        }

        $stmt = $conn->prepare($sql);
        // print_r($stmt);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

        foreach (range('A', 'I') as $column) {

            $sheet->getColumnDimension($column)
                ->setAutoSize(true);
        }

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

        die($e->getMessage());
    }
?>