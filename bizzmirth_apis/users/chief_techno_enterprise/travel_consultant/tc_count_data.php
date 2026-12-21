<?php

require '../../../../connect.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status" => false,
        "message" => "Invalid request method.",
        "data" => []
    ]);
    exit;
}

try {

    // ==========================================
    // 1. JSON INPUT VALIDATION
    // ==========================================

    $json = file_get_contents("php://input");
    $requestData = json_decode($json, true);

    if (!is_array($requestData)) {
        throw new Exception("Invalid JSON data.");
    }

    if (
        !isset($requestData['user_id']) ||
        !is_string($requestData['user_id']) ||
        trim($requestData['user_id']) === ''
    ) {
        throw new Exception("User ID is required.");
    }

    $userId = trim($requestData['user_id']);

    // ==========================================
    // 2. FETCH TC COUNTS
    // ==========================================

    $sql = "

        SELECT

            COALESCE(SUM(pending_count), 0) AS pending_count,
            COALESCE(SUM(registered_count), 0) AS registered_count,
            COALESCE(SUM(total_count), 0) AS total_count

        FROM (

            -- ==================================
            -- TRAVEL AGENCY
            -- ==================================

            SELECT

                COUNT(
                    CASE
                        WHEN ta.status IN (0, 2, 4) THEN 1
                    END
                ) AS pending_count,

                COUNT(
                    CASE
                        WHEN ta.status IN (1, 3) THEN 1
                    END
                ) AS registered_count,

                COUNT(*) AS total_count

            FROM ca_travelagency ta

            INNER JOIN corporate_agency ca
                ON ta.reference_no = ca.corporate_agency_id

            INNER JOIN super_techno_enterprise ste
                ON ca.reference_no = ste.super_techno_enterprise_id

            INNER JOIN executive_techno_enterprise ete
                ON ste.reference_no = ete.executive_techno_enterprise_id

            WHERE ete.reference_no = :user_id_1

            UNION ALL

            -- ==================================
            -- INSTITUTION BRANCH MANAGER
            -- ==================================

            SELECT

                COUNT(
                    CASE
                        WHEN ibm.status IN (0, 2, 4) THEN 1
                    END
                ) AS pending_count,

                COUNT(
                    CASE
                        WHEN ibm.status IN (1, 3) THEN 1
                    END
                ) AS registered_count,

                COUNT(*) AS total_count

            FROM institution_branch_manager ibm

            INNER JOIN institution i
                ON ibm.reference_no = i.institution_id

            INNER JOIN executive_techno_enterprise ete
                ON i.reference_no = ete.executive_techno_enterprise_id

            WHERE ete.reference_no = :user_id_2

        ) AS combined_counts

    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':user_id_1' => $userId,
        ':user_id_2' => $userId
    ]);

    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    // ==========================================
    // 3. JSON RESPONSE
    // ==========================================

    echo json_encode([
        'status' => true,
        'message' => 'TC counts fetched successfully',
        'data' => [
            'pending_count' => (int) ($data['pending_count'] ?? 0),
            'registered_count' => (int) ($data['registered_count'] ?? 0),
            'total_count' => (int) ($data['total_count'] ?? 0)
        ]
    ]);

} catch (PDOException $e) {

    error_log('TC Count API PDO Error: ' . $e->getMessage());

    echo json_encode([
        'status' => false,
        'message' => 'Database error occurred.',
        'data' => []
    ]);

} catch (Exception $e) {

    echo json_encode([
        'status' => false,
        'message' => $e->getMessage(),
        'data' => []
    ]);
}

exit;

?>