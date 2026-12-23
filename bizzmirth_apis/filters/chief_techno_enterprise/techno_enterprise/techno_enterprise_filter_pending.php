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
    // 2. GET JSON POST DATA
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

    $idSearch = ctype_digit($search) ? (int)$search : -1;

    $likeSearch = '%' . $search . '%';

    // ==========================================
    // 6. CTE -> ETE -> STE -> CORPORATE AGENCY
    // ==========================================

    $sql = "
        SELECT
            te.id,
            te.firstname,
            te.lastname,
            te.contact_no,
            te.country_code,
            te.email,
            te.added_on,
            te.status,
            te.user_type,

            'te' AS user_type_str,

            te.deleted_date,

            ste.firstname AS ref_firstname,
            ste.lastname AS ref_lastname,
            ste.super_techno_enterprise_id,

            'corporate_agency' AS source_table

        FROM executive_techno_enterprise ete

        INNER JOIN super_techno_enterprise ste
            ON ste.reference_no = ete.executive_techno_enterprise_id

        INNER JOIN corporate_agency te
            ON te.reference_no = ste.super_techno_enterprise_id

        WHERE ete.reference_no = :cte_id

        AND te.status IN ('0', '2', '4')
    ";

    // ==========================================
    // 7. OPTIONAL SEARCH FILTER
    // ==========================================

    if ($search !== '') {

        $sql .= "
            AND (
                te.id = :id_search

                OR te.firstname LIKE :search_firstname

                OR te.lastname LIKE :search_lastname

                OR CONCAT(te.firstname, ' ', te.lastname) LIKE :search_fullname

                OR te.reference_no LIKE :search_reference

                OR te.registrant LIKE :search_registrant

                OR te.contact_no LIKE :search_contact

                OR te.added_on LIKE :search_added_on
            )
        ";
    }

    // ==========================================
    // 8. OPTIONAL DATE FILTERS
    // ==========================================

    if ($fromDate !== '' && $toDate !== '') {

        $sql .= "
            AND DATE(te.added_on) BETWEEN :from_date AND :to_date
        ";

    } elseif ($fromDate !== '') {

        $sql .= "
            AND DATE(te.added_on) >= :from_date
        ";

    } elseif ($toDate !== '') {

        $sql .= "
            AND DATE(te.added_on) <= :to_date
        ";
    }

    // ==========================================
    // 9. ORDER BY
    // ==========================================

    $sql .= "
        ORDER BY te.added_on DESC
    ";

    // ==========================================
    // 10. PREPARE QUERY
    // ==========================================

    $stmt = $conn->prepare($sql);

    // ==========================================
    // 11. BIND CTE ID
    // ==========================================

    $stmt->bindValue(':cte_id', $cteId, PDO::PARAM_STR);

    // ==========================================
    // 12. BIND SEARCH PARAMETERS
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
    // 13. BIND DATE PARAMETERS
    // ==========================================

    if ($fromDate !== '') {

        $stmt->bindValue(':from_date', $fromDate, PDO::PARAM_STR);
    }

    if ($toDate !== '') {

        $stmt->bindValue(':to_date', $toDate, PDO::PARAM_STR);
    }

    // ==========================================
    // 14. EXECUTE QUERY
    // ==========================================

    $stmt->execute();

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ==========================================
    // 15. ADD FULL NAME
    // ==========================================

    foreach ($data as &$row) {

        $row['fullname'] = trim(
            ($row['firstname'] ?? '') . ' ' .
            ($row['lastname'] ?? '')
        );
    }

    unset($row);

    // ==========================================
    // 16. JSON RESPONSE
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

    error_log("CTE to ETE to STE to TE Search API Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => 'DB Error'
    ]);

} catch (Throwable $e) {

    error_log("CTE to ETE to STE to TE Search API Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => 'Something went wrong'
    ]);
}

?>