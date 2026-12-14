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
    $file_type = isset($_POST['termsAndConditionImg'])
        ? trim($_POST['termsAndConditionImg'])
        : '';

    if ($cust_id === '' || $terms_condition_img === '' || $file_type == '') {

        echo json_encode([
            'status' => false,
            'message' => 'Customer ID and Terms , Conditions file & File Type are required.'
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
    | 3. UPDATE PREVIOUS ACTIVE RECORD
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
            created_date,
            status
        )

        VALUES
        (
            :user_id,
            :name,
            :file_type,
            NOW(),
            1
        )

    ");

    $insertTerms->execute([

        ':user_id' => $cust_id,

        ':name' => $terms_condition_img,

        ':file_type' => 'pdf'

    ]);


    /*
    |--------------------------------------------------------------------------
    | 7. COMMIT TRANSACTION
    |--------------------------------------------------------------------------
    */

    $conn->commit();


    echo json_encode([

        'status' => true,

        'message' => 'Terms & Conditions uploaded successfully.',

        'data' => [
            'id' => $conn->lastInsertId(),
            'user_id' => $cust_id,
            'name' => $terms_condition_img,
            'file_type' => $file_type,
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
