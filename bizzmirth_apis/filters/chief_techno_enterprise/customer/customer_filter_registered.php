<?php

header("Content-Type: application/json; charset=utf-8");
require '../../../../connect.php'; // PDO $conn

try {

    // ==========================================
    // METHOD VALIDATION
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
    // READ JSON BODY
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
    // INPUT PARAMETERS
    // ==========================================

    $search   = trim($postData['search'] ?? '');
    $cteId    = trim($postData['id'] ?? '');
    $fromDate = trim($postData['fromDate'] ?? '');
    $toDate   = trim($postData['toDate'] ?? '');

    // ==========================================
    // CTE ID VALIDATION
    // ==========================================

    if ($cteId === '') {

        http_response_code(400);

        echo json_encode([
            'status' => false,
            'message' => 'Valid CTE id is required'
        ]);

        exit;
    }

    // ==========================================
    // CHECK CTE
    // ==========================================

    $checkStmt = $conn->prepare("
        SELECT 1
        FROM chief_techno_enterprise
        WHERE chief_techno_enterprise_id = :cte_id
        LIMIT 1
    ");

    $checkStmt->bindValue(':cte_id', $cteId, PDO::PARAM_STR);
    $checkStmt->execute();

    if (!$checkStmt->fetchColumn()) {

        echo json_encode([
            'status' => true,
            'count' => 0,
            'data' => [],
            'message' => 'CTE not found'
        ]);

        exit;
    }

    // ==========================================
    // SEARCH PARAMETERS
    // ==========================================

    $idSearch = ctype_digit($search) ? (int)$search : -1;
    $likeSearch = '%' . $search . '%';

    // ==========================================
    // COMMON SEARCH FILTER
    // ==========================================

    $searchSql = '';

    if ($search !== '') {

        $searchSql = "
            AND (
                c.id = :id_search
                OR c.firstname LIKE :search_firstname
                OR c.lastname LIKE :search_lastname
                OR CONCAT(c.firstname, ' ', c.lastname) LIKE :search_fullname
                OR c.reference_no LIKE :search_reference
                OR c.registrant LIKE :search_registrant
                OR c.contact_no LIKE :search_contact
                OR c.added_on LIKE :search_added_on
            )
        ";
    }

    // ==========================================
    // DATE FILTERS
    // ==========================================

    $dateSql = '';

    if ($fromDate !== '' && $toDate !== '') {

        $dateSql = "
            AND DATE(c.added_on) BETWEEN :from_date AND :to_date
        ";

    } elseif ($fromDate !== '') {

        $dateSql = "
            AND DATE(c.added_on) >= :from_date
        ";

    } elseif ($toDate !== '') {

        $dateSql = "
            AND DATE(c.added_on) <= :to_date
        ";
    }

    // ==========================================
    // COMMON CUSTOMER FILTERS
    // ==========================================

    $filters = "
        AND c.status IN ('1', '3')
        $searchSql
        $dateSql
    ";

    // ==========================================
    // BOTH CUSTOMER HIERARCHIES
    // ==========================================

    $sql = "

        /* ======================================
           PATH 1:
           CTE -> ETE -> INSTITUTION -> IBR -> CU
        ====================================== */

        SELECT
            c.id,
            c.ca_customer_id,
            c.firstname,
            c.lastname,
            c.contact_no,
            c.country_code,
            c.email,
            c.register_date,
            c.status,
            c.paid_amount AS amount,

            CONCAT(
                c.customer_type,
                ' / ',
                CASE
                    WHEN c.comp_chek = '1' THEN 'Complementary'
                    WHEN c.comp_chek = '2' THEN 'Non Complementary'
                    ELSE '-'
                END
            ) AS type,

            c.deleted_date,

            ibr.institution_branch_manager_id,
            ibr.firstname AS ref_firstname,
            ibr.lastname AS ref_lastname,

            'IBR' AS ref_type

        FROM executive_techno_enterprise ete

        INNER JOIN institution i
            ON i.reference_no = ete.executive_techno_enterprise_id

        INNER JOIN institution_branch_manager ibr
            ON ibr.reference_no = i.institution_id

        INNER JOIN ca_customer c
            ON c.ta_reference_no = ibr.institution_branch_manager_id

        WHERE ete.reference_no = :cte_id_1

        $filters

        UNION

        /* ======================================
           PATH 2:
           CTE -> ETE -> STE -> TE -> TC -> CU
        ====================================== */

        SELECT
            c.id,
            c.ca_customer_id,
            c.firstname,
            c.lastname,
            c.contact_no,
            c.country_code,
            c.email,
            c.register_date,
            c.status,
            c.paid_amount AS amount,

            CONCAT(
                c.customer_type,
                ' / ',
                CASE
                    WHEN c.comp_chek = '1' THEN 'Complementary'
                    WHEN c.comp_chek = '2' THEN 'Non Complementary'
                    ELSE '-'
                END
            ) AS type,

            c.deleted_date,

            tc.technological_consultant_id AS institution_branch_manager_id,
            tc.firstname AS ref_firstname,
            tc.lastname AS ref_lastname,

            'TC' AS ref_type

        FROM executive_techno_enterprise ete

        INNER JOIN super_techno_enterprise ste
            ON ste.reference_no = ete.executive_techno_enterprise_id

        INNER JOIN techno_enterprise te
            ON te.reference_no = ste.super_techno_enterprise_id

        INNER JOIN techno_consultant tc
            ON tc.reference_no = te.technological_enterprise_id

        INNER JOIN ca_customer c
            ON c.ta_reference_no = tc.technological_consultant_id

        WHERE ete.reference_no = :cte_id_2

        $filters

        ORDER BY register_date DESC
    ";

    // ==========================================
    // PREPARE QUERY
    // ==========================================

    $stmt = $conn->prepare($sql);

    // ==========================================
    // BIND CTE IDs
    // ==========================================

    $stmt->bindValue(':cte_id_1', $cteId, PDO::PARAM_STR);
    $stmt->bindValue(':cte_id_2', $cteId, PDO::PARAM_STR);

    // ==========================================
    // BIND SEARCH PARAMETERS
    // ==========================================

    if ($search !== '') {

        $stmt->bindValue(':id_search', $idSearch, PDO::PARAM_INT);

        $stmt->bindValue(':search_firstname', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':search_lastname', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':search_fullname', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':search_reference', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':search_registrant', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':search_contact', $likeSearch, PDO::PARAM_STR);
        $stmt->bindValue(':search_added_on', $likeSearch, PDO::PARAM_STR);
    }

    // ==========================================
    // BIND DATE PARAMETERS
    // ==========================================

    if ($fromDate !== '') {
        $stmt->bindValue(':from_date', $fromDate, PDO::PARAM_STR);
    }

    if ($toDate !== '') {
        $stmt->bindValue(':to_date', $toDate, PDO::PARAM_STR);
    }

    // ==========================================
    // EXECUTE QUERY
    // ==========================================

    $stmt->execute();

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ==========================================
    // ADD FULL NAME
    // ==========================================

    foreach ($data as &$row) {

        $row['fullname'] = trim(
            ($row['firstname'] ?? '') . ' ' .
            ($row['lastname'] ?? '')
        );
    }

    unset($row);

    // ==========================================
    // SUCCESS RESPONSE
    // ==========================================

    echo json_encode([
        'status' => true,
        'count' => count($data),
        'data' => $data,
        'message' => count($data) > 0
            ? 'Customer records found'
            : 'No matching customers found'
    ], JSON_PRETTY_PRINT);

} catch (PDOException $e) {

    error_log("CTE Customer Search API Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => 'DB Error'
    ]);

} catch (Throwable $e) {

    error_log("CTE Customer Search API Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => 'Something went wrong'
    ]);
}

?>