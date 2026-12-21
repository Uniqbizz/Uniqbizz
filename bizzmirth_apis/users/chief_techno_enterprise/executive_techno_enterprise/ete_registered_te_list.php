<?php

require '../../../../connect.php';

header('Content-Type: application/json; charset=UTF-8');

try {

    // Read JSON payload
    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        throw new Exception('Invalid JSON payload.');
    }

    $user_id    = trim($input['user_id'] ?? '');

    $params = [
        ':user_id' => $user_id
    ];

    $sql = "
        SELECT
            ca.executive_techno_enterprise_id AS teuser_id,
            ca.firstname,
            ca.lastname,
            ca.contact_no,
            ca.email,
            ca.register_date,
            ca.status,
            ca.user_type,
            DATE_FORMAT(ca.deleted_date, '%d %b %Y') AS deleted_date,

            ste.firstname AS ref_firstname,
            ste.lastname AS ref_lastname,
            ste.chief_techno_enterprise_id

        FROM executive_techno_enterprise ca

        INNER JOIN chief_techno_enterprise ste
            ON ca.reference_no = ste.chief_techno_enterprise_id

        WHERE ca.reference_no = :user_id
          AND ca.status IN (1, 3)

        ORDER BY ca.register_date DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status'  => true,
        'message' => 'Data fetched successfully',
        'data'    => $data
    ]);

} catch (Exception $e) {

    echo json_encode([
        'status'  => false,
        'message' => $e->getMessage(),
        'data'    => []
    ]);
}

exit;
?>