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
    | FETCH DATA
    |--------------------------------------------------------------------------
    */

    $sql = $conn->prepare("
        SELECT
            ca.id,
            ca.firstname,
            ca.lastname,
            ca.contact_no,
            ca.email,
            ca.added_on AS register_date,
            ca.status,
            ca.user_type,
            'STE' AS userTypeStr,
            DATE_FORMAT(ca.deleted_date, '%d %b %Y') AS deleted_date,
            ste.firstname AS ref_firstname,
            ste.lastname AS ref_lastname,
            ste.executive_techno_enterprise_id,

            'super_techno_enterprise' AS source_table

        FROM super_techno_enterprise ca

        INNER JOIN executive_techno_enterprise ste
            ON ca.reference_no = ste.executive_techno_enterprise_id

        WHERE ste.reference_no = :user_id
        AND ca.status IN (0,2,4)
        AND ste.status IN (1)

        ORDER BY id DESC;
    ");

    $sql->execute([
        ':user_id' => $userId
    ]);

    $data = $sql->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => true,
        'message' => 'Data fetched successfully',
        'data' => $data
    ]);

} catch (PDOException $e) {

    echo json_encode([
        'status' => false,
        'message' => $e->getMessage(),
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

/*
|--------------------------------------------------------------------------
| UNION ALL - SUB FRANCHISEE (UNCHANGED / INACTIVE)
|--------------------------------------------------------------------------
*/

// UNION ALL

// SELECT
//     sf.id,
//     sf.firstname,
//     sf.lastname,
//     sf.contact_no,
//     sf.email,
//     sf.added_on,
//     sf.status,
//     sf.user_type,
//     'SF' AS userTypeStr,
//
//     ste.firstname AS ref_firstname,
//     ste.lastname AS ref_lastname,
//     ste.super_techno_enterprise_id,
//
//     'sub_franchisee' AS source_table
//
// FROM sub_franchisee sf
//
// INNER JOIN super_techno_enterprise ste
//     ON sf.reference_no = ste.super_techno_enterprise_id
//
// WHERE sf.reference_no = :user_id
// AND sf.status IN (0,2,4)

?>
