<?php

header("Content-Type: application/json; charset=utf-8");

require '../../../../connect.php'; // PDO $conn

try {

    // ==========================================
    // 1. METHOD VALIDATION
    // ==========================================

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        http_response_code(405);

        echo json_encode([
            'status' => false,
            'message' => 'Method not allowed'
        ]);

        exit;
    }

    // ==========================================
    // 2. READ JSON INPUT
    // ==========================================

    $postData = json_decode(file_get_contents('php://input'), true);

    if (!is_array($postData)) {

        http_response_code(400);

        echo json_encode([
            'status' => false,
            'message' => 'Invalid JSON body'
        ]);

        exit;
    }

    // ==========================================
    // 3. INPUT PARAMETERS
    // ==========================================

    $search   = trim($postData['search'] ?? '');
    $eteId    = trim($postData['id'] ?? '');
    $fromDate = trim($postData['fromDate'] ?? '');
    $toDate   = trim($postData['toDate'] ?? '');

    // ==========================================
    // 4. VALIDATE ETE ID
    // ==========================================

    if ($eteId === '') {

        http_response_code(400);

        echo json_encode([
            'status' => false,
            'message' => 'ETE ID is required'
        ]);

        exit;
    }
    // Validate user
    $checkStmt = $conn->prepare("
        SELECT 1 
        FROM executive_techno_enterprise 
        WHERE executive_techno_enterprise_id = :user_ref 
        LIMIT 1
    ");
    $checkStmt->execute([':user_ref' => $eteId]);

    if (!$checkStmt->fetchColumn()) {
        echo json_encode([
            "status" => false,
            "message" => "ETE id invalid"
        ]);
        exit;
    }

    // ==========================================
    // 5. SEARCH PARAMETERS
    // ==========================================

    $idSearch = $search;

    $likeSearch = '%' . $search . '%';

    // ==========================================
    // 6. TC QUERY
    // ETE -> STE -> TE -> TC
    // ==========================================

    $tcSql = "
        SELECT
            t.id,
            t.ca_travelagency_id AS record_id,
            t.firstname,
            t.lastname,
            t.contact_no,
            t.country_code,
            t.email,
            t.register_date,
            t.status,
            t.amount,
            t.deleted_date,

            te.corporate_agency_id AS reference_id,
            te.firstname AS ref_firstname,
            te.lastname AS ref_lastname,

            'TE' AS ref_type

        FROM super_techno_enterprise ste

        INNER JOIN corporate_agency te
            ON te.reference_no = ste.super_techno_enterprise_id

        INNER JOIN ca_travelagency t
            ON t.reference_no = te.corporate_agency_id

        WHERE ste.reference_no = :ete_id_tc

        AND t.status IN ('1', '3')
    ";

    // ==========================================
    // 7. IBR QUERY
    // ETE -> INSTITUTION -> IBR
    // ==========================================

    $ibrSql = "
        SELECT
            ibr.id,
            ibr.institution_branch_manager_id AS record_id,
            ibr.firstname,
            ibr.lastname,
            ibr.contact_no,
            ibr.country_code,
            ibr.email,
            ibr.register_date,
            ibr.status,
            ibr.amount,
            ibr.deleted_date,

            i.institution_id AS reference_id,
            i.name AS ref_firstname,
            '' AS ref_lastname,

            'IBR' AS ref_type

        FROM institution i

        INNER JOIN institution_branch_manager ibr
            ON ibr.reference_no = i.institution_id

        WHERE i.reference_no = :ete_id_ibr

        AND ibr.status IN ('1', '3')
    ";

    // ==========================================
    // 8. OPTIONAL SEARCH FILTER
    // ==========================================

    if ($search !== '') {

        // TC SEARCH

        $tcSql .= "
            AND (
                t.ca_travelagency_id = :tc_id_search

                OR t.firstname LIKE :tc_firstname

                OR t.lastname LIKE :tc_lastname

                OR CONCAT(t.firstname, ' ', t.lastname) LIKE :tc_fullname

                OR t.reference_no LIKE :tc_reference

                OR t.registrant LIKE :tc_registrant

                OR t.contact_no LIKE :tc_contact

                OR t.register_date LIKE :tc_added_on
            )
        ";

        // IBR SEARCH

        $ibrSql .= "
            AND (
                ibr.institution_branch_manager_id = :ibr_id_search

                OR ibr.firstname LIKE :ibr_firstname

                OR ibr.lastname LIKE :ibr_lastname

                OR CONCAT(ibr.firstname, ' ', ibr.lastname) LIKE :ibr_fullname

                OR ibr.reference_no LIKE :ibr_reference

                OR ibr.contact_no LIKE :ibr_contact

                OR ibr.register_date LIKE :ibr_added_on
            )
        ";
    }

    // ==========================================
    // 9. OPTIONAL DATE FILTER
    // ==========================================

    if ($fromDate !== '' && $toDate !== '') {

        $tcSql .= "
            AND DATE(t.register_date) BETWEEN :tc_from_date AND :tc_to_date
        ";

        $ibrSql .= "
            AND DATE(ibr.register_date) BETWEEN :ibr_from_date AND :ibr_to_date
        ";

    } elseif ($fromDate !== '') {

        $tcSql .= "
            AND DATE(t.register_date) >= :tc_from_date
        ";

        $ibrSql .= "
            AND DATE(ibr.register_date) >= :ibr_from_date
        ";

    } elseif ($toDate !== '') {

        $tcSql .= "
            AND DATE(t.register_date) <= :tc_to_date
        ";

        $ibrSql .= "
            AND DATE(ibr.register_date) <= :ibr_to_date
        ";
    }

    // ==========================================
    // 10. COMBINE TC AND IBR
    // ==========================================

    $sql = "
        SELECT *
        FROM (

            $tcSql

            UNION ALL

            $ibrSql

        ) AS combined_records

        ORDER BY register_date DESC
    ";
    // ==========================================
    // 11. PREPARE QUERY
    // ==========================================

    $stmt = $conn->prepare($sql);

    // ==========================================
    // 12. BIND ETE IDS
    // ==========================================

    $stmt->bindValue(':ete_id_tc', $eteId, PDO::PARAM_STR);

    $stmt->bindValue(':ete_id_ibr', $eteId, PDO::PARAM_STR);

    // ==========================================
    // 13. BIND SEARCH PARAMETERS
    // ==========================================

    if ($search !== '') {

        // TC SEARCH PARAMETERS

        $stmt->bindValue(':tc_id_search', $idSearch, PDO::PARAM_STR);
        $stmt->bindValue(':tc_firstname', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':tc_lastname', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':tc_fullname', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':tc_reference', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':tc_registrant', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':tc_contact', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':tc_added_on', $likeSearch, PDO::PARAM_STR);

        // IBR SEARCH PARAMETERS

        $stmt->bindValue(':ibr_id_search', $idSearch, PDO::PARAM_STR);
        $stmt->bindValue(':ibr_firstname', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':ibr_lastname', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':ibr_fullname', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':ibr_reference', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':ibr_contact', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':ibr_added_on', $likeSearch, PDO::PARAM_STR);
    }

    // ==========================================
    // 14. BIND DATE PARAMETERS
    // ==========================================

    if ($fromDate !== '') {

        $stmt->bindValue(':tc_from_date', $fromDate, PDO::PARAM_STR);

        $stmt->bindValue(':ibr_from_date', $fromDate, PDO::PARAM_STR);
    }

    if ($toDate !== '') {

        $stmt->bindValue(':tc_to_date', $toDate, PDO::PARAM_STR);

        $stmt->bindValue(':ibr_to_date', $toDate, PDO::PARAM_STR);
    }

    // ==========================================
    // 15. EXECUTE QUERY
    // ==========================================

    $stmt->execute();

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ==========================================
    // 16. ADD FULL NAME
    // ==========================================

    foreach ($data as &$row) {

        $row['fullname'] = trim(
            ($row['firstname'] ?? '') . ' ' .
            ($row['lastname'] ?? '')
        );
    }

    unset($row);

    // ==========================================
    // 17. RESPONSE
    // ==========================================

    echo json_encode([
        'status' => true,
        'count' => count($data),
        'data' => $data,
        'message' => count($data) > 0
            ? 'TC and IBR records fetched successfully'
            : 'No TC or IBR records found'
    ], JSON_PRETTY_PRINT);

} catch (PDOException $e) {

    error_log('ETE TC and IBR API Error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => 'Database error'
    ]);

} catch (Throwable $e) {

    error_log('ETE TC and IBR API Error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => 'Something went wrong'
    ]);
}

?>