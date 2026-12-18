<?php

header("Content-Type: application/json; charset=UTF-8");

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

    // Capture JSON data
    $data = json_decode(file_get_contents('php://input'), true);

    if (!is_array($data)) {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid JSON data"
        ]);
        exit;
    }

    // User ID from input
    $userId = isset($data['user_id'])
        ? trim($data['user_id'])
        : '';

    if (empty($userId)) {
        echo json_encode([
            "status" => "error",
            "message" => "User ID is required"
        ]);
        exit;
    }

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

    $sqlCust->execute([$userId]);

    $customer = $sqlCust->fetch(PDO::FETCH_ASSOC);

    if (!$customer) {
        echo json_encode([
            "status" => "error",
            "message" => "Customer not found or customer type is Neo Select / Premium"
        ]);
        exit;
    }

    // ==========================================
    // 3. FETCH ACTIVE REFERRALS
    // ==========================================

    $stmt2 = $conn->prepare("
        SELECT *
        FROM ca_customer
        WHERE reference_no = :userId
        AND status = '1'
        ORDER BY register_date DESC
    ");

    $stmt2->execute([
        ':userId' => $userId
    ]);

    $referrals = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    $response = [];

    // ==========================================
    // 4. PROCESS EACH REFERRAL
    // ==========================================

    foreach ($referrals as $referral) {

        $id = $referral['ca_customer_id'];

        $firstName = $referral['firstname'];
        $lastName = $referral['lastname'];

        $profilePic = $referral['profile_pic'];
        $status = $referral['status'];

        // Registration date
        $rdate = '';

        if (!empty($referral['register_date'])) {
            $rd = new DateTime($referral['register_date']);
            $rdate = $rd->format('d-m-Y');
        }

        // ==========================================
        // TOTAL REFERRALS
        // ==========================================

        $stmt4 = $conn->prepare("
            SELECT COUNT(*)
            FROM ca_customer
            WHERE reference_no = ?
        ");

        $stmt4->execute([$id]);

        $count = (int) $stmt4->fetchColumn();

        // ==========================================
        // ACTIVE REFERRALS THIS MONTH
        // ==========================================

        $stmt4 = $conn->prepare("
            SELECT COUNT(*)
            FROM ca_customer
            WHERE reference_no = ?
            AND status = '1'
            AND MONTH(register_date) = MONTH(CURDATE())
            AND YEAR(register_date) = YEAR(CURDATE())
        ");

        $stmt4->execute([$id]);

        $activeCount = (int) $stmt4->fetchColumn();

        // ==========================================
        // INACTIVE REFERRALS THIS MONTH
        // ==========================================

        $stmt4 = $conn->prepare("
            SELECT COUNT(*)
            FROM ca_customer
            WHERE reference_no = ?
            AND status = '3'
            AND MONTH(register_date) = MONTH(CURDATE())
            AND YEAR(register_date) = YEAR(CURDATE())
        ");

        $stmt4->execute([$id]);

        $inactiveCount = (int) $stmt4->fetchColumn();

        // ==========================================
        // RESPONSE
        // ==========================================

        $response[] = [
            'ca_customer_id' => $id,
            'name' => trim($firstName . ' ' . $lastName),
            'register_date' => $rdate,
            'profile_pic' => $profilePic,
            'status' => $status,
            'total_referrals' => $count,
            'active_referrals' => $activeCount,
            'inactive_referrals' => $inactiveCount
        ];
    }

    // ==========================================
    // 5. FINAL JSON RESPONSE
    // ==========================================

    echo json_encode([
        'status' => 'success',
        'data' => $response
    ]);

} catch (Throwable $e) {

    error_log("Referral API Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => 'error',
        'message' => 'Something went wrong while fetching referrals',
        'error' => $e->getMessage()
    ]);
}
?>