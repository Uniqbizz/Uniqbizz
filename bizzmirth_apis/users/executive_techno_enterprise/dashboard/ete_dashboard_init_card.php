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

        $json = file_get_contents("php://input");
        $requestData = json_decode($json, true);

        if (!$requestData) {
            throw new Exception("Invalid JSON data.");
        }

        if (!isset($requestData['userId']) || empty(trim($requestData['userId']))) {
            throw new Exception("User ID is required.");
        }

        $userId = trim($requestData['userId']);

        $sql = $conn->prepare("
            SELECT
                (
                    (
                        SELECT COUNT(*)
                        FROM corporate_agency ca
                        INNER JOIN super_techno_enterprise ste on ste.super_techno_enterprise_id=ca.reference_no
                        WHERE ste.reference_no = :user_id
                        AND ca.status IN (1,3)
                    )
                    +
                    (
                        SELECT COUNT(*)
                        FROM sub_franchisee ca
                        INNER JOIN super_techno_enterprise ste on ste.super_techno_enterprise_id=ca.reference_no
                        WHERE ste.reference_no = :user_id
                        AND ca.status IN (1,3)
                    )
                ) AS te_count,
                (    SELECT COUNT(*)
                    FROM institution
                    WHERE reference_no = :user_id
                    AND status IN (1,3)
                ) AS i_count,
                (    SELECT COUNT(*)
                    FROM super_techno_enterprise
                    WHERE reference_no = :user_id
                    AND status IN (1,3)
                ) AS ste_count,

                (
                    (
                        SELECT COUNT(*)
                        FROM ca_travelagency ta
                        INNER JOIN corporate_agency ca
                            ON ta.reference_no = ca.corporate_agency_id
                        INNER JOIN super_techno_enterprise ste on ste.super_techno_enterprise_id=ca.reference_no
                        WHERE ste.reference_no = :user_id
                        AND ta.status IN (1,3)
                        AND ca.status IN (1,3)
                    )
                    +
                    (
                        SELECT COUNT(*)
                        FROM ca_travelagency ta
                        INNER JOIN sub_franchisee ca
                            ON ta.reference_no = ca.sub_franchisee_id
                        INNER JOIN super_techno_enterprise ste on ste.super_techno_enterprise_id=ca.reference_no
                        WHERE ste.reference_no = :user_id
                        AND ta.status IN (1,3)
                        AND ca.status IN (1,3)
                    )
                ) AS tc_count,

                (
                    (
                        SELECT COUNT(*)
                        FROM ca_customer cu
                        INNER JOIN ca_travelagency ta
                            ON cu.ta_reference_no = ta.ca_travelagency_id
                        INNER JOIN corporate_agency ca
                            ON ta.reference_no = ca.corporate_agency_id
                        INNER JOIN super_techno_enterprise ste on ste.super_techno_enterprise_id=ca.reference_no
                        WHERE ste.reference_no = :user_id
                        AND cu.status IN (1,3)
                        AND ta.status IN (1,3)
                        AND ca.status IN (1,3)
                    )
                    +
                    (
                        SELECT COUNT(*)
                        FROM ca_customer cu
                        INNER JOIN ca_travelagency ta
                            ON cu.ta_reference_no = ta.ca_travelagency_id
                        INNER JOIN sub_franchisee ca
                            ON ta.reference_no = ca.sub_franchisee_id
                        INNER JOIN super_techno_enterprise ste on ste.super_techno_enterprise_id=ca.reference_no
                        WHERE ste.reference_no = :user_id
                        AND cu.status IN (1,3)
                        AND ta.status IN (1,3)
                        AND ca.status IN (1,3)
                    )
                ) AS cu_count,

                (
                    (
                        SELECT COALESCE(SUM(ete_amount),0)
                        FROM techno_enterprise_payout 
                        WHERE ete_id = :user_id
                    )
                    +
                    (
                        SELECT COALESCE(SUM(commission_bm_mf_sf),0)
                        FROM institution_payout
                        WHERE bm_mf_sf = :user_id
                    )
                    +
                    (
                        SELECT COALESCE(SUM(commission_zm),0)
                        FROM sub_franchisee_payout
                        WHERE zonal_manager = :user_id
                    )
                    +
                    (
                        SELECT COALESCE(SUM(commision_bdm),0)
                        FROM ca_cu_payout
                        WHERE business_development_manager = :user_id
                    )
                    +
                    (
                        SELECT COALESCE(SUM(bdm_amt),0)
                        FROM product_payout
                        WHERE bdm_id = :user_id
                    )
                ) AS all_earning,

                (
                    (
                        SELECT COALESCE(SUM(ete_amount),0)
                        FROM techno_enterprise_payout
                        WHERE ete_id = :user_id AND ete_status=2
                    )

                    +
                    (
                        SELECT COALESCE(SUM(commission_bm_mf_sf),0)
                        FROM institution_payout
                        WHERE bm_mf_sf = :user_id AND status_bm_mf_sf=2
                    )
                    +
                    (
                        SELECT COALESCE(SUM(commission_zm),0)
                        FROM sub_franchisee_payout
                        WHERE zonal_manager = :user_id AND status_zm=2
                    )
                    +
                    (
                        SELECT COALESCE(SUM(commision_bdm),0)
                        FROM ca_cu_payout
                        WHERE business_development_manager = :user_id AND status_bdm=2
                    )
                    +
                    (
                        SELECT COALESCE(SUM(bdm_amt),0)
                        FROM product_payout
                        WHERE bdm_id = :user_id AND bdm_status=2
                    )
                ) AS all_pending_earning,

                (
                    (
                        SELECT COALESCE(SUM(ete_amount),0)
                        FROM techno_enterprise_payout
                        WHERE ete_id = :user_id AND ete_status=1
                    )
                    +
                    (
                        SELECT COALESCE(SUM(commission_bm_mf_sf),0)
                        FROM institution_payout
                        WHERE bm_mf_sf = :user_id AND status_bm_mf_sf=1
                    )
                    +
                    (
                        SELECT COALESCE(SUM(commission_zm),0)
                        FROM sub_franchisee_payout
                        WHERE zonal_manager = :user_id AND status_zm=1
                    )
                    +
                    (
                        SELECT COALESCE(SUM(commision_bdm),0)
                        FROM ca_cu_payout
                        WHERE business_development_manager = :user_id AND status_bdm=1
                    )
                    +
                    (
                        SELECT COALESCE(SUM(bdm_amt),0)
                        FROM product_payout
                        WHERE bdm_id = :user_id AND bdm_status=1
                    )
                ) AS all_paid_earning
        ");

        $sql->execute([
            ':user_id' => $userId
        ]);

        $data = $sql->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'status' => true,
            'message' => 'Data fetched successfully',
            'data' => [
                'te_count' => (int)$data['te_count'],
                'i_count' => (int)$data['i_count'],
                'ste_count' => (int)$data['ste_count'],
                'tc_count' => (int)$data['tc_count'],
                'cu_count' => (int)$data['cu_count'],
                'all_earning' => (int)$data['all_earning'],
                'all_paid_earning' => (int)$data['all_paid_earning'],
                'all_pending_earning' => (int)$data['all_pending_earning'],
            ]
        ], JSON_PRETTY_PRINT);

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