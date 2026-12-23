<?php
require '../../../../../connect.php';

header('Content-Type: application/json');

$request = json_decode(file_get_contents('php://input'), true);

$userId = $request['user_id'] ?? null;
$userType = $request['user_type'] ?? null;
$month = isset($request['month']) ? (int)$request['month'] : null;
$year = isset($request['year']) ? (int)$request['year'] : null;

$tdsPercentage = 2 / 100;
$isAllTime = empty($month) && empty($year);

$response = [
    'status' => 'error',
    'message' => '',
    'month' => $month,
    'year' => $year,
    'data' => []
];

function truncateToTwoDecimals($num)
{
    return floor($num * 100) / 100;
}

try {
    if (!$userId || !$userType) {
        throw new Exception("Missing userId or userType");
    }

    $typeMap = [
        '36' => ['col' => 'bch', 'calc' => 'bch_amt']
    ];

    if (!isset($typeMap[$userType])) {
        throw new Exception("Invalid userType");
    }

    $map = $typeMap[$userType];
    $col = $map['col'];

    // ✅ WHERE clause
    
    $where = "p.{$col}_id = :userId";

    if (!$isAllTime) {
        $where .= " AND YEAR(p.created_date) = :year AND MONTH(p.created_date) = :month";
    }

    // ✅ MAIN QUERY (JOIN instead of N+1)
    $sql = "
        SELECT 
            p.*,
            pkg.name AS package_name,
            cu.firstname,
            cu.lastname
        FROM product_payout p
        LEFT JOIN package pkg ON pkg.id = p.package_id
        LEFT JOIN ca_customer cu ON cu.ca_customer_id = p.cu_id
        WHERE $where
        ORDER BY p.created_date DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':userId', $userId);

    if (!$isAllTime) {
        $stmt->bindParam(':year', $year);
        $stmt->bindParam(':month', $month);
    }

    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $transactions = [];
    $totalPayout = 0;

    foreach ($rows as $row) {
        $dt = (new DateTime($row['created_date']))->format('Y-m-d');

        $packageName = $row['package_name'] ?? 'Unknown Package';
        $customerName = trim(($row['firstname'] ?? '') . ' ' . ($row['lastname'] ?? ''));

        // ✅ Amount logic
        
        $amt = $row["{$col}_amt"];
        $message = $row["{$col}_mess"];
        $status = $row["{$col}_status"];

        $amt = (float)$amt;
        $tds = $amt * $tdsPercentage;
        $payable = truncateToTwoDecimals($amt - $tds);

        $totalPayout += $amt;

        $txn = [
            'date' => $dt,
            'packageName' => $packageName,
            'customerName' => $customerName,
            'noOfAdults' => $row['no_of_adult'],
            'noOfChildren' => $row['no_of_child'],
            'message' => $message,
            'amount' => $amt,
            'tds' => $tds,
            'totalPayable' => $payable,
            'status' => ($status == '1') ? 'Paid' : 'Pending'
        ];

        $transactions[] = $txn;
    }

    // ✅ Final totals
    $totalTDS = $totalPayout * $tdsPercentage;
    $finalPayout = truncateToTwoDecimals($totalPayout - $totalTDS);

    $response['status'] = 'success';
    $response['message'] = 'Total payouts fetched successfully';

    $response['data'] = [
        'userId' => $userId,
        'userType' => $userType,
        'totalAmount' => (float)$totalPayout,
        'totalTDS' => (float)$totalTDS,
        'totalPayable' => (float)$finalPayout,
        'transactions' => $transactions
    ];

} catch (PDOException $e) {
    $response['message'] = "Database error: " . $e->getMessage();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>