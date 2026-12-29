<?php

require '../../../../connect.php';

header('Content-Type: application/json; charset=utf-8');

/*
|--------------------------------------------------------------------------
| JSON RESPONSE HELPER
|--------------------------------------------------------------------------
*/

function sendResponse($status, $message, $data = null, $httpCode = 200)
{
    http_response_code($httpCode);

    echo json_encode([
        'status'  => $status,
        'message' => $message,
        'data'    => $data
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| REQUEST METHOD
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Only POST method is allowed', null, 405);
}

/*
|--------------------------------------------------------------------------
| READ JSON INPUT
|--------------------------------------------------------------------------
*/

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    sendResponse(false, 'Invalid JSON request', null, 400);
}

$id       = trim($input['id'] ?? '');
$edittype = trim((string)($input['edit_type'] ?? ''));

/*
|--------------------------------------------------------------------------
| VALIDATE PARAMETERS
|--------------------------------------------------------------------------
*/

if ($id === '' || $edittype === '') {
    sendResponse(false, 'Missing parameters', null, 400);
}

/*
|--------------------------------------------------------------------------
| TABLE CONFIGURATION
|--------------------------------------------------------------------------
*/

switch ($edittype) {

    case '16':
        $table = 'corporate_agency';
        $customField = 'corporate_agency_id';
        break;

    default:
        sendResponse(false, 'Invalid edit type', null, 400);
}

/*
|--------------------------------------------------------------------------
| IDENTIFY RECORD FIELD
|--------------------------------------------------------------------------
*/

$field = preg_match('/^(TE|CA)/i', $id)
    ? $customField
    : 'id';

try {

    /*
    |--------------------------------------------------------------------------
    | FETCH RECORD
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
        SELECT *
        FROM {$table}
        WHERE {$field} = :id
        LIMIT 1
    ");

    $stmt->execute([
        ':id' => $id
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        sendResponse(false, 'Record not found', null, 404);
    }

    /*
    |--------------------------------------------------------------------------
    | COUNTRY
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
    | STATE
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
    | CITY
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
    | RESPONSE DATA
    |--------------------------------------------------------------------------
    */

    $data = [
        'id'               => $row['id'] ?? '',
        'firstname'        => $row['firstname'] ?? '',
        'lastname'         => $row['lastname'] ?? '',
        'nominee_name'     => $row['nominee_name'] ?? '',
        'nominee_relation' => $row['nominee_relation'] ?? '',
        'email'            => $row['email'] ?? '',
        'contact_no'       => $row['contact_no'] ?? '',
        'country_code'       => $row['country_code'] ?? '',
        'amount'           => $row['amount'] ?? '',
        'reference_no'     => $row['reference_no'] ?? '',
        'registrant'       => $row['registrant'] ?? '',
        'gst_no'           => $row['gst_no'] ?? '',
        'date_of_birth'    => $row['date_of_birth'] ?? '',
        'gender'           => $row['gender'] ?? '',

        'country'          => $row['country'] ?? '',
        'country_name'     => $countryname,

        'state'            => $row['state'] ?? '',
        'state_name'       => $statename,

        'city'             => $row['city'] ?? '',
        'city_name'        => $cityname,

        'address'          => $row['address'] ?? '',
        'pincode'          => $row['pincode'] ?? '',

        'payment_mode'     => $row['payment_mode'] ?? '',
        'cheque_no'        => $row['cheque_no'] ?? '',
        'cheque_date'      => $row['cheque_date'] ?? '',
        'bank_name'        => $row['bank_name'] ?? '',
        'transaction_no'   => $row['transaction_no'] ?? '',

        'profile_pic'      => $row['profile_pic'] ?? '',
        'pan_card'         => $row['pan_card'] ?? '',
        'aadhar_card'      => $row['aadhar_card'] ?? '',
        'voting_card'      => $row['voting_card'] ?? '',
        'bank_passbook'    => $row['bank_passbook'] ?? '',
        'payment_proof'    => $row['payment_proof'] ?? '',
        'note'             => $row['note'] ?? ''
    ];

    sendResponse(
        true,
        'Details fetched successfully',
        $data
    );

} catch (PDOException $e) {

    error_log('View API PDO Error: ' . $e->getMessage());

    sendResponse(
        false,
        'Database error occurred',
        null,
        500
    );

} catch (Throwable $e) {

    error_log('View API Error: ' . $e->getMessage());

    sendResponse(
        false,
        'Something went wrong',
        null,
        500
    );
}