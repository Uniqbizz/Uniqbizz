<?php

/*
|--------------------------------------------------------------------------
| Institution Add API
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
| REQUEST METHOD VALIDATION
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
    | 1. GET INPUT DATA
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
    | 2. FETCH INPUT VALUES
    |--------------------------------------------------------------------------
    */

    $actionType = trim($input['action_type'] ?? '');

    // Logged-in user details
    $reference_id = trim($input['userId'] ?? '');

    $reference_name = trim(
        ($input['userFname'] ?? '') . ' ' . ($input['userLname'] ?? '')
    );

    // Institution details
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

    $cancelled_cheque_bank_passbook =
        $input['cancelled_cheque_bank_passbook'] ?? '';

    $pancard = $input['pancard'] ?? '';

    $address_proof = $input['address_proof'] ?? '';

    /*
    |--------------------------------------------------------------------------
    | 3. VALIDATE REQUIRED DETAILS
    |--------------------------------------------------------------------------
    */

    if ($reference_id === '') {
        throw new Exception('Logged-in user ID is required.');
    }

    if ($actionType !== 'submit' && $actionType !== 'draft') {
        throw new Exception('Invalid action type. Use submit or draft.');
    }

    if ($name === '') {
        throw new Exception('Institution name is required.');
    }

    if ($incorporation_date === '') {
        throw new Exception('Incorporation date is required.');
    }

    // Validate incorporation date
    $dateObject = DateTime::createFromFormat('!Y-m-d', $incorporation_date);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $incorporation_date) {
        throw new Exception('Invalid incorporation date. Use YYYY-MM-DD format.');
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email address.');
    }

    /*
    |--------------------------------------------------------------------------
    | 4. SET CONSTANT VALUES
    |--------------------------------------------------------------------------
    */

    $user_type = '32';

    $register_by = '1';

    $title = 'Institution';

    $fromWhom = '1';

    $operation = 'Add';

    /*
    |--------------------------------------------------------------------------
    | 5. SET STATUS AND LOG MESSAGES
    |--------------------------------------------------------------------------
    */

    if ($actionType === 'draft') {

        $status = '4';

        $message = "Institution form saved as draft by "
            . $reference_id . " (" . $reference_name . ") from Add Page";

        $message2 = '';

    } else {

        $status = '2';

        $message = "Added new Institution. Institution name - "
            . $name;

        $message2 = 'Added new Institution by admin';

    }

    /*
    |--------------------------------------------------------------------------
    | 6. CALCULATE COMMISSION AND INCENTIVE
    |--------------------------------------------------------------------------
    */

    $comm_per = 0;

    $ins_per = 0;

    $amountValue = strtoupper(trim((string)$amount));

    if ($amountValue === 'FOC' || $amountValue === '0') {

        $comm_per = 0;
        $ins_per = 0;

    } elseif (is_numeric($amountValue)) {

        $amountValue = (float)$amountValue;

        if ($amountValue == 200000) {

            $comm_per = 10;
            $ins_per = 10;

        } elseif ($amountValue == 300000) {

            $comm_per = 15;
            $ins_per = 15;

        } elseif ($amountValue == 400000) {

            $comm_per = 20;
            $ins_per = 20;

        } elseif ($amountValue >= 500000) {

            $comm_per = 30;
            $ins_per = 20;

        }

    }

    /*
    |--------------------------------------------------------------------------
    | 7. START DATABASE TRANSACTION
    |--------------------------------------------------------------------------
    */

    $conn->beginTransaction();

    /*
    |--------------------------------------------------------------------------
    | 8. INSERT INTO INSTITUTION
    |--------------------------------------------------------------------------
    */

    $sql = "
        INSERT INTO `institution` (

            `name`,
            `no_of_branches`,
            `types_of_institution`,
            `incorporation_date`,
            `institution_pan`,

            `email`,
            `country_code`,
            `contact_no`,

            `country`,
            `state`,
            `city`,
            `pincode`,
            `address`,

            `account_name`,
            `account_number`,
            `ifsc_code`,
            `bank_and_branch_name`,

            `amount`,
            `current_commission_per`,
            `current_incentive_per`,

            `payment_mode`,
            `cheque_no`,
            `cheque_date`,
            `bank_name`,
            `transaction_no`,

            `certificate_of_incorporation`,
            `gstin`,
            `pan_card`,
            `address_proof`,
            `board_resolution`,
            `bank_passbook`,
            `payment_proof`,

            `registrant`,
            `reference_no`,
            `register_by`,
            `status`

        ) VALUES (

            :name,
            :no_of_branches,
            :types_of_institution,
            :incorporation_date,
            :institution_pan,

            :email,
            :country_code,
            :contact_no,

            :country,
            :state,
            :city,
            :pincode,
            :address,

            :account_name,
            :account_number,
            :ifsc_code,
            :bank_and_branch_name,

            :amount,
            :current_commission_per,
            :current_incentive_per,

            :payment_mode,
            :cheque_no,
            :cheque_date,
            :bank_name,
            :transaction_no,

            :certificate_of_incorporation,
            :gstin,
            :pan_card,
            :address_proof,
            :board_resolution,
            :bank_passbook,
            :payment_proof,

            :registrant,
            :reference_no,
            :register_by,
            :status

        )
    ";

    $stmt = $conn->prepare($sql);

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
        ':current_commission_per' => $comm_per,
        ':current_incentive_per' => $ins_per,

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
        ':bank_passbook' => $cancelled_cheque_bank_passbook,
        ':payment_proof' => $payment_proof,

        ':registrant' => $reference_name,
        ':reference_no' => $reference_id,
        ':register_by' => $register_by,
        ':status' => $status

    ]);

    if (!$result) {
        throw new Exception('Failed to add Institution.');
    }

    /*
    |--------------------------------------------------------------------------
    | 9. GET LAST INSERTED ID
    |--------------------------------------------------------------------------
    */

    $last_id = $conn->lastInsertId();

    if (!$last_id) {
        throw new Exception('Unable to retrieve inserted Institution ID.');
    }

    /*
    |--------------------------------------------------------------------------
    | 10. INSERT INTO LOGS
    |--------------------------------------------------------------------------
    */

    $sql2 = "
        INSERT INTO `logs` (

            `title`,
            `message`,
            `message2`,
            `reference_no`,
            `register_by`,
            `from_whom`,
            `operation`

        ) VALUES (

            :title,
            :message,
            :message2,
            :reference_no,
            :register_by,
            :from_whom,
            :operation

        )
    ";

    $stmt2 = $conn->prepare($sql2);

    $result2 = $stmt2->execute([

        ':title' => $title,
        ':message' => $message,
        ':message2' => $message2,
        ':reference_no' => $reference_id,
        ':register_by' => $register_by,
        ':from_whom' => $fromWhom,
        ':operation' => $operation

    ]);

    if (!$result2) {
        throw new Exception('Institution added but log creation failed.');
    }

    /*
    |--------------------------------------------------------------------------
    | 11. COMMIT TRANSACTION
    |--------------------------------------------------------------------------
    */

    $conn->commit();

    /*
    |--------------------------------------------------------------------------
    | 12. SUCCESS RESPONSE
    |--------------------------------------------------------------------------
    */

    sendResponse(
        true,
        ($actionType === 'draft')
            ? 'Institution draft saved successfully.'
            : 'Institution added successfully.',
        [
            'id' => $last_id,
            'name' => $name,
            'reference_no' => $reference_id,
            'email' => $email,
            'amount' => $amount,
            'commission_percentage' => $comm_per,
            'incentive_percentage' => $ins_per,
            'status' => $status,
            'action_type' => $actionType
        ]
    );

} catch (PDOException $e) {

    /*
    |--------------------------------------------------------------------------
    | 13. DATABASE ERROR
    |--------------------------------------------------------------------------
    */

    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log('Institution Add API PDO Error: ' . $e->getMessage());

    sendResponse(
        false,
        'Database error occurred.',
        null,
        500
    );

} catch (Exception $e) {

    /*
    |--------------------------------------------------------------------------
    | 14. GENERAL ERROR
    |--------------------------------------------------------------------------
    */

    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log('Institution Add API Error: ' . $e->getMessage());

    sendResponse(
        false,
        $e->getMessage(),
        null,
        400
    );

}

?>