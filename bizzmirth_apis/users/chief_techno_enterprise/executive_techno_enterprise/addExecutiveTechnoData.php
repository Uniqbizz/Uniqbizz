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

    // ==========================================
    // 2. USER DETAILS (SESSION)
    // ==========================================

    $reference_no = $request_data['user_id'];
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
        ':cte_id' => $reference_no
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

    if (empty($reference_no)) {
        throw new Exception('User session not found.');
    }

    // ==========================================
    // 3. PERSONAL DETAILS
    // executive_techno_enterprise
    // ==========================================

    $firstname = $request_data['first_name'] ?? '';
    $lastname = $request_data['last_name'] ?? '';
    $father_spouse_name = $request_data['father_spouse_name'] ?? '';
    $email = $request_data['email'] ?? '';

    $bdate = $request_data['date_of_birth'] ?? '';
    $gender = $request_data['gender'] ?? '';

    $country_code = $request_data['country_code'] ?? '';
    $phone = $request_data['contact_no'] ?? '';

    $country_code_alt = $request_data['alternative_country_code'] ?? '';
    $alt_phone = $request_data['alternative_contact_no'] ?? '';

    $aadhar_no = $request_data['aadhar_no'] ?? '';
    $pan_no = $request_data['pan_no'] ?? '';

    $country = $request_data['country'] ?? '';
    $state = $request_data['state'] ?? '';
    $city = $request_data['city'] ?? '';

    $pincode = $request_data['pin_code'] ?? '';
    $address = $request_data['address'] ?? '';

    // ==========================================
    // 4. PROFESSIONAL AND EDUCATIONAL DETAILS
    // ==========================================

    $current_occupation = $request_data['current_occupation'] ?? '';
    $current_experience = $request_data['current_experience'] ?? '';
    $current_income = $request_data['current_income'] ?? '';

    $managed_team = $request_data['managed_team'] ?? '';
    $team_description = $request_data['team_description'] ?? '';

    $leadership_experience = $request_data['leadership_experience'] ?? [];

    if (is_array($leadership_experience)) {
        $leadership_experience = json_encode($leadership_experience);
    }

    $leadership_experience_other = $request_data['leadership_experience_other'] ?? '';
    $educational_qualification = $request_data['educational_qualification'] ?? '';

    // ==========================================
    // 5. LEADERSHIP ASSESSMENT
    // ==========================================

    $career_objective = $request_data['career_objective'] ?? '';
    $team_expected = $request_data['team_expected'] ?? '';
    $operating_region = $request_data['operating_region'] ?? '0';

    // ==========================================
    // 6. NOMINEE DETAILS
    // ==========================================

    $nominee_name = $request_data['nominee_name'] ?? '';
    $nominee_relation = $request_data['nominee_relation'] ?? '';

    $nominee_contact_cd = $request_data['nominee_contact_cd'] ?? '';
    $nominee_contact_no = $request_data['nominee_contact_no'] ?? '';

    $nominee_date_of_birth = $request_data['nominee_date_of_birth'] ?? '';
    $nominee_address = $request_data['nominee_address'] ?? '';

    // ==========================================
    // 7. BANK DETAILS
    // ==========================================

    $account_holder_name = $request_data['account_holder_name'] ?? '';
    $bank_name = $request_data['bank_name'] ?? '';
    $account_number = $request_data['account_number'] ?? '';
    $ifsc_code = $request_data['ifsc_code'] ?? '';
    $branch_name = $request_data['branch_name'] ?? '';

    // ==========================================
    // 8. DOCUMENT DETAILS
    // ==========================================

    $profile_pic = $request_data['profile_pic'] ?? '';
    $aadhar_card = $request_data['aadhar_card'] ?? '';
    $pan_card = $request_data['pan_card'] ?? '';

    $cancelled_cheque_bank_passbook =
        $request_data['cancelled_cheque_bank_passbook'] ?? '';

    $resume_cv = $request_data['resume_cv'] ?? '';
    $address_proof = $request_data['address_proof'] ?? '';

    $professional_profile = $request_data['professional_profile'] ?? '';
    $business_profile = $request_data['business_profile'] ?? '';

    $income_proof = $request_data['income_proof'] ?? '';
    $other_document = $request_data['other_document'] ?? '';
    $nominee_profile = $request_data['nominee_profile'] ?? '';

    // ==========================================
    // 9. REGISTRATION STATUS
    // ==========================================

    $user_type = '34';
    $register_by = '1';

    $action_type = $request_data['action_type'] ?? '';

    if ($action_type === 'draft') {

        $status = '4';

    } elseif ($action_type === 'submit') {

        $status = '2';

    } else {

        throw new Exception('Invalid action type.');
    }

    // ==========================================
    // 10. APPLICATION ID
    // ==========================================

    $application_id = 'ETEAPP' . strtoupper(bin2hex(random_bytes(4)));

    // ==========================================
    // 11. CALCULATE AGE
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

    $title = 'Executive Techo Enterprise';

    $message = 'Added new Executive Techo Enterprise by admin';
    $message2 = 'Added new Executive Techo Enterprise by admin';

    $fromWhom = '1';
    $operation = 'Add';

    // ==========================================
    // 13. DATABASE TRANSACTION
    // ==========================================

    $conn->beginTransaction();

    // ==========================================
    // 14. INSERT PERSONAL DETAILS
    // ==========================================

    $sql1 = "
        INSERT INTO executive_techno_enterprise (

            application_id,
            firstname,
            lastname,
            father_spouse_name,
            email,
            country_code,
            contact_no,
            alternative_country_code,
            alternative_contact_no,
            aadhar_no,
            pan_no,
            date_of_birth,
            age,
            gender,
            country,
            state,
            city,
            pincode,
            address,
            user_type,
            registrant,
            reference_no,
            register_by,
            status

        ) VALUES (

            :application_id,
            :firstname,
            :lastname,
            :father_spouse_name,
            :email,
            :country_code,
            :contact_no,
            :alternative_country_code,
            :alternative_contact_no,
            :aadhar_no,
            :pan_no,
            :bdate,
            :age,
            :gender,
            :country,
            :state,
            :city,
            :pincode,
            :address,
            :user_type,
            :registrant,
            :reference_no,
            :register_by,
            :status
        )
    ";

    $stmt1 = $conn->prepare($sql1);

    $stmt1->execute([

        ':application_id' => $application_id,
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

        ':bdate' => $bdate,
        ':age' => $age,
        ':gender' => $gender,

        ':country' => $country,
        ':state' => $state,
        ':city' => $city,

        ':pincode' => $pincode,
        ':address' => $address,

        ':user_type' => $user_type,
        ':registrant' => $registrant,
        ':reference_no' => $reference_no,
        ':register_by' => $register_by,
        ':status' => $status
    ]);

    // ==========================================
    // 15. INSERT PROFESSIONAL DETAILS
    // ==========================================

    $sql2 = "
        INSERT INTO professional_and_educational (

            application_id,
            current_occupation,
            current_experience,
            current_income,
            managed_team,
            team_description,
            leadership_experience,
            leadership_experience_other,
            educational_qualification

        ) VALUES (

            :application_id,
            :current_occupation,
            :current_experience,
            :current_income,
            :managed_team,
            :team_description,
            :leadership_experience,
            :leadership_experience_other,
            :educational_qualification
        )
    ";

    $stmt2 = $conn->prepare($sql2);

    $stmt2->execute([

        ':application_id' => $application_id,
        ':current_occupation' => $current_occupation,
        ':current_experience' => $current_experience,
        ':current_income' => $current_income,
        ':managed_team' => $managed_team,
        ':team_description' => $team_description,
        ':leadership_experience' => $leadership_experience,
        ':leadership_experience_other' => $leadership_experience_other,
        ':educational_qualification' => $educational_qualification
    ]);

    // ==========================================
    // 16. INSERT LEADERSHIP ASSESSMENT
    // ==========================================

    $sql3 = "
        INSERT INTO leadership_assessment (

            application_id,
            career_objective,
            team_expected,
            operating_region

        ) VALUES (

            :application_id,
            :career_objective,
            :team_expected,
            :operating_region
        )
    ";

    $stmt3 = $conn->prepare($sql3);

    $stmt3->execute([

        ':application_id' => $application_id,
        ':career_objective' => $career_objective,
        ':team_expected' => $team_expected,
        ':operating_region' => $operating_region
    ]);

    // ==========================================
    // 17. INSERT NOMINEE DETAILS
    // ==========================================

    $sql4 = "
        INSERT INTO nominee_details (

            application_id,
            nominee_name,
            nominee_relation,
            nominee_contact_cd,
            nominee_contact_no,
            nominee_date_of_birth,
            nominee_address

        ) VALUES (

            :application_id,
            :nominee_name,
            :nominee_relation,
            :nominee_contact_cd,
            :nominee_contact_no,
            :nominee_date_of_birth,
            :nominee_address
        )
    ";

    $stmt4 = $conn->prepare($sql4);

    $stmt4->execute([

        ':application_id' => $application_id,
        ':nominee_name' => $nominee_name,
        ':nominee_relation' => $nominee_relation,
        ':nominee_contact_cd' => $nominee_contact_cd,
        ':nominee_contact_no' => $nominee_contact_no,
        ':nominee_date_of_birth' => $nominee_date_of_birth,
        ':nominee_address' => $nominee_address
    ]);

    // ==========================================
    // 18. INSERT BANK DETAILS
    // ==========================================

    $sql5 = "
        INSERT INTO bank_details (

            application_id,
            account_holder_name,
            bank_name,
            account_number,
            ifsc_code,
            branch_name

        ) VALUES (

            :application_id,
            :account_holder_name,
            :bank_name,
            :account_number,
            :ifsc_code,
            :branch_name
        )
    ";

    $stmt5 = $conn->prepare($sql5);

    $stmt5->execute([

        ':application_id' => $application_id,
        ':account_holder_name' => $account_holder_name,
        ':bank_name' => $bank_name,
        ':account_number' => $account_number,
        ':ifsc_code' => $ifsc_code,
        ':branch_name' => $branch_name
    ]);

    // ==========================================
    // 19. INSERT DOCUMENT DETAILS
    // ==========================================

    $sql6 = "
        INSERT INTO documents (

            application_id,
            profile_pic,
            aadhar_card,
            pan_card,
            cancelled_cheque_bank_passbook,
            resume_cv,
            address_proof,
            professional_profile,
            business_profile,
            income_proof,
            other_document,
            nominee_profile

        ) VALUES (

            :application_id,
            :profile_pic,
            :aadhar_card,
            :pan_card,
            :cancelled_cheque_bank_passbook,
            :resume_cv,
            :address_proof,
            :professional_profile,
            :business_profile,
            :income_proof,
            :other_document,
            :nominee_profile
        )
    ";

    $stmt6 = $conn->prepare($sql6);

    $stmt6->execute([

        ':application_id' => $application_id,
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
        ':nominee_profile' => $nominee_profile
    ]);

    // ==========================================
    // 20. INSERT LOGS
    // ==========================================

    $sql7 = "
        INSERT INTO logs (

            title,
            message,
            message2,
            register_by,
            from_whom,
            operation

        ) VALUES (

            :title,
            :message,
            :message2,
            :register_by,
            :from_whom,
            :operation
        )
    ";

    $stmt7 = $conn->prepare($sql7);

    $stmt7->execute([

        ':title' => $title,
        ':message' => $message,
        ':message2' => $message2,
        ':register_by' => $register_by,
        ':from_whom' => $fromWhom,
        ':operation' => $operation
    ]);

    // ==========================================
    // 21. COMMIT TRANSACTION
    // ==========================================

    $conn->commit();

    echo json_encode([
        'status' => true,
        'message' => 'ETE registration saved successfully.',
        'data' => [
            'application_id' => $application_id,
            'registration_status' => (int)$status
        ]
    ]);

} catch (PDOException $e) {

    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log('ETE Registration PDO Error: ' . $e->getMessage());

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