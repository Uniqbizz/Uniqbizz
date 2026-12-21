<?php

/*
|--------------------------------------------------------------------------
| Institution View API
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

function sendResponse($status, $message, $data = null, $httpCode = 200)
{
    http_response_code($httpCode);

    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data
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

    $edittype = trim((string)($input['edit_type'] ?? ''));

    /*
    |--------------------------------------------------------------------------
    | 4. VALIDATE REQUIRED PARAMETERS
    |--------------------------------------------------------------------------
    */

    if ($id === '') {
        throw new Exception('Institution ID is required.');
    }

    if ($edittype === '') {
        throw new Exception('Edit type is required.');
    }

    /*
    |--------------------------------------------------------------------------
    | 5. IDENTIFY TABLE AND CUSTOM FIELD
    |--------------------------------------------------------------------------
    */

    switch ($edittype) {

        case '32':

            $table = 'institution';

            $customField = 'institution_id';

            break;

        default:

            throw new Exception('Invalid edit type.');

    }

    /*
    |--------------------------------------------------------------------------
    | 6. IDENTIFY RECORD COLUMN
    |--------------------------------------------------------------------------
    */

    $field = preg_match('/^(TE|F|I)/i', $id)
        ? $customField
        : 'id';

    /*
    |--------------------------------------------------------------------------
    | 7. FETCH INSTITUTION DETAILS
    |--------------------------------------------------------------------------
    */

    $sql = "
        SELECT *
        FROM `$table`
        WHERE `$field` = :id
        LIMIT 1
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        throw new Exception('Institution record not found.');
    }

    /*
    |--------------------------------------------------------------------------
    | 8. FETCH COUNTRY NAME
    |--------------------------------------------------------------------------
    */

    $countryname = '';

    if (!empty($row['country'])) {

        $countryStmt = $conn->prepare("
            SELECT country_name
            FROM countries
            WHERE id = :id
            AND status = '1'
            LIMIT 1
        ");

        $countryStmt->execute([
            ':id' => $row['country']
        ]);

        $country = $countryStmt->fetch(PDO::FETCH_ASSOC);

        if ($country) {
            $countryname = $country['country_name'];
        }

    }

    /*
    |--------------------------------------------------------------------------
    | 9. FETCH STATE NAME
    |--------------------------------------------------------------------------
    */

    $statename = '';

    if (!empty($row['state'])) {

        $stateStmt = $conn->prepare("
            SELECT state_name
            FROM states
            WHERE id = :id
            AND status = '1'
            LIMIT 1
        ");

        $stateStmt->execute([
            ':id' => $row['state']
        ]);

        $state = $stateStmt->fetch(PDO::FETCH_ASSOC);

        if ($state) {
            $statename = $state['state_name'];
        }

    }

    /*
    |--------------------------------------------------------------------------
    | 10. FETCH CITY NAME
    |--------------------------------------------------------------------------
    */

    $cityname = '';

    if (!empty($row['city'])) {

        $cityStmt = $conn->prepare("
            SELECT city_name
            FROM cities
            WHERE id = :id
            AND status = '1'
            LIMIT 1
        ");

        $cityStmt->execute([
            ':id' => $row['city']
        ]);

        $city = $cityStmt->fetch(PDO::FETCH_ASSOC);

        if ($city) {
            $cityname = $city['city_name'];
        }

    }

    /*
    |--------------------------------------------------------------------------
    | 11. PREPARE RESPONSE DATA
    |--------------------------------------------------------------------------
    */

    $data = [

        'id' => $row['id'] ?? '',
        'institution_id' => $row['institution_id'] ?? '',

        'name' => $row['name'] ?? '',
        'no_of_branches' => $row['no_of_branches'] ?? '',
        'types_of_institution' => $row['types_of_institution'] ?? '',
        'incorporation_date' => $row['incorporation_date'] ?? '',
        'institution_pan' => $row['institution_pan'] ?? '',

        'email' => $row['email'] ?? '',
        'country_code' => $row['country_code'] ?? '',
        'contact_no' => $row['contact_no'] ?? '',

        'country' => $row['country'] ?? '',
        'country_name' => $countryname,

        'state' => $row['state'] ?? '',
        'state_name' => $statename,

        'city' => $row['city'] ?? '',
        'city_name' => $cityname,

        'pincode' => $row['pincode'] ?? '',
        'address' => $row['address'] ?? '',

        // Bank details
        'account_name' => $row['account_name'] ?? '',
        'account_number' => $row['account_number'] ?? '',
        'ifsc_code' => $row['ifsc_code'] ?? '',
        'bank_and_branch_name' => $row['bank_and_branch_name'] ?? '',

        // Package details
        'amount' => $row['amount'] ?? '',
        'current_commission_per' => $row['current_commission_per'] ?? '',
        'current_incentive_per' => $row['current_incentive_per'] ?? '',

        // Payment details
        'payment_mode' => $row['payment_mode'] ?? '',
        'cheque_no' => $row['cheque_no'] ?? '',
        'cheque_date' => $row['cheque_date'] ?? '',
        'bank_name' => $row['bank_name'] ?? '',
        'transaction_no' => $row['transaction_no'] ?? '',

        // Documents
        'certificate_of_incorporation' =>
            $row['certificate_of_incorporation'] ?? '',

        'gstin' => $row['gstin'] ?? '',

        'pan_card' => $row['pan_card'] ?? '',

        'address_proof' => $row['address_proof'] ?? '',

        'board_resolution' => $row['board_resolution'] ?? '',

        'bank_passbook' => $row['bank_passbook'] ?? '',

        'payment_proof' => $row['payment_proof'] ?? '',

        // Registration details
        'reference_no' => $row['reference_no'] ?? '',

        'status' => $row['status'] ?? ''

    ];

    /*
    |--------------------------------------------------------------------------
    | 12. SUCCESS RESPONSE
    |--------------------------------------------------------------------------
    */

    sendResponse(
        true,
        'Institution details fetched successfully.',
        $data
    );

} catch (PDOException $e) {

    /*
    |--------------------------------------------------------------------------
    | 13. DATABASE ERROR
    |--------------------------------------------------------------------------
    */

    error_log('Institution View API PDO Error: ' . $e->getMessage());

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

    error_log('Institution View API Error: ' . $e->getMessage());

    sendResponse(
        false,
        $e->getMessage(),
        null,
        400
    );

}

?>