<?php

/*
|--------------------------------------------------------------------------
| Institution Edit API
| Updated by SV on 04-12-2026
| Accepts JSON / POST request
|--------------------------------------------------------------------------
*/

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require '../../../../connect.php';

/*
|--------------------------------------------------------------------------
| JSON RESPONSE HELPER
|--------------------------------------------------------------------------
*/

function sendResponse($success, $message, $data = null, $httpCode = 200)
{
    http_response_code($httpCode);

    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data'    => $data
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| 1. REQUEST METHOD VALIDATION
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Only POST method is allowed.', null, 405);
}

try {

    /*
    |--------------------------------------------------------------------------
    | 2. GET INPUT DATA
    |--------------------------------------------------------------------------
    */

    $json = file_get_contents('php://input');

    $input = json_decode($json, true);

    if (!is_array($input)) {
        $input = $_POST;
    }

    if (!is_array($input) || empty($input)) {
        throw new Exception('Invalid or empty request data.');
    }

    /*
    |--------------------------------------------------------------------------
    | 3. FETCH INPUT VALUES
    |--------------------------------------------------------------------------
    */

    $id = trim((string)($input['id'] ?? ''));

    $actionType = trim($input['action_type'] ?? '');

    // Logged-in user details
    $refid = trim($input['userId'] ?? '');

    $identifier_id = $id;

    /*
    |--------------------------------------------------------------------------
    | 4. IDENTIFY INSTITUTION ID COLUMN
    |--------------------------------------------------------------------------
    */

    // Preserve existing identification logic.
    // TE, F and I prefixes use institution_id.
    // Other IDs use id.

    $identifier_column = preg_match('/^(I)/i', $id)
        ? 'institution_id'
        : 'id';

    /*
    |--------------------------------------------------------------------------
    | 5. FETCH INSTITUTION DETAILS
    |--------------------------------------------------------------------------
    */

    $name = trim($input['name'] ?? '');

    $email = trim($input['email'] ?? '');

    $number_branch = $input['number_branch'] ?? '';

    $institution_type_value = $input['institution_type_value'] ?? '';

    $incorporation_date = trim($input['incorporation_date'] ?? '');

    $country_code = $input['country_code'] ?? '';

    $phone = $input['phone'] ?? '';

    $institution_pan = $input['institution_pan'] ?? '';

    // Address details
    $country = $input['country'] ?? '';

    $state = $input['state'] ?? '';

    $city = $input['city'] ?? '';

    $pincode = $input['pincode'] ?? '';

    $address = $input['address'] ?? '';

    // Bank details
    $account_name = $input['account_name'] ?? '';

    $account_number = $input['account_number'] ?? '';

    $ifsc_code = $input['ifsc_code'] ?? '';

    $branch_name = $input['branch_name'] ?? '';

    // Payment details
    $amount = $input['amount'] ?? 0;

    $paymentMode = $input['paymentMode'] ?? '';

    $chequeNo = $input['chequeNo'] ?? '';

    $chequeDate = $input['chequeDate'] ?? '';

    $bankName = $input['bankName'] ?? '';

    $transactionNo = $input['transactionNo'] ?? '';

    $payment_proof = $input['payment_proof'] ?? '';

    // Document details
    $certificate_of_incorporation =
        $input['certificate_of_incorporation'] ?? '';

    $gstin = $input['gstin'] ?? '';

    $board_resolution = $input['board_resolution'] ?? '';

    $bank_passbook =
        $input['cancelled_cheque_bank_passbook'] ?? '';

    $pancard = $input['pancard'] ?? '';

    $address_proof = $input['address_proof'] ?? '';

    /*
    |--------------------------------------------------------------------------
    | 6. VALIDATE REQUIRED DETAILS
    |--------------------------------------------------------------------------
    */

    if ($identifier_id === '') {
        throw new Exception('Institution ID is required.');
    }

    if ($refid === '') {
        throw new Exception('Logged-in user ID is required.');
    }

    if ($actionType !== 'submit' && $actionType !== 'draft') {
        throw new Exception('Invalid action type. Use submit or draft.');
    }

    if ($name === '') {
        throw new Exception('Institution name is required.');
    }

    if ($incorporation_date !== '') {

        $dateObject = DateTime::createFromFormat(
            '!Y-m-d',
            $incorporation_date
        );

        if (
            !$dateObject ||
            $dateObject->format('Y-m-d') !== $incorporation_date
        ) {
            throw new Exception(
                'Invalid incorporation date. Use YYYY-MM-DD format.'
            );
        }
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email address.');
    }

    /*
    |--------------------------------------------------------------------------
    | 7. SET STATUS AND LOG DETAILS
    |--------------------------------------------------------------------------
    */

    if ($actionType === 'draft') {

        $status = '4';

        $message = "Institution details have been saved as draft.";

    } else {

        $status = '2';

        $message = $identifier_id . " details have been updated.";

    }

    $message2 = $message;

    /*
    |--------------------------------------------------------------------------
    | 8. SET CONSTANT VALUES
    |--------------------------------------------------------------------------
    */

    $user_type_id = '32';

    $title = 'Institution';

    $fromWhom = $refid;

    $register_by = $refid;

    $operation = 'Update';

    /*
    |--------------------------------------------------------------------------
    | 9. START DATABASE TRANSACTION
    |--------------------------------------------------------------------------
    */

    $conn->beginTransaction();

    /*
    |--------------------------------------------------------------------------
    | 10. CHECK INSTITUTION EXISTS
    |--------------------------------------------------------------------------
    */

    $checkSql = "
        SELECT 1
        FROM `institution`
        WHERE `$identifier_column` = :identifier_id
        LIMIT 1
    ";

    $checkStmt = $conn->prepare($checkSql);

    $checkStmt->execute([
        ':identifier_id' => $identifier_id
    ]);

    if (!$checkStmt->fetchColumn()) {
        throw new Exception('Institution record not found.');
    }

    /*
    |--------------------------------------------------------------------------
    | 11. UPDATE INSTITUTION
    |--------------------------------------------------------------------------
    */

    $sql1 = "
        UPDATE `institution` SET

            `name` = :name,
            `no_of_branches` = :no_of_branches,
            `types_of_institution` = :types_of_institution,
            `incorporation_date` = :incorporation_date,
            `institution_pan` = :institution_pan,

            `email` = :email,
            `country_code` = :country_code,
            `contact_no` = :contact_no,

            `country` = :country,
            `state` = :state,
            `city` = :city,
            `pincode` = :pincode,
            `address` = :address,

            `account_name` = :account_name,
            `account_number` = :account_number,
            `ifsc_code` = :ifsc_code,
            `bank_and_branch_name` = :bank_and_branch_name,

            `amount` = :amount,
            `payment_mode` = :payment_mode,

            `cheque_no` = :cheque_no,
            `cheque_date` = :cheque_date,
            `bank_name` = :bank_name,
            `transaction_no` = :transaction_no,

            `certificate_of_incorporation` = :certificate_of_incorporation,
            `gstin` = :gstin,
            `pan_card` = :pan_card,
            `address_proof` = :address_proof,
            `board_resolution` = :board_resolution,
            `bank_passbook` = :bank_passbook,
            `payment_proof` = :payment_proof,

            `status` = :status

        WHERE `$identifier_column` = :identifier_id
    ";

    $stmt = $conn->prepare($sql1);

    $result = $stmt->execute([

        ':name' => $name,
        ':no_of_branches' => $number_branch,
        ':types_of_institution' => $institution_type_value,
        ':incorporation_date' => $incorporation_date,
        ':institution_pan' => $institution_pan,

        ':email' => $email,
        ':country_code' => $country_code,
        ':contact_no' => $phone,

        ':country' => $country,
        ':state' => $state,
        ':city' => $city,
        ':pincode' => $pincode,
        ':address' => $address,

        ':account_name' => $account_name,
        ':account_number' => $account_number,
        ':ifsc_code' => $ifsc_code,
        ':bank_and_branch_name' => $branch_name,

        ':amount' => $amount,
        ':payment_mode' => $paymentMode,

        ':cheque_no' => $chequeNo,
        ':cheque_date' => $chequeDate,
        ':bank_name' => $bankName,
        ':transaction_no' => $transactionNo,

        ':certificate_of_incorporation' => $certificate_of_incorporation,
        ':gstin' => $gstin,
        ':pan_card' => $pancard,
        ':address_proof' => $address_proof,
        ':board_resolution' => $board_resolution,
        ':bank_passbook' => $bank_passbook,
        ':payment_proof' => $payment_proof,

        ':status' => $status,

        ':identifier_id' => $identifier_id

    ]);

    if (!$result) {
        throw new Exception('Failed to update Institution details.');
    }

    /*
    |--------------------------------------------------------------------------
    | 12. UPDATE LOGIN TABLE
    |--------------------------------------------------------------------------
    */

    $sql2 = "
        UPDATE `login`
        SET `username` = :email
        WHERE `user_id` = :user_id
        AND `user_type_id` = :user_type_id
    ";

    $stmt2 = $conn->prepare($sql2);

    $result2 = $stmt2->execute([

        ':email' => $email,
        ':user_id' => $identifier_id,
        ':user_type_id' => $user_type_id

    ]);

    if (!$result2) {
        throw new Exception('Failed to update login details.');
    }

    /*
    |--------------------------------------------------------------------------
    | 13. INSERT INTO LOGS
    |--------------------------------------------------------------------------
    */

    $sql3 = "
        INSERT INTO `logs` (

            `user_id`,
            `title`,
            `message`,
            `message2`,
            `reference_no`,
            `register_by`,
            `from_whom`,
            `operation`

        ) VALUES (

            :user_id,
            :title,
            :message,
            :message2,
            :reference_no,
            :register_by,
            :from_whom,
            :operation

        )
    ";

    $stmt3 = $conn->prepare($sql3);

    $result3 = $stmt3->execute([

        ':user_id' => $identifier_id,
        ':title' => $title,
        ':message' => $message,
        ':message2' => $message2,
        ':reference_no' => $refid,
        ':register_by' => $register_by,
        ':from_whom' => $fromWhom,
        ':operation' => $operation

    ]);

    if (!$result3) {
        throw new Exception('Institution updated but log creation failed.');
    }

    /*
    |--------------------------------------------------------------------------
    | 14. COMMIT TRANSACTION
    |--------------------------------------------------------------------------
    */

    $conn->commit();

    /*
    |--------------------------------------------------------------------------
    | 15. SUCCESS RESPONSE
    |--------------------------------------------------------------------------
    */

    sendResponse(
        true,
        ($actionType === 'draft')
            ? 'Institution draft updated successfully.'
            : 'Institution details updated successfully.',
        [
            'id' => $identifier_id,
            'name' => $name,
            'reference_no' => $refid,
            'email' => $email,
            'status' => $status,
            'action_type' => $actionType
        ]
    );

} catch (PDOException $e) {

    /*
    |--------------------------------------------------------------------------
    | 16. DATABASE ERROR
    |--------------------------------------------------------------------------
    */

    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log('Institution Edit API PDO Error: ' . $e->getMessage());

    sendResponse(
        false,
        'Database error occurred.',
        null,
        500
    );

} catch (Exception $e) {

    /*
    |--------------------------------------------------------------------------
    | 17. GENERAL ERROR
    |--------------------------------------------------------------------------
    */

    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log('Institution Edit API Error: ' . $e->getMessage());

    sendResponse(
        false,
        $e->getMessage(),
        null,
        400
    );

}

?>