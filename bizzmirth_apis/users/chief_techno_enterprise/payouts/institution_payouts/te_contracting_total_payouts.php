<?php
require '../../../../../connect.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit();
}

$request = json_decode(file_get_contents('php://input'), true);

$TotalYear = $request['year'] ?? null;
$TotalMonth = $request['month'] ?? null;
$user_id = $request['userId'] ?? null;

$designation = 'bm_mf_sf';
$commision = 'commission_bm_mf_sf';

$isAllTime = empty($TotalYear) && empty($TotalMonth);

$messageCol = "message_bm_mf_sf";

$response = [
    'success' => false,
    'message' => '',
    'totalPayout' => 0,
    'totalPayable' => 0,
    'payoutRecords' => []
];

try {

    if (empty($user_id)) {
        throw new Exception("Missing userId");
    }

    // =========================
    // WHERE CLAUSE
    // =========================
    $where = "ca.$designation = :user_id";

    if (!$isAllTime) {
        $where .= " AND YEAR(ca.created_date) = :year AND MONTH(ca.created_date) = :month";
    }

    // =========================
    // TOTAL PAYOUT
    // =========================
    $totalSql = "
        SELECT SUM($commision) as TotalPayout 
        FROM institution_payout ca
        WHERE $where
    ";

    $totalStmt = $conn->prepare($totalSql);
    $totalStmt->bindParam(':user_id', $user_id);

    if (!$isAllTime) {
        $totalStmt->bindParam(':year', $TotalYear);
        $totalStmt->bindParam(':month', $TotalMonth);
    }

    $totalStmt->execute();
    $totalResult = $totalStmt->fetch(PDO::FETCH_ASSOC);

    $TotalPayout = (float)($totalResult['TotalPayout'] ?? 0);

    $tdsTotal = $TotalPayout * 0.02;
    $totalPayable = $TotalPayout - $tdsTotal;


    // =========================
    // FETCH RECORDS
    // =========================
    $sql = "
        SELECT 
            ca.created_date,
            ca.status,
            ca.id,
            ca.message_institution,
            ca.message_bm_mf_sf,
            ca.institution_amt_paid,
            ca.commission_bm_mf_sf,
            ca.status_bm_mf_sf,
            cap.status AS paid_status,
            cap.created_date AS paydate
        FROM institution_payout ca
        LEFT JOIN institution_payout_paid cap 
            ON cap.user_id = ca.$designation 
            AND cap.user_id = ca.bm_mf_sf
        WHERE $where
        ORDER BY ca.created_date DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_id', $user_id);

    if (!$isAllTime) {
        $stmt->bindParam(':year', $TotalYear);
        $stmt->bindParam(':month', $TotalMonth);
    }

    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $payoutRecords = [];

    foreach ($rows as $row) {

        $dt = (new DateTime($row['created_date']))->format('Y-m-d');

        // message formatting
        $msg = str_replace('.', " ", $row[$messageCol] ?? '');

        $Commision = (float)($row[$commision] ?? 0);
        $tds = $Commision * 0.02;
        $totalPayable = $Commision - $tds;

        $status = $row['status'];

        $payoutRecords[] = [
            'date' => $dt,
            'payout_details' => $msg,
            'amount' => $Commision,
            'tds' => $tds,
            'totalPayable' => $totalPayable,
            'status' => $status == '1' ? 'Paid' : 'Pending',
            'id' => $row['id'],
        ];
    }

    $response['success'] = true;
    $response['message'] = 'Data retrieved successfully';
    $response['totalPayout'] = $TotalPayout;
    $response['totalPayable'] = $totalPayable;
    $response['payoutRecords'] = $payoutRecords;

} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>