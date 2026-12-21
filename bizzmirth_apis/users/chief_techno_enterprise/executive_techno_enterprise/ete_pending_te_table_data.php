<?php

require '../../../../connect.php';

header('Content-Type: application/json; charset=UTF-8');

try {

    // Read JSON payload
    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        throw new Exception('Invalid JSON payload.');
    }

    // Get user_id from JSON
    $user_id = trim($input['user_id'] ?? '');

    if (empty($user_id)) {
        throw new Exception('User ID is required.');
    }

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
            ste.chief_techno_enterprise_id,
            'executive_techno_enterprise' AS source_table

        FROM executive_techno_enterprise ca

        INNER JOIN chief_techno_enterprise ste
            ON ca.reference_no = ste.chief_techno_enterprise_id

        WHERE ca.reference_no = :user_id
          AND ca.status IN (0, 2, 4)
          AND ste.status = 1

        ORDER BY ca.id DESC
    ");

    $sql->execute([
        ':user_id' => $user_id
    ]);

    $data = $sql->fetchAll(PDO::FETCH_ASSOC);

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