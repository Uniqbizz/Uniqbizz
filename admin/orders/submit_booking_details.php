
<?php

require '../connect.php';

header('Content-Type: application/json; charset=utf-8');

date_default_timezone_set('Asia/Kolkata');

try {

    // ==================================================
    // 1. METHOD AND PDO CONFIGURATION
    // ==================================================

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        http_response_code(405);

        echo json_encode([
            'status' => false,
            'message' => 'Method not allowed.'
        ]);

        exit;
    }

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ==================================================
    // 2. COLLECT FORM DATA
    // ==================================================

    $today = date('Y-m-d H:i:s');

    $cust_id = trim($_POST['customerId'] ?? '');
    $customer_name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone_no'] ?? '');

    $travel_date = trim($_POST['date'] ?? '');
    $package_id = (int)($_POST['package_id'] ?? 0);

    $adults = (int)($_POST['adults'] ?? 0);
    $children = (int)($_POST['child'] ?? 0);
    $infants = (int)($_POST['infants'] ?? 0);

    $adult_price = (float)($_POST['apackage_price'] ?? 0);
    $child_price = (float)($_POST['cpackage_price'] ?? 0);

    $gst = (float)($_POST['gst'] ?? 0);
    $gst_amount = (float)($_POST['gst_amount'] ?? 0);

    $payable_amount = (float)($_POST['payable_amount'] ?? 0);
    $coupon_discount = (float)($_POST['coupon_amount'] ?? 0);
    $total_amount = (float)($_POST['total_amount'] ?? 0);

    $add_coupon_amount = (float)($_POST['add_coupon_amount'] ?? 0);

    $reference_wallet_amount = (float)($_POST['reference_wallet_amount'] ?? 0);
    $discount_wallet_amount = (float)($_POST['discount_wallet_amount'] ?? 0);
    $extended_wallet_amount = (float)($_POST['extended_wallet_amount'] ?? 0);

    // ==================================================
    // 3. COUPON DETAILS
    // ==================================================

    $coupon_codes = $_POST['coupons'] ?? ($_POST['selected_coupons'] ?? []);

    if (!is_array($coupon_codes)) {
        $coupon_codes = ($coupon_codes !== '') ? [$coupon_codes] : [];
    }

    $coupon_codes = array_values(array_filter($coupon_codes, function ($code) {

        return trim((string)$code) !== '' &&
            trim((string)$code) !== 'NA';

    }));

    /*
     * Expected frontend format:
     *
     * coupons[] = COUPON100
     * coupons[] = COUPON200
     *
     * coupon_amounts[] = 500
     * coupon_amounts[] = 300
     */

    $coupon_amounts = $_POST['coupon_amounts'] ?? [];

    if (!is_array($coupon_amounts)) {
        $coupon_amounts = [];
    }

    $coupon_details = [];

    foreach ($coupon_codes as $index => $code) {

        $coupon_details[] = [
            'code' => (string)$code,
            'amount' => (float)($coupon_amounts[$index] ?? 0)
        ];
    }

    $coupons_json = json_encode(
        $coupon_details,
        JSON_UNESCAPED_UNICODE
    );

    if ($coupons_json === false) {
        throw new Exception('Unable to encode coupon details.');
    }

    // ==================================================
    // 4. PAYMENT DETAILS
    // ==================================================

    $payment_mode = trim($_POST['payment'] ?? '');

    $payment_id = trim($_POST['payment_id'] ?? '');

    $pay_type = (int)($_POST['pay_type'] ?? 1);
    $part_type = (int)($_POST['part_type'] ?? 1);

    $chequeNo = trim($_POST['chequeNo'] ?? '');
    $chequeDate = $_POST['chequeDate'] ?? null;
    $bankName = trim($_POST['bankName'] ?? '');

    $transactionNo = trim($_POST['transactionNo'] ?? '');

    // Instalment arrays

    $paid_amounts = $_POST['paid_amount'] ?? [];
    $transaction_dates = $_POST['transaction_date'] ?? [];
    $transaction_ids = $_POST['transaction_id'] ?? [];

    if (!is_array($paid_amounts)) {
        $paid_amounts = [];
    }

    if (!is_array($transaction_dates)) {
        $transaction_dates = [];
    }

    if (!is_array($transaction_ids)) {
        $transaction_ids = [];
    }

    // ==================================================
    // 5. PASSENGER DETAILS
    // ==================================================

    $members = $_POST['members'] ?? [];

    if (!is_array($members)) {
        $members = [];
    }

    // ==================================================
    // 6. VALIDATION
    // ==================================================

    if (
        $cust_id === '' ||
        $customer_name === '' ||
        $email === '' ||
        $phone === '' ||
        $travel_date === '' ||
        $package_id <= 0
    ) {
        throw new Exception('Missing customer, package or travel details.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email address.');
    }

    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        throw new Exception('Invalid phone number.');
    }

    $travel_date_obj = DateTime::createFromFormat('Y-m-d', $travel_date);

    if (
        !$travel_date_obj ||
        $travel_date_obj->format('Y-m-d') !== $travel_date
    ) {
        throw new Exception('Invalid travel date.');
    }

    if ($adults < 0 || $children < 0 || $infants < 0) {
        throw new Exception('Invalid passenger count.');
    }

    if ($adults + $children + $infants <= 0) {
        throw new Exception('At least one passenger is required.');
    }

    if ($payment_mode === '') {
        throw new Exception('Please select a payment mode.');
    }

    if (!in_array($pay_type, [0, 1], true)) {
        throw new Exception('Invalid payment type.');
    }

    // ==================================================
    // 7. FULL / PART PAYMENT VALIDATION
    // ==================================================

    if ($pay_type === 1) {

        $part_type = 1;

        if ($total_amount <= 0) {
            throw new Exception('Invalid total amount.');
        }

        if ($payment_id === '') {
            throw new Exception('Payment ID is missing.');
        }

    } else {

        if (!in_array($part_type, [2, 3], true)) {
            throw new Exception('Invalid part payment selection.');
        }

        $expected_parts = $part_type;

        if (
            count($paid_amounts) !== $expected_parts ||
            count($transaction_dates) !== $expected_parts 
        ) {
            throw new Exception('Instalment details are incomplete.');
        }

        $instalment_total = 0;

        foreach ($paid_amounts as $index => $paid) {

            if (!is_numeric($paid) || (float)$paid <= 0) {
                throw new Exception(
                    'Invalid amount for Part ' . ($index + 1)
                );
            }

            $instalment_total += (float)$paid;

            if (empty($transaction_dates[$index])) {
                throw new Exception(
                    'Payment date missing for Part ' . ($index + 1)
                );
            }

            $date_obj = DateTime::createFromFormat(
                'Y-m-d',
                $transaction_dates[$index]
            );

            if (
                !$date_obj ||
                $date_obj->format('Y-m-d') !== $transaction_dates[$index]
            ) {
                throw new Exception(
                    'Invalid payment date for Part ' . ($index + 1)
                );
            }

            if (
                $payment_mode === 'online' &&
                trim((string)$transaction_ids[$index]) === ''
            ) {
                throw new Exception(
                    'Transaction ID missing for Part ' . ($index + 1)
                );
            }
        }

        if ($instalment_total > $total_amount + 0.01) {
            throw new Exception(
                'Instalment total cannot exceed the booking amount.'
            );
        }

        if ($payment_id === '') {
            $payment_id = 'Paid_' . date('YmdHis') . mt_rand(100, 999);
        }
    }

    // ==================================================
    // 8. MODE-SPECIFIC VALIDATION
    // ==================================================

    if ($payment_mode === 'cheque') {

        if (
            $chequeNo === '' ||
            empty($chequeDate) ||
            $bankName === ''
        ) {
            throw new Exception('Please provide complete cheque details.');
        }

    }

    if (
        $payment_mode === 'online' &&
        $pay_type === 1 &&
        $transactionNo === ''
    ) {
        throw new Exception('Please enter transaction ID.');
    }

    // ==================================================
    // 9. PREPARE BOOKING VALUES
    // ==================================================

    $user_cust_id = 'TAadmin';

    $total_price = $payable_amount + $gst_amount;

    $final_price = $total_amount;

    $book_status = ($pay_type === 1) ? 1 : 0;

    $invoice_no = 'BH' . date('YmdHis') . mt_rand(100, 999);

    // Amount actually received according to submitted details
    $amount_paid = ($pay_type === 1)
        ? $final_price
        : array_sum(array_map('floatval', $paid_amounts));

    // ==================================================
    // 10. START TRANSACTION
    // ==================================================

    $conn->beginTransaction();

    // ==================================================
    // 11. FETCH PACKAGE NAME
    // ==================================================

    $package_stmt = $conn->prepare("
        SELECT name
        FROM package
        WHERE id = :package_id
        LIMIT 1
    ");

    $package_stmt->execute([
        ':package_id' => $package_id
    ]);

    $package_name = $package_stmt->fetchColumn();

    if ($package_name === false) {
        throw new Exception('Package not found.');
    }

    // ==================================================
    // 12. INSERT BOOKING
    // ==================================================

    $booking_sql = "
        INSERT INTO bookings
        (
            package_id,
            payment_id,
            ta_id,
            customer_id,
            name,
            email,
            phone,
            date,
            adults,
            children,
            infants,
            status,
            created_date,
            coupons_code,
            invoice_no,
            confirm_status
        )
        VALUES
        (
            :package_id,
            :payment_id,
            :ta_id,
            :customer_id,
            :name,
            :email,
            :phone,
            :date,
            :adults,
            :children,
            :infants,
            :status,
            :created_date,
            :coupons_code,
            :invoice_no,
            :confirm_status
        )
    ";

    $booking_stmt = $conn->prepare($booking_sql);

    $booking_stmt->execute([
        ':package_id' => $package_id,
        ':payment_id' => $payment_id,
        ':ta_id' => $user_cust_id,
        ':customer_id' => $cust_id,
        ':name' => $customer_name,
        ':email' => $email,
        ':phone' => $phone,
        ':date' => $travel_date,
        ':adults' => $adults,
        ':children' => $children,
        ':infants' => $infants,
        ':status' => $book_status,
        ':created_date' => $today,
        ':coupons_code' => $coupons_json,
        ':invoice_no' => $invoice_no,
        ':confirm_status' => 0
    ]);

    $booking_id = (int)$conn->lastInsertId();

    if ($booking_id <= 0) {
        throw new Exception('Booking could not be created.');
    }

    // ==================================================
    // 13. GENERATE ORDER ID
    // ==================================================

    $year = date('Y');
    $month = (int)date('n');

    $book_id = (100000 * $month) + $booking_id;

    $order_id = $year . $book_id;

    $order_stmt = $conn->prepare("
        UPDATE bookings
        SET order_id = :order_id
        WHERE id = :booking_id
    ");

    $order_stmt->execute([
        ':order_id' => $order_id,
        ':booking_id' => $booking_id
    ]);

    // ==================================================
    // 14. INSERT PASSENGER DETAILS
    // ==================================================

    if (!empty($members)) {

        $member_sql = "
            INSERT INTO booking_member_details
            (
                bookings_id,
                name,
                age,
                gender
            )
            VALUES
            (
                :bookings_id,
                :name,
                :age,
                :gender
            )
        ";

        $member_stmt = $conn->prepare($member_sql);

        foreach ($members as $member) {

            $member_name = trim($member['name'] ?? '');
            $member_age = (int)($member['age'] ?? 0);
            $member_gender = trim($member['gender'] ?? '');

            if (
                $member_name === '' ||
                $member_age < 0 ||
                $member_gender === ''
            ) {
                throw new Exception('Invalid passenger details.');
            }

            $member_stmt->execute([
                ':bookings_id' => $booking_id,
                ':name' => $member_name,
                ':age' => $member_age,
                ':gender' => $member_gender
            ]);
        }
    }

    // ==================================================
    // 15. INSERT PAYMENT DETAILS
    // ==================================================

    $payment_sql = "
        INSERT INTO direct_customer_booking
        (
            booking_id,
            payment_id,
            payment_mode,
            paid_amount,
            adult_price,
            child_price,
            cheque_no,
            cheque_date,
            bank_name,
            transaction_id,
            transaction_date,
            status
        )
        VALUES
        (
            :booking_id,
            :payment_id,
            :payment_mode,
            :paid_amount,
            :adult_price,
            :child_price,
            :cheque_no,
            :cheque_date,
            :bank_name,
            :transaction_id,
            :transaction_date,
            :status
        )
    ";

    $payment_stmt = $conn->prepare($payment_sql);

    if ($pay_type === 1) {

        $payment_stmt->execute([
            ':booking_id' => $booking_id,
            ':payment_id' => $payment_id,
            ':payment_mode' => $payment_mode,
            ':paid_amount' => $final_price,
            ':adult_price' => $adult_price,
            ':child_price' => $child_price,
            ':cheque_no' => $chequeNo,
            ':cheque_date' => $chequeDate,
            ':bank_name' => $bankName,
            ':transaction_id' => $transactionNo,
            ':transaction_date' => $today,
            ':status' => 1
        ]);

    } else {

        foreach ($paid_amounts as $index => $paid_amount) {

            $instalment_number = $index + 1;

            $instalment_payment_id = $payment_id . '_P' . $instalment_number;

            $instalment_transaction_id = trim(
                (string)($transaction_ids[$index] ?? '')
            );

            $payment_stmt->execute([
                ':booking_id' => $booking_id,
                ':payment_id' => $instalment_payment_id,
                ':payment_mode' => $payment_mode,
                ':paid_amount' => (float)$paid_amount,
                ':adult_price' => $adult_price,
                ':child_price' => $child_price,
                ':cheque_no' => $chequeNo,
                ':cheque_date' => $chequeDate,
                ':bank_name' => $bankName,
                ':transaction_id' => $instalment_transaction_id,
                ':transaction_date' => $transaction_dates[$index],
                ':status' => 1
            ]);
        }
    }

    // ==================================================
    // 16. UPDATE COUPON USAGE
    // ==================================================

    if (!empty($coupon_codes)) {

        $coupon_update = $conn->prepare("
            UPDATE cu_coupons
            SET usage_status = 1
            WHERE code = :code
        ");

        foreach ($coupon_codes as $code) {

            $coupon_update->execute([
                ':code' => $code
            ]);
        }
    }

    // ==================================================
    // 17. INSERT BOOKING BILL
    // ==================================================

    $part1 = 0;
    $part2 = 0;
    $part3 = 0;

    $part1_status = 0;
    $part2_status = 0;
    $part3_status = 0;

    if ($pay_type === 0) {

        $part1 = (float)($paid_amounts[0] ?? 0);
        $part2 = (float)($paid_amounts[1] ?? 0);
        $part3 = (float)($paid_amounts[2] ?? 0);

        // Retaining the existing all-instalments-paid behaviour
        $part1_status = 1;
        $part2_status = 1;
        $part3_status = ($part_type === 3) ? 1 : 0;
    }

    if ($pay_type === 1) {

        $bill_sql = "
            INSERT INTO booking_direct_bill
            (
                bookings_id,
                gst_amount,
                total_price,
                ta_markup,
                final_price,
                paymentid,
                amount,
                pay_type,
                status,
                coupon_discount,
                additional_discount,
                total_net_payable
            )
            VALUES
            (
                :bookings_id,
                :gst_amount,
                :total_price,
                :ta_markup,
                :final_price,
                :paymentid,
                :amount,
                :pay_type,
                :status,
                :coupon_discount,
                :additional_discount,
                :total_net_payable
            )
        ";

        $bill_stmt = $conn->prepare($bill_sql);

        $bill_stmt->execute([
            ':bookings_id' => $booking_id,
            ':gst_amount' => $gst_amount,
            ':total_price' => $total_price,
            ':ta_markup' => 0,
            ':final_price' => $final_price,
            ':paymentid' => $payment_id,
            ':amount' => $final_price,
            ':pay_type' => 1,
            ':status' => 1,
            ':coupon_discount' => $coupon_discount,
            ':additional_discount' => $add_coupon_amount,
            ':total_net_payable' => $payable_amount
        ]);

    } else {

        if ($part_type === 2) {

            $bill_sql = "
                INSERT INTO booking_direct_bill
                (
                    bookings_id,
                    gst_amount,
                    total_price,
                    ta_markup,
                    final_price,
                    paymentid,
                    part_pay_1,
                    part_pay_1_status,
                    part_pay_2,
                    part_pay_2_status,
                    pay_type,
                    status,
                    coupon_discount,
                    additional_discount,
                    total_net_payable
                )
                VALUES
                (
                    :bookings_id,
                    :gst_amount,
                    :total_price,
                    :ta_markup,
                    :final_price,
                    :paymentid,
                    :part_pay_1,
                    :part_pay_1_status,
                    :part_pay_2,
                    :part_pay_2_status,
                    :pay_type,
                    :status,
                    :coupon_discount,
                    :additional_discount,
                    :total_net_payable
                )
            ";

            $bill_stmt = $conn->prepare($bill_sql);

            $bill_stmt->execute([
                ':bookings_id' => $booking_id,
                ':gst_amount' => $gst_amount,
                ':total_price' => $total_price,
                ':ta_markup' => 0,
                ':final_price' => $final_price,
                ':paymentid' => $payment_id,
                ':part_pay_1' => $part1,
                ':part_pay_1_status' => $part1_status,
                ':part_pay_2' => $part2,
                ':part_pay_2_status' => $part2_status,
                ':pay_type' => 2,
                ':status' => 0,
                ':coupon_discount' => $coupon_discount,
                ':additional_discount' => $add_coupon_amount,
                ':total_net_payable' => $payable_amount
            ]);

        } else {

            $bill_sql = "
                INSERT INTO booking_direct_bill
                (
                    bookings_id,
                    gst_amount,
                    total_price,
                    ta_markup,
                    final_price,
                    paymentid,
                    part_pay_1,
                    part_pay_1_status,
                    part_pay_2,
                    part_pay_2_status,
                    part_pay_3,
                    part_pay_3_status,
                    pay_type,
                    status,
                    coupon_discount,
                    additional_discount,
                    total_net_payable
                )
                VALUES
                (
                    :bookings_id,
                    :gst_amount,
                    :total_price,
                    :ta_markup,
                    :final_price,
                    :paymentid,
                    :part_pay_1,
                    :part_pay_1_status,
                    :part_pay_2,
                    :part_pay_2_status,
                    :part_pay_3,
                    :part_pay_3_status,
                    :pay_type,
                    :status,
                    :coupon_discount,
                    :additional_discount,
                    :total_net_payable
                )
            ";

            $bill_stmt = $conn->prepare($bill_sql);

            $bill_stmt->execute([
                ':bookings_id' => $booking_id,
                ':gst_amount' => $gst_amount,
                ':total_price' => $total_price,
                ':ta_markup' => 0,
                ':final_price' => $final_price,
                ':paymentid' => $payment_id,
                ':part_pay_1' => $part1,
                ':part_pay_1_status' => $part1_status,
                ':part_pay_2' => $part2,
                ':part_pay_2_status' => $part2_status,
                ':part_pay_3' => $part3,
                ':part_pay_3_status' => $part3_status,
                ':pay_type' => 3,
                ':status' => 0,
                ':coupon_discount' => $coupon_discount,
                ':additional_discount' => $add_coupon_amount,
                ':total_net_payable' => $payable_amount
            ]);
        }
    }

    // ==================================================
    // 18. COMMIT TRANSACTION
    // ==================================================

    $conn->commit();

    // ==================================================
    // 19. SUCCESS RESPONSE
    // ==================================================

    echo json_encode([
        'status' => true,
        'message' => 'Booking submitted successfully.',
        'booking_id' => $booking_id,
        'order_id' => $order_id,
        'invoice_no' => $invoice_no,
        'customer_name' => $customer_name,
        'package_name' => $package_name,
        'total_amount' => $total_amount,
        'amount_paid' => $amount_paid,
        'payment_id' => $payment_id,
        'pay_type' => $pay_type,
        'part_type' => $part_type,
        'coupons' => $coupon_details
    ]);

    exit;

} catch (Exception $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log(
        'Booking submission error: ' . $e->getMessage()
    );

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => $e->getMessage()
    ]);

    exit;
}
?>