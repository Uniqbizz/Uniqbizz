<?php

header("Content-Type: application/json; charset=UTF-8");
require '../connect.php';

$response = [
    "status" => false,
    "message" => "Invalid request",
    "data" => null
];

$request = json_decode(file_get_contents('php://input'), true);

$userId = $request['userId'] ?? '';
$userType = $request['userType'] ?? '';

$tableMap = [
    '3'  => ['table' => 'business_consultant', 'id' => 'business_consultant_id'],
    '10' => ['table' => 'ca_customer', 'id' => 'ca_customer_id'],
    '11' => ['table' => 'ca_travelagency', 'id' => 'ca_travelagency_id'],
    '15' => ['table' => 'business_trainee', 'id' => 'business_trainee_id'],
    '16' => ['table' => 'corporate_agency', 'id' => 'corporate_agency_id'],
    '18' => ['table' => 'channel_business_director', 'id' => 'channel_business_director_id'],
    '19' => ['table' => 'ca_franchisee', 'id' => 'ca_franchisee_id'],
    '20' => ['table' => 'business_operation_executive', 'id' => 'business_operation_executive_id'],
    '21' => ['table' => 'training_manager', 'id' => 'training_manager_id'],
    '22' => ['table' => 'sales_executive', 'id' => 'sales_executive_id'],
    '24' => ['table' => 'employees', 'id' => 'employee_id'],
    '25' => ['table' => 'employees', 'id' => 'employee_id'],
    '26' => ['table' => 'business_mentor', 'id' => 'business_mentor_id'],
    '27' => ['table' => 'zonal_manager', 'id' => 'zonal_manager_id'],
    '28' => ['table' => 'master_franchisee', 'id' => 'master_franchisee_id'],
    '29' => ['table' => 'sub_franchisee', 'id' => 'sub_franchisee_id'],
    '30' => ['table' => 'sponsor_franchisee', 'id' => 'sponsor_franchisee_id'],
    '31' => ['table' => 'relationship_manager', 'id' => 'relationship_manager_id'],
    '35' => ['table' => 'super_techno_enterprise', 'id' => 'super_techno_enterprise_id'],
    '34' => ['table' => 'executive_techno_enterprise', 'id' => 'executive_techno_enterprise_id'],
    '36' => ['table' => 'chief_techno_enterprise', 'id' => 'chief_techno_enterprise_id']
];

if (empty($userId) || empty($userType)) {
    $response["message"] = "User ID and user type are required.";

} elseif (array_key_exists((string)$userType, $tableMap)) {

    try {

        $tableInfo = $tableMap[$userType];
        $table = $tableInfo['table'];
        $idCol = $tableInfo['id'];

        $stmt = $conn->prepare("
            SELECT *
            FROM `$table`
            WHERE `$idCol` = ?
            LIMIT 1
        ");

        $stmt->execute([$userId]);

        // Fetch the profile record only once
        $value = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($value) {

            // Default profile picture from respective user table
            $profile_pic = $value['profile_pic'] ?? '';

            // ETE, STE and CTE profile pictures come from documents table
            if (in_array((string)$userType, ['34', '35', '36'], true)) {

                $stmtD = $conn->prepare("
                    SELECT profile_pic
                    FROM documents
                    WHERE user_id = ?
                    LIMIT 1
                ");

                $stmtD->execute([$userId]);

                $valueD = $stmtD->fetch(PDO::FETCH_ASSOC);

                $profile_pic = $valueD['profile_pic'] ?? '';
            }

            $bank_passbook = '';
            $n_name = '';
            $n_relation = '';
            $countryname = '';
            $statename = '';
            $cityname = '';
            $pincode = '';
            $fname = '';
            $lname = '';
            $email = '';
            $gender = '';
            $dob = '';
            $address = '';
            $phone_no = '';
            $pan_card = '';
            $aadhar_card = '';
            $voting_card = '';

            // Helper function
            function getNameById($conn, $table, $column, $id)
            {
                if (empty($id)) {
                    return '';
                }

                $stmt = $conn->prepare("
                    SELECT `$column`
                    FROM `$table`
                    WHERE id = ?
                      AND status = '1'
                    LIMIT 1
                ");

                $stmt->execute([$id]);

                $result = $stmt->fetch(PDO::FETCH_ASSOC);

                return $result[$column] ?? '';
            }

            // Employee types
            if ($userType == '24' || $userType == '25') {

                $id_proof = $value['id_proof'] ?? '';
                $bank_passbook = $value['bank_details'] ?? '';
                $phone_no = $value['contact'] ?? '';

                $nameParts = explode(' ', trim($value['name'] ?? ''));

                $fname = $nameParts[0] ?? '';
                $lname = count($nameParts) > 1
                    ? end($nameParts)
                    : '';

            } else {

                $fname = $value['firstname'] ?? '';
                $lname = $value['lastname'] ?? '';

                $n_name = $value['nominee_name'] ?? '';
                $n_relation = $value['nominee_relation'] ?? '';

                $phone_no = $value['contact_no'] ?? '';
                $email = $value['email'] ?? '';
                $gender = $value['gender'] ?? '';
                $dob = $value['date_of_birth'] ?? '';

                $bank_passbook = (
                    $userType == '10' || $userType == '11'
                )
                    ? ($value['passbook'] ?? '')
                    : ($value['bank_passbook'] ?? '');

                $pan_card = $value['pan_card'] ?? '';
                $aadhar_card = $value['aadhar_card'] ?? '';
                $voting_card = $value['voting_card'] ?? '';

                $address = $value['address'] ?? '';

                $country = $value['country'] ?? '';
                $state = $value['state'] ?? '';
                $city = $value['city'] ?? '';

                $pincode = $value['pincode'] ?? '';

                $countryname = getNameById(
                    $conn,
                    'countries',
                    'country_name',
                    $country
                );

                $statename = getNameById(
                    $conn,
                    'states',
                    'state_name',
                    $state
                );

                $cityname = getNameById(
                    $conn,
                    'cities',
                    'city_name',
                    $city
                );
            }

            $response = [
                "status" => true,
                "message" => "Profile fetched successfully",
                "data" => [
                    "firstname" => $fname,
                    "lastname" => $lname,
                    "nominee_name" => $n_name,
                    "nominee_relation" => $n_relation,
                    "phone_no" => $phone_no,
                    "email" => $email,
                    "gender" => $gender,
                    "dob" => $dob,
                    "pan_card" => $pan_card,
                    "aadhar_card" => $aadhar_card,
                    "voting_card" => $voting_card,
                    "profile_pic" => $profile_pic,
                    "bank_passbook" => $bank_passbook,
                    "address" => $address,
                    "country" => $countryname,
                    "state" => $statename,
                    "city" => $cityname,
                    "pincode" => $pincode
                ]
            ];

        } else {

            $response["message"] = "No record found";
        }

    } catch (Exception $e) {

        $response["message"] = $e->getMessage();
    }

} else {

    $response["message"] = "Invalid user type";
}

echo json_encode($response, JSON_PRETTY_PRINT);

exit;
?>