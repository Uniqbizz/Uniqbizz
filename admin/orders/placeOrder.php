<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo '<script>location.href = "../login.php";</script>';
}
$date = date('Y'); 
//travel Date
$travel = date('m-d');
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Place Order</title>
        <!-- App favicon -->
        <link rel="shortcut icon" href="../assets/images/fav.png">
        <!-- custom css file -->
        <!-- <link href="../assets/css/styles.css" rel="stylesheet" type="text/css" /> -->
        <!-- Bootstrap Css -->
        <link href="../assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="../assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="../assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
        <!-- Css-->
        <link href="../assets/css/loadingScreen.css" id="app-style" rel="stylesheet" type="text/css" />
        <!-- App js -->
        <!-- <script src="assets/js/plugin.js"></script> -->
        <!-- DataTables -->
        <link href="../assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />

        <!-- Responsive datatable examples -->
        <link href="../assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <!-- Font Awesome Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- Date Range Picker CSS Start -->
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.26/dist/sweetalert2.min.css">
        <!-- Date Range Picker CSS End -->
        <style>
            /* Select2 - Match Bootstrap form-select */
            #customerId + .select2-container {
                width: 100% !important;
            }

            #customerId + .select2-container .select2-selection--single {
                height: 38px !important;
                border: 1px solid #dee2e6 !important;
                border-radius: 0.375rem !important;
                background-color: #fff !important;
                display: flex;
                align-items: center;
            }

            #customerId + .select2-container .select2-selection__rendered {
                padding-left: 12px !important;
                padding-right: 30px !important;
                line-height: normal !important;
                color: #212529;
            }

            #customerId + .select2-container .select2-selection__placeholder {
                color: #6c757d !important;
            }

            #customerId + .select2-container .select2-selection__arrow {
                height: 36px !important;
                right: 5px !important;
            }

            #customerId + .select2-container.select2-container--focus
            .select2-selection--single {
                border-color: #86b7fe !important;
                outline: 0;
                box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
            }

            /* Search field */
            .select2-search--dropdown .select2-search__field {
                padding: 6px 10px !important;
                border: 1px solid #dee2e6 !important;
                border-radius: 4px !important;
                outline: none;
            }
        </style>
    </head>
    <body data-sidebar="dark">
        <div class="layout-wrapper">
            <?php
                // top header logo, hamberger menu, fullscreen icon, profile
                include_once '../header.php';

                // sidebar navigation menu 
                include_once '../sidebar.php';

                require '../connect.php';

                $pending_booking_count = 0;
                $completed_booking_count = 0;
                $pending_payment_amt = 0;
                $completed_payment_amt = 0;

                $sql = "SELECT 
                            b.id, 
                            b.order_id, 
                            b.package_id, 
                            b.date, 
                            b.customer_id, 
                            b.name, 
                            b.status, 
                            p.name AS package_name, 
                            p.tour_days,
                            bd.final_price,
                            bd.amount,
                            COALESCE(bd.part_pay_1, 0) AS part_pay_1,
                            COALESCE(bd.part_pay_2, 0) AS part_pay_2,
                            COALESCE(bd.part_pay_3, 0) AS part_pay_3,
                            bd.part_pay_1_status,
                            bd.part_pay_2_status,
                            bd.part_pay_3_status,
                            bd.status AS bd_status
                        FROM bookings b
                        LEFT JOIN package p ON b.package_id = p.id
                        LEFT JOIN booking_direct_bill bd ON b.id = bd.bookings_id";

                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $today = date('Y-m-d'); // Get today's date as a string

                foreach ($bookings as $booking) {
                    // Ensure 'date' exists in booking data
                    if (!isset($booking['date']) || empty($booking['date'])) {
                        continue; // Skip if date is not set
                    }

                    $startDate = date('Y-m-d', strtotime($booking['date'])); // Convert start date to string format
                    $tourDays = !empty($booking['tour_days']) ? (int)$booking['tour_days'] : 0; // Ensure it's an integer
                    $endDate = date('Y-m-d', strtotime("$startDate +$tourDays days")); // Calculate end date as string
                    if ($booking['part_pay_2_status'] == 0) {
                        $pending_payment_amt += floatval(number_format($booking['part_pay_2'], 2, '.', '')); // Convert NULL to 0

                    }
                    if ($booking['part_pay_3_status'] == 0) {
                        $pending_payment_amt += floatval(number_format($booking['part_pay_3'], 2, '.', '')); // Convert NULL to 0
                    }
                    if ($booking['status'] == '1' && $booking['bd_status'] == 1) {
                        $completed_payment_amt += floatval(number_format($booking['final_price'], 2, '.', '')); // Convert NULL to 0
                    }
                    if ($today > $endDate) {
                        $completed_booking_count++;
                    } elseif ($today >= $startDate && $today <= $endDate) {
                        $pending_booking_count++;
                    } else {
                        $pending_booking_count++;
                    }
                }


            ?>
            <div class="layout-wrapper">
                <div class="main-content">
                    <div class="page-content">
                        <div class="container-fluid">
                            <div class="card rounded-4 p-3">
                                <div class="row">
                                    <h5 class="my-2">Place Order</h5>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Customer ID<span class="text-danger">*</span></label>
                                            <select id="customerId" class="form-select">
                                                <option value="">--Select Customer ID--</option>
                                                <?php
                                                    $stmt2 = $conn->prepare("
                                                        SELECT ca_customer_id, firstname, lastname
                                                        FROM ca_customer
                                                        WHERE status = '1'
                                                        ORDER BY firstname ASC
                                                    ");
                                                    $stmt2->execute();

                                                    $cuS = $stmt2->fetchAll(PDO::FETCH_ASSOC);

                                                    foreach ($cuS as $cuVal) {
                                                        $customerName = htmlspecialchars(
                                                            $cuVal['firstname'] . ' ' . $cuVal['lastname'],
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        );

                                                        $customerId = htmlspecialchars(
                                                            $cuVal['ca_customer_id'],
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        );

                                                        echo '<option value="' . $customerId . '">'
                                                            . $customerName . ' (' . $customerId . ')'
                                                            . '</option>';
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Customer Name<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="customer_name" placeholder="Enter Customer Name">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Email Address<span class="text-danger">*</span></label>
                                            <input class="form-control" type="email" id="email" placeholder="Enter Email Address">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Phone Number <span class="text-danger">*</span></label>
                                            <input class="form-control" type="number" id="phone_no" placeholder="Enter Phone Number">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                        <label class="col-form-label">Members<span class="text-danger">*</span></label>
                                        <div class="row">
                                            <div class="form-group col-sm-4 col-12">
                                                <div class="input-box mb-1">
                                                    <input type="number" class="form-control fs-6 w-100" name="b_no_adult" id="b_no_adult" value="1" placeholder="Adults (12+ Yrs)" min="1" max="99" oninput="memberLimit()">
                                                </div>
                                            </div>
                                            <div class="form-group col-sm-4 col-12">
                                                <div class="input-box mb-1">
                                                    <input type="number" class="form-control fs-6" name="b_no_child" id="b_no_child" value="" placeholder="Children (3-11 Yrs)" min="0" max="99" oninput="memberLimit()">
                                                </div>
                                            </div>
                                            <div class="form-group col-sm-4 col-12">
                                                <div class="input-box mb-1">
                                                    <input type="number" class="form-control fs-6" name="b_no_infants" id="b_no_infants" placeholder="Infants (Under 2 Yrs)" value="" min="0" max="99" oninput="memberLimit()">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- readymade packages -->
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Package<span class="text-danger">*</span></label>
                                            <select id="packageList" class="form-select">
                                                <option selected disabled>--Select Package--</option>
                                                <?php
                                                     $stmt2 = $conn->prepare("SELECT * FROM package WHERE status='1' ");
                                                     $stmt2->execute();
                                                     $pcS = $stmt2->fetchAll(PDO::FETCH_ASSOC);
                                                     $result='';
                                                     foreach ($pcS as $pcVal) {
                                                        $result.='<option value="'.$pcVal["id"].'">'.$pcVal["name"].'('.$pcVal["unique_code"].')</option>';
                                                     }
                                                     echo $result;
                                                ?>
                                                
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 mb-3">
                                        <label class="col-form-label">Package Image</label>
                                        <div class="row d-flex justify-content-center">
                                            <div class="col-lg-9 col-md-9 col-sm-12 col-12">
                                                <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                                                    <!-- <div class="carousel-inner rounded-4">
                                                        <div class="carousel-item active">
                                                            <img src="../../uploading/packages/Amritsar-Dalhousie-Dharamshala1725538644-1.jpg" class="d-block w-100" height="400px" alt="...">
                                                        </div>
                                                        <div class="carousel-item">
                                                            <img src="../../uploading/packages/Andhra-Pradesh-Z1646117736-1.jpg" class="d-block w-100" height="400px" alt="...">
                                                        </div>
                                                        <div class="carousel-item">
                                                            <img src="../../uploading/packages/Bangalore-Mysore1725535571-1.jpg" class="d-block w-100" height="400px" alt="...">
                                                        </div>
                                                    </div> -->
                                                    <?php
                                                        $stmtPictures = $conn->prepare("
                                                            SELECT package_id, image
                                                            FROM (
                                                                SELECT 
                                                                    package_id,
                                                                    image,
                                                                    ROW_NUMBER() OVER (
                                                                        PARTITION BY package_id
                                                                        ORDER BY id DESC
                                                                    ) AS row_num
                                                                FROM package_pictures
                                                                WHERE image IS NOT NULL
                                                                AND image != ''
                                                            ) AS ranked
                                                            WHERE row_num = 1
                                                            ORDER BY package_id DESC
                                                            LIMIT 10
                                                        ");

                                                        $stmtPictures->execute();
                                                        $packagePictures = $stmtPictures->fetchAll(PDO::FETCH_ASSOC);
                                                    ?>

                                                    <div class="carousel-inner rounded-4">

                                                        <?php if (!empty($packagePictures)): ?>

                                                            <?php foreach ($packagePictures as $index => $picture): ?>

                                                                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                                                    <img
                                                                        src="../../<?= htmlspecialchars($picture['image'], ENT_QUOTES, 'UTF-8') ?>"
                                                                        class="d-block w-100"
                                                                        height="400px"
                                                                        style="object-fit: cover;"
                                                                        alt="Package Image <?= $index + 1 ?>"
                                                                    >
                                                                </div>

                                                            <?php endforeach; ?>

                                                        <?php endif; ?>

                                                    </div>
                                                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Previous</span>
                                                    </button>
                                                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Next</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <h5 class="mb-0">Member Details</h5>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                        <div id="members_details" class="row">
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-12 adult-1-block">
                                                <div class="input-block mb-2">
                                                    <label class="col-form-label">Adult 1 Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control member_name" name="member_name[]" id="first_adult_name" placeholder="Enter Name">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-12 adult-1-block">
                                                <div class="input-block mb-2">
                                                    <label class="col-form-label">Adult 1 Age <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control member_age" name="member_age[]" id="first_adult_age" min="12" max="100" placeholder="Age">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-12 adult-1-block">
                                                <div class="input-block mb-2">
                                                    <label class="col-form-label">Adult 1 Gender <span class="text-danger">*</span></label>
                                                    <select name="member_gender[]" id="first_adult_gender" class="form-select member_gender">
                                                        <option disabled selected>--Select Gender--</option>
                                                        <option value="male">Male</option>
                                                        <option value="female">Female</option>
                                                        <option value="others">Others</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Travel Date<span class="text-danger">*</span></label>
                                            <input class="form-control" type="date" id="travel_date" value="">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                                    <div class=""> 
                                                        <label class="col-form-label" for="apackage_price ">Adult Price/pax</label>
                                                        <input type="number" class="form-control" id="apackage_price" placeholder="Adult Package Price">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                                    <div class="">
                                                        <label class="col-form-label" for="cpackage_price ">Child Price/pax</label>
                                                        <input type="number" class="form-control" id="cpackage_price" placeholder="Child Package Price">
                                                    </div>
                                                </div>
                                                <input type="hidden" id="gst" value=""/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Payment Mode: <span class="text-danger">*</span></label>
                                            <div class="form-control radioBtn d-flex justify-content-around" id="paymentMode">
                                                <label for="cashPayment" class="mb-0"><input type="radio" id="cashPayment" class="form-check-input payment me-2" name="payment" value="cash">Cash</label>
                                                <label for="chequePayment" class="mb-0"><input type="radio" id="chequePayment" class="form-check-input payment me-2" name="payment" value="cheque">Cheque</label>
                                                <label for="onlinePayment" class="mb-0"><input type="radio" id="onlinePayment" class="form-check-input payment me-2" name="payment" value="online">UPI/NEFT</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="pb-2" id="paymentFields">
                                        <div class="col-md-12 col-sm-12 d-none" id="chequeOpt">
                                            <div class="row d-flex justify-content-center">
                                                <div class="col-md-4 py-1">
                                                    <div class="input-block">
                                                        <label class="col-form-label" for="chequeNo">Cheque No<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="chequeNo" placeholder="Enter Cheque Number">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 py-1">
                                                    <div class="input-block">
                                                        <label class="col-form-label" for="chequeDate">Cheque Date<span class="text-danger">*</span></label>
                                                        <input type="date" class="form-control" id="chequeDate" placeholder="Enter Date On Cheque">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 py-1">
                                                    <div class="input-block">
                                                        <label class="col-form-label" for="bankName">Bank Name<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="bankName" placeholder="Enter your Bank Name">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-sm-12 d-none" id="onlineOpt">
                                            <div class="row d-flex justify-content-center">
                                                <div class="col-md-8">
                                                    <div class="input-block">
                                                        <label class="col-form-label" for="transactionNo">Transaction No<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="transactionNo" placeholder="Enter your Transaction No.">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Payable Amount<span class="text-danger">*</span></label>
                                            <input class="form-control" type="text" id="payable_amount" placeholder="Enter Package Price">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div id='payTypeDiv'>
                                            <!-- <p class="fs-6 fw-bolder" style="color: var(--pure-black);">Pay Type</p> -->
                                            <label class="col-form-label">Pay Type<span class="text-danger">*</span></label>
                                            <div class="form-check form-check-inline ms-3">
                                                <input class="form-check-input" type="radio" name="payTypeSelect" id="payTypeSelect1" value="full" checked>
                                                <label class="form-check-label" for="payTypeSelect1" style="color: var(--pure-black);">Full</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="payTypeSelect" id="payTypeSelect2" value="part">
                                                <label class="form-check-label" for="payTypeSelect2">Part</label>
                                            </div>
                                            <div id="toggleDiv" >
                                                <select class="form-select" id="partPayTypeSelect" aria-label="Default select example" disabled>
                                                    <option disabled selected value="--Select the Pay Type">--Select the Pay Type</option>
                                                    <option value="2">2 Parts</option>
                                                    <option value="3">3 Parts</option>
                                                </select>
                                            </div>
                                            <!-- <div class="py-3">
                                                <p class="fw-bolder fs-5 d-flex" style="color: var(--pure-black);">Amount:
                                                    <span><input class="form-control" type="text" id="amountInput" value="" aria-label="readonly input example" readonly></span>
                                                </p>
                                            </div> -->
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Payment ID<span class="text-danger">*</span></label>
                                            <input class="form-control" type="text" id="amountInput" placeholder="Enter Amount" value="" aria-label="readonly input example">
                                        </div>
                                    </div>
                                    <!-- for part payment -->
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 d-none" id="partPayDiv">

                                    </div>
                                    <div class="coupon_divs col-lg-6 col-md-6 col-sm-6 col-12 d-none">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Available Coupons</label>
                                            <select id="coupons" class="form-select" multiple>
                                                <option selected value="">--Select Coupon--</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="coupon_divs col-lg-6 col-md-6 col-sm-6 col-12 d-none">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Coupon Amount</label>
                                            <input class="form-control" type="text" id="coupon_amount" placeholder="Enter Coupon Amount" readonly>
                                        </div>
                                    </div>
                                    <div class="coupon_divs col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Additional Discount Amount</label>
                                            <input class="form-control" type="number" id="add_coupon_amount" placeholder="Enter Coupon Amount" min="0" step="1">
                                        </div>
                                    </div>
                                    <div class="coupon_divs col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Reference Wallet Amount</label>
                                            <input class="form-control" type="number" id="reference_wallet_amount"
                                                placeholder="Enter Reference Wallet Amount" min="0" step="1" disabled>
                                            <small class="text-muted" id="reference_wallet_balance_text">
                                                Available Balance: ₹0.00
                                            </small>
                                        </div>
                                    </div>

                                    <div class="coupon_divs col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Discount Wallet Amount</label>
                                            <input class="form-control" type="number" id="discount_wallet_amount"
                                                placeholder="Enter Discount Wallet Amount" min="0" step="1" disabled>
                                            <small class="text-muted" id="discount_wallet_balance_text">
                                                Available Balance: ₹0.00
                                            </small>
                                        </div>
                                    </div>

                                    <div class="coupon_divs col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Extended Wallet Amount</label>
                                            <input class="form-control" type="number" id="extended_wallet_amount"
                                                placeholder="Enter Extended Wallet Amount" min="0" step="1" disabled>
                                            <small class="text-muted" id="extended_wallet_balance_text">
                                                Available Balance: ₹0.00
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">GST Amount<span class="text-danger">*</span></label>
                                            <input class="form-control" type="text" id="gst_amount" placeholder="Enter GST Amount" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                        <div class="input-block mb-2">
                                            <label class="col-form-label">Total Amount<span class="text-danger">*</span></label>
                                            <input class="form-control" type="text" id="total_amount" placeholder="Enter Total Amount" readonly>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-center my-3">
                                        <button type="submit" class="btn btn-primary px-5 py-2" id="place_order">Submit</button>
                                    </div>
                                    <input type="hidden" id="custType" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php include_once "../footer.php" ?>
                </div>
            </div>
        </div>
        <!-- END layout-wrapper -->
        <!--start back-to-top-->
        <button onclick="topFunction()" class="scrollToTop scroll-btn show btn" id="back-to-top">
            <i class="mdi mdi-arrow-up"></i>
        </button>
        <!--end back-to-top-->
        <!-- JAVASCRIPT -->
        <script src="../assets/libs/jquery/jquery.min.js"></script>
        <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/libs/metismenu/metisMenu.min.js"></script>
        <script src="../assets/libs/simplebar/simplebar.min.js"></script>
        <script src="../assets/libs/node-waves/waves.min.js"></script>
        <!-- Required datatable js -->
        <script src="../assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="../assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>

        <!-- Responsive examples -->
        <script src="../assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
        <script src="../assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.26/dist/sweetalert2.all.min.js"></script>                                                        
        <!-- App js -->
        <script src="../assets/js/app.js"></script>
        <!-- file upload code js file -->
	    <script src="../../uploading/upload.js"></script>
        <script>
            let payable_amount=0;
            var totalMembers=0
            var adults = 0;
            var children = 0;
            var infants = 0;
            let part1=0;
            let part2=0;
            let part3=0;
            function truncateToTwoDecimals(num) {
                return Math.floor(num * 100) / 100;
            }
            //on load
            $(document).ready(function () {
                $('#coupons').removeAttr('multiple');
                $('#coupons').val(null);
                $('#coupon_amount').val('');
                $('#coupons').css('min-height', ''); // Remove min-height
                $('#customerId').select2({
                    placeholder: '--Select Customer ID--',
                    allowClear: true,
                    width: '100%',
                    minimumResultsForSearch: 0
                });
            });
            function updateWalletBalance(inputId, textId, balance) {

                balance = parseFloat(balance) || 0;

                $('#' + inputId).val('').prop('disabled', balance <= 0);

                $('#' + inputId).attr('max', balance);

                $('#' + textId).text(
                    'Available Balance: ₹' + balance.toFixed(2)
                );
            }
            function updateCouponSelection() {

                let custType = ($('#custType').val() || '').trim().toLowerCase();

                let adults = parseInt($('#b_no_adult').val()) || 1;
                let children = parseInt($('#b_no_child').val()) || 0;

                let totalPassengers = adults + children;

                let allowMultiple = custType === 'neo select' && totalPassengers > 1;

                if (allowMultiple) {

                    $('#coupons').prop('multiple', true);

                    $('#coupons').css({
                        'min-height': '80px',
                        'height': '80px'
                    });

                    // Show multiple selection instruction
                    if ($('#coupon-multiple-hint').length === 0) {
                        $('#coupons').after(`
                            <small id="coupon-multiple-hint" class="text-muted d-block mt-1">
                                <i class="ri-information-line"></i>
                                Hold <strong>Ctrl</strong> and click to select multiple coupons.
                            </small>
                        `);
                    }

                } else {

                    $('#coupons').prop('multiple', false);

                    $('#coupons').css({
                        'min-height': '',
                        'height': ''
                    });

                    $('#coupon-multiple-hint').remove();
                }

                // console.log({
                //     customerType: custType,
                //     adults: adults,
                //     children: children,
                //     totalPassengers: totalPassengers,
                //     allowMultiple: allowMultiple,
                //     multipleAttribute: $('#coupons').prop('multiple')
                // });
            }
            //age limit
            function memberLimit() {
                var noOfAdults = document.getElementById("b_no_adult").value.trim();
                noOfAdults = parseInt(noOfAdults); 
                var noOfChild = document.getElementById("b_no_child").value.trim();
                noOfChild = parseInt(noOfChild); 
                var noOfInfants = document.getElementById("b_no_infants").value.trim();
                noOfInfants = parseInt(noOfInfants); 
                totalMembers=noOfAdults+noOfChild+noOfInfants

                if (noOfAdults || noOfChild || noOfInfants) {
                   if (noOfAdults > 99) {
                        alert("Adults cannot be more then 99")
                        document.getElementById("b_no_adult").value=""
                    } 
                   if (noOfChild > 99) {
                        alert("Children cannot be more then 99")
                        document.getElementById("b_no_child").value=""
                    } 
                   if (noOfInfants > 99) {
                        alert("Infants cannot be more then 99")
                        document.getElementById("b_no_infants").value=""
                    } 
                }
            }
            function updatePayableAmount() {
                let adults = parseInt($('#b_no_adult').val()) || 1;
                let children = parseInt($('#b_no_child').val()) || 0;

                let aprice = truncateToTwoDecimals(parseFloat($('#apackage_price').val()) || 0);
                let cprice = truncateToTwoDecimals(parseFloat($('#cpackage_price').val()) || 0);

                // Calculate payable amount
                let payableAmount = (aprice * adults) + (cprice * children);
                payableAmount = truncateToTwoDecimals(payableAmount);

                $('#payable_amount').val(payableAmount);

                // Calculate GST
                let gst = parseFloat($('#gst').val()) || 0;
                let gstAmount = 0;

                if (gst > 0) {
                    gstAmount = ((aprice * gst / 100) * adults) +
                                ((cprice * gst / 100) * children);

                    gstAmount = truncateToTwoDecimals(gstAmount);
                }

                $('#gst_amount').val(gstAmount);

                // Calculate total after coupon deduction
                let couponAmount = parseFloat($('#coupon_amount').val()) || 0;

                let totalAmount = payableAmount + gstAmount - couponAmount;
                totalAmount = truncateToTwoDecimals(totalAmount);

                $('#total_amount').val(totalAmount);
            }
            //min adult validation
            // $('#b_no_adult').on('change', function () {
            //     let val = parseInt($(this).val()) || 0;
                
            //     if (val > 1) {
            //         $('#coupons').attr('multiple', true);
            //         $('#coupons').css('min-height', '80px'); // Apply min-height
            //     } else {
            //         $('#coupons').removeAttr('multiple');
            //         $('#coupons').val(null); // Reset selection
            //         $('#coupon_amount').val('');
            //         $('#coupons').css('min-height', ''); // Remove min-height
            //     }
            // });
            // On input change for adults, children, infants
            $('#b_no_adult, #b_no_child, #b_no_infants').on('input', function () {
                setTimeout(() => {
                    let adults = parseInt($('#b_no_adult').val()) || 1;
                    let children = parseInt($('#b_no_child').val()) || 0;
                    let infants = parseInt($('#b_no_infants').val()) || 0;

                    updateCouponSelection();
                    updatePayableAmount();

                    let container = $('#members_details');

                    // Clear all dynamic member blocks (keep only #adult-1-block)
                    container.children('div').not('.adult-1-block').remove();

                    function createMemberBlock(label, ageNote, minAge, maxAge) {
                        return `
                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="input-block mb-2">
                                    <label class="col-form-label">${label} Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control member_name" name="member_name[]" placeholder="Enter Name">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="input-block mb-2">
                                    <label class="col-form-label">${label} Age <span class="text-danger">*</span> <small class="text-muted">(${ageNote})</small></label>
                                    <input type="number" class="form-control member_age" name="member_age[]" min="${minAge}" max="${maxAge}" placeholder="Age">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="input-block mb-2">
                                    <label class="col-form-label">${label} Gender <span class="text-danger">*</span></label>
                                    <select name="member_gender[]" class="form-select member_gender">
                                        <option disabled selected>--Select Gender--</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="others">Others</option>
                                    </select>
                                </div>
                            </div>`;
                    }

                    for (let i = 2; i <= adults; i++) {
                        container.append(createMemberBlock(`Adult ${i}`, '12 and above', 12, 100));
                    }

                    for (let i = 1; i <= children; i++) {
                        container.append(createMemberBlock(`Child ${i}`, '3 - 11', 3, 11));
                    }

                    for (let i = 1; i <= infants; i++) {
                        container.append(createMemberBlock(`Infant ${i}`, 'Below 3', 0, 2));
                    }

                }, 10);
            });

            // Recalculate when adult or child package price changes
            $('#cpackage_price, #apackage_price').on('input change', function () {
                updatePayableAmount();
            });
                                            
            // });
            //age validation
            $(document).on('input', '.member-age', function () {
                const age = parseInt($(this).val()) || 0;
                const minAge = parseInt($(this).data('min'));
                const maxAge = parseInt($(this).data('max'));

                if (age < minAge || age > maxAge) {
                    const label = $(this).closest('.row').find('.col-form-label').first().text().split(' ')[0]; // e.g., "Adult", "Child"
                    alert(`${label} age must be between ${minAge} and ${maxAge} years.`);
                    $(this).val(''); // Reset the invalid age
                }
            });
            //tour date valiadtions
            document.addEventListener("DOMContentLoaded", function () {
                const travelInput = document.getElementById('travel_date');
                const today = new Date();
                today.setDate(today.getDate() + 2); // Add 2 days

                const year = today.getFullYear();
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const day = String(today.getDate()).padStart(2, '0');
                const minDate = `${year}-${month}-${day}`;

                // travelInput.setAttribute('min', minDate);
            });
            //package details
            $('#packageList').on('change', function () {
                let packageId = $(this).val();
                adults = parseInt($('#b_no_adult').val()) || 0;
                children = parseInt($('#b_no_child').val()) || 0;
                $.ajax({
                    type: 'POST',
                    url: 'get_package_details.php',
                    data: { package_id: packageId },
                    dataType: 'json',
                    success: function (response) {
                        if (response.status === 'success') {
                            // Set package price
                            $('#apackage_price').val(truncateToTwoDecimals(parseFloat(response.aprice)));
                            $('#cpackage_price').val(truncateToTwoDecimals(parseFloat(response.cprice)));
                            let aprice=$('#apackage_price').val();
                            let cprice=$('#cpackage_price').val();
                            $('#gst').val(response.gst);
                            payable_amount=parseFloat((response.aprice*adults)+(response.cprice*children));
                            payable_amount=truncateToTwoDecimals(payable_amount);
                            
                            $('#payable_amount').val(payable_amount);
                            let gst=$('#gst').val();
                            let gstAmt=0;
                            if (gst>0) {
                                gstAmt=(aprice*gst/100)+(cprice*gst/100);
                                gstAmt=truncateToTwoDecimals(gstAmt);
                            }
                            $('#gst_amount').val(gstAmt);
                            $('#total_amount').val(payable_amount);
                            let cAmt=$('#coupon_amount').val();
                            let totalAmt=$('#total_amount').val();
                            totalAmt=totalAmt-cAmt;
                            totalAmt=truncateToTwoDecimals(totalAmt);
                            $('#total_amount').val(totalAmt);
                            //$('#amountInput').val(payable_amount)

                            // Rebuild carousel items
                            let carouselInner = $('.carousel-inner');
                            let indicatorsHtml = '';
                            let imagesHtml = '';

                            response.images.forEach((img, index) => {
                                imagesHtml += `
                                    <div class="carousel-item ${index === 0 ? 'active' : ''}">
                                        <img src="${img}" class="d-block w-100" height="400px" alt="Package Image ${index + 1}">
                                    </div>`;
                            });

                            carouselInner.html(imagesHtml);
                        } else {
                            alert('Failed to load package details.');
                        }
                    },
                    error: function () {
                        alert('Error retrieving package details.');
                    }
                });
            });
            //payment 
            
            $('input[name="payTypeSelect"]').on('change', function () {
                let selectedValue = $(this).val(); // 'full' or 'part'
                let payableAmount=truncateToTwoDecimals(parseFloat($('#payable_amount').val()));
                if (selectedValue === 'full') {
                    $('#partPayTypeSelect').val('--Select the Pay Type');
                    $('#partPayTypeSelect').prop('disabled', true);  // Hide and disable
                    $('#amountInput').val('');
                    $('#amountInput').prop('readonly', false).prop('disabled', false);
                    $('#partPayDiv').addClass('d-none');

                } else if (selectedValue === 'part') {
                    $('#partPayTypeSelect').prop('disabled', false); // Show and enable
                    // $('#amountInput').val('NA');
                    // $('#amountInput').prop('readonly', true).prop('disabled', true);
                    //$('#partPayDiv').removeClass('d-none');
                }
            });
            //on change customer id
            $('#customerId').on('change', function () {
                var custId = $(this).val();
                $.ajax({
                    type: 'POST',
                    url: 'get_customer_details.php',
                    data: { user_id: custId },
                    dataType: 'json',
                    success(response) {
                        if (response.status === 'success') {
                            $('#customer_name').val(response.custName);
                            $('#email').val(response.custEmail);
                            $('#phone_no').val(response.custPhone);
                            $('#customer_age').val(response.custAge);
                            $('#customer_gender').val(response.custGender);

                            // Populate first adult block
                            $('#first_adult_name').val(response.custName);
                            $('#first_adult_age').val(response.custAge);
                            $('#first_adult_gender').val(response.custGender);
                            // Assign customer type
                            $('#custType').val(response.custType);

                            // Clear previous coupon options
                            $('#coupons').empty();

                            // Populate coupons
                            if (response.couponCodes && response.couponCodes.length > 0) {

                                window.couponMap = {};

                                $('#coupons').append(
                                    '<option value="">--Select Coupon--</option>'
                                );

                                for (let i = 0; i < response.couponCodes.length; i++) {

                                    let code = response.couponCodes[i];
                                    let amount = response.couponAmts[i];

                                    window.couponMap[code] = amount;

                                    $('#coupons').append(
                                        `<option value="${code}">${code} (Rs. ${amount})</option>`
                                    );
                                }

                                $('.coupon_divs').removeClass('d-none');

                            } else {

                                $('#coupons').append(
                                    '<option value="">--No Coupons--</option>'
                                );

                                $('#coupon_amount').val('');

                                $('.coupon_divs').addClass('d-none');
                            }

                            // IMPORTANT: Apply selection mode AFTER setting customer type and options
                            updateCouponSelection();
                            // Populate wallet balances
                            updateWalletBalance(
                                'reference_wallet_amount',
                                'reference_wallet_balance_text',
                                response.reference_wallet_balance
                            );

                            updateWalletBalance(
                                'discount_wallet_amount',
                                'discount_wallet_balance_text',
                                response.discount_wallet_balance
                            );

                            updateWalletBalance(
                                'extended_wallet_amount',
                                'extended_wallet_balance_text',
                                response.extended_wallet_balance
                            );

                        } else {
                            alert('Customer not found.');
                        }
                    },
                    error() {
                        alert('Error retrieving customer details.');
                    }
                });
            });
            //on chage of part type
            $('#partPayTypeSelect').on('input', function () {
                let paytype = parseInt($(this).val());
                let container = $('#partPayDiv');
                let payable_amount = parseFloat($('#payable_amount').val()) || 0;
                payable_amount =truncateToTwoDecimals(payable_amount)
                container.empty();

                function createTransactionBlock(index, amount) {
                    return `
                        <div class="card mb-3 shadow-sm border-success">
                            <div class="card-header text-dark fw-bold">
                                Part ${index} Payment
                            </div>

                            <div class="card-body row">
                                <div class="col-md-6 py-1">
                                    <label class="col-form-label">
                                        Paid Amount <span class="text-danger">*</span>
                                    </label>
                                    <input type="number"
                                        class="form-control part-paid-amount"
                                        name="paid_amount[]"
                                        min="0"
                                        step="0.01"
                                        value="${amount.toFixed(2)}"
                                        required>
                                </div>

                                <div class="col-md-6 py-1">
                                    <label class="col-form-label">
                                        Payment Date <span class="text-danger">*</span>
                                    </label>
                                    <input type="date"
                                        class="form-control part-transaction-date"
                                        name="transaction_date[]"
                                        required>
                                </div>
                            </div>
                        </div>
                    `;
                }

                if (paytype === 2) {
                    $('#partPayDiv').removeClass('d-none');
                    part1 = payable_amount / 2;
                    part1=truncateToTwoDecimals(part1);
                    part2 = payable_amount / 2;
                    part2=truncateToTwoDecimals(part2);
                    container.append(createTransactionBlock(1, part1));
                    container.append(createTransactionBlock(2, part2));
                } else if (paytype === 3) {
                    $('#partPayDiv').removeClass('d-none');
                    part1 = (payable_amount * 0.4);
                    part2 = (payable_amount * 0.3);
                    part3 = (payable_amount * 0.3);
                    part1=truncateToTwoDecimals(part1);
                    part2=truncateToTwoDecimals(part2);
                    part3=truncateToTwoDecimals(part3);
                    container.append(createTransactionBlock(1, part1));
                    container.append(createTransactionBlock(2, part2));
                    container.append(createTransactionBlock(3, part3));
                } else {
                    $('#partPayDiv').addClass('d-none');
                }
            });
            //on coupon selection
            $('#coupons').on('change', function () {
                let selectedOptions = $('#coupons option:selected');
                

                // Update coupon amount field
                let couponAmt = updateCouponAmount(selectedOptions);

                // Get values from form
                let aprice = parseFloat($('#apackage_price').val()) || 0;
                let cprice = parseFloat($('#cpackage_price').val()) || 0;
                let adults = parseInt($('#b_no_adult').val()) || 0;
                let children = parseInt($('#b_no_child').val()) || 0;
                let gst = parseFloat($('#gst').val()) || 0;

                // Calculate payable amount
                let payable_amount = parseFloat((aprice * adults) + (cprice * children));
                payable_amount = truncateToTwoDecimals(payable_amount);
                // $('#payable_amount').val(payable_amount);

                // GST calculation
                let gstAmt = 0;
                if (gst > 0) {
                    gstAmt = (aprice * gst / 100) + (cprice * gst / 100);
                    gstAmt = truncateToTwoDecimals(gstAmt);
                }
                // $('#gst_amount').val(gstAmt);

                // Final total after coupon
                let totalAmt = payable_amount + gstAmt - couponAmt;
                totalAmt = truncateToTwoDecimals(totalAmt);
                // $('#total_amount').val(totalAmt);
            });

            // Truncate and sum selected coupons
            function updateCouponAmount(selectedOptions) {
                let total = 0;

                selectedOptions.each(function () {
                    const text = $(this).text(); // e.g. "SAVE10 (Rs. 10.89)"
                    const match = text.match(/\(Rs\. ([\d.]+)\)/);
                    if (match && match[1]) {
                        total += parseFloat(match[1]);
                    }
                });

                let truncated = truncateToTwoDecimals(total);
                $('#coupon_amount').val(truncated);
                return truncated;
            }

            //makepayid
            function makepayid(length) {
                var result = 'Paid_';
                const timestamp = Date.now();
                var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                var charactersLength = characters.length;
                result += timestamp;
                for (var i = 0; i < length; i++) {
                    result += characters.charAt(Math.floor(Math.random() *
                        charactersLength));
                }
                return result;
            }
            //payment details
            $('#paymentMode').on('click', function() {
                var paymentMode = $(".payment:checked").val();
                // console.log(paymentMode);
                if (paymentMode == "cheque") {
                    $("#chequeOpt").removeClass("d-none");
                    $("#onlineOpt").addClass("d-none");
                    $("#transactionNo").val("");
                    $("#amountInput").val(makepayid(6));
                } else if (paymentMode == "online") {
                    $("#onlineOpt").removeClass("d-none");
                    $("#chequeOpt").addClass("d-none");
                    $("#chequeNo").val("");
                    $("#chequeDate").val("");
                    $("#bankName").val("");
                    $("#amountInput").val(makepayid(6));
                } else {
                    $("#chequeOpt").addClass("d-none");
                    $("#onlineOpt").addClass("d-none");
                    $("#chequeNo").val("");
                    $("#chequeDate").val("");
                    $("#bankName").val("");
                    $("#transactionNo").val("");
                    $("#amountInput").val(makepayid(6));
                }
            });
            //on click of submit
            $('#place_order').on('click', function () {
                const partPayTypeSelect = $('#partPayTypeSelect').val();
                const selectedPayType = $('input[name="payTypeSelect"]:checked').val();

                const pay_type = selectedPayType === 'part' ? 0 : 1;
                const part_type = pay_type === 0 ? parseInt(partPayTypeSelect) : 1;

                const payment = $('.payment:checked').val();

                const instalmentAmounts = [];
                const instalmentDates = [];
                const instalmentTransactionIds = [];

                if (pay_type === 0) {
                    $('.part-paid-amount').each(function () {
                        instalmentAmounts.push($(this).val());
                    });

                    $('.part-transaction-date').each(function () {
                        instalmentDates.push($(this).val());
                    });

                    $('.part-transaction-id').each(function () {
                        instalmentTransactionIds.push($(this).val());
                    });
                }

                const formData = {
                    date: $('#travel_date').val(),

                    customerId: $('#customerId').val(),
                    customer_name: $('#customer_name').val(),
                    email: $('#email').val(),
                    phone_no: $('#phone_no').val(),

                    adults: $('#b_no_adult').val(),
                    child: $('#b_no_child').val(),
                    infants: $('#b_no_infants').val(),

                    package_id: $('#packageList').val(),

                    apackage_price: $('#apackage_price').val(),
                    cpackage_price: $('#cpackage_price').val(),

                    gst: $('#gst').val(),
                    gst_amount: $('#gst_amount').val(),

                    payable_amount: $('#payable_amount').val(),
                    coupon_amount: $('#coupon_amount').val(),
                    total_amount: $('#total_amount').val(),

                    // Coupon fields
                    coupons: $('#coupons').val() || [],
                    add_coupon_amount: $('#add_coupon_amount').val(),

                    // Wallet fields
                    reference_wallet_amount: $('#reference_wallet_amount').val() || 0,
                    discount_wallet_amount: $('#discount_wallet_amount').val() || 0,
                    extended_wallet_amount: $('#extended_wallet_amount').val() || 0,

                    // Payment fields
                    payment_id: $('#amountInput').val(),
                    payment: payment,
                    pay_type: pay_type,
                    part_type: part_type,

                    chequeNo: $('#chequeNo').val(),
                    chequeDate: $('#chequeDate').val(),
                    bankName: $('#bankName').val(),
                    transactionNo: $('#transactionNo').val(),

                    // All instalments in the same request
                    paid_amount: instalmentAmounts,
                    transaction_date: instalmentDates,
                    transaction_id: instalmentTransactionIds,

                    members: []
                };

                // Collect passenger/member details
                $('.member_name').each(function (index) {
                    const name = $(this).val();
                    const age = $('.member_age').eq(index).val();
                    const gender = $('.member_gender').eq(index).val();

                    if (name && age && gender) {
                        formData.members.push({
                            name: name,
                            age: age,
                            gender: gender
                        });
                    }
                });

                // Basic validation
                if (!formData.customerId) {
                    alert('Please select customer');
                    return;
                }

                if (!formData.customer_name.trim()) {
                    alert('Please enter customer name');
                    return;
                }

                if (!formData.package_id) {
                    alert('Please select package');
                    return;
                }

                if (!formData.date) {
                    alert('Please select travel date');
                    return;
                }

                if (!formData.payment) {
                    alert('Please select payment mode');
                    return;
                }

                if (!formData.payment_id) {
                    alert('Payment ID is missing. Please select the payment mode again.');
                    return;
                }

                // Payment-mode validation
                if (payment === 'cheque') {
                    if (!formData.chequeNo || !formData.chequeDate || !formData.bankName) {
                        alert('Please enter all cheque details');
                        return;
                    }
                }

                if (payment === 'online' && !formData.transactionNo && pay_type === 1) {
                    alert('Please enter transaction ID');
                    return;
                }

                // Part-payment validation
                if (pay_type === 0) {

                    if (![2, 3].includes(part_type)) {
                        alert('Please select 2 or 3 part payments');
                        return;
                    }

                    const expectedParts = part_type;

                    if (formData.paid_amount.length !== expectedParts ||
                        formData.transaction_date.length !== expectedParts ) {
                        alert('Instalment details are incomplete');
                        return;
                    }

                    for (let i = 0; i < expectedParts; i++) {

                        if (formData.paid_amount[i] === '' ||
                            parseFloat(formData.paid_amount[i]) <= 0) {
                            alert('Please enter a valid amount for Part ' + (i + 1));
                            return;
                        }

                        if (!formData.transaction_date[i]) {
                            alert('Please enter payment date for Part ' + (i + 1));
                            return;
                        }

                        if (payment === 'online' && !formData.transaction_id[i].trim()) {
                            alert('Please enter transaction ID for Part ' + (i + 1));
                            return;
                        }
                    }

                } else {
                    if (!formData.total_amount || parseFloat(formData.total_amount) <= 0) {
                        alert('Please enter a valid total amount');
                        return;
                    }
                }

                // Email and phone validation
                if (!/^[\w.-]+@[\w.-]+\.\w+$/.test(formData.email)) {
                    alert('Please enter a valid email address');
                    return;
                }

                if (!/^\d{10}$/.test(formData.phone_no)) {
                    alert('Please enter a valid 10-digit phone number');
                    return;
                }

                // Submit everything in ONE AJAX request
                $.ajax({
                    url: 'submit_booking_details.php',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',

                    success: function (response) {

                        if (response.status === true || response == 1) {

                            // Values returned by PHP
                            const bookingId = response.booking_id || response.order_id || 'N/A';

                            const customerName = response.customer_name || formData.customer_name;

                            const packageName = response.package_name || $('#packageList option:selected').text();

                            const totalAmount = parseFloat(response.total_amount || formData.total_amount || 0);

                            const amountPaid = parseFloat(response.amount_paid || (
                                pay_type === 0
                                    ? instalmentAmounts[0]
                                    : formData.total_amount
                            ) || 0);

                            const paymentId = response.payment_id || formData.payment_id;

                            const paymentType = pay_type === 0
                                ? `Part Payment (${part_type} Instalments)`
                                : 'Full Payment';

                            const currency = amount =>
                                '₹' + Number(amount).toLocaleString('en-IN', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });

                            Swal.fire({
                                icon: 'success',
                                title: 'Booking Confirmed!',
                                html: `
                                    <div class="text-center mb-3">
                                        <div class="mb-2">
                                            <span class="badge bg-success-subtle text-success px-3 py-2 fs-6">
                                                Booking Successful
                                            </span>
                                        </div>

                                        <p class="text-muted mb-0">
                                            Your booking has been successfully submitted.
                                            Thank you for choosing Bizzmirth Holidays!
                                        </p>
                                    </div>

                                    <div class="border rounded-3 p-3 text-start bg-light">

                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="text-muted">Booking ID</span>
                                            <strong class="text-success">${bookingId}</strong>
                                        </div>

                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="text-muted">Customer Name</span>
                                            <strong>${customerName}</strong>
                                        </div>

                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="text-muted">Package</span>
                                            <strong class="text-end" style="max-width:60%">
                                                ${packageName}
                                            </strong>
                                        </div>

                                        <hr>

                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Total Booking Amount</span>
                                            <strong>${currency(totalAmount)}</strong>
                                        </div>

                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Amount Paid</span>
                                            <strong class="text-success">${currency(amountPaid)}</strong>
                                        </div>

                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted">Payment Type</span>
                                            <strong>${paymentType}</strong>
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Payment ID</span>
                                            <strong class="text-break text-end" style="max-width:60%">
                                                ${paymentId}
                                            </strong>
                                        </div>

                                    </div>

                                    <p class="text-muted small mt-3 mb-0">
                                        Please keep your Booking ID and Payment ID for future reference.
                                    </p>
                                `,
                                confirmButtonText: 'Done',
                                confirmButtonColor: '#198754',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                width: '550px'
                            }).then(() => {
                                window.location.reload();
                            });

                        } else {

                            Swal.fire({
                                icon: 'error',
                                title: 'Booking Failed!',
                                text: response.message || 'We could not complete your booking. Please try again.',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#dc3545'
                            });

                        }
                    },

                    error: function (xhr) {
                        console.log(xhr.responseText);
                        alert('Error sending request. Please check the console.');
                    }
                });
            });
            // Prevent mouse wheel from changing number inputs
            $(document).on("wheel", 'input[type="number"]', function (e) {
                if ($(this).is(":focus")) {
                    e.preventDefault();
                    $(this).blur();
                }
            });
        </script>
        <script>
            var mybutton = document.getElementById("back-to-top");

            function scrollFunction() {
                100 < document.body.scrollTop || 100 < document.documentElement.scrollTop ? mybutton.style.display = "block" : mybutton.style.display = "none"
            }

            function topFunction() {
                document.body.scrollTop = 0,
                    document.documentElement.scrollTop = 0
            }
            mybutton && (window.onscroll = function() {
                scrollFunction()
            });
        </script>
    </body>
</html>