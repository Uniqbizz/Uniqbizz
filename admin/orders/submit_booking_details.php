
<?php

require '../connect.php';

header('Content-Type: application/json; charset=utf-8');

date_default_timezone_set('Asia/Kolkata');

try {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(0);
        exit;
    }

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // --------------------------------------------------
    // 1. COLLECT FORM DATA
    // --------------------------------------------------

    $today = date('Y-m-d H:i:s');

    $cust_id = trim($_POST['customerId'] ?? '');
    $customer_name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone_no'] ?? '');

    $travel_date = $_POST['date'] ?? '';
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

    // Additional form inputs
    $add_coupon_amount = (float)($_POST['add_coupon_amount'] ?? 0);

    $reference_wallet_amount = (float)($_POST['reference_wallet_amount'] ?? 0);
    $discount_wallet_amount = (float)($_POST['discount_wallet_amount'] ?? 0);
    $extended_wallet_amount = (float)($_POST['extended_wallet_amount'] ?? 0);

    // Coupons: support both names for compatibility
    $coupon_codes = $_POST['coupons'] ?? ($_POST['selected_coupons'] ?? []);

    if (!is_array($coupon_codes)) {
        $coupon_codes = ($coupon_codes !== '') ? [$coupon_codes] : [];
    }

    $coupon_codes = array_values(array_filter($coupon_codes, function ($code) {
        return trim((string)$code) !== '' && trim((string)$code) !== 'NA';
    }));

    // Payment details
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

    // Members
    $members = $_POST['members'] ?? [];

    if (!is_array($members)) {
        $members = [];
    }

    // --------------------------------------------------
    // 2. VALIDATION
    // --------------------------------------------------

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

    if ($payment_mode === '') {
        throw new Exception('Please select a payment mode.');
    }

    if (!in_array($pay_type, [0, 1], true)) {
        throw new Exception('Invalid payment type.');
    }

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

        foreach ($paid_amounts as $index => $paid) {

            if (!is_numeric($paid) || (float)$paid <= 0) {
                throw new Exception('Invalid amount for Part ' . ($index + 1));
            }

            if (empty($transaction_dates[$index])) {
                throw new Exception('Payment date missing for Part ' . ($index + 1));
            }

            if (
                $payment_mode === 'online' &&
                trim($transaction_ids[$index]) === ''
            ) {
                throw new Exception('Transaction ID missing for Part ' . ($index + 1));
            }
        }

        if ($payment_id === '') {
            $payment_id = 'Paid_' . date('YmdHis') . mt_rand(100, 999);
        }
    }

    if ($payment_mode === 'cheque') {

        if ($chequeNo === '' || $chequeDate === null || $bankName === '') {
            throw new Exception('Please provide complete cheque details.');
        }
    }

    if ($payment_mode === 'online' && $pay_type === 1 && $transactionNo === '') {
        throw new Exception('Please enter transaction ID.');
    }

    // --------------------------------------------------
    // 3. PREPARE BOOKING VALUES
    // --------------------------------------------------

    $user_cust_id = 'TAadmin';

    // Base package price plus GST, before discounts
    $total_price = $payable_amount + $gst_amount;

    // Final amount after coupon discount
    $final_price = $total_amount;

    $book_status = ($pay_type === 1) ? 1 : 0;

    $invoice_no = 'BH' . date('YmdHis') . mt_rand(100, 999);

    // --------------------------------------------------
    // 4. START TRANSACTION
    // --------------------------------------------------

    $conn->beginTransaction();
    // --------------------------------------------------
    // FETCH PACKAGE NAME
    // --------------------------------------------------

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
    // --------------------------------------------------
    // 5. INSERT BOOKING
    // --------------------------------------------------

    $sql = "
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

    $stmt = $conn->prepare($sql);

    $stmt->execute([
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
        ':coupons_code' => !empty($coupon_codes)
            ? implode(',', $coupon_codes)
            : '',
        ':invoice_no' => $invoice_no,
        ':confirm_status' => 0
    ]);

    $booking_id = (int)$conn->lastInsertId();

    if ($booking_id <= 0) {
        throw new Exception('Booking could not be created.');
    }

    // --------------------------------------------------
    // 6. GENERATE ORDER ID
    // --------------------------------------------------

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

    // --------------------------------------------------
    // 7. INSERT PASSENGER DETAILS
    // --------------------------------------------------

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

    // --------------------------------------------------
    // 8. INSERT PAYMENT DETAILS
    // --------------------------------------------------

    $payment_sql = "
        INSERT INTO direct_customer_booking
        (
            booking_id,
            payment_id,
            payment_mode,
            paid_amount,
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

        // Full payment: insert exactly one payment record
        $payment_stmt->execute([
            ':booking_id' => $booking_id,
            ':payment_id' => $payment_id,
            ':payment_mode' => $payment_mode,
            ':paid_amount' => $final_price,
            ':cheque_no' => $chequeNo,
            ':cheque_date' => $chequeDate,
            ':bank_name' => $bankName,
            ':transaction_id' => $transactionNo,
            ':transaction_date' => $today,
            ':status' => 1
        ]);

    } else {

        // Part payment: insert all instalment records
        foreach ($paid_amounts as $index => $paid_amount) {

            $instalment_number = $index + 1;

            $instalment_payment_id = $payment_id . '_P' . $instalment_number;

            $instalment_transaction_id = trim(
                $transaction_ids[$index] ?? ''
            );

            $payment_stmt->execute([
                ':booking_id' => $booking_id,
                ':payment_id' => $instalment_payment_id,
                ':payment_mode' => $payment_mode,
                ':paid_amount' => (float)$paid_amount,
                ':cheque_no' => $chequeNo,
                ':cheque_date' => $chequeDate,
                ':bank_name' => $bankName,
                ':transaction_id' => $instalment_transaction_id,
                ':transaction_date' => $transaction_dates[$index],
                ':status' => 1
            ]);
        }
    }

    // --------------------------------------------------
    // 9. UPDATE COUPON USAGE
    // --------------------------------------------------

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

    // --------------------------------------------------
    // 10. INSERT BOOKING BILL
    // --------------------------------------------------

    if ($pay_type === 1) {

        // Full payment
        $bill_sql = "
            INSERT INTO booking_direct_bill
            (
                bookings_id,
                total_price,
                ta_markup,
                final_price,
                paymentid,
                amount,
                pay_type,
                status,
                coupon_discount,
                total_net_payable
            )
            VALUES
            (
                :bookings_id,
                :total_price,
                :ta_markup,
                :final_price,
                :paymentid,
                :amount,
                :pay_type,
                :status,
                :coupon_discount,
                :total_net_payable
            )
        ";

        $bill_stmt = $conn->prepare($bill_sql);

        $bill_stmt->execute([
            ':bookings_id' => $booking_id,
            ':total_price' => $total_price,
            ':ta_markup' => 0,
            ':final_price' => $final_price,
            ':paymentid' => $payment_id,
            ':amount' => $final_price,
            ':pay_type' => 1,
            ':status' => 1,
            ':coupon_discount' => $coupon_discount,
            ':total_net_payable' => $payable_amount
        ]);

    } else {

        // Part payment
        $part_values = [];

        foreach ($paid_amounts as $paid) {
            $part_values[] = (float)$paid;
        }

        $part1 = $part_values[0] ?? 0;
        $part2 = $part_values[1] ?? 0;
        $part3 = $part_values[2] ?? 0;

        if ($part_type === 2) {

            $bill_sql = "
                INSERT INTO booking_direct_bill
                (
                    bookings_id,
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
                    total_net_payable
                )
                VALUES
                (
                    :bookings_id,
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
                    :total_net_payable
                )
            ";

            $bill_stmt = $conn->prepare($bill_sql);

            $bill_stmt->execute([
                ':bookings_id' => $booking_id,
                ':total_price' => $total_price,
                ':ta_markup' => 0,
                ':final_price' => $final_price,
                ':paymentid' => $payment_id,
                ':part_pay_1' => $part1,
                ':part_pay_1_status' => 1,
                ':part_pay_2' => $part2,
                ':part_pay_2_status' => 1,
                ':pay_type' => 2,
                ':status' => 0,
                ':coupon_discount' => $coupon_discount,
                ':total_net_payable' => $payable_amount
            ]);

        } else {

            $bill_sql = "
                INSERT INTO booking_direct_bill
                (
                    bookings_id,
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
                    total_net_payable
                )
                VALUES
                (
                    :bookings_id,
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
                    :total_net_payable
                )
            ";

            $bill_stmt = $conn->prepare($bill_sql);

            $bill_stmt->execute([
                ':bookings_id' => $booking_id,
                ':total_price' => $total_price,
                ':ta_markup' => 0,
                ':final_price' => $final_price,
                ':paymentid' => $payment_id,
                ':part_pay_1' => $part1,
                ':part_pay_1_status' => 1,
                ':part_pay_2' => $part2,
                ':part_pay_2_status' => 1,
                ':part_pay_3' => $part3,
                ':part_pay_3_status' => 1,
                ':pay_type' => 3,
                ':status' => 0,
                ':coupon_discount' => $coupon_discount,
                ':total_net_payable' => $payable_amount
            ]);
        }
    }

    // --------------------------------------------------
    // 11. COMMIT
    // --------------------------------------------------

    $conn->commit();

    echo json_encode([
        'status' => true,
        'booking_id' => $booking_id,
        'order_id' => $order_id,
        'customer_name' => $customer_name,
        'package_name' => $package_name,
        'total_amount' => $total_amount,
        'amount_paid' => $pay_type === 0
            ? (float)$paid_amounts[0]
            : $total_amount,
        'payment_id' => $payment_id,
        'pay_type' => $pay_type,
        'part_type' => $part_type
    ]);
    exit;

} catch (Exception $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log('Booking submission error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => $e->getMessage()
    ]);

    exit;
}
?>