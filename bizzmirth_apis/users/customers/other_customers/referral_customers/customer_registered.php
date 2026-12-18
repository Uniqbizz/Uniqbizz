<?php
header('Content-Type: application/json');
require '../../../../../connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'api_status' => 'error',
        'error' => 'Only POST requests allowed'
    ]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$userType = $input['userType'] ?? null;
$userId = $input['userId'] ?? null;

if (!$userType || !$userId) {
    echo json_encode([
        'api_status' => 'error',
        'error' => 'userType and userId required'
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
if ($userType == "10") {
    $sql = "SELECT * FROM `ca_customer` WHERE reference_no = :userId AND (status = '1' OR status = '3')";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':userId', $userId);
    $stmt->execute();
    
    $userCACUs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'status' => 'success',
            'data' => $userCACUs
        ]);
    } else {
        echo json_encode([
            'status' => 'success',
            'message' => 'No registered customers found',
            'data' => []
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'error' => 'Invalid userType'
    ]);
}
?>