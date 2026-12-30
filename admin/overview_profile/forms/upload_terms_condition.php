<?php

require '../../connect.php';

header('Content-Type: application/json');

try {

    /*
    |--------------------------------------------------------------------------
    | 1. GET POST DATA
    |--------------------------------------------------------------------------
    */

    $cust_id = isset($_POST['cust_id'])
        ? trim($_POST['cust_id'])
        : '';

    $terms_condition_img = isset($_POST['termsAndConditionImg'])
        ? trim($_POST['termsAndConditionImg'])
        : '';

    $file_type = isset($_POST['file_type'])
        ? strtolower(trim($_POST['file_type']))
        : '';

    // Reason for updating Terms & Conditions
    $title = isset($_POST['update_reason'])
        ? trim($_POST['update_reason'])
        : '';
    if (strlen($title) > 200) {

        echo json_encode([
            'status' => false,
            'message' => 'Reason cannot exceed 200 characters.'
        ]);

        exit;
    }
    if ($cust_id === '' || $terms_condition_img === '' || $file_type === '' || $title === '') {

        echo json_encode([
            'status' => false,
            'message' => 'Customer ID, Terms & Conditions file, file type and reason are required.'
        ]);
        exit;
    }

    if (!in_array($file_type, ['pdf', 'image'], true)) {

        echo json_encode([
            'status' => false,
            'message' => 'Invalid file type.'
        ]);
        exit;
    }

    if (strlen($title) > 999) {

        echo json_encode([
            'status' => false,
            'message' => 'Reason cannot exceed 999 characters.'
        ]);
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | 2. START TRANSACTION
    |--------------------------------------------------------------------------
    */

    $conn->beginTransaction();

    /*
    |--------------------------------------------------------------------------
    | 3. DEACTIVATE PREVIOUS ACTIVE RECORDS
    |--------------------------------------------------------------------------
    */

    $updatePrevious = $conn->prepare("
        UPDATE user_terms_condition
        SET
            status = 2,
            deleted_date = NOW()
        WHERE user_id = :user_id
          AND status = 1
    ");

    $updatePrevious->execute([
        ':user_id' => $cust_id
    ]);

    /*
    |--------------------------------------------------------------------------
    | 4. INSERT NEW TERMS AND CONDITIONS
    |--------------------------------------------------------------------------
    */

    $insertTerms = $conn->prepare("
        INSERT INTO user_terms_condition
        (
            user_id,
            name,
            file_type,
            title,
            created_date,
            status
        )
        VALUES
        (
            :user_id,
            :name,
            :file_type,
            :title,
            NOW(),
            1
        )
    ");

    $insertTerms->execute([

        ':user_id' => $cust_id,

        ':name' => $terms_condition_img,

        ':file_type' => $file_type,

        ':title' => $title

    ]);

    $lastId = $conn->lastInsertId();

    /*
    |--------------------------------------------------------------------------
    | 5. COMMIT TRANSACTION
    |--------------------------------------------------------------------------
    */

    $conn->commit();

    echo json_encode([
        'status' => true,
        'message' => 'Terms & Conditions updated successfully.',
        'data' => [
            'id' => $lastId,
            'user_id' => $cust_id,
            'name' => $terms_condition_img,
            'file_type' => $file_type,
            'title' => $title,
            'status' => 1
        ]
    ]);

} catch (Exception $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => $e->getMessage()
    ]);

}
?>