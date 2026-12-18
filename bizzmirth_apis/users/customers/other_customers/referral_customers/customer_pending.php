<?php
header('Content-Type: application/json');
// Include the connection file
require '../../../../../connect.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Only POST requests are allowed']);
    exit;
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Get inputs
$userType = $input['user_type'] ?? null;
$userId = $input['user_id'] ?? null;

// Check required inputs
if (!$userType || !$userId) {
    echo json_encode(['error' => 'Both userType and userId are required']);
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

// Main logic - only for userType "10"
if ($userType == "10") {
    $sql = "SELECT * FROM `ca_customer` WHERE reference_no = :userId AND status IN('2','0','4')";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':userId', $userId, PDO::PARAM_STR);
    $stmt->execute();
    $stmt->setFetchMode(PDO::FETCH_ASSOC);
    
    $result = [];
    
    if ($stmt->rowCount() > 0) {
        // Create single response object with array of data
        $response = [
            'status' => 'success',
            'data' => []
        ];
        
        foreach ($stmt->fetchAll() as $row) {
            // Format dates exactly as in your code
            $bd = new DateTime($row['date_of_birth']);
            $bdate = $bd->format('d-m-Y');
            $dt = new DateTime($row['added_on']);
            $datev = $dt->format('d-m-Y');
            
            // Get status exactly as in your code
            $statusText = '';
            if ($row['status'] == '2') {
                $statusText = 'Pending';
            }else if ($row['status'] == '4') {
                $statusText = 'Draft';
            } else {
                $statusText = 'Deleted';
            }
            
            // Add each customer to the data array
            $response['data'][] = [
                'id' => $row['id'],
                'profile_pic' => $row['profile_pic'],
                'name' => $row['firstname'] . ' ' . $row['lastname'],
                
                    'ta_reference' => $row['ta_reference_no'] . ' ' . $row['ta_reference_name'],
                    'reference' => $row['reference_no'] . ' ' . $row['registrant'],
                'customer_type' => $row['customer_type'],
                'contact_no' => $row['contact_no'],
                'register_date' => $datev,
                'status' => $statusText,
                'status_code' => $row['status']
            ];
        }

        // Output JSON
        echo json_encode($response);
        
    } else {
        // No results found
        echo json_encode([
            'status' => 'success',
            'message' => 'No Pending Customers',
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