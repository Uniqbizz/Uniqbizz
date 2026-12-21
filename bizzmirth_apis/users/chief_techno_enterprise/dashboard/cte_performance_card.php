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
            !isset($requestData['user_id']) ||
            !is_string($requestData['user_id']) ||
            trim($requestData['user_id']) === ''
        ) {
            throw new Exception("User ID is required.");
        }

        $userId = trim($requestData['user_id']);

        /*
        |--------------------------------------------------------------------------
        | PERFORMANCE DATA
        |--------------------------------------------------------------------------
        */

        $sql = $conn->prepare("
            SELECT *
            FROM (

                SELECT
                    ca.corporate_agency_id AS te_id,

                    CONCAT(
                        COALESCE(ca.firstname,''),
                        ' ',
                        COALESCE(ca.lastname,'')
                    ) AS te_name,

                    COUNT(DISTINCT ta.ca_travelagency_id) AS tc_count,

                    COUNT(DISTINCT cu.ca_customer_id) AS cu_count

                FROM corporate_agency ca
                INNER JOIN super_techno_enterprise st
                    ON ca.reference_no=st.super_techno_enterprise_id
                INNER JOIN executive_techno_enterprise ete
                    ON st.reference_no=ete.executive_techno_enterprise_id
                LEFT JOIN ca_travelagency ta
                    ON ta.reference_no = ca.corporate_agency_id
                    AND ta.status IN (1,3)

                LEFT JOIN ca_customer cu
                    ON cu.ta_reference_no = ta.ca_travelagency_id
                    AND cu.status IN (1,3)

                WHERE ete.reference_no = :user_id
                AND ca.status IN (1,3)
                AND st.status IN (1,3)
                AND ete.status IN (1,3)

                GROUP BY
                    ca.corporate_agency_id,
                    ca.firstname,
                    ca.lastname

                UNION ALL

                SELECT
                    ca.institution_id AS te_id,

                    ca.name AS te_name,

                    COUNT(DISTINCT ta.institution_branch_manager_id) AS tc_count,

                    COUNT(DISTINCT cu.ca_customer_id) AS cu_count

                FROM institution ca
                INNER JOIN executive_techno_enterprise ete
                    ON ca.reference_no=ete.executive_techno_enterprise_id
                LEFT JOIN institution_branch_manager ta
                    ON ta.reference_no = ca.institution_id
                    AND ta.status IN (1,3)

                LEFT JOIN ca_customer cu
                    ON cu.ta_reference_no = ta.institution_branch_manager_id
                    AND cu.status IN (1,3)

                WHERE ete.reference_no = :user_id
                AND ca.status IN (1,3)
                AND ete.status IN (1,3)

                GROUP BY
                    ca.institution_id,
                    ca.name

            ) AS combined

            ORDER BY
                cu_count DESC,
                tc_count DESC

            LIMIT 5
        ");

        $sql->execute([
            ':user_id' => $userId
        ]);

        $data = $sql->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'status' => true,
            'message' => 'Performance data fetched successfully',
            'data' => $data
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