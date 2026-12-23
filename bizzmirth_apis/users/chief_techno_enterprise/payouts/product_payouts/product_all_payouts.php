<?php
header("Content-Type: application/json");

// Database connection
require '../../../../../connect.php';

// Inputs (GET/POST)
$request = json_decode(file_get_contents('php://input'), true);
$userId = $request['user_id'] ?? null;
$tdsPercentage = 0.02; // example: 5% TDS

if (!$userId ) {
    echo json_encode(["status" => "error", "message" => "Missing params"]);
    exit;
}

// Build SQL based on user type

$sql = "SELECT * FROM product_payout WHERE bch_id = :uid";

$stmt = $conn->prepare($sql);
$stmt->execute([':uid' => $userId]);
$data = [];

if ($stmt->rowCount() > 0) {
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as $row) {
        $dt = (new DateTime($row['created_date']))->format('Y-m-d');

        // Package name
        $stmt1 = $conn->prepare("SELECT name FROM package WHERE id = :pid");
        $stmt1->execute([':pid' => $row['package_id']]);
        $packageName = $stmt1->fetchColumn();

        // Customer name
        $stmt8 = $conn->prepare("SELECT firstname, lastname FROM ca_customer WHERE ca_customer_id = :cid");
        $stmt8->execute([':cid' => $row['cu_id']]);
        $cuData = $stmt8->fetch(PDO::FETCH_ASSOC);
        $cuName = $cuData['firstname'] . ' ' . $cuData['lastname'];

        $no_of_adult = $row['no_of_adult'];
        $no_of_child = $row['no_of_child'];
        $ta_markup = null;

        // Amount & message based on user type
        
        $message = $row['bch_mess'];
        $amt = $row['bch_amt'];
        $status = $row['bch_status'];
       

        $tds = $amt * $tdsPercentage;
        $totalPayable = $amt - $tds;

        $data[] = [
            "date" => $dt,
            "message" => $message . " on selling " . $packageName . " Package to " . $cuName .
                " | Adults: " . $no_of_adult . " | Children: " . $no_of_child,
            "markup" => $ta_markup,
            "amount" => $amt,
            "tds" => $tds,
            "total_payable" => $totalPayable,
            "status" => ($status == '1' ? "Paid" : "Pending")
        ];
    }

    echo json_encode(["status" => "success", "payouts" => $data], JSON_PRETTY_PRINT);
} else {
    echo json_encode(["status" => "success", "payouts" => []]);
}
