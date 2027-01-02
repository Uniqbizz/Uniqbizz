<?php

require '../connect.php';

try {

    // ==========================================
    // 1. GET POST DATA
    // ==========================================

    $current_year = date('Y');

    $user_id_name  = $_POST['user_id_name'];
    $registrant    = $_POST['reference_name'];
    $firstname     = $_POST['firstname'];
    $lastname      = $_POST['lastname'];
    $nominee_name  = $_POST['nominee_name'];
    $nominee_relation = $_POST['nominee_relation'];
    $email         = $_POST['email'];
    $gender        = $_POST['gender'];
    $gst_no        = $_POST['gst_no'];
    $country_code  = $_POST['country_code'];
    $phone_no      = $_POST['phone'];
    $amount        = $_POST['amount'];
    $bdate         = $_POST['dob'];

    $profile_pic   = $_POST['profile_pic'];
    $pan_card      = $_POST['pan_card'];
    $aadhar_card   = $_POST['aadhar_card'];
    $voting_card   = $_POST['voting_card'];
    $passbook      = $_POST['passbook'];
    $payment_proof = $_POST['payment_proof'];

    $paymentMode   = $_POST['paymentMode'];
    $chequeNo      = $_POST['chequeNo'];
    $chequeDate    = $_POST['chequeDate'];
    $bankName      = $_POST['bankName'];
    $transactionNo = $_POST['transactionNo'];

    $address       = $_POST['address'];
    $pincode       = $_POST['pincode'];
    $country       = $_POST['country'];
    $state         = $_POST['state'];
    $city          = $_POST['city'];
    $note          = $_POST['note'];
    $converted     = $_POST['converted'];

    $register_as   = $_POST['register_as'];

    $te_lite_flag  = isset($_POST['te_lite_flag'])
        ? (int) $_POST['te_lite_flag']
        : 0;

    $te_gst = isset($_POST['te_gst'])
        ? (int) $_POST['te_gst']
        : 0;

    $te_tab = isset($_POST['te_tab'])
        ? (int) $_POST['te_tab']
        : 0;

    $total_amount = isset($_POST['total_amount'])
        ? (float) $_POST['total_amount']
        : 0;

    $user_type  = "16";
    $register_by = "1";
    $status      = "2";

    // ==========================================
    // 2. CALCULATE AGE
    // ==========================================

    $birthYear = str_split($bdate, 4);
    $birth_year = $birthYear[0];

    $age = $current_year - $birth_year;

    // ==========================================
    // 3. LOG DETAILS
    // ==========================================

    if ($register_as == 'te_lite') {

        $title = "Techno Enterprise Lite";
        $message = "Added new Techno Enterprise Lite by admin";
        $message2 = "Added new Techno Enterprise Lite by admin";

    } else {

        $title = "Techno Enterprise";
        $message = "Added new Techno Enterprise by admin";
        $message2 = "Added new Techno Enterprise by admin";

    }

    $fromWhom = "1";
    $operation = "Add";

    // ==========================================
    // 4. START TRANSACTION
    // ==========================================

    $conn->beginTransaction();

    // ==========================================
    // 5. INSERT CORPORATE AGENCY
    // ==========================================

    $sql = "INSERT INTO `corporate_agency`
        (
            firstname,
            lastname,
            nominee_name,
            nominee_relation,
            email,
            country_code,
            contact_no,
            date_of_birth,
            age,
            gender,
            country,
            state,
            city,
            pincode,
            address,
            note,
            converted,
            profile_pic,
            gst_no,
            amount,
            pan_card,
            aadhar_card,
            voting_card,
            bank_passbook,
            payment_proof,
            user_type,
            registrant,
            payment_mode,
            cheque_no,
            cheque_date,
            bank_name,
            transaction_no,
            reference_no,
            register_by,
            status,
            te_lite_flag
        )
        VALUES
        (
            :firstname,
            :lastname,
            :nominee_name,
            :nominee_relation,
            :email,
            :country_code,
            :contact_no,
            :bdate,
            :age,
            :gender,
            :country,
            :state,
            :city,
            :pincode,
            :address,
            :note,
            :converted,
            :profile_pic,
            :gst_no,
            :amount,
            :pan_card,
            :aadhar_card,
            :voting_card,
            :bank_passbook,
            :payment_proof,
            :user_type,
            :registrant,
            :payment_mode,
            :cheque_no,
            :cheque_date,
            :bank_name,
            :transaction_no,
            :reference_no,
            :register_by,
            :status,
            :te_lite_flag
        )";

    $stmt3 = $conn->prepare($sql);

    $result2 = $stmt3->execute(array(

        ':firstname'       => $firstname,
        ':lastname'        => $lastname,
        ':nominee_name'    => $nominee_name,
        ':nominee_relation'=> $nominee_relation,
        ':email'           => $email,
        ':country_code'    => $country_code,
        ':contact_no'      => $phone_no,
        ':bdate'           => $bdate,
        ':age'             => $age,
        ':gender'          => $gender,
        ':country'         => $country,
        ':state'           => $state,
        ':city'            => $city,
        ':pincode'         => $pincode,
        ':address'         => $address,
        ':note'            => $note,
        ':converted'       => $converted,
        ':profile_pic'     => $profile_pic,
        ':gst_no'          => $gst_no,
        ':amount'          => $amount,
        ':pan_card'        => $pan_card,
        ':aadhar_card'     => $aadhar_card,
        ':voting_card'     => $voting_card,
        ':bank_passbook'   => $passbook,
        ':payment_proof'   => $payment_proof,
        ':user_type'       => $user_type,
        ':registrant'      => $registrant,
        ':payment_mode'    => $paymentMode,
        ':cheque_no'       => $chequeNo,
        ':cheque_date'     => $chequeDate,
        ':bank_name'       => $bankName,
        ':transaction_no'  => $transactionNo,
        ':reference_no'    => $user_id_name,
        ':register_by'     => $register_by,
        ':status'          => $status,
        ':te_lite_flag'    => $te_lite_flag

    ));

    if (!$result2) {
        throw new Exception("Corporate agency insertion failed.");
    }

    // ==========================================
    // 6. GET NEWLY INSERTED CORPORATE AGENCY ID
    // ==========================================

    $te_id = $conn->lastInsertId();

    if (!$te_id) {
        throw new Exception("Unable to retrieve corporate agency ID.");
    }

    // ==========================================
    // 7. INSERT TE LITE ADDITIONAL DETAILS
    // ==========================================

    if ($te_lite_flag == 1) {

        $insertAdditional = "INSERT INTO te_lite_additional_details
            (
                te_id,
                gst_check,
                tab_check,
                total_amount,
                created_date
            )
            VALUES
            (
                :te_id,
                :gst_check,
                :tab_check,
                :total_amount,
                NOW()
            )";

        $stmtAdditional = $conn->prepare($insertAdditional);

        $additionalResult = $stmtAdditional->execute(array(

            ':te_id'        => $te_id,
            ':gst_check'    => $te_gst,
            ':tab_check'    => $te_tab,
            ':total_amount' => $total_amount

        ));

        if (!$additionalResult) {
            throw new Exception("TE Lite additional details insertion failed.");
        }
    }

    // ==========================================
    // 8. INSERT LOGS
    // ==========================================

    $sql2 = "INSERT INTO logs
        (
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
            :title,
            :message,
            :message2,
            :reference_no,
            :register_by,
            :from_whom,
            :operation
        )";

    $stmt = $conn->prepare($sql2);

    $result = $stmt->execute(array(

        ':title'       => $title,
        ':message'     => $message,
        ':message2'    => $message2,
        ':reference_no'=> $user_id_name,
        ':register_by' => $register_by,
        ':from_whom'   => $fromWhom,
        ':operation'   => $operation

    ));

    if (!$result) {
        throw new Exception("Log insertion failed.");
    }

    // ==========================================
    // 9. COMMIT TRANSACTION
    // ==========================================

    $conn->commit();

    echo 1;

} catch (Exception $e) {

    // ==========================================
    // 10. ROLLBACK IF ANY INSERT FAILS
    // ==========================================

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    // Log actual error for debugging
    error_log("TE Registration Error: " . $e->getMessage());

    echo 0;

}

?>