<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require '../../../../../connect.php';

try {

    // ==========================================
    // 1. METHOD VALIDATION
    // ==========================================

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        http_response_code(405);

        echo json_encode([
            'status' => false,
            'message' => 'Method not allowed'
        ]);

        exit;
    }

    // ==========================================
    // 2. READ JSON INPUT
    // ==========================================

    $request = json_decode(file_get_contents('php://input'), true);

    if (!is_array($request)) {

        http_response_code(400);

        echo json_encode([
            'status' => false,
            'message' => 'Invalid JSON body'
        ]);

        exit;
    }

    // ==========================================
    // 3. INPUT PARAMETERS
    // ==========================================

    $eteId = trim($request['id'] ?? '');
    $search = trim($request['search'] ?? '');
    $fromDate = trim($request['fromDate'] ?? '');
    $toDate = trim($request['toDate'] ?? '');

    // ==========================================
    // 4. VALIDATE ETE ID
    // ==========================================

    if ($eteId === '') {

        http_response_code(400);

        echo json_encode([
            'status' => false,
            'message' => 'Valid ETE id is required'
        ]);

        exit;
    }

    // ==========================================
    // 5. CHECK ETE ID
    // ==========================================

    $checkStmt = $conn->prepare("
        SELECT 1
        FROM executive_techno_enterprise
        WHERE executive_techno_enterprise_id = :ete_id
        LIMIT 1
    ");

    $checkStmt->bindValue(':ete_id', $eteId, PDO::PARAM_STR);

    $checkStmt->execute();

    if (!$checkStmt->fetchColumn()) {

        http_response_code(404);

        echo json_encode([
            'status' => false,
            'message' => 'ETE id invalid'
        ]);

        exit;
    }

    // ==========================================
    // 6. PAYOUT DESIGNATION
    // ==========================================

    $columnDesignation = 'business_development_manager';

    // ==========================================
    // 7. PREPARE PAYOUT QUERY
    // ==========================================

    $sql = "
        SELECT *
        FROM ca_cu_payout
        WHERE $columnDesignation = :userId
    ";

    // ==========================================
    // 8. DATE FILTER
    // ==========================================

    if ($fromDate !== '' && $toDate !== '') {

        $sql .= "
            AND DATE(created_date) BETWEEN :fromDate AND :toDate
        ";

    } elseif ($fromDate !== '') {

        $sql .= "
            AND DATE(created_date) >= :fromDate
        ";

    } elseif ($toDate !== '') {

        $sql .= "
            AND DATE(created_date) <= :toDate
        ";
    }

    $sql .= "
        ORDER BY id DESC
    ";

    // ==========================================
    // 9. EXECUTE QUERY
    // ==========================================

    $stmt = $conn->prepare($sql);

    $stmt->bindValue(':userId', $eteId, PDO::PARAM_STR);

    if ($fromDate !== '') {
        $stmt->bindValue(':fromDate', $fromDate, PDO::PARAM_STR);
    }

    if ($toDate !== '') {
        $stmt->bindValue(':toDate', $toDate, PDO::PARAM_STR);
    }

    $stmt->execute();

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ==========================================
    // 10. PROCESS PAYOUT RECORDS
    // ==========================================

    $payouts = [];

    foreach ($rows as $row) {

        // Date formatting
        $dt = new DateTime($row['created_date']);
        $dt = $dt->format('Y-m-d');

        // Payout details
        $message1 = str_replace('.', ' ', $row['message_bdm']);

        // Amount calculations
        $tdsPercentage = 0.02;

        $CommAmt = (float) $row['commision_bdm'];

        $tds = $CommAmt * $tdsPercentage;

        $totalAmt = $CommAmt - $tds;

        // Status
        $statusText = ($row['status_bdm'] == '1')
            ? 'Paid'
            : 'Pending';

        $payouts[] = [
            'id' => $row['id'],
            'date' => $dt,
            'payout_details' => $message1,
            'amount' => $CommAmt,
            'tds' => $tds,
            'total_payable' => $totalAmt,
            'status' => $statusText
        ];
    }

    // ==========================================
    // 11. APPLY SEARCH FILTER
    // ==========================================

    if ($search !== '') {

        $filteredPayouts = array_filter(
            $payouts,
            function ($payout) use ($search) {

                $searchLower = strtolower($search);

                if (stripos($payout['payout_details'], $searchLower) !== false) {
                    return true;
                }

                if (stripos($payout['status'], $searchLower) !== false) {
                    return true;
                }

                if (stripos($payout['date'], $searchLower) !== false) {
                    return true;
                }

                if (stripos((string) $payout['amount'], $searchLower) !== false) {
                    return true;
                }

                if (stripos((string) $payout['tds'], $searchLower) !== false) {
                    return true;
                }

                if (stripos((string) $payout['total_payable'], $searchLower) !== false) {
                    return true;
                }

                if (stripos((string) $payout['id'], $searchLower) !== false) {
                    return true;
                }

                return false;
            }
        );

        $payouts = array_values($filteredPayouts);
    }

    // ==========================================
    // 12. CHECK EMPTY RESULTS
    // ==========================================

    if (count($payouts) === 0) {

        echo json_encode([
            'status' => 'success',
            'count' => 0,
            'data' => [],
            'message' => $search !== ''
                ? 'No matching results found for your search criteria'
                : 'No records found for the selected date range'
        ], JSON_PRETTY_PRINT);

        exit;
    }

    // ==========================================
    // 13. SUMMARY TOTALS
    // ==========================================

    $totalAmount = array_sum(array_column($payouts, 'amount'));

    $totalTDS = array_sum(array_column($payouts, 'tds'));

    $totalPayable = array_sum(array_column($payouts, 'total_payable'));

    // Count by status
    $paidCount = count(array_filter($payouts, function ($p) {
        return $p['status'] === 'Paid';
    }));

    $pendingCount = count(array_filter($payouts, function ($p) {
        return $p['status'] === 'Pending';
    }));

    // ==========================================
    // 14. PERIOD
    // ==========================================

    if ($fromDate !== '' && $toDate !== '') {

        $period = date('d M Y', strtotime($fromDate))
            . ' - '
            . date('d M Y', strtotime($toDate));

    } elseif ($fromDate !== '') {

        $period = 'From ' . date('d M Y', strtotime($fromDate));

    } elseif ($toDate !== '') {

        $period = 'Until ' . date('d M Y', strtotime($toDate));

    } else {

        $period = 'All Time';
    }

    // ==========================================
    // 15. SUCCESS RESPONSE
    // ==========================================

    echo json_encode([
        'status' => 'success',
        'count' => count($payouts),
        'data' => $payouts,
        'message' => 'Results found'
    ], JSON_PRETTY_PRINT);

} catch (PDOException $e) {

    error_log("ETE CU Payout API Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => 'Database error'
    ]);

} catch (Exception $e) {

    error_log("ETE CU Payout API Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => false,
        'message' => 'Something went wrong'
    ]);
}

?>