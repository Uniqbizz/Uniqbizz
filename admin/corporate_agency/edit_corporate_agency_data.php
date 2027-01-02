<?php

require "../connect.php";

$current_year = date('Y');

try {

    // ==========================================
    // 1. GET POST DATA
    // ==========================================

    $refid = $_POST["ref_id"] ?? '';
    $editfor = $_POST["editfor"] ?? '';
    $register_as  = $_POST["register_as"] ?? '';
    $tc_count = isset($_POST['tcCount']) ? (int)$_POST['tcCount'] : 0;

    // ==========================================
    // 2. IDENTIFIER AND LOG MESSAGES
    // ==========================================
	$title = ($register_as == 'tel')
		? "Techno Enterprise Lite"
		: "Techno Enterprise";

	if ($editfor == 'pending') {

		$identifier_id = $_POST["id"] ?? '';
		$identifier_name = 'id';

		$message = "Updated " . $title . " details from pending list";
		$message2 = "Updated " . $title . " details from pending list";

	} elseif ($editfor == 'registered') {

		$identifier_id = $_POST["id"] ?? '';
		$identifier_name = 'corporate_agency_id';

		$message = $identifier_id . " Details of " . $title . " has been updated from registered list";
		$message2 = $identifier_id . " Details of " . $title . " has been updated from registered list";

		$tc_message = $identifier_id . ": " . $tc_count . " TC has been Allotted from registered list";
		$tc_message2 = $identifier_id . ": " . $tc_count . " TC has been Alloted from registered list";

	} else {

        throw new Exception("Invalid edit type.");

    }

    if (empty($identifier_id)) {
        throw new Exception("Identifier ID is missing.");
    }

    // ==========================================
    // 3. PERSONAL DETAILS
    // ==========================================

    $firstname = $_POST['firstname'] ?? '';
    $lastname = $_POST['lastname'] ?? '';
    $nominee_name = $_POST['nominee_name'] ?? '';
    $nominee_relation = $_POST['nominee_relation'] ?? '';

    $email = $_POST['email'] ?? '';
    $gender = $_POST['gender'] ?? '';

    $country_code = $_POST['country_code'] ?? '';
    $phone = $_POST['phone'] ?? '';

    $dob = $_POST['dob'] ?? '';

    // Calculate age
    $age = 0;

    if (!empty($dob)) {

        $birthYear = str_split($dob, 4);
        $birth_year = (int)$birthYear[0];

        $age = $current_year - $birth_year;
    }

    $gst_no = $_POST['gst_no'] ?? '';
    $amount = $_POST['amount'] ?? 0;

    // ==========================================
    // 4. DOCUMENT DETAILS
    // ==========================================

    $profile_pic = $_POST['profile_pic'] ?? '';
    $pan_card = $_POST['pan_card'] ?? '';
    $aadhar_card = $_POST['aadhar_card'] ?? '';
    $voting_card = $_POST['voting_card'] ?? '';

    $bank_passbook = $_POST['passbook'] ?? '';
    $payment_proof = $_POST['payment_proof'] ?? '';

    // ==========================================
    // 5. PAYMENT DETAILS
    // ==========================================

    $payment_mode = $_POST['paymentMode'] ?? '';
    $cheque_no = $_POST['chequeNo'] ?? '';
    $cheque_date = $_POST['chequeDate'] ?? '';
    $bank_name = $_POST['bankName'] ?? '';
    $transaction_no = $_POST['transactionNo'] ?? '';

    // ==========================================
    // 6. ADDRESS DETAILS
    // ==========================================

    $address = $_POST['address'] ?? '';
    $pincode = $_POST['pincode'] ?? '';
    $country = $_POST['country'] ?? '';
    $state = $_POST['state'] ?? '';
    $city = $_POST['city'] ?? '';

    $note = $_POST['note'] ?? '';

    // ==========================================
    // 7. TC DETAILS
    // ==========================================

    $tc_ids = $_POST['selectedIds'] ?? [];

    $tc_ids = is_array($tc_ids)
        ? array_filter($tc_ids)
        : array_filter(explode(',', $tc_ids));

    $tc_assign_status = !empty($tc_ids) ? 1 : 2;

    // ==========================================
    // 8. FINANCIAL DETAILS
    // ==========================================

    function postNumber($key)
    {
        return (
            isset($_POST[$key]) &&
            is_numeric($_POST[$key])
        ) ? (float)$_POST[$key] : 0;
    }

    $tenure = postNumber('tenure');
    $roi = postNumber('roi');
    $tax = postNumber('tax');
    $repayAmount = postNumber('repayAmount');

    // ==========================================
    // 9. LOG DETAILS
    // ==========================================

    $user_type_id = '16';

    // $title = "Techno Enterprise";

    $fromWhom = "1";
    $register_by = "1";
    $operation = "Update";

    // ==========================================
    // 10. VALIDATE UPDATE DATA
    // ==========================================

    if (
        $firstname == '' &&
        $lastname == '' &&
        $phone == '' &&
        $email == '' &&
        $gender == '' &&
        $dob == '' &&
        $address == '' &&
        $profile_pic == ''
    ) {

        throw new Exception("No details available to update.");

    }

    // ==========================================
    // 11. START TRANSACTION
    // ==========================================

    $conn->beginTransaction();

    // ==========================================
    // 12. UPDATE CORPORATE AGENCY
    // ==========================================

    $sql1 = "
        UPDATE corporate_agency SET

            firstname = :firstname,
            lastname = :lastname,

            nominee_name = :nominee_name,
            nominee_relation = :nominee_relation,

            country_code = :country_code,
            contact_no = :contact_no,
            email = :email,

            gender = :gender,
            date_of_birth = :date_of_birth,
            age = :age,

            gst_no = :gst_no,
            amount = :amount,

            country = :country,
            state = :state,
            city = :city,
            pincode = :pincode,

            address = :address,
            note = :note,

            profile_pic = :profile_pic,

            pan_card = :pan_card,
            aadhar_card = :aadhar_card,
            voting_card = :voting_card,

            bank_passbook = :passbook,
            payment_proof = :payment_proof,

            payment_mode = :payment_mode,
            cheque_no = :cheque_no,
            cheque_date = :cheque_date,
            bank_name = :bank_name,
            transaction_no = :transaction_no,

            no_tc_alloted = :no_tc_alloted,
            repay_tenure = :repay_tenure,
            roi = :roi,
            tax = :tax,
            repay_amount = :repay_amount,

            tc_assign_status = :tc_assign_status

        WHERE $identifier_name = :identifier_id
    ";

    $stmt = $conn->prepare($sql1);

    $result = $stmt->execute([

        ':firstname' => $firstname,
        ':lastname' => $lastname,

        ':nominee_name' => $nominee_name,
        ':nominee_relation' => $nominee_relation,

        ':country_code' => $country_code,
        ':contact_no' => $phone,
        ':email' => $email,

        ':gst_no' => $gst_no,
        ':amount' => $amount,

        ':gender' => $gender,
        ':date_of_birth' => $dob,
        ':age' => $age,

        ':country' => $country,
        ':state' => $state,
        ':city' => $city,
        ':pincode' => $pincode,

        ':address' => $address,
        ':note' => $note,

        ':profile_pic' => $profile_pic,

        ':pan_card' => $pan_card,
        ':aadhar_card' => $aadhar_card,
        ':voting_card' => $voting_card,

        ':passbook' => $bank_passbook,
        ':payment_proof' => $payment_proof,

        ':payment_mode' => $payment_mode,
        ':cheque_no' => $cheque_no,
        ':cheque_date' => $cheque_date,
        ':bank_name' => $bank_name,
        ':transaction_no' => $transaction_no,

        ':no_tc_alloted' => $tc_count,
        ':repay_tenure' => $tenure,
        ':roi' => $roi,
        ':tax' => $tax,
        ':repay_amount' => $repayAmount,

        ':tc_assign_status' => $tc_assign_status,

        ':identifier_id' => $identifier_id

    ]);

    if (!$result) {
        throw new Exception("Corporate agency update failed.");
    }

    // ==========================================
    // 13. UPDATE LOGIN TABLE
    // ==========================================

    $sql = "
        UPDATE login
        SET username = :email
        WHERE user_id = :user_id
        AND user_type_id = :user_type_id
    ";

    $stmt2 = $conn->prepare($sql);

    $result2 = $stmt2->execute([

        ':email' => $email,
        ':user_type_id' => $user_type_id,
        ':user_id' => $identifier_id

    ]);

    if (!$result2) {
        throw new Exception("Login update failed.");
    }

    // ==========================================
    // 14. GET REGISTERED TE DETAILS
    // ==========================================

    $reference_no = '';
    $ref_user_type = '';
    $corporate_agency_id = '';

    if ($editfor == 'registered') {

        $sql1 = "
            SELECT
                reference_no,
                user_type,
                corporate_agency_id
            FROM corporate_agency
            WHERE corporate_agency_id = :identifier_id
            AND status = 1
            LIMIT 1
        ";

        $stmt3 = $conn->prepare($sql1);

        $stmt3->execute([
            ':identifier_id' => $identifier_id
        ]);

        $row = $stmt3->fetch(PDO::FETCH_ASSOC);

        if (!$row && !empty($tc_ids)) {
            throw new Exception("Registered Techno Enterprise record not found.");
        }

        if ($row) {

            $reference_no = $row['reference_no'];
            $ref_user_type = $row['user_type'];
            $corporate_agency_id = $row['corporate_agency_id'];

        }

        // ==========================================
        // 15. ALLOT SELECTED TC
        // ==========================================

        if (!empty($tc_ids)) {

            $sql = "
                UPDATE ca_travelagency
                SET
                    registrant = :registrant,
                    reference_no = :new_reference_no
                WHERE ca_travelagency_id = :tc_id
                AND status = 1
            ";

            $stmt4 = $conn->prepare($sql);

            foreach ($tc_ids as $tc_id) {

                $tc_id = trim($tc_id);

                if ($tc_id === '') {
                    continue;
                }

                $tcResult = $stmt4->execute([

                    ':registrant' => $firstname . ' ' . $lastname,
                    ':new_reference_no' => $corporate_agency_id,
                    ':tc_id' => $tc_id

                ]);

                if (!$tcResult) {
                    throw new Exception("TC allotment failed for ID: " . $tc_id);
                }

            }

        }

    }

    // ==========================================
    // 16. INSERT MAIN LOG
    // ==========================================

    $sql3 = "
        INSERT INTO logs
        (
            user_id,
            title,
            message,
            message2,
            reference_no,
            register_by,
            from_whom,
            operation
        )
        VALUES
        (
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

    $stmt5 = $conn->prepare($sql3);

    $result3 = $stmt5->execute([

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
        throw new Exception("Main log insertion failed.");
    }

    // ==========================================
    // 17. INSERT TC ALLOTMENT LOG
    // ==========================================

    if ($editfor == 'registered' && $tc_count > 0) {

        $sql3_1 = "
            INSERT INTO logs
            (
                user_id,
                title,
                message,
                message2,
                reference_no,
                register_by,
                from_whom,
                operation
            )
            VALUES
            (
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

        $stmt6 = $conn->prepare($sql3_1);

        $result3_1 = $stmt6->execute([

            ':user_id' => $identifier_id,
            ':title' => 'TC Allotment',
            ':message' => $tc_message,
            ':message2' => $tc_message2,
            ':reference_no' => $refid,
            ':register_by' => $register_by,
            ':from_whom' => $fromWhom,
            ':operation' => 'TC Allotment'

        ]);

        if (!$result3_1) {
            throw new Exception("TC allotment log insertion failed.");
        }

    }

    // ==========================================
    // 18. COMMIT TRANSACTION
    // ==========================================

    $conn->commit();

    echo 1;

} catch (Throwable $e) {

    // ==========================================
    // 19. ROLLBACK TRANSACTION
    // ==========================================

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log("Techno Enterprise Update Error: " . $e->getMessage());

    echo 0;

}