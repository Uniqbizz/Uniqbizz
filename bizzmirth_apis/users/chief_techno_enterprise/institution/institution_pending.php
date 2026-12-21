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
            i.id,
            i.name AS firstname,
            '' AS lastname,
            i.contact_no,
            i.email,
            i.added_on,
            i.status,
            i.user_type,
            'I' AS userTypeStr,

            bm.firstname AS ref_firstname,
            bm.lastname AS ref_lastname,
            bm.executive_techno_enterprise_id AS ref_id,

            'institution' AS source_table

        FROM institution i

        INNER JOIN executive_techno_enterprise bm
            ON i.reference_no = bm.executive_techno_enterprise_id

        INNER JOIN chief_techno_enterprise e
            ON bm.reference_no = e.chief_techno_enterprise_id

        WHERE e.chief_techno_enterprise_id = :user_id
        AND i.status IN (0,2,4)
        AND bm.status = 1
        AND e.status = 1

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
//     ste.executive_techno_enterprise_id,
//
//     'sub_franchisee' AS source_table
//
// FROM sub_franchisee sf
//
// INNER JOIN executive_techno_enterprise ste
//     ON sf.reference_no = ste.executive_techno_enterprise_id
//
// WHERE sf.reference_no = :user_id
// AND sf.status IN (0,2,4)

?>
