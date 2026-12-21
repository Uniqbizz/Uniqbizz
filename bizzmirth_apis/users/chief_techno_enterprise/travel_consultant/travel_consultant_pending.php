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

    /*
    |--------------------------------------------------------------------------
    | JSON INPUT VALIDATION
    |--------------------------------------------------------------------------
    */

    $json = file_get_contents("php://input");
    $requestData = json_decode($json, true);

    if (!$requestData || !is_array($requestData)) {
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

    /*
    |--------------------------------------------------------------------------
    | FETCH TC DATA
    |--------------------------------------------------------------------------
    */

    $sql = $conn->prepare("
        SELECT *
        FROM (

            SELECT
                ta.id,
                ta.ca_travelagency_id AS ca_travelagency_id,
                ta.firstname,
                ta.lastname,
                ta.contact_no,
                ta.email,
                ta.added_on AS register_date,
                ta.status,
                ta.user_type,
                DATE_FORMAT(ta.deleted_date, '%d %b %Y') AS deleted_date,
                ca.corporate_agency_id AS reference_id,
                ca.firstname AS ref_firstname,
                ca.lastname AS ref_lastname

            FROM ca_travelagency ta

            INNER JOIN corporate_agency ca
                ON ta.reference_no = ca.corporate_agency_id

            INNER JOIN super_techno_enterprise ste
                ON ca.reference_no = ste.super_techno_enterprise_id

            INNER JOIN executive_techno_enterprise ete
                ON ste.reference_no = ete.executive_techno_enterprise_id

            WHERE ete.reference_no = :user_id
            AND ta.status IN (0,4,2)
            AND ca.status IN (1,3)
            AND ste.status IN (1,3)
            AND ete.status IN (1,3)

            UNION ALL

            SELECT
                ta.id,
                ta.institution_branch_manager_id AS ca_travelagency_id,
                ta.firstname,
                ta.lastname,
                ta.contact_no,
                ta.email,
                ta.added_on AS register_date,
                ta.status,
                ta.user_type,
                DATE_FORMAT(ta.deleted_date, '%d %b %Y') AS deleted_date,
                ca.institution_id AS reference_id,
                ca.name AS ref_firstname,
                '' AS ref_lastname

            FROM institution_branch_manager ta

            INNER JOIN institution ca
                ON ta.reference_no = ca.institution_id

            INNER JOIN executive_techno_enterprise ete
                ON ca.reference_no = ete.executive_techno_enterprise_id

            WHERE ete.reference_no = :user_id
            AND ta.status IN (0,4,2)
            AND ca.status IN (1,3)
            AND ete.status IN (1,3)

        ) AS combined

        ORDER BY id DESC
    ");

    $sql->execute([
        ':user_id' => $userId
    ]);

    $data = $sql->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status'  => true,
        'message' => 'TC data fetched successfully',
        'data'    => $data
    ]);

} catch (PDOException $e) {

    echo json_encode([
        'status'  => false,
        'message' => $e->getMessage(),
        'data'    => []
    ]);

} catch (Exception $e) {

    echo json_encode([
        'status'  => false,
        'message' => $e->getMessage(),
        'data'    => []
    ]);

}

exit;

/*
|--------------------------------------------------------------------------
| UNION ALL - SUB FRANCHISEE (UNCHANGED / INACTIVE)
|--------------------------------------------------------------------------
*/

// UNION ALL

// SELECT
//     ta.id,
//     ta.ca_travelagency_id,
//     ta.firstname,
//     ta.lastname,
//     ta.contact_no,
//     ta.email,
//     ta.added_on,
//     ta.status,
//
//     ca.sub_franchisee_id AS reference_id,
//     ca.firstname AS ref_firstname,
//     ca.lastname AS ref_lastname
//
// FROM ca_travelagency ta
//
// INNER JOIN sub_franchisee ca
//     ON ta.reference_no = ca.sub_franchisee_id
//
// WHERE ca.reference_no = :user_id
// AND ta.status IN (0,2,4)

?>
