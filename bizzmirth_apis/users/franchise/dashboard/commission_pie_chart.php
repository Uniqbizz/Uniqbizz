<?php

include_once('../../../../connect.php');

header('Content-Type: application/json');

try {

    /*
    |--------------------------------------------------------------------------
    | 1. INPUT VALIDATION
    |--------------------------------------------------------------------------
    */

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        http_response_code(405);

        echo json_encode([
            'status' => false,
            'message' => 'Method not allowed. Use POST.'
        ]);

        exit;
    }

    // Read JSON payload
    $input = json_decode(file_get_contents('php://input'), true);

    // Support both JSON and x-www-form-urlencoded
    if (!is_array($input)) {
        $input = $_POST;
    }

    // User ID
    $userId = isset($input['userId'])
        ? trim($input['userId'])
        : '';

    // Selected year
    $currentYear = (int)date('Y');

    $selectedYear = isset($input['selectedYear'])
        ? (int)$input['selectedYear']
        : $currentYear;

    // Validate User ID
    if ($userId === '') {

        http_response_code(400);

        echo json_encode([
            'status' => false,
            'message' => 'User ID is required.'
        ]);

        exit;
    }

    // Validate Year
    if ($selectedYear < 2000 || $selectedYear > 2100) {

        http_response_code(400);

        echo json_encode([
            'status' => false,
            'message' => 'Invalid selected year.'
        ]);

        exit;
    }


    /*
    |--------------------------------------------------------------------------
    | 4. YEAR DATE RANGES
    |--------------------------------------------------------------------------
    */

    $previousYear = $selectedYear - 1;

    $currentStart = $selectedYear . '-01-01 00:00:00';
    $currentEnd   = ($selectedYear + 1) . '-01-01 00:00:00';

    $previousStart = $previousYear . '-01-01 00:00:00';
    $previousEnd   = $selectedYear . '-01-01 00:00:00';


    /*
    |--------------------------------------------------------------------------
    | 5. FETCH YEARLY COMMISSION
    |--------------------------------------------------------------------------
    */

    $getYearCommission = function (
        $conn,
        $userId,
        $startDate,
        $endDate
    ) {

        $sql = $conn->prepare("

            SELECT

                /* Neo Select Commission */

                (
                    SELECT COALESCE(SUM(commision_te), 0)

                    FROM ca_cu_payout

                    WHERE techno_enterprise = :neo_user_id

                    AND created_date >= :neo_start

                    AND created_date < :neo_end

                ) AS neo_select,


                /* Booking Commission */

                (
                    SELECT COALESCE(SUM(te_amt), 0)

                    FROM product_payout

                    WHERE te_id = :booking_user_id

                    AND created_date >= :booking_start

                    AND created_date < :booking_end

                ) AS booking

        ");

        $sql->execute([

            ':neo_user_id' => $userId,
            ':neo_start' => $startDate,
            ':neo_end' => $endDate,

            ':booking_user_id' => $userId,
            ':booking_start' => $startDate,
            ':booking_end' => $endDate

        ]);

        return $sql->fetch(PDO::FETCH_ASSOC);

    };


    /*
    |--------------------------------------------------------------------------
    | 6. CURRENT YEAR COMMISSION
    |--------------------------------------------------------------------------
    */

    $current = $getYearCommission(
        $conn,
        $userId,
        $currentStart,
        $currentEnd
    );


    /*
    |--------------------------------------------------------------------------
    | 7. PREVIOUS YEAR COMMISSION
    |--------------------------------------------------------------------------
    */

    $previous = $getYearCommission(
        $conn,
        $userId,
        $previousStart,
        $previousEnd
    );


    /*
    |--------------------------------------------------------------------------
    | 8. CALCULATE TOTALS
    |--------------------------------------------------------------------------
    */

    $neoCurrent = (float)$current['neo_select'];

    $bookingCurrent = (float)$current['booking'];

    $neoPrev = (float)$previous['neo_select'];

    $bookingPrev = (float)$previous['booking'];


    $currentTotal = $neoCurrent + $bookingCurrent;

    $previousTotal = $neoPrev + $bookingPrev;


    /*
    |--------------------------------------------------------------------------
    | 9. DONUT CHART PERCENTAGES
    |--------------------------------------------------------------------------
    */

    $neoPercent = $currentTotal > 0
        ? round(($neoCurrent / $currentTotal) * 100, 1)
        : 0;

    $bookingPercent = $currentTotal > 0
        ? round(($bookingCurrent / $currentTotal) * 100, 1)
        : 0;


    /*
    |--------------------------------------------------------------------------
    | 10. YEAR OVER YEAR GROWTH
    |--------------------------------------------------------------------------
    */

    $growth = 0;

    if ($previousTotal > 0) {

        $growth = round(
            (($currentTotal - $previousTotal) / $previousTotal) * 100,
            2
        );

    } elseif ($currentTotal > 0) {

        $growth = 100;

    }


    /*
    |--------------------------------------------------------------------------
    | 11. SUCCESS RESPONSE
    |--------------------------------------------------------------------------
    */

    echo json_encode([

        'status' => true,

        'message' => 'Commission data fetched successfully',

        'data' => [

            'user_id' => $userId,

            'neo_select' => [

                'amount' => $neoCurrent,

                'percentage' => $neoPercent

            ],

            'booking' => [

                'amount' => $bookingCurrent,

                'percentage' => $bookingPercent

            ],

            'total_earnings' => $currentTotal,

            'month_comparison' => [

                'current_month' => $currentTotal,

                'previous_month' => $previousTotal,

                'growth_percentage' => $growth,

                'current_year' => $selectedYear,

                'previous_year' => $previousYear

            ]

        ]

    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([

        'status' => false,

        'message' => 'Database error occurred.',

        'error' => $e->getMessage()

    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([

        'status' => false,

        'message' => $e->getMessage()

    ]);

}

?>
