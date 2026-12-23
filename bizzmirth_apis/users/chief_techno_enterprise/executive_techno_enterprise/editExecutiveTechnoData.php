<?php

require '../../../../connect.php';

header('Content-Type: application/json; charset=UTF-8');

date_default_timezone_set('Asia/Kolkata');

try {

    // ==========================================
    // 1. REQUEST VALIDATION
    // ==========================================

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method.');
    }

    $json = file_get_contents('php://input');
    $request_data = json_decode($json, true);

    if (!is_array($request_data)) {
        throw new Exception('Invalid JSON data.');
    }


    $ref_id = $request_data['user_id'];
    // ==========================================
    // CHECK CTE
    // ==========================================

    $checkStmt = $conn->prepare("
        SELECT 1
        FROM chief_techno_enterprise
        WHERE chief_techno_enterprise_id = :cte_id
        LIMIT 1
    ");

    $checkStmt->execute([
        ':cte_id' => $ref_id
    ]);

    if (!$checkStmt->fetchColumn()) {
        echo json_encode([
            'status' => true,
            'count' => 0,
            'data' => [],
            'message' => 'CTE not found'
        ], JSON_PRETTY_PRINT);
        exit;
    }
    $registrant = trim($request_data['user_fname'] . ' ' . $request_data['user_lname']);

    if (empty($ref_id)) {
        throw new Exception('User session not found.');
    }

    // ==========================================
    // 3. REQUEST PARAMETERS
    // ==========================================

    $application_id = trim($request_data['application_id'] ?? '');
    $action_type = trim($request_data['action_type'] ?? '');
    $edit_for = trim($request_data['edit_for'] ?? '');

    if ($application_id === '') {
        throw new Exception('Application ID is required.');
    }

    // ==========================================
    // 4. STATUS
    // ==========================================

    if ($action_type === 'draft') {

        $status = '4';

    } elseif ($action_type === 'submit') {

        $status = '2';

    } else {

        throw new Exception('Invalid action type.');
    }

    // ==========================================
    // 5. PERSONAL DETAILS
    // ==========================================

    $designation = $request_data['designation'] ?? '';
    $user_id_name = $request_data['user_id_name'] ?? '';
    $reference_name = $request_data['reference_name'] ?? '';

    $firstname = $request_data['first_name'] ?? '';
    $lastname = $request_data['last_name'] ?? '';
    $father_spouse_name = $request_data['father_spouse_name'] ?? '';

    $email = $request_data['email'] ?? '';

    $bdate = $request_data['dob'] ?? '';
    $gender = $request_data['gender'] ?? '';

    $country_code = $request_data['country_code'] ?? '';
    $phone = $request_data['phone'] ?? '';

    $country_code_alt = $request_data['country_code_alt'] ?? '';
    $alt_phone = $request_data['alt_phone'] ?? '';

    $aadhar_no = $request_data['aadhar_no'] ?? '';
    $pan_no = $request_data['pan_no'] ?? '';

    $country = $request_data['country'] ?? '';
    $state = $request_data['state'] ?? '';
    $city = $request_data['city'] ?? '';

    $pincode = $request_data['pin_code'] ?? '';
    $address = $request_data['address'] ?? '';

    // ==========================================
    // 6. PROFESSIONAL DETAILS
    // ==========================================

    $current_occupation = $request_data['occupation'] ?? '';
    $current_experience = $request_data['experience'] ?? '';
    $current_income = $request_data['annual_income'] ?? '';

    $managed_team = $request_data['team_managed'] ?? '';
    $team_description = $request_data['team_size'] ?? '';

    $leadership_experience = $request_data['leadership_json'] ?? '[]';

    // Accept either JSON array or JSON string
    if (is_array($leadership_experience)) {

        $leadership_experience = json_encode($leadership_experience);

    } elseif (is_string($leadership_experience)) {

        $decoded_leadership = json_decode($leadership_experience, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded_leadership)) {
            throw new Exception('Invalid leadership experience JSON.');
        }

        $leadership_experience = json_encode($decoded_leadership);
    }

    $leadership_experience_other = $request_data['other_lead'] ?? '';
    $educational_qualification = $request_data['qualification'] ?? '';

    // ==========================================
    // 7. LEADERSHIP ASSESSMENT
    // ==========================================

    $career_objective = $request_data['career_objective'] ?? '';
    $team_expected = $request_data['team_expected'] ?? '';
    $operating_region = $request_data['operating_state'] ?? '';

    // ==========================================
    // 8. NOMINEE DETAILS
    // ==========================================

    $nominee_name = $request_data['nominee_name'] ?? '';
    $nominee_relation = $request_data['nominee_relation'] ?? '';

    $nominee_contact_cd = $request_data['country_cd_nominee'] ?? '';
    $nominee_contact_no = $request_data['nominee_phone'] ?? '';

    $nominee_date_of_birth = $request_data['nominee_dob'] ?? '';
    $nominee_address = $request_data['nominee_address'] ?? '';

    // ==========================================
    // 9. BANK DETAILS
    // ==========================================

    $account_holder_name = $request_data['acc_holder_name'] ?? '';
    $bank_name = $request_data['bank_name'] ?? '';

    $account_number = $request_data['account_number'] ?? '';
    $ifsc_code = $request_data['ifsc_code'] ?? '';
    $branch_name = $request_data['branch_name'] ?? '';

    // ==========================================
    // 10. DOCUMENT DETAILS
    // ==========================================

    $profile_pic = $request_data['profile_pic'] ?? '';
    $aadhar_card = $request_data['aadhar_card'] ?? '';
    $pan_card = $request_data['pan_card'] ?? '';

    $cancelled_cheque_bank_passbook = $request_data['cancelled_cheque_bank_passbook'] ?? '';

    $resume_cv = $request_data['resume_cv'] ?? '';
    $address_proof = $request_data['address_proof'] ?? '';

    $professional_profile = $request_data['professional_profile'] ?? '';
    $business_profile = $request_data['business_profile'] ?? '';

    $income_proof = $request_data['income_proof'] ?? '';
    $other_document = $request_data['other_document'] ?? '';

    // ==========================================
    // 11. AGE CALCULATION
    // ==========================================

    $age = '';

    if (!empty($bdate)) {

        $birth_date = DateTime::createFromFormat('Y-m-d', $bdate);

        if (!$birth_date || $birth_date->format('Y-m-d') !== $bdate) {
            throw new Exception('Invalid date of birth.');
        }

        $today = new DateTime();

        $age = $birth_date->diff($today)->y;
    }

    // ==========================================
    // 12. LOG DETAILS
    // ==========================================

    $title = 'Chief Techno Enterprise';

    $message = 'Updated Chief Techno Enterprise details from pending list';

    $register_by = '1';
    $from_whom = '1';
    $operation = 'Update';

    $user_type_id = '34';

    // ==========================================
    // 13. DATABASE TRANSACTION
    // ==========================================

    $conn->beginTransaction();

    // ==========================================
    // 14. UPDATE PERSONAL DETAILS
    // ==========================================

    $sql1 = "
        UPDATE executive_techno_enterprise SET

            firstname = :firstname,
            lastname = :lastname,
            father_spouse_name = :father_spouse_name,
            email = :email,

            country_code = :country_code,
            contact_no = :contact_no,

            alternative_country_code = :alternative_country_code,
            alternative_contact_no = :alternative_contact_no,

            aadhar_no = :aadhar_no,
            pan_no = :pan_no,

            date_of_birth = :date_of_birth,
            age = :age,
            gender = :gender,

            country = :country,
            state = :state,
            city = :city,

            pincode = :pincode,
            address = :address,

            status = :status

        WHERE application_id = :application_id
    ";

    $stmt1 = $conn->prepare($sql1);

    $stmt1->execute([

        ':firstname' => $firstname,
        ':lastname' => $lastname,
        ':father_spouse_name' => $father_spouse_name,
        ':email' => $email,

        ':country_code' => $country_code,
        ':contact_no' => $phone,

        ':alternative_country_code' => $country_code_alt,
        ':alternative_contact_no' => $alt_phone,

        ':aadhar_no' => $aadhar_no,
        ':pan_no' => $pan_no,

        ':date_of_birth' => $bdate,
        ':age' => $age,
        ':gender' => $gender,

        ':country' => $country,
        ':state' => $state,
        ':city' => $city,

        ':pincode' => $pincode,
        ':address' => $address,

        ':status' => $status,
        ':application_id' => $application_id
    ]);

    // ==========================================
    // 15. UPDATE PROFESSIONAL DETAILS
    // ==========================================

    $sql2 = "
        UPDATE professional_and_educational SET

            current_occupation = :current_occupation,
            current_experience = :current_experience,
            current_income = :current_income,

            managed_team = :managed_team,
            team_description = :team_description,

            leadership_experience = :leadership_experience,
            leadership_experience_other = :leadership_experience_other,

            educational_qualification = :educational_qualification

        WHERE application_id = :application_id
    ";

    $stmt2 = $conn->prepare($sql2);

    $stmt2->execute([

        ':current_occupation' => $current_occupation,
        ':current_experience' => $current_experience,
        ':current_income' => $current_income,

        ':managed_team' => $managed_team,
        ':team_description' => $team_description,

        ':leadership_experience' => $leadership_experience,
        ':leadership_experience_other' => $leadership_experience_other,

        ':educational_qualification' => $educational_qualification,

        ':application_id' => $application_id
    ]);

    // ==========================================
    // 16. UPDATE LEADERSHIP ASSESSMENT
    // ==========================================

    $sql3 = "
        UPDATE leadership_assessment SET

            career_objective = :career_objective,
            team_expected = :team_expected,
            operating_region = :operating_region

        WHERE application_id = :application_id
    ";

    $stmt3 = $conn->prepare($sql3);

    $stmt3->execute([

        ':career_objective' => $career_objective,
        ':team_expected' => $team_expected,
        ':operating_region' => $operating_region,

        ':application_id' => $application_id
    ]);

    // ==========================================
    // 17. UPDATE NOMINEE DETAILS
    // ==========================================

    $sql4 = "
        UPDATE nominee_details SET

            nominee_name = :nominee_name,
            nominee_relation = :nominee_relation,

            nominee_contact_cd = :nominee_contact_cd,
            nominee_contact_no = :nominee_contact_no,

            nominee_date_of_birth = :nominee_date_of_birth,
            nominee_address = :nominee_address

        WHERE application_id = :application_id
    ";

    $stmt4 = $conn->prepare($sql4);

    $stmt4->execute([

        ':nominee_name' => $nominee_name,
        ':nominee_relation' => $nominee_relation,

        ':nominee_contact_cd' => $nominee_contact_cd,
        ':nominee_contact_no' => $nominee_contact_no,

        ':nominee_date_of_birth' => $nominee_date_of_birth,
        ':nominee_address' => $nominee_address,

        ':application_id' => $application_id
    ]);

    // ==========================================
    // 18. UPDATE BANK DETAILS
    // ==========================================

    $sql5 = "
        UPDATE bank_details SET

            account_holder_name = :account_holder_name,
            bank_name = :bank_name,

            account_number = :account_number,
            ifsc_code = :ifsc_code,
            branch_name = :branch_name

        WHERE application_id = :application_id
    ";

    $stmt5 = $conn->prepare($sql5);

    $stmt5->execute([

        ':account_holder_name' => $account_holder_name,
        ':bank_name' => $bank_name,

        ':account_number' => $account_number,
        ':ifsc_code' => $ifsc_code,
        ':branch_name' => $branch_name,

        ':application_id' => $application_id
    ]);

    // ==========================================
    // 19. UPDATE DOCUMENTS
    // ==========================================

    $sql6 = "
        UPDATE documents SET

            profile_pic = :profile_pic,
            aadhar_card = :aadhar_card,
            pan_card = :pan_card,

            cancelled_cheque_bank_passbook = :cancelled_cheque_bank_passbook,

            resume_cv = :resume_cv,
            address_proof = :address_proof,

            professional_profile = :professional_profile,
            business_profile = :business_profile,

            income_proof = :income_proof,
            other_document = :other_document

        WHERE application_id = :application_id
    ";

    $stmt6 = $conn->prepare($sql6);

    $stmt6->execute([

        ':profile_pic' => $profile_pic,
        ':aadhar_card' => $aadhar_card,
        ':pan_card' => $pan_card,

        ':cancelled_cheque_bank_passbook' => $cancelled_cheque_bank_passbook,

        ':resume_cv' => $resume_cv,
        ':address_proof' => $address_proof,

        ':professional_profile' => $professional_profile,
        ':business_profile' => $business_profile,

        ':income_proof' => $income_proof,
        ':other_document' => $other_document,

        ':application_id' => $application_id
    ]);

    // ==========================================
    // 20. UPDATE LOGIN EMAIL IF REGISTERED
    // ==========================================

    if ($edit_for === 'registered') {

        $sql8 = "
            UPDATE login

            SET username = :email

            WHERE user_id = :user_id
            AND user_type_id = :user_type_id
        ";

        $stmt8 = $conn->prepare($sql8);

        $stmt8->execute([

            ':email' => $email,
            ':user_id' => $ref_id,
            ':user_type_id' => $user_type_id
        ]);
    }

    // ==========================================
    // 21. INSERT LOGS
    // ==========================================

    $sql7 = "
        INSERT INTO logs (

            title,
            message,
            message2,
            reference_no,
            register_by,
            from_whom,
            operation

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

    $stmt7 = $conn->prepare($sql7);

    $stmt7->execute([

        ':title' => $title,
        ':message' => $message,
        ':message2' => $message,

        ':reference_no' => $ref_id,

        ':register_by' => $register_by,
        ':from_whom' => $from_whom,
        ':operation' => $operation
    ]);

    // ==========================================
    // 22. COMMIT
    // ==========================================

    $conn->commit();

    echo json_encode([

        'status' => true,
        'message' => 'ETE details updated successfully.',

        'data' => [
            'application_id' => $application_id,
            'registration_status' => (int)$status
        ]

    ]);

} catch (PDOException $e) {

    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log('ETE Edit API PDO Error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([

        'status' => false,
        'message' => 'Database error occurred.',
        'data' => []

    ]);

} catch (Exception $e) {

    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }

    echo json_encode([

        'status' => false,
        'message' => $e->getMessage(),
        'data' => []

    ]);
}

exit;

?>