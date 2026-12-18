<?php
header('Content-Type: application/json');

require '../../../../../connect.php';

try {

    // ==========================================
    // 1. REQUEST VALIDATION
    // ==========================================

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid request method"
        ]);
        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!is_array($data)) {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid JSON data"
        ]);
        exit;
    }

    function getData($key, $default = null)
    {
        global $data;

        if (!isset($data[$key])) {
            return $default;
        }

        return is_string($data[$key])
            ? trim($data[$key])
            : $data[$key];
    }

    // ==========================================
    // 2. HELPER FUNCTIONS
    // ==========================================

    function divideAmount($totalAmount, $fixedAmount = 3000)
    {
        $parts = [];

        $totalAmount = (int) $totalAmount;
        $fixedAmount = (int) $fixedAmount;

        if ($totalAmount == 10000) {
            $fixedAmount = 2500;
        }

        if ($totalAmount == 25000) {
            $fixedAmount = 5000;
        }

        if ($fixedAmount <= 0) {
            return $parts;
        }

        $fullParts = floor($totalAmount / $fixedAmount);
        $remaining = $totalAmount % $fixedAmount;

        for ($i = 0; $i < $fullParts; $i++) {
            $parts[] = $fixedAmount;
        }

        if ($remaining > 0) {
            $parts[] = $remaining;
        }

        return $parts;
    }

    function generatePaymentID()
    {
        return "PAID" . date("YmdHis");
    }

    function generateUniqueCoupon()
    {
        $year = date("Y");
        $uniquePart = bin2hex(random_bytes(6));

        return strtoupper($year . substr($uniquePart, 0, 11));
    }

    // ==========================================
    // 3. INPUT DATA
    // ==========================================

    $current_year = date('Y');

    $action_type = getData('action_type');

    // CU Reference Details
    $cu_user_id_name = getData('cu_ref_id'); 
    $cu_registrant   = getData('cu_ref_name');

    // TA Reference Details
    $ta_user_id_name = getData('user_id_name');
    $ta_registrant   = getData('reference_name');
    
    // Customer details
    $firstname = getData('firstname');
    $lastname = getData('lastname');
    $email = getData('email');
    $gender = getData('gender');

    $country_code = getData('country_code');
    $phone_no = getData('phone');
    $bdate = getData('dob');

    // Payment details
    $payment_fee = getData('payment_fee', 0);
    $payment_label = getData('payment_label');
    $customer_type = getData('customer_type', $payment_label);

    $paymentMode = getData('payment_mode');
    $chequeNo = getData('cheque_no');
    $chequeDate = getData('cheque_date');
    $bankName = getData('bank_name');
    $transactionNo = getData('transaction_no');

    // Complementary
    $comp_chek = getData('is_complementary', 0);

    // Address
    $country = getData('country');
    $state = getData('state');
    $city = getData('city');
    $pincode = getData('pincode');
    $address = getData('address');
    $note = getData('note');

    // Documents
    $profile_pic = getData('profile_pic');
    $pan_card = getData('pan_card');
    $aadhar_card = getData('aadhar_card');
    $voting_card = getData('voting_card');
    $passbook = getData('passbook');
    $payment_proof = getData('payment_proof');

    // Registration
    $register_by = getData('register_by');
    $user_type = getData('user_type', '10');
    $registrant_id = getData('registrant_id');

    // ==========================================
    // 4. STATUS BASED ON ACTION
    // ==========================================

    if ($action_type == 'draft') {

        $status = 4;

    } elseif ($action_type == 'submit') {

        $status = 2;

    } else {

        echo json_encode([
            "status" => "error",
            "message" => "Invalid action type"
        ]);
        exit;
    }

    // ==========================================
    // 5. BASIC VALIDATION
    // ==========================================

    if (empty($firstname) || empty($lastname) || empty($phone_no)) {
        echo json_encode([
            "status" => "error",
            "message" => "First name, last name and phone are required"
        ]);
        exit;
    }

    if (!is_numeric($payment_fee)) {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid payment fee"
        ]);
        exit;
    }

    // Age calculation
    $birthYear = !empty($bdate)
        ? substr($bdate, 0, 4)
        : $current_year;

    $age = $current_year - intval($birthYear);

    // Empty cheque date should be stored as NULL
    $chequeDate = !empty($chequeDate) ? $chequeDate : null;
    // ==========================================
    // 2. CUSTOMER VALIDATION
    // Exclude Neo Select and Premium
    // ==========================================

    $sqlCust = $conn->prepare("
        SELECT *
        FROM ca_customer
        WHERE ca_customer_id = ?
        AND customer_type NOT IN ('Neo Select', 'Premium')
    ");

    $sqlCust->execute([$cu_user_id_name]);

    $customer = $sqlCust->fetch(PDO::FETCH_ASSOC);

    if (!$customer) {
        echo json_encode([
            "status" => "error",
            "message" => "Customer not found or customer type is Neo Select / Premium"
        ]);
        exit;
    }
    // ==========================================
    // 6. START TRANSACTION
    // ==========================================

    $conn->beginTransaction();

    // ==========================================
    // 7. INSERT CUSTOMER
    // ==========================================

    $sql = "
        INSERT INTO ca_customer
        (
            firstname,
            lastname,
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
            profile_pic,
            pan_card,
            aadhar_card,
            voting_card,
            passbook,
            payment_proof,
            payment_mode,
            cheque_no,
            cheque_date,
            bank_name,
            transaction_no,
            user_type,
            ta_reference_no,
            ta_reference_name,
            reference_no,
            registrant,
            paid_amount,
            customer_type,
            comp_chek,
            register_by,
            status
        )
        VALUES
        (
            :firstname,
            :lastname,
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
            :profile_pic,
            :pan_card,
            :aadhar_card,
            :voting_card,
            :passbook,
            :payment_proof,
            :payment_mode,
            :cheque_no,
            :cheque_date,
            :bank_name,
            :transaction_no,
            :user_type,
            :ta_reference_no,
            :ta_reference_name,
            :reference_no,
            :registrant,
            :paid_amount,
            :customer_type,
            :comp_chek,
            :register_by,
            :status
        )
    ";

    $stmt3 = $conn->prepare($sql);

    $result2 = $stmt3->execute([

        ':firstname' => $firstname,
        ':lastname' => $lastname,
        ':email' => $email,
        ':country_code' => $country_code,
        ':contact_no' => $phone_no,
        ':bdate' => $bdate,
        ':age' => $age,
        ':gender' => $gender,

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
        ':passbook' => $passbook,
        ':payment_proof' => $payment_proof,

        ':payment_mode' => $paymentMode,
        ':cheque_no' => $chequeNo,
        ':cheque_date' => $chequeDate,
        ':bank_name' => $bankName,
        ':transaction_no' => $transactionNo,

        ':user_type' => $user_type,

        ':reference_no'      => $cu_user_id_name,
        ':registrant'        => $cu_registrant,

        ':ta_reference_no'   => $ta_user_id_name,
        ':ta_reference_name' => $ta_registrant,

        ':paid_amount' => $payment_fee,
        ':customer_type' => $customer_type,
        ':comp_chek' => $comp_chek,
        ':register_by' => $register_by,
        ':status' => $status
    ]);

    if (!$result2) {
        throw new Exception("Customer registration failed");
    }

    $customerId = $conn->lastInsertId();

    if (!$customerId) {
        throw new Exception("Customer ID could not be generated");
    }

    // ==========================================
    // 8. COUPON GENERATION
    // ONLY WHEN ACTION TYPE IS SUBMIT
    // ==========================================

    $couponCount = 0;

    if ($action_type == 'submit') {

        switch ($payment_label) {

            case 'Prime':

                $cp_parts = divideAmount($payment_fee);
                $bonusMode = false;
                break;

            case 'Premium':

                $cp_parts = divideAmount($payment_fee);
                $bonusMode = false;
                break;

            case 'Premium Plus':

                $cp_parts = divideAmount(30000);
                $bonusMode = false;
                break;

            case 'Premium Select':

                $cp_parts = divideAmount(30000);
                $bonusMode = false;
                break;

            case 'Premium Select Lite':

                $cp_parts = divideAmount(25000);
                $bonusMode = true;
                break;

            case 'Neo Select':

                $cp_parts = divideAmount(15000, 500);
                $bonusMode = 'neo';
                break;

            default:

                $cp_parts = [];
                $bonusMode = false;
                break;
        }

        if (!empty($cp_parts)) {

            $payment_id = generatePaymentID();

            $couponSql = "
                INSERT INTO cu_coupons
                (
                    user_id,
                    payment_id,
                    code,
                    coupon_amt,
                    usage_status,
                    confirm_status,
                    bonus_check
                )
                VALUES
                (
                    :user_id,
                    :payment_id,
                    :code,
                    :coupon_amt,
                    0,
                    0,
                    :bonus_check
                )
            ";

            $stmtCoupon = $conn->prepare($couponSql);

            $counter = 0;

            foreach ($cp_parts as $coupon_amt) {

                $counter++;

                $bonus_check = 0;

                // Premium Select Lite: fifth coupon is bonus
                if ($bonusMode === true && $counter == 5) {
                    $bonus_check = 1;
                }

                $stmtCoupon->execute([

                    ':user_id' => $customerId,
                    ':payment_id' => $payment_id,
                    ':code' => generateUniqueCoupon(),
                    ':coupon_amt' => $coupon_amt,
                    ':bonus_check' => $bonus_check

                ]);

                $couponCount++;
            }
        }
    }

    // ==========================================
    // 9. INSERT LOG
    // ==========================================

    $title = "Customer";

    if ($action_type == 'draft') {

        $message = "Saved customer registration as draft";
        $message2 = "Saved customer registration as draft";

    } else {

        $message = "Added new Customer";
        $message2 = "Added new Customer";
    }

    // Prioritize CU reference ID
    $logReference = $cu_user_id_name ?: $ta_user_id_name;

    $fromWhom = "10";

    $sql3 = "
        INSERT INTO logs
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
        )
    ";

    $stmtLog = $conn->prepare($sql3);

    $stmtLog->execute([

        ':title' => $title,
        ':message' => $message,
        ':message2' => $message2,
        ':reference_no' => $logReference,
        ':register_by' => $register_by,
        ':from_whom' => $fromWhom,
        ':operation' => 'Add'

    ]);

    // ==========================================
    // 10. COMMIT TRANSACTION
    // ==========================================

    $conn->commit();

    echo json_encode([

        "status" => "success",

        "message" => ($action_type == 'draft')
            ? "Customer draft saved successfully"
            : "Customer added successfully",

        "customer_id" => $customerId,
        "customer_status" => $status,
        "action_type" => $action_type,
        "coupon_count" => $couponCount

    ]);

} catch (Throwable $e) {

    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log("Customer Registration Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([

        "status" => "error",
        "message" => "Customer registration failed",
        "error" => $e->getMessage()

    ]);
}
?>