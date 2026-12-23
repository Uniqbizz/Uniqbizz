<?php

header("Content-Type: application/json; charset=utf-8");

require '../../../../connect.php'; // PDO $conn

try {

    // ==========================================
    // 1. VALIDATE REQUEST METHOD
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
    $cteId    = trim($postData['id'] ?? '');
    $fromDate = trim($postData['from_date'] ?? '');
    $toDate   = trim($postData['to_date'] ?? '');

    // ==========================================
    // 4. VALIDATE CTE ID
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
    // 5. SEARCH PARAMETERS
    // ==========================================

    $idSearch = $search;

    $likeSearch = '%' . $search . '%';

    // ==========================================
    // 6. CTE -> ETE -> STE -> CORPORATE AGENCY
    // ==========================================

    $sql = "
        SELECT
            te.corporate_agency_id AS teuser_id,
            te.firstname,
            te.lastname,
            te.contact_no,
            te.country_code,
            te.email,
            te.register_date,
            te.status,
            te.amount,
            te.user_type,
            te.deleted_date,

            ste.firstname AS ref_firstname,
            ste.lastname AS ref_lastname,
            ste.super_techno_enterprise_id

        FROM executive_techno_enterprise ete

        INNER JOIN super_techno_enterprise ste
            ON ste.reference_no = ete.executive_techno_enterprise_id

        INNER JOIN corporate_agency te
            ON te.reference_no = ste.super_techno_enterprise_id

        WHERE ete.reference_no = :cte_id

        AND te.status IN ('1', '3')

        AND (
            te.id = :id_search

            OR te.firstname LIKE :search_firstname

            OR te.lastname LIKE :search_lastname

            OR CONCAT(te.firstname, ' ', te.lastname) LIKE :search_fullname

            OR te.reference_no LIKE :search_reference

            OR te.registrant LIKE :search_registrant

            OR te.contact_no LIKE :search_contact

            OR te.register_date LIKE :search_register_date
        )
    ";

    // ==========================================
    // 7. DATE FILTERS
    // ==========================================

    if ($fromDate !== '' && $toDate !== '') {

        $sql .= "
            AND DATE(te.register_date) BETWEEN :from_date AND :to_date
        ";

    } elseif ($fromDate !== '') {

        $sql .= "
            AND DATE(te.register_date) >= :from_date
        ";

    } elseif ($toDate !== '') {

        $sql .= "
            AND DATE(te.register_date) <= :to_date
        ";
    }

    // ==========================================
    // 8. ORDER BY
    // ==========================================

    $sql .= "
        ORDER BY te.register_date DESC
    ";

    // ==========================================
    // 9. PREPARE QUERY
    // ==========================================

    $stmt = $conn->prepare($sql);

    // ==========================================
    // 10. BIND CTE ID
    // ==========================================

    $stmt->bindValue(':cte_id', $cteId, PDO::PARAM_STR);

    // ==========================================
    // 11. BIND SEARCH PARAMETERS
    // ==========================================

    $stmt->bindValue(':id_search', $idSearch, PDO::PARAM_STR);

    $stmt->bindValue(':search_firstname', $likeSearch, PDO::PARAM_STR);

    $stmt->bindValue(':search_lastname', $likeSearch, PDO::PARAM_STR);

    $stmt->bindValue(':search_fullname', $likeSearch, PDO::PARAM_STR);

    $stmt->bindValue(':search_reference', $likeSearch, PDO::PARAM_STR);

    $stmt->bindValue(':search_registrant', $likeSearch, PDO::PARAM_STR);

    $stmt->bindValue(':search_contact', $likeSearch, PDO::PARAM_STR);

    $stmt->bindValue(':search_register_date', $likeSearch, PDO::PARAM_STR);

    // ==========================================
    // 12. BIND DATE PARAMETERS
    // ==========================================

    if ($fromDate !== '') {

        $stmt->bindValue(':from_date', $fromDate, PDO::PARAM_STR);
    }

    if ($toDate !== '') {

        $stmt->bindValue(':to_date', $toDate, PDO::PARAM_STR);
    }

    // ==========================================
    // 13. EXECUTE QUERY
    // ==========================================

    $stmt->execute();

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ==========================================
    // 14. ADD FULL NAME
    // ==========================================

    foreach ($data as &$row) {

        $row['fullname'] = trim(
            ($row['firstname'] ?? '') . ' ' .
            ($row['lastname'] ?? '')
        );
    }

    unset($row);

    // ==========================================
    // 15. JSON RESPONSE
    // ==========================================

    echo json_encode([
        'status' => true,
        'count' => count($data),
        'data' => $data,
        'message' => count($data) > 0
            ? 'Corporate Agency records found successfully'
            : 'No matching Corporate Agency records found'
    ], JSON_PRETTY_PRINT);

} catch (PDOException $e) {

    error_log("CTE TE Search API Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => 'DB Error'
    ]);

} catch (Throwable $e) {

    error_log("CTE TE Search API Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => 'Something went wrong'
    ]);
}

?>