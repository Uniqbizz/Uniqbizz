<?php
    require '../../../../connect.php';

    header('Content-Type: application/json');

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        echo json_encode([
            "status" => false,
            "message" => "Invalid request method.",
            "data" => []
        ]);
        exit;
    }

    try {

        /*
        |--------------------------------------------------------------------------
        | JSON INPUT VALIDATION
        |--------------------------------------------------------------------------
        */

        $json = file_get_contents("php://input");
        $requestData = json_decode($json, true);

        if (!$requestData || !is_array($requestData)) {
            throw new Exception("Invalid JSON data.");
        }

        if (
            !isset($requestData['userId']) ||
            !is_string($requestData['userId']) ||
            trim($requestData['userId']) === ''
        ) {
            throw new Exception("User ID is required.");
        }

        $userId = trim($requestData['userId']);

        $activities = [];

        /*
        |--------------------------------------------------------------------------
        | New TE Added
        |--------------------------------------------------------------------------
        */

        $sqlTE = $conn->prepare("
            SELECT
                CONCAT(ca.firstname,' ',ca.lastname) AS name,
                ca.register_date AS activity_date
            FROM corporate_agency ca
            INNER JOIN super_techno_enterprise ste on ste.super_techno_enterprise_id=ca.reference_no
            WHERE ste.reference_no = :user_id
            AND ca.status IN (1,3)
            ORDER BY ca.register_date DESC
            LIMIT 2
        ");

        $sqlTE->execute([
            ':user_id' => $userId
        ]);

        foreach ($sqlTE->fetchAll(PDO::FETCH_ASSOC) as $row) {

            $activities[] = [
                'type' => 'te',
                'title' => 'New Techno Enterprise Added',
                'description' => $row['name'],
                'date' => $row['activity_date']
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | New Franchisee Added
        |--------------------------------------------------------------------------
        */

        $sqlF = $conn->prepare("
            SELECT
                CONCAT(ca.firstname,' ',ca.lastname) AS name,
                ca.register_date AS activity_date
            FROM sub_franchisee ca
            INNER JOIN super_techno_enterprise ste on ste.super_techno_enterprise_id=ca.reference_no
            WHERE ste.reference_no = :user_id
            AND ca.status IN (1,3)
            ORDER BY ca.register_date DESC
            LIMIT 2
        ");

        $sqlF->execute([
            ':user_id' => $userId
        ]);

        foreach ($sqlF->fetchAll(PDO::FETCH_ASSOC) as $row) {

            $activities[] = [
                'type' => 'f',
                'title' => 'New Franchisee Added',
                'description' => $row['name'],
                'date' => $row['activity_date']
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Neo Select Members
        |--------------------------------------------------------------------------
        */

        $sqlCU = $conn->prepare("
            SELECT
                CONCAT(cu.firstname,' ',cu.lastname) AS customer_name,
                cu.register_date
            FROM ca_customer cu
            INNER JOIN ca_travelagency ta
                ON cu.ta_reference_no = ta.ca_travelagency_id
            INNER JOIN corporate_agency ca
                ON ta.reference_no = ca.corporate_agency_id
            INNER JOIN super_techno_enterprise ste on ste.super_techno_enterprise_id=ca.reference_no
            WHERE ste.reference_no = :user_id
            AND cu.status IN (1,3)
            ORDER BY cu.register_date DESC
            LIMIT 2
        ");

        $sqlCU->execute([
            ':user_id' => $userId
        ]);

        foreach ($sqlCU->fetchAll(PDO::FETCH_ASSOC) as $row) {

            $activities[] = [
                'type' => 'customer',
                'title' => 'New Neo Select Membership Purchased',
                'description' => $row['customer_name'],
                'date' => $row['register_date']
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | TE Recruitment Commission
        |--------------------------------------------------------------------------
        */

        $sqlRecruitment = $conn->prepare("
            SELECT
                ete_amount,
                created_date
            FROM techno_enterprise_payout
            WHERE ete_id = :user_id
            ORDER BY created_date DESC
            LIMIT 2
        ");

        $sqlRecruitment->execute([
            ':user_id' => $userId
        ]);

        foreach ($sqlRecruitment->fetchAll(PDO::FETCH_ASSOC) as $row) {

            $activities[] = [
                'type' => 'recruitment',
                'title' => 'TE Recruitment Commission Credited',
                'description' => '+ ₹ ' . number_format($row['ete_amount']),
                'date' => $row['created_date']
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Franchisee Recruitment Commission
        |--------------------------------------------------------------------------
        */

        $sqlFRecruitment = $conn->prepare("
            SELECT
                commission_zm,
                created_date
            FROM sub_franchisee_payout
            WHERE zonal_manager = :user_id
            ORDER BY created_date DESC
            LIMIT 2
        ");

        $sqlFRecruitment->execute([
            ':user_id' => $userId
        ]);

        foreach ($sqlFRecruitment->fetchAll(PDO::FETCH_ASSOC) as $row) {

            $activities[] = [
                'type' => 'recruitment',
                'title' => 'Franchisee Recruitment Commission Credited',
                'description' => '+ ₹ ' . number_format($row['commission_mf']),
                'date' => $row['created_date']
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Holiday Account Commission
        |--------------------------------------------------------------------------
        */

        $sqlCRecruitment = $conn->prepare("
            SELECT
                commision_bdm,
                created_date
            FROM ca_cu_payout
            WHERE business_development_manager = :user_id
            ORDER BY created_date DESC
            LIMIT 2
        ");

        $sqlCRecruitment->execute([
            ':user_id' => $userId
        ]);

        foreach ($sqlCRecruitment->fetchAll(PDO::FETCH_ASSOC) as $row) {

            $activities[] = [
                'type' => 'customer',
                'title' => 'Holiday Account Commission Credited',
                'description' => '+ ₹ ' . number_format($row['commission_bm']),
                'date' => $row['created_date']
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Booking Commission
        |--------------------------------------------------------------------------
        */

        $sqlBooking = $conn->prepare("
            SELECT
                bdm_amt,
                created_date
            FROM product_payout
            WHERE bdm_id = :user_id
            ORDER BY created_date DESC
            LIMIT 2
        ");

        $sqlBooking->execute([
            ':user_id' => $userId
        ]);

        foreach ($sqlBooking->fetchAll(PDO::FETCH_ASSOC) as $row) {

            $activities[] = [
                'type' => 'booking',
                'title' => 'Booking Commission Credited',
                'description' => '+ ₹ ' . number_format($row['bm_amt']),
                'date' => $row['created_date']
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Sort Latest First
        |--------------------------------------------------------------------------
        */

        usort($activities, function ($a, $b) {
            return strtotime($b['date']) <=> strtotime($a['date']);
        });

        $activities = array_slice($activities, 0, 5);

        echo json_encode([
            'status' => true,
            'data' => $activities
        ]);

    } catch (PDOException $e) {

        echo json_encode([
            'status' => false,
            'message' => $e->getMessage(),
            'data' => null
        ]);

    } catch (Exception $e) {

        echo json_encode([
            'status' => false,
            'message' => $e->getMessage(),
            'data' => null
        ]);

    }

    exit;
?>