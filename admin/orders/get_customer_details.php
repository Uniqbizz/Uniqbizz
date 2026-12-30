<?php
require '../connect.php';

header('Content-Type: application/json');

if (isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];

    // Fetch customer info
    $stmt2 = $conn->prepare("SELECT * FROM ca_customer WHERE ca_customer_id = ? AND status = '1'");
    $stmt2->execute([$user_id]);
    $cuS = $stmt2->fetch(PDO::FETCH_ASSOC);

    // Fetch all unused & confirmed coupons for the customer
    $sql = "SELECT code, coupon_amt FROM cu_coupons 
            WHERE user_id = :user_id 
            AND confirm_status = :confirm_status 
            AND usage_status = :usage_status";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':user_id' => $user_id,
        ':confirm_status' => 1,
        ':usage_status' => 0
    ]);
    $coupons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Separate code and amount into separate arrays
    $couponCodes = [];
    $couponAmts = [];
    foreach ($coupons as $coupon) {
        $couponCodes[] = $coupon['code'];
        $couponAmts[]  = $coupon['coupon_amt'];
    }
    // Reference Wallet Balance
    $referenceWalletStmt = $conn->prepare("
        SELECT balance
        FROM customer_reference_wallet_utilization
        WHERE customer_id = :customer_id
        ORDER BY id DESC
        LIMIT 1
    ");
    $referenceWalletStmt->execute([':customer_id' => $user_id]);
    $referenceWalletBalance = $referenceWalletStmt->fetchColumn() ?: 0;


    // Discount Wallet Balance
    $discountWalletStmt = $conn->prepare("
        SELECT balance
        FROM customer_discount_wallet_utilization
        WHERE customer_id = :customer_id
        ORDER BY id DESC
        LIMIT 1
    ");
    $discountWalletStmt->execute([':customer_id' => $user_id]);
    $discountWalletBalance = $discountWalletStmt->fetchColumn() ?: 0;


    // Extended Wallet Balance
    $extendedWalletStmt = $conn->prepare("
        SELECT balance
        FROM customer_extended_wallet_utilization
        WHERE customer_id = :customer_id
        ORDER BY id DESC
        LIMIT 1
    ");
    $extendedWalletStmt->execute([':customer_id' => $user_id]);
    $extendedWalletBalance = $extendedWalletStmt->fetchColumn() ?: 0;


    if ($cuS || !empty($couponCodes)) {
        $result = [
            'status'      => 'success',
            'custName'    => $cuS['firstname'] . ' ' . $cuS['lastname'],
            'custEmail'   => $cuS['email'],
            'custPhone'   => $cuS['contact_no'],
            'custAge'     => $cuS['age'],
            'custGender'  => strtolower($cuS['gender']),
            'custType'  => $cuS['customer_type'],
            'couponCodes' => $couponCodes,
            'couponAmts'  => $couponAmts,
            // Wallet balances
            'reference_wallet_balance' => (float)$referenceWalletBalance,
            'discount_wallet_balance' => (float)$discountWalletBalance,
            'extended_wallet_balance' => (float)$extendedWalletBalance
        ];
    } else {
        $result = [
            'status'      => 'fail',
            'custName'    => '',
            'custEmail'   => '',
            'custPhone'   => '',
            'custAge'     => '',
            'custGender'  => '',
            'couponCodes' => [],
            'couponAmts'  => [],
            // Wallet balances
            'reference_wallet_balance' => '',
            'discount_wallet_balance' => '',
            'extended_wallet_balance' => ''
        ];
    }

    echo json_encode($result);
}
?>
