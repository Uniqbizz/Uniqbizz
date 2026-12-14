<?php
    include (__DIR__.'/urls.php');
    include_once(__DIR__ . '/../dashboard_user_details.php');
    include (__DIR__ .'/customer_model.php');
    include (__DIR__ .'/customer_mapping.php');
?>
<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
    <head>
        <meta charset="utf-8" />
        <title>Dashboard | Uniqbizz</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- App favicon -->
        <link rel="shortcut icon" href="<?= $base_url ?>assets/images/fav.png">

        <!-- jsvectormap css -->
        <link href="<?= $base_url ?>assets/libs/jsvectormap/css/jsvectormap.min.css" rel="stylesheet" type="text/css" />

        <!--Swiper slider css-->
        <link href="<?= $base_url ?>assets/libs/swiper/swiper-bundle.min.css" rel="stylesheet" type="text/css" />

        <!-- Layout config Js -->
        <script src="<?= $base_url ?>assets/js/layout.js"></script>
        <!-- Bootstrap Css -->
        <link href="<?= $base_url ?>assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="<?= $base_url ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- custom Css-->
        <link href="<?= $base_url ?>assets/css/custom.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="<?= $base_url ?>assets/css/app.min.css" rel="stylesheet" type="text/css" />
        <!-- custom Css developer-->
        <link rel="stylesheet" href="<?= $base_url ?>assets/css/custom.css" />
        <!-- Customer Dashboard CSS -->
        <link rel="stylesheet" href="<?= $base_url ?>assets/css/customer_dashboard.css" />
        <?php if($customer_type== 'Premium') {?>
        <link rel="stylesheet" href="css/com_progress_card.css">
        <?php }?>
        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
    </head>
    <body class="twocolumn-panel">
        <!-- Begin page -->
        <div id="layout-wrapper">
            <?php include_once "customer_header.php" ?>
            <!-- removeNotificationModal -->
            <div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="NotificationModalbtn-close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mt-2 text-center">
                                <lord-icon src="$home_url $home_url cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                                <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                                    <h4>Are you sure ?</h4>
                                    <p class="text-muted mx-4 mb-0">Are you sure you want to remove this Notification ?</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                                <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn w-sm btn-danger" id="delete-notification">Yes, Delete It!</button>
                            </div>
                        </div>

                    </div><!-- /.modal-content -->
                </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->
            <!-- ========== App Menu ========== -->

            <?php include_once "customer_sidebar.php" ?>
            <!-- ============================================================== -->
            <!-- Start of Customer Dashboard here -->
            <!-- ============================================================== -->
            <div class="main-content">
                <div class="page-content">
                    <div class="container-fluid ps-0">
                        <!-- Customer Dashboard Greeting Card -->
                        <div class="card border rounded-4 shadow-sm overflow-hidden">
                            <div class="greetingImageWrapper">
                                <img src="<?= $base_url ?>assets/images/greetingImage.png" alt="Package" class="greetingImage img-fluid w-100">
                            </div>
                            <div class="greetingCard">
                                <h2 class="fw-bold text-white gap-3">
                                    Good Morning, <span class=""><?= $firstname ?></span>! &#128075;
                                </h2>
                                <p class="text-white fs-5">
                                    Let's make today a day to remember.
                                </p>
                                <div class="d-flex gap-3 mt-4">
                                    <a href="<?= $home_url ?>tour-list.php">
                                        <div class="exploreBtn gap-3 px-2">
                                            <i class="fa-solid fa-plane-departure d-flex align-items-center"></i>
                                            <p class="fs-6 mb-0 fw-bolder">Explore Packages</p>
                                        </div>
                                    </a>
                                    <a href="<?= $base_url_cust ?>order_history.php">
                                        <div class="exploreBtn gap-3 px-2">
                                            <i class="fa-solid fa-suitcase d-flex align-items-center"></i>
                                            <p class="fs-6 mb-0 fw-bolder"> View My Trips</p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- card section 1 -->
                        <div class="row">
                            <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="card1 border border-2 rounded-4 p-3">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="custIcon">
                                            <i class="fa-regular fa-address-card "></i>
                                        </div>
                                        <p class="custID mb-0 fw-bold textColor fs-5">
                                            Customer ID <br>
                                            <span class="custID textColor fw-bolder fs-3"><?= $userId ?></span>
                                        </p>
                                    </div>
                                    <div class="p-3 text-warning-emphasis bg-warning-subtle border border-2 border-warning-subtle rounded-4 d-flex gap-3 mt-3">
                                        <i class="fa-solid fa-crown d-flex align-items-center" style="color: #ffc107;"></i>
                                        <p class="fs-6 mb-0 fw-bolder"><?= $customer['customer_type'] ?></p>
                                    </div>
                                    <div class="mt-4">
                                        <p class="fs-6 text-muted mb-1">Member Since</p>
                                        <p class="fs-5 mb-3 fw-bolder textColor"><?= $cust_regiter_date ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6 col-12 px-0">
                                <div class="card2 border border-2 rounded-4 p-3">
                                    <div class="d-flex gap-3 align-items-center">
                                        <i class="fa-solid fa-ticket fa-2xl" style="color: #056649;"></i>
                                        <p class="mb-0 fw-bold textColor fs-5 custID">
                                            Your Coupons
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-around gap-3 mt-3">
                                        <div class="mt-3">
                                            <p class="fs-6 text-muted mb-1">Total Vouchers</p>
                                            <p class="fs-4 mb-0 fw-bolder textColor"><?= $couponData['coupon_total'] ?></p>
                                        </div>
                                        <div class="mt-3">
                                            <p class="fs-6 text-muted mb-1">Active</p>
                                            <p class="fs-4 mb-0 fw-bolder textColor"><?= $couponData['active_coupon_total'] ?></p>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-center mt-3 mb-4">
                                        <a href="<?= $base_url_cust . ($customer['customer_type'] === 'Premium'? 'profile.php': $folder_map[$customer['customer_type']].'customer_coupon_wallet_list.php') ?>">
                                            <div class="linkBtn p-2 px-3 border border-primary border-2">
                                                <p class="fs-6 mb-0 fw-bolder"> View Coupons</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php if($customer_type== 'Premium') {
                                include (__DIR__ .'/premium_customer_dashboard/comp_trip_card.php');
                            }else{
                                include (__DIR__ .'/neo_customer_dashboard/dashboard_wallet_card.php');
                            }    ?>
                            
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12 ps-0">
                                <div class="card4 border border-2 rounded-4 p-3">
                                    
                                    <div class="d-flex gap-3 align-items-center mb-2">
                                        <div class="custProfile">
                                            <img src="<?= $home_url  ?>uploading/<?= $customerTa['profile_pic'] ?>" alt="Profile" class="profileImage w-100">
                                        </div>
                                        <div class="">
                                            <p class="text-muted mb-0">Your Travel Consultant</p>
                                            <p class="mb-0 fw-bolder fs-4 textColor">
                                                <?= $customerTa['firstname'] .' '. $customerTa['lastname']  ?><br>
                                                <span class="walletAmount fw-bold textColor fs-6"><?= $customerTa['user_type'] == '11' ? 'Travel Consultant' : ($customerTa['user_type'] == '33' ? 'Branch Manager' : 'NA' ) ?></span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-3 align-items-center">
                                        <i class="fa-solid fa-phone textColor"></i>
                                        <p class="mb-0 textColor fs-6">
                                            +<?= $customerTa['country_code'].' '. $customerTa['contact_no'] ?>
                                        </p>
                                    </div>
                                    <div class="d-flex gap-3 align-items-center">
                                        <i class="fa-regular fa-envelope textColor"></i>
                                        <p class="mb-0 textColor fs-6">
                                            <?= $customerTa['email'] ?>
                                        </p>
                                    </div>
                                    <div class="d-flex gap-3 align-items-center">
                                        <i class="fa-regular fa-clock textColor"></i>
                                        <p class="mb-0 textColor fs-6">
                                            Mon - Sat (10:00 AM -7:00 PM)
                                        </p>
                                    </div>
                                    <div class="d-flex justify-content-center gap-2 mt-3 mb-2">
                                        <a href="#">
                                            <div class="linkBtn gap-2 align-items-center border border-primary border-2">
                                                <i class="fa-brands fa-whatsapp"></i>
                                                <p class="fs-6 mb-0 fw-bolder pe-1">Chat on WhatsApp</p>
                                            </div>
                                        </a>
                                        <a href="#">
                                            <div class="linkBtn gap-2 align-items-center border border-primary border-2">
                                                <i class="fa-regular fa-calendar"></i>
                                                <p class="fs-6 mb-0 fw-bolder pe-1">Schedule a Call</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- card section 2 -->
                        <?php if ($customer['customer_type'] == 'Neo Select') {
                            include 'neo_customer_dashboard/benifits.php';
                        }else{
                        ?>
                        <div class="row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12 mt-2">
                                <div class="tripCard border border-2 rounded-4 p-3">
                                    <!-- Background Icon -->
                                    <i class="ri-briefcase-3-line brifeCase"></i>
                                    <!-- Content Wrapper -->
                                    <div class="tripContent">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="d-flex gap-2 align-items-center">
                                                <div class="tripIcon">
                                                    <i class="ri-briefcase-3-line"></i>
                                                </div>
                                                <p class="mb-0 fw-bold text-black tripTitle">My Trips</p>
                                            </div>
                                            <div class="tripBtn" onclick="window.location.href='<?= $base_url_cust ?>order_history.php';" style="cursor: pointer;">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </div>
                                        </div>
                                        <p class="my-3 fw-bold text-muted fs-6">
                                            Upcoming Trips<br>
                                            <span class="textColor fw-bolder fs-4"><?= $upcomingTripsCount ?></span>
                                        </p>
                                        <p class="mb-0 fw-bold text-muted fs-6">
                                            Completed Trips<br>
                                            <span class="textColor fw-bolder fs-4"><?= $completedTripsCount ?></span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12 mt-2">
                                <div class="walletCard border border-2 rounded-4 p-3">
                                    <!-- Background Icon -->
                                    <i class="ri-wallet-fill walletCase"></i>
                                    <!-- Content Wrapper -->
                                    <div class="walletContent">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="d-flex gap-2 align-items-center">
                                                <div class="walletIcon1">
                                                    <i class="ri-wallet-line"></i>
                                                </div>
                                                <p class="mb-0 fw-bold text-black walletTitle">Wallet Balance</p>
                                            </div>
                                            <div class="walletBtn" onclick="window.location.href='<?= $base_url_cust ?>premium_customer_dashboard/customer_wallet.php';" style="cursor: pointer;">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </div>
                                        </div>
                                        <!-- <p class="my-3 fw-bold text-muted fs-6">
                                            Booking Wallet<br>
                                            <span class="greenText fw-bolder fs-4"><?= $totalReferralBookingPoints ?></span>
                                        </p> -->
                                        <div class="rupeeIllustration">
                                            <span>₹</span>
                                        </div>
                                        <p class="mb-0 fw-bold text-muted fs-6">
                                            Redemption Wallet<br>
                                            <span class="greenText fw-bolder fs-4">&#8377; <?= $totalReferralAmount ?></span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12 mt-2">
                                <div class="couponCard border border-2 rounded-4 p-3">
                                    <!-- Background Icon -->
                                    <i class="fa-solid fa-gift giftCase"></i>
                                    <!-- Content Wrapper -->
                                    <div class="couponContent">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="d-flex gap-2 align-items-center">
                                                <div class="couponIcon1">
                                                    <i class="ri-gift-line"></i>
                                                </div>
                                                <p class="mb-0 fw-bold text-black couponTitle">Rewards & Coupons</p>
                                            </div>
                                            <div class="couponBtn" onclick="window.location.href='<?= $base_url_cust ?>profile.php';" style="cursor: pointer;">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </div>
                                        </div>
                                        <p class="my-3 fw-bold text-muted fs-6">
                                            Active Coupons<br>
                                            <span class="orangeText fw-bolder fs-4"><?= $couponData['active_coupon_total'] ?></span>
                                        </p>
                                        <p class="mb-0 fw-bold text-muted fs-6">
                                            Total Coupons<br>
                                            <span class="orangeText fw-bolder fs-4"><?= $couponData['coupon_total'] ?></span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12 mt-2">
                                <div class="referralCard border border-2 rounded-4 p-3">
                                    <!-- Background Icon -->
                                    <i class="fa-solid fa-users referralCase"></i>
                                    <!-- Content Wrapper -->
                                    <div class="referralContent">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="d-flex gap-2 align-items-center">
                                                <div class="referralIcon">
                                                    <i class="ri-group-line"></i>
                                                </div>
                                                <p class="mb-0 fw-bold text-black referralTitle">Referrals & Earnings</p>
                                            </div>
                                            <div class="referralBtn" onclick="window.location.href='<?= $base_url_cust ?>premium_customer_dashboard/customer_wallet.php';" style="cursor: pointer;">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </div>
                                        </div>
                                        <p class="my-3 fw-bold text-muted fs-6">
                                            Total Earnings<br>
                                            <span class="blueText fw-bolder fs-4">&#8377; <?= $totalReferralAmount ?></span>
                                        </p>
                                        <p class="mb-0 fw-bold text-muted fs-6">
                                            Pending Earnings<br>
                                            <span class="blueText fw-bolder fs-4">&#8377; <?= $pendingReferralAmount ?></span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                        } ?>
                        <?php if ($customer['customer_type'] == 'Premium') {
                            include 'premium_customer_dashboard/premium_membership_card.php';
                        } ?>
                        
                        <!-- card section 4 -->
                        <div class="row">
                            <!-- <div class="col-lg-5 col-md-6 col-sm-12 col-12">
                                <div class="card rounded-4 p-4 border border-1 h-80 shadow-sm">
                                    <h4 class="d-flex justify-content-between align-items-center mb-0 textColor fw-bolder">
                                        Upcoming Trips
                                        <a href="<?= $base_url_cust ?>order_history.php" class="fs-6 text-decoration-none">View All</a>
                                    </h4>
                                    <hr>
                                    <div class="text-center py-5">
                                        <div class="mx-auto mb-4 d-flex align-items-center justify-content-center" style="width:120px;height:120px;background:#eef6ff;border-radius:50%;">
                                            <i class="fa-solid fa-plane-departure text-primary" style="font-size:55px;"></i>
                                        </div>
                                        <div>
                                            <h5 class="fw-bold text-dark">No Upcoming Trips</h5>
                                            <p class="text-muted mb-4">
                                                Your next adventure is waiting.
                                                Browse our travel packages and start planning today.
                                            </p>
                                            <a href="<?= $home_url ?>tour-list.php" class="btn btn-primary rounded-pill px-4">Explore Packages</a>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <div class="col-lg-5 col-md-6 col-sm-12 col-12 mb-4">
                                <div class="card rounded-4 p-3 border border-1 h-100">

                                    <h4 class="d-flex justify-content-between mb-0 textColor fw-bolder">
                                        Upcoming Trips
                                        <a href="order_history.php" class="fs-6">View All</a>
                                    </h4>

                                    <hr>

                                    <?php if (!empty($upcomingTrips)) { ?>

                                        <?php foreach ($upcomingTrips as $index => $trip) {

                                            $image = !empty($trip['package_image'])
                                                ? "../../" . $trip['package_image']
                                                : "assets/images/no-image.png";

                                            // Date Objects
                                            $startDateObj = new DateTime($trip['date']);
                                            $endDateObj = clone $startDateObj;
                                            $endDateObj->modify('+' . ($trip['tour_days'] - 1) . ' days');

                                            // Dates for comparison
                                            $startDate = $startDateObj->format('Y-m-d');
                                            $endDate = $endDateObj->format('Y-m-d');

                                            // Dates for display
                                            $displayStartDate = $startDateObj->format('d M Y');
                                            $displayEndDate = $endDateObj->format('d M Y');

                                            // Trip Duration
                                            $days = (int)$trip['tour_days'];
                                            $nights = max($days - 1, 0);

                                            // Trip Status
                                            if ($trip['status'] == 2) {

                                                $tripStatus = "Cancelled";

                                            } elseif ($trip['status'] == 3) {

                                                $tripStatus = "Refunded";

                                            } elseif ($trip['confirm_status'] == 0) {

                                                $tripStatus = "Pending";

                                            } elseif ($today < $startDate) {

                                                $tripStatus = "Confirmed";

                                            } elseif ($today >= $startDate && $today <= $endDate) {

                                                $tripStatus = "Traveling";

                                            } else {

                                                $tripStatus = "Completed";

                                            }

                                            // Badge Class
                                            switch ($tripStatus) {

                                                case "Confirmed":
                                                    $badgeClass = "confirmBtn";
                                                    break;

                                                case "Traveling":
                                                    $badgeClass = "confirmBtn travelingBtn";
                                                    break;

                                                case "Pending":
                                                    $badgeClass = "confirmBtn pendingBtn";
                                                    break;

                                                case "Completed":
                                                    $badgeClass = "confirmBtn completedBtn";
                                                    break;

                                                case "Cancelled":
                                                    $badgeClass = "confirmBtn cancelledBtn";
                                                    break;

                                                case "Refunded":
                                                    $badgeClass = "confirmBtn refundedBtn";
                                                    break;

                                                default:
                                                    $badgeClass = "confirmBtn upcomingBtn";
                                            }

                                        ?>

                                            <div class="d-flex gap-3 mb-3">

                                                <div>
                                                    <img src="<?= $image ?>"
                                                        class="tripsImage"
                                                        alt="<?= htmlspecialchars($trip['package_name']) ?>">
                                                </div>

                                                <div class="tripDetails flex-grow-1">

                                                    <h6 class="text-dark fw-bolder">
                                                        <?= htmlspecialchars($trip['package_name']) ?>
                                                    </h6>

                                                    <p class="text-muted fs-6 mb-2">
                                                        <?= $displayStartDate ?> - <?= $displayEndDate ?><br>
                                                        <?= $nights ?>N / <?= $days ?>D
                                                    </p>

                                                    <a href="javascript:void(0)">
                                                        <div class="<?= $badgeClass ?> p-1 mb-3">
                                                            <p class="fs-6 mb-0 fw-bolder">
                                                                <?= $tripStatus ?>
                                                            </p>
                                                        </div>
                                                    </a>

                                                    <div class="d-flex justify-content-between gap-2 exploreBtns">

                                                        <a href="<?= $home_url ?>tour-details.php?pacId=<?= $trip['package_id'] ?>">
                                                            <div class="exploreBtn p-2 border border-primary border-2 mb-2">
                                                                <p class="fs-6 mb-0 fw-bolder">
                                                                    View Itinerary
                                                                </p>
                                                            </div>
                                                        </a>

                                                        <?php if ($trip['payment_completed'] == 0 && in_array($tripStatus, ['Confirmed', 'Pending'])) { ?>

                                                            <a href="payment.php?booking=<?= $trip['id'] ?>">
                                                                <div class="exploreBtn p-2 border border-primary border-2 mb-2">
                                                                    <p class="fs-6 mb-0 fw-bolder">
                                                                        Make Payment
                                                                    </p>
                                                                </div>
                                                            </a>

                                                        <?php } ?>

                                                    </div>

                                                </div>

                                            </div>

                                            <?php if ($index < count($upcomingTrips) - 1) { ?>
                                                <hr class="mt-0">
                                            <?php } ?>

                                        <?php } ?>

                                    <?php } else { ?>

                                        <div class="text-center py-5">

                                            <div class="mx-auto mb-4 d-flex align-items-center justify-content-center"
                                                style="width:120px;height:120px;background:#eef6ff;border-radius:50%;">

                                                <i class="fa-solid fa-plane-departure text-primary"
                                                    style="font-size:55px;"></i>

                                            </div>

                                            <h5 class="fw-bold text-dark">
                                                No Upcoming Trips
                                            </h5>

                                            <p class="text-muted mb-4">
                                                Your next adventure is waiting.
                                                Browse our travel packages and start planning today.
                                            </p>

                                            <a href="<?= $home_url ?>tour-list.php"
                                                class="btn btn-primary rounded-pill px-4">
                                                Explore Packages
                                            </a>

                                        </div>

                                    <?php } ?>

                                </div>
                            </div>
                            <div class="col-lg-7 col-md-6 col-sm-12 col-12">
                                <div class="card rounded-4 p-3 border border-1">
                                    <h4 class="d-flex justify-content-between mb-0 textColor fw-bolder">Book Your Next Trip
                                        <a href="<?= $home_url ?>tour-list.php" class="fs-6">View All Packages</a>
                                    </h4>
                                    <hr>
                                    <div id="packageCarousel" class="carousel slide" data-bs-ride="false">
                                        <!-- Dynamic Slides -->
                                        <div class="carousel-inner" id="carouselInner"></div>
                                        <!-- Indicators -->
                                        <div class="carousel-indicators customIndicators" id="carouselIndicators"></div>
                                    </div>
                                    <!-- ALL 12 CARDS -->
                                    <div id="allCards" class="d-none">
                                        <!-- CARD 1 -->
                                        <div class="package-card">
                                            <div class="card border border-1 rounded-4 mb-0">
                                                <div class="packageCard">
                                                    <img src="<?= $home_url ?><?=$package_array[0]['image']?>" alt="TripsImage" class="packageImage">
                                                    <!-- <div class="heartIcon" onclick="toggleWishlist(this)">
                                                        <i class="fa-regular fa-heart"></i>
                                                    </div> -->
                                                </div>
                                                <div class="packageDetails p-3">
                                                    <h6 class="text-dark fw-bolder"><?=$package_array[0]['packname']?></h6>
                                                    <p class="text-muted fs-6 d-flex justify-content-between"><?=$package_array[0]['duration']?>
                                                        <!--<span class="fs-6 text-muted fw-normal"><i class="fa-solid fa-star" style="color: #fdd611;"></i> 4.8(120)</span>-->
                                                    </p>
                                                    <p class="mb-3 fw-bolder textColor fs-5"><span class="fs-6 text-muted fw-normal">From: </span>&#8377;<?=$package_array[0]['price']?><span class="fs-6 text-muted fw-normal">&nbsp;/person</span></p>
                                                    <a href="#">
                                                        <div class="packageDetailBtn p-2 mb-0 ">
                                                            <a href="<?= $home_url ?>tour-details.php?pacId=<?=$package_array[0]['packid']?>" class="fs-6 mb-0 fw-bolder">View Details</a>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- CARD 2 -->
                                        <div class="package-card">
                                            <div class="card border border-1 rounded-4 mb-0">
                                                <div class="packageCard">
                                                    <img src="<?= $home_url ?><?=$package_array[1]['image']?>" alt="TripsImage" class="packageImage">
                                                    <!-- <div class="heartIcon" onclick="toggleWishlist(this)">
                                                        <i class="fa-regular fa-heart"></i>
                                                    </div> -->
                                                </div>
                                                <div class="packageDetails p-3">
                                                    <h6 class="text-dark fw-bolder"><?=$package_array[1]['packname']?></h6>
                                                    <p class="text-muted fs-6 d-flex justify-content-between"><?=$package_array[1]['duration']?>
                                                        <!--<span class="fs-6 text-muted fw-normal"><i class="fa-solid fa-star" style="color: #fdd611;"></i> 4.8(120)</span>-->
                                                    </p>
                                                    <p class="mb-3 fw-bolder textColor fs-5"><span class="fs-6 text-muted fw-normal">From: </span>&#8377;<?=$package_array[1]['price']?><span class="fs-6 text-muted fw-normal">&nbsp;/person</span></p>
                                                    <a href="#">
                                                        <div class="packageDetailBtn p-2 mb-0 ">
                                                            <a href="<?= $home_url ?>tour-details.php?pacId=<?=$package_array[1]['packid']?>" class="fs-6 mb-0 fw-bolder">View Details</a>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- CARD 3 -->
                                        <div class="package-card">
                                            <div class="card border border-1 rounded-4 mb-0">
                                                <div class="packageCard">
                                                    <img src="<?= $home_url ?><?=$package_array[2]['image']?>" alt="TripsImage" class="packageImage">
                                                    <!-- <div class="heartIcon" onclick="toggleWishlist(this)">
                                                        <i class="fa-regular fa-heart"></i>
                                                    </div> -->
                                                </div>
                                                <div class="packageDetails p-3">
                                                    <h6 class="text-dark fw-bolder"><?=$package_array[2]['packname']?></h6>
                                                    <p class="text-muted fs-6 d-flex justify-content-between"><?=$package_array[2]['duration']?>
                                                        <!--<span class="fs-6 text-muted fw-normal"><i class="fa-solid fa-star" style="color: #fdd611;"></i> 4.8(120)</span>-->
                                                    </p>
                                                    <p class="mb-3 fw-bolder textColor fs-5"><span class="fs-6 text-muted fw-normal">From: </span>&#8377;<?=$package_array[2]['price']?><span class="fs-6 text-muted fw-normal">&nbsp;/person</span></p>
                                                    <a href="#">
                                                        <div class="packageDetailBtn p-2 mb-0 ">
                                                            <a href="<?= $home_url ?>tour-details.php?pacId=<?=$package_array[2]['packid']?>" class="fs-6 mb-0 fw-bolder">View Details</a>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- CARD 4 -->
                                        <div class="package-card">
                                            <div class="card border border-1 rounded-4 mb-0">
                                                <div class="packageCard">
                                                    <img src="<?= $home_url ?><?=$package_array[3]['image']?>" alt="TripsImage" class="packageImage">
                                                    <!-- <div class="heartIcon" onclick="toggleWishlist(this)">
                                                        <i class="fa-regular fa-heart"></i>
                                                    </div> -->
                                                </div>
                                                <div class="packageDetails p-3">
                                                    <h6 class="text-dark fw-bolder"><?=$package_array[3]['packname']?></h6>
                                                    <p class="text-muted fs-6 d-flex justify-content-between"><?=$package_array[3]['duration']?>
                                                        <!--<span class="fs-6 text-muted fw-normal"><i class="fa-solid fa-star" style="color: #fdd611;"></i> 4.8(120)</span>-->
                                                    </p>
                                                    <p class="mb-3 fw-bolder textColor fs-5"><span class="fs-6 text-muted fw-normal">From: </span>&#8377;<?=$package_array[3]['price']?><span class="fs-6 text-muted fw-normal">&nbsp;/person</span></p>
                                                    <a href="#">
                                                        <div class="packageDetailBtn p-2 mb-0 ">
                                                            <a href="<?= $home_url ?>tour-details.php?pacId=<?=$package_array[3]['packid']?>" class="fs-6 mb-0 fw-bolder">View Details</a>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- CARD 5 -->
                                        <div class="package-card">
                                            <div class="card border border-1 rounded-4 mb-0">
                                                <div class="packageCard">
                                                    <img src="<?= $home_url ?><?=$package_array[4]['image']?>" alt="TripsImage" class="packageImage">
                                                    <!-- <div class="heartIcon" onclick="toggleWishlist(this)">
                                                        <i class="fa-regular fa-heart"></i>
                                                    </div> -->
                                                </div>
                                                <div class="packageDetails p-3">
                                                    <h6 class="text-dark fw-bolder"><?=$package_array[4]['packname']?></h6>
                                                    <p class="text-muted fs-6 d-flex justify-content-between"><?=$package_array[4]['duration']?>
                                                        <!--<span class="fs-6 text-muted fw-normal"><i class="fa-solid fa-star" style="color: #fdd611;"></i> 4.8(120)</span>-->
                                                    </p>
                                                    <p class="mb-3 fw-bolder textColor fs-5"><span class="fs-6 text-muted fw-normal">From: </span>&#8377;<?=$package_array[4]['price']?><span class="fs-6 text-muted fw-normal">&nbsp;/person</span></p>
                                                    <a href="#">
                                                        <div class="packageDetailBtn p-2 mb-0 ">
                                                            <a href="<?= $home_url ?>tour-details.php?pacId=<?=$package_array[4]['packid']?>" class="fs-6 mb-0 fw-bolder">View Details</a>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- CARD 6 -->
                                        <div class="package-card">
                                            <div class="card border border-1 rounded-4 mb-0">
                                                <div class="packageCard">
                                                    <img src="<?= $home_url ?><?=$package_array[5]['image']?>" alt="TripsImage" class="packageImage">
                                                    <!-- <div class="heartIcon" onclick="toggleWishlist(this)">
                                                        <i class="fa-regular fa-heart"></i>
                                                    </div> -->
                                                </div>
                                                <div class="packageDetails p-3">
                                                    <h6 class="text-dark fw-bolder"><?=$package_array[5]['packname']?></h6>
                                                    <p class="text-muted fs-6 d-flex justify-content-between"><?=$package_array[5]['duration']?>
                                                        <!--<span class="fs-6 text-muted fw-normal"><i class="fa-solid fa-star" style="color: #fdd611;"></i> 4.8(120)</span>-->
                                                    </p>
                                                    <p class="mb-3 fw-bolder textColor fs-5"><span class="fs-6 text-muted fw-normal">From: </span>&#8377;<?=$package_array[5]['price']?><span class="fs-6 text-muted fw-normal">&nbsp;/person</span></p>
                                                    <a href="#">
                                                        <div class="packageDetailBtn p-2 mb-0 ">
                                                            <a href="<?= $home_url ?>tour-details.php?pacId=<?=$package_array[5]['packid']?>" class="fs-6 mb-0 fw-bolder">View Details</a>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- CARD 7 -->
                                        <div class="package-card">
                                            <div class="card border border-1 rounded-4 mb-0">
                                                <div class="packageCard">
                                                    <img src="<?= $home_url ?><?=$package_array[6]['image']?>" alt="TripsImage" class="packageImage">
                                                    <!-- <div class="heartIcon" onclick="toggleWishlist(this)">
                                                        <i class="fa-regular fa-heart"></i>
                                                    </div> -->
                                                </div>
                                                <div class="packageDetails p-3">
                                                    <h6 class="text-dark fw-bolder"><?=$package_array[6]['packname']?></h6>
                                                    <p class="text-muted fs-6 d-flex justify-content-between"><?=$package_array[6]['duration']?>
                                                        <!--<span class="fs-6 text-muted fw-normal"><i class="fa-solid fa-star" style="color: #fdd611;"></i> 4.8(120)</span>-->
                                                    </p>
                                                    <p class="mb-3 fw-bolder textColor fs-5"><span class="fs-6 text-muted fw-normal">From: </span>&#8377;<?=$package_array[6]['price']?><span class="fs-6 text-muted fw-normal">&nbsp;/person</span></p>
                                                    <a href="#">
                                                        <div class="packageDetailBtn p-2 mb-0 ">
                                                            <a href="<?= $home_url ?>tour-details.php?pacId=<?=$package_array[6]['packid']?>" class="fs-6 mb-0 fw-bolder">View Details</a>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- CARD 8 -->
                                        <div class="package-card">
                                            <div class="card border border-1 rounded-4 mb-0">
                                                <div class="packageCard">
                                                    <img src="<?= $home_url ?><?=$package_array[7]['image']?>" alt="TripsImage" class="packageImage">
                                                    <!-- <div class="heartIcon" onclick="toggleWishlist(this)">
                                                        <i class="fa-regular fa-heart"></i>
                                                    </div> -->
                                                </div>
                                                <div class="packageDetails p-3">
                                                    <h6 class="text-dark fw-bolder"><?=$package_array[7]['packname']?></h6>
                                                    <p class="text-muted fs-6 d-flex justify-content-between"><?=$package_array[7]['duration']?>
                                                        <!--<span class="fs-6 text-muted fw-normal"><i class="fa-solid fa-star" style="color: #fdd611;"></i> 4.8(120)</span>-->
                                                    </p>
                                                    <p class="mb-3 fw-bolder textColor fs-5"><span class="fs-6 text-muted fw-normal">From: </span>&#8377;<?=$package_array[7]['price']?><span class="fs-6 text-muted fw-normal">&nbsp;/person</span></p>
                                                    <a href="#">
                                                        <div class="packageDetailBtn p-2 mb-0 ">
                                                            <a href="<?= $home_url ?>tour-details.php?pacId=<?=$package_array[7]['packid']?>" class="fs-6 mb-0 fw-bolder">View Details</a>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- CARD 9 -->
                                        <div class="package-card">
                                            <div class="card border border-1 rounded-4 mb-0">
                                                <div class="packageCard">
                                                    <img src="<?= $home_url ?><?=$package_array[8]['image']?>" alt="TripsImage" class="packageImage">
                                                    <!-- <div class="heartIcon" onclick="toggleWishlist(this)">
                                                        <i class="fa-regular fa-heart"></i>
                                                    </div> -->
                                                </div>
                                                <div class="packageDetails p-3">
                                                    <h6 class="text-dark fw-bolder"><?=$package_array[8]['packname']?></h6>
                                                    <p class="text-muted fs-6 d-flex justify-content-between"><?=$package_array[8]['duration']?>
                                                        <!--<span class="fs-6 text-muted fw-normal"><i class="fa-solid fa-star" style="color: #fdd611;"></i> 4.8(120)</span>-->
                                                    </p>
                                                    <p class="mb-3 fw-bolder textColor fs-5"><span class="fs-6 text-muted fw-normal">From: </span>&#8377;<?=$package_array[8]['price']?><span class="fs-6 text-muted fw-normal">&nbsp;/person</span></p>
                                                    <a href="#">
                                                        <div class="packageDetailBtn p-2 mb-0 ">
                                                            <a href="<?= $home_url ?>tour-details.php?pacId=<?=$package_array[8]['packid']?>" class="fs-6 mb-0 fw-bolder">View Details</a>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- CARD 10 -->
                                        <div class="package-card">
                                            <div class="card border border-1 rounded-4 mb-0">
                                                <div class="packageCard">
                                                    <img src="<?= $home_url ?><?=$package_array[9]['image']?>" alt="TripsImage" class="packageImage">
                                                    <!-- <div class="heartIcon" onclick="toggleWishlist(this)">
                                                        <i class="fa-regular fa-heart"></i>
                                                    </div> -->
                                                </div>
                                                <div class="packageDetails p-3">
                                                    <h6 class="text-dark fw-bolder"><?=$package_array[9]['packname']?></h6>
                                                    <p class="text-muted fs-6 d-flex justify-content-between"><?=$package_array[9]['duration']?>
                                                        <!--<span class="fs-6 text-muted fw-normal"><i class="fa-solid fa-star" style="color: #fdd611;"></i> 4.8(120)</span>-->
                                                    </p>
                                                    <p class="mb-3 fw-bolder textColor fs-5"><span class="fs-6 text-muted fw-normal">From: </span>&#8377;<?=$package_array[9]['price']?><span class="fs-6 text-muted fw-normal">&nbsp;/person</span></p>
                                                    <a href="#">
                                                        <div class="packageDetailBtn p-2 mb-0 ">
                                                            <a href="<?= $home_url ?>tour-details.php?pacId=<?=$package_array[9]['packid']?>" class="fs-6 mb-0 fw-bolder">View Details</a>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- CARD 11 -->
                                        <div class="package-card">
                                            <div class="card border border-1 rounded-4 mb-0">
                                                <div class="packageCard">
                                                    <img src="<?= $home_url ?><?=$package_array[10]['image']?>" alt="TripsImage" class="packageImage">
                                                    <!-- <div class="heartIcon" onclick="toggleWishlist(this)">
                                                        <i class="fa-regular fa-heart"></i>
                                                    </div> -->
                                                </div>
                                                <div class="packageDetails p-3">
                                                    <h6 class="text-dark fw-bolder"><?=$package_array[10]['packname']?></h6>
                                                    <p class="text-muted fs-6 d-flex justify-content-between"><?=$package_array[10]['duration']?>
                                                        <!--<span class="fs-6 text-muted fw-normal"><i class="fa-solid fa-star" style="color: #fdd611;"></i> 4.8(120)</span>-->
                                                    </p>
                                                    <p class="mb-3 fw-bolder textColor fs-5">&<span class="fs-6 text-muted fw-normal">From: </span>#8377;<?=$package_array[10]['price']?><span class="fs-6 text-muted fw-normal">&nbsp;/person</span></p>
                                                    <a href="#">
                                                        <div class="packageDetailBtn p-2 mb-0 ">
                                                            <a href="<?= $home_url ?>tour-details.php?pacId=<?=$package_array[10]['packid']?>" class="fs-6 mb-0 fw-bolder">View Details</a>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- CARD 12 -->
                                        <div class="package-card">
                                            <div class="card border border-1 rounded-4 mb-0">
                                                <div class="packageCard">
                                                    <img src="<?= $home_url ?><?=$package_array[11]['image']?>" alt="TripsImage" class="packageImage">
                                                    <!-- <div class="heartIcon" onclick="toggleWishlist(this)">
                                                        <i class="fa-regular fa-heart"></i>
                                                    </div> -->
                                                </div>
                                                <div class="packageDetails p-3">
                                                    <h6 class="text-dark fw-bolder"><?=$package_array[11]['packname']?></h6>
                                                    <p class="text-muted fs-6 d-flex justify-content-between"><?=$package_array[11]['duration']?>
                                                        <span class="fs-6 text-muted fw-normal"><i class="fa-solid fa-star" style="color: #fdd611;"></i> 4.8(120)</span>
                                                    </p>
                                                    <p class="mb-3 fw-bolder textColor fs-5">&<span class="fs-6 text-muted fw-normal">From: </span>#8377;<?=$package_array[11]['price']?><span class="fs-6 text-muted fw-normal">&nbsp;/person</span></p>
                                                    <a href="#">
                                                        <div class="packageDetailBtn p-2 mb-0 ">
                                                            <a href="<?= $home_url ?>tour-details.php?pacId=<?=$package_array[11]['packid']?>" class="fs-6 mb-0 fw-bolder">View Details</a>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end card section 4 -->
                        <!-- card section 5 -->
                        <div class="row g-3">

                            <div class="col-lg-6 col-12">
                                <div class="analyticsCard p-3 h-100">

                                    <!-- Header -->
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                                        <h5 class="chartTitle fw-bolder mb-0">
                                            Referral Earnings Overview
                                            <!-- <span class="smallText">(All Time)</span> -->
                                        </h5>

                                        <select class="form-select yearSelect" id="yearFilter">
                                            <!-- <option value="this">This Year</option>
                                            <option value="last">Last Year</option> -->
                                        </select>
                                    </div>

                                    <!-- Line Chart -->
                                    <div class="chartWrapper">
                                        <canvas id="spendingChart"></canvas>
                                    </div>

                                </div>
                            </div>

                            <div class="col-lg-6 col-12">
                                <div class="analyticsCard p-3 h-100">

                                    <!-- Header -->
                                    <h5 class="chartTitle fw-bolder mb-4">
                                        Trip Summary
                                        <span class="smallText">(All Time)</span>
                                    </h5>

                                    <div class="row align-items-center g-4">

                                        <!-- Donut Chart -->
                                        <div class="col-md-5 text-center">

                                            <div class="donutWrapper">

                                                <canvas id="tripChart"></canvas>

                                                <!-- Center Text -->
                                                <div class="donutCenterText">

                                                    <h2 class="fw-bolder mb-0" id="totalTripsCount">
                                                        0
                                                    </h2>

                                                    <p class="smallText mb-0">
                                                        Total Trips
                                                    </p>

                                                </div>

                                            </div>

                                        </div>

                                        <!-- Legend -->
                                        <div class="col-md-7">

                                            <!-- Domestic -->
                                            <div class="legendItem"
                                                onclick="tripAction(0, this)">

                                                <div class="legendLeft">
                                                    <span class="legendColor domestic"></span>
                                                    Domestic Trips
                                                </div>

                                                <span id="domesticTripText">
                                                    0 (0%)
                                                </span>

                                            </div>

                                            <!-- International -->
                                            <div class="legendItem"
                                                onclick="tripAction(1, this)">

                                                <div class="legendLeft">
                                                    <span class="legendColor international"></span>
                                                    International Trips
                                                </div>

                                                <span id="internationalTripText">
                                                    0 (0%)
                                                </span>

                                            </div>

                                            <!-- Upcoming -->
                                            <div class="legendItem mb-0"
                                                onclick="tripAction(2, this)">

                                                <div class="legendLeft">
                                                    <span class="legendColor upcoming"></span>
                                                    Upcoming Trips
                                                </div>

                                                <span id="upcomingTripText">
                                                    0 (0%)
                                                </span>

                                            </div>

                                        </div>

                                    </div>

                                </div>
                            </div>

                        </div>
                        <!-- card section 6 -->
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-12 col-12 mt-3">
                                <div class="p-3 border border-2 rounded-4">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                        <h5 class="chartTitle fw-bolder mb-0"> Membership Overview</h5>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-3 col-lg-6 col-md-3 col-sm-3 col-6 mt-2">
                                            <div class="membershipCard1">
                                                <p class="text-center textColor fw-bolder">Total Vouchers</p>
                                                <div class="d-flex justify-content-center align-items-center mb-2">
                                                    <div class="membershipOverviewIcon1">
                                                        <i class="ri-ticket-2-line"></i>
                                                    </div>
                                                </div>
                                                <p class="text-center textColor fw-bolder" id="totalVoucherCount">0</p>
                                                <p class="text-center textColor fw-bolder" id="totalVoucherWorth">Worth &#8377;0</p>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-6 col-md-3 col-sm-3 col-6 mt-2">
                                            <div class="membershipCard2">
                                                <p class="text-center textColor fw-bolder">Vouchers Used</p>
                                                <div class="d-flex justify-content-center align-items-center mb-2">
                                                    <div class="membershipOverviewIcon2">
                                                        <i class="ri-ticket-2-line"></i>
                                                    </div>
                                                </div>
                                                <p class="text-center textColor fw-bolder" id="usedVoucherCount">0</p>
                                                <p class="text-center textColor fw-bolder" id="usedVoucherWorth">Worth &#8377;0</p>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-6 col-md-3 col-sm-3 col-6 mt-2">
                                            <div class="membershipCard3">
                                                <p class="text-center textColor fw-bolder">Vouchers Remaining</p>
                                                <div class="d-flex justify-content-center align-items-center mb-2">
                                                    <div class="membershipOverviewIcon3">
                                                        <i class="ri-ticket-2-line"></i>
                                                    </div>
                                                </div>
                                                <p class="text-center textColor fw-bolder" id="activeVoucherCount">0</p>
                                                <p class="text-center textColor fw-bolder" id="activeVoucherWorth">Worth &#8377;0</p>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-6 col-md-3 col-sm-3 col-6 mt-2">
                                            <div class="membershipCard4">
                                                <p class="text-center textColor fw-bolder">Total Trips Completed</p>
                                                <div class="d-flex justify-content-center align-items-center mb-2">
                                                    <div class="membershipOverviewIcon4">
                                                        <i class="fa-solid fa-plane-arrival"></i>
                                                    </div>
                                                </div>
                                                <p class="text-center textColor fw-bolder" id="totalTripsCompleted">0</p>
                                                <p class="text-center textColor fw-bolder">(All Time)</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-12 mt-3">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="p-3 border border-2 rounded-4">
                                            <h4 class="d-flex justify-content-between mb-0 text-dark fw-bolder">Earn With Referrals
                                                <a href="<?= $base_url_cust?>customers_list.php" class="fs-6">View All</a>
                                            </h4>
                                            <div class="d-flex">
                                                <div class="referralDetail flex-grow-1">
                                                    <div class="d-flex justify-content-between">
                                                        <p class="my-3 fw-bold text-muted fs-6">Total Earnings<br>
                                                            <span class="textColor fw-bolder fs-4">&#8377;<?= $totalReferralAmount?></span>
                                                        </p>
                                                    </div>
                                                    <a href="<?= $base_url_cust?>customers_list.php">
                                                        <div class="inviteBtn gap-3 px-2">
                                                            <p class="fs-6 mb-0 fw-bolder">Invite Friends & Earn</p>
                                                            <i class="ri-stackshare-line d-flex align-items-center"></i>
                                                        </div>
                                                    </a>
                                                </div>
                                                <div>
                                                    <img src="<?= $base_url ?>assets/images/referralImage.png" alt="Referral Image" class="referralImage">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 mt-2">
                                        <div class="p-3 border border-2 rounded-4">
                                            <h4 class="d-flex justify-content-between mb-0 text-dark fw-bolder">Notifications & Alerts
                                                <!-- <a href="#" class="fs-6">View All</a> -->
                                            </h4>
                                            <div class="d-flex mt-2">
                                                <div class="notificationDetail flex-grow-1">
                                                    <div class="d-flex gap-2">
                                                        <!-- <div class="d-flex justify-content-center align-items-center">
                                                            <div class="notificationIcon">
                                                               <i class="ri-ticket-2-line"></i>
                                                            </div>
                                                        </div> -->
                                                        <p class="text-muted d-flex align-items-center mb-0">No Notifications!</p>
                                                    </div>
                                                </div>
                                                <!-- <p class="text-muted fs-6 d-flex align-items-center mb-0 fw-bolder">2h ago</p> -->
                                            </div>
                                            <!-- <div class="d-flex mt-2">
                                                <div class="notificationDetail flex-grow-1">
                                                    <div class="d-flex gap-2">
                                                        <div class="d-flex justify-content-center align-items-center">
                                                            <div class="notificationIcon">
                                                               <i class="ri-ticket-2-line"></i>
                                                            </div>
                                                        </div>
                                                        <p class="text-muted d-flex align-items-center mb-0">Your Coupon &#8377;1500 OFF is expiring in 2 days!</p>
                                                    </div>
                                                </div>
                                                <p class="text-muted fs-6 d-flex align-items-center mb-0 fw-bolder">2h ago</p>
                                            </div>
                                            <div class="d-flex mt-2">
                                                <div class="notificationDetail flex-grow-1">
                                                    <div class="d-flex gap-2">
                                                        <div class="d-flex justify-content-center align-items-center">
                                                            <div class="notificationIcon">
                                                               <i class="ri-ticket-2-line"></i>
                                                            </div>
                                                        </div>
                                                        <p class="text-muted d-flex align-items-center mb-0">Your Coupon &#8377;1500 OFF is expiring in 2 days!</p>
                                                    </div>
                                                </div>
                                                <p class="text-muted fs-6 d-flex align-items-center mb-0 fw-bolder">2h ago</p>
                                            </div>
                                            <div class="d-flex mt-2">
                                                <div class="notificationDetail flex-grow-1">
                                                    <div class="d-flex gap-2">
                                                        <div class="d-flex justify-content-center align-items-center">
                                                            <div class="notificationIcon">
                                                               <i class="ri-ticket-2-line"></i>
                                                            </div>
                                                        </div>
                                                        <p class="text-muted d-flex align-items-center mb-0">Your Coupon &#8377;1500 OFF is expiring in 2 days!</p>
                                                    </div>
                                                </div>
                                                <p class="text-muted fs-6 d-flex align-items-center mb-0 fw-bolder">2h ago</p>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- card section 7 -->
                        <?php if ($customer['customer_type'] == 'Neo Select') {
                            include 'neo_customer_dashboard/footer_card.php';
                        } else if ($customer['customer_type'] == 'Premium'){
                            include 'premium_customer_dashboard/footer_card.php';
                        }else{
                        ?>
                        <div class="p-3 border border-2 rounded-4 mt-3">
                            <h4 class="textColor fw-bolder text-center">Why Premium Members Love Us</h4>
                            <div class="row d-flex justify-content-around">
                                <div class="col-lg-2 col-md-4 col-sm-4 col-6">
                                    <div class="d-flex justify-content-center align-items-center mb-2">
                                        <img src="<?= $base_url ?>assets/images/imageIcons1.png" alt="Icon1" class="imageIcons">
                                    </div>
                                    <p class="textColor fw-bolder fs-6 text-center mb-2">Best Price Guarantee</p>
                                    <p class="text-muted fw-normal fs-6 text-center mb-2">Get the best deals always</p>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-4 col-6">
                                    <div class="d-flex justify-content-center align-items-center mb-2">
                                        <img src="<?= $base_url ?>assets/images/imageIcons2.png" alt="Icon1" class="imageIcons">
                                    </div>
                                    <p class="textColor fw-bolder fs-6 text-center mb-2">Best Price Guarantee</p>
                                    <p class="text-muted fw-normal fs-6 text-center mb-2">Get the best deals always</p>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-4 col-6">
                                    <div class="d-flex justify-content-center align-items-center mb-2">
                                        <img src="<?= $base_url ?>assets/images/imageIcons3.png" alt="Icon1" class="imageIcons">
                                    </div>
                                    <p class="textColor fw-bolder fs-6 text-center mb-2">Best Price Guarantee</p>
                                    <p class="text-muted fw-normal fs-6 text-center mb-2">Get the best deals always</p>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-4 col-6">
                                    <div class="d-flex justify-content-center align-items-center mb-2">
                                        <img src="<?= $base_url ?>assets/images/imageIcons4.png" alt="Icon1" class="imageIcons">
                                    </div>
                                    <p class="textColor fw-bolder fs-6 text-center mb-2">Best Price Guarantee</p>
                                    <p class="text-muted fw-normal fs-6 text-center mb-2">Get the best deals always</p>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-4 col-6">
                                    <div class="d-flex justify-content-center align-items-center mb-2">
                                        <img src="<?= $base_url ?>assets/images/imageIcons5.png" alt="Icon1" class="imageIcons">
                                    </div>
                                    <p class="textColor fw-bolder fs-6 text-center mb-2">Best Price Guarantee</p>
                                    <p class="text-muted fw-normal fs-6 text-center mb-2">Get the best deals always</p>
                                </div>
                            </div>
                        </div>
                        <?php
                        }?> 
                        
                        <!-- card section 8 -->
                        <div class="supportImagePosition mt-3">
                            <img src="<?= $base_url ?>assets/images/supportImage.png" alt="Referral Image" class="supportImage">
                            <div class="supportDetails">
                                <h3 class="text-white fw-bolder fs-2">Need Help Planning?</h3>
                                <p class="text-white fw-normal fs-5">Our travel experts are here for you.</p>
                                <a href="#">
                                    <div class="supportBtn" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                        <p class="fs-5 mb-0 fw-bolder">Contact Support</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php include_once "customer_footer.php" ?>
            </div>

            <!-- end main content-->
            <!-- End of Customer Dashboard here -->
            <!-- ============================================================== -->
        </div>
        <!--start back-to-top-->
        <button onclick="topFunction()" class="scrollToTop scroll-btn show btn" id="back-to-top">
            <i class="ri-arrow-up-line"></i>
        </button>
        <!--end back-to-top-->
        <!-- contact card pop up  start-->
        <button type="button" class="contactBtn btn" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            <i class="ri-phone-fill"></i>
        </button>
        <?php include (__DIR__ .'/../contact_modal.php') ?>

        <!-- contact card pop up end-->

        <!-- JAVASCRIPT -->
        <script src="<?= $base_url ?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="<?= $base_url ?>assets/libs/simplebar/simplebar.min.js"></script>
        <script src="<?= $base_url ?>assets/libs/node-waves/waves.min.js"></script>
        <script src="<?= $base_url ?>assets/libs/feather-icons/feather.min.js"></script>
        <script src="<?= $base_url ?>assets/js/jquery/jquery-3.7.1.min.js"></script>

        <!-- !-- materialdesign remix icon js- -->
        <script src="<?= $base_url ?>assets/js/pages/remix-icons-listing.js"></script>

        <!-- Vector map-->
        <script src="<?= $base_url ?>assets/libs/jsvectormap/js/jsvectormap.min.js"></script>
        <script src="<?= $base_url ?>assets/libs/jsvectormap/maps/world-merc.js"></script>

        <!--Swiper slider js-->
        <script src="<?= $base_url ?>assets/libs/swiper/swiper-bundle.min.js"></script>

        <!-- App js -->
        <script src="<?= $base_url ?>assets/js/app.js"></script>
        <!-- Chart -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <!-- <script src="assets/libs/chart.js/Chart-2.5.0.min.js"></script> -->


        <script src="<?= $base_url ?>assets/js/js-confetti.js"></script>
        
        <script>
            document.addEventListener("DOMContentLoaded", function () {

                const callBtn = document.getElementById("callBtn");

                if (callBtn) {
                    callBtn.addEventListener("click", function(e) {

                        let isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);

                        if (!isMobile) {
                            e.preventDefault();

                            alert("📞 Calling works only on mobile devices.\nPlease dial 8010892265 from your phone.");
                            location.reload();

                            // Optional clipboard copy (safe fallback)
                            if (navigator.clipboard) {
                                navigator.clipboard.writeText("8010892265");
                            }
                        }
                    });
                }

            });
        </script>

        <script>
            var modal = document.getElementById('staticBackdrop');

            // Store the element that opened the modal
            let lastFocusedElement;

            document.addEventListener('click', function(e) {
                if (e.target.closest('[data-bs-toggle="modal"]')) {
                    lastFocusedElement = e.target;
                }
            });

            modal.addEventListener('hidden.bs.modal', function () {
                if (lastFocusedElement) {
                    lastFocusedElement.focus();
                } else {
                    document.body.focus();
                }
            });
        </script>

        <script>
            function toggleWishlist(button) {

                button.classList.toggle("active");

                const icon = button.querySelector("i");

                if (button.classList.contains("active")) {
                    icon.classList.remove("fa-regular");
                    icon.classList.add("fa-solid");
                } else {
                    icon.classList.remove("fa-solid");
                    icon.classList.add("fa-regular");
                }
            }
        </script>
        <script>
            function buildCarousel() {
                const carouselInner = document.getElementById("carouselInner");
                const indicators = document.getElementById("carouselIndicators");
                const cards = document.querySelectorAll(".package-card");
                carouselInner.innerHTML = "";
                indicators.innerHTML = "";
                let cardsPerSlide = 3;
                // xl
                if (window.innerWidth >= 1280) {
                    cardsPerSlide = 3;
                }
                // lg
                else if (window.innerWidth >= 992) {
                    cardsPerSlide = 2;
                }

                // md
                else if (window.innerWidth >= 768) {
                    cardsPerSlide = 2;
                }

                // sm
                else if (window.innerWidth >=575 ) {
                    cardsPerSlide = 2;
                }
                else {
                    cardsPerSlide = 1;
                }

                // CREATE SLIDES
                for (let i = 0; i < cards.length; i += cardsPerSlide) {
                    // Slide
                    const carouselItem = document.createElement("div");
                    carouselItem.classList.add("carousel-item");
                    if (i === 0) {
                        carouselItem.classList.add("active");
                    }

                    // Row
                    const row = document.createElement("div");
                    row.classList.add("row", "g-3");

                    // ADD CARDS
                    for (
                        let j = i;
                        j < i + cardsPerSlide && j < cards.length;
                        j++
                    ) {

                        const col = document.createElement("div");

                        // Dynamic bootstrap columns
                        if (cardsPerSlide === 3) {
                            col.className =
                                "col-lg-4 col-md-6 col-sm-6 col-12";
                        }
                        else if (cardsPerSlide === 2) {
                            col.className =
                                "col-md-6 col-sm-6 col-12";
                        }
                        else {
                            col.className =
                                "col-12";
                        }

                        col.innerHTML = cards[j].innerHTML;
                        row.appendChild(col);
                    }
                    carouselItem.appendChild(row);
                    carouselInner.appendChild(carouselItem);

                    // INDICATORS
                    const button = document.createElement("button");
                    button.type = "button";
                    button.setAttribute(
                        "data-bs-target",
                        "#packageCarousel"
                    );

                    button.setAttribute(
                        "data-bs-slide-to",
                        i / cardsPerSlide
                    );
                    if (i === 0) {
                        button.classList.add("active");
                    }
                    indicators.appendChild(button);
                }
            }

            // Initial Load
            buildCarousel();

            // Rebuild on Resize
            window.addEventListener(
                "resize",
                buildCarousel
            );

        </script>

        <script>

            // =========================
            // SPENDING CHART
            // =========================

            const spendingCtx = document
                .getElementById("spendingChart")
                .getContext("2d");

            // Gradient Fill
            const gradient = spendingCtx.createLinearGradient(0, 0, 0, 300);

            gradient.addColorStop(0, "rgba(91,95,246,0.35)");
            gradient.addColorStop(1, "rgba(91,95,246,0)");

            const spendingChart = new Chart(spendingCtx, {

                type: "line",

                data: {

                    labels: [
                        "Jan", "Feb", "Mar", "Apr",
                        "May", "Jun", "Jul", "Aug",
                        "Sep", "Oct", "Nov", "Dec"
                    ],

                    datasets: [{
                        label: "Spending",
                        data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        borderColor: "#5b5ff6",
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: "#5b5ff6",
                        pointBorderColor: "#ffffff",
                        pointBorderWidth: 2
                    }]
                },

                options: {

                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: false
                        }
                    },

                    scales: {

                        x: {
                            grid: {
                                display: false
                            }
                        },

                        y: {
                            beginAtZero: true,

                            ticks: {
                                callback: function(value) {
                                    return "₹" + value;
                                }
                            },

                            grid: {
                                color: "#f0f0f0"
                            }
                        }
                    }
                }
            });

            // Chart Height
            document.getElementById("spendingChart")
                .parentNode.style.height = "300px";


            // =========================
            // LOAD CHART DATA
            // =========================

            $.ajax({
                url: 'ajax/referral_summary.php',
                type: 'GET',
                dataType: 'json',

                success: function(response) {

                    if (!response.status) {
                        return;
                    }

                    // =========================================
                    // CURRENT YEAR
                    // =========================================

                    const currentYear = new Date().getFullYear();


                    // =========================================
                    // RESET YEARLY DATA
                    // =========================================

                    yearlySpendingData = {};


                    // =========================================
                    // GROUP DATA BY YEAR
                    // =========================================

                    response.data.forEach(function(item) {

                        const year = parseInt(item.year);

                        if (!yearlySpendingData[year]) {
                            yearlySpendingData[year] = [];
                        }

                        yearlySpendingData[year].push(item);

                    });


                    // =========================================
                    // GET YEARS FROM DATABASE
                    // =========================================

                    let years = [
                        ...new Set(
                            response.data.map(function(item) {
                                return parseInt(item.year);
                            })
                        )
                    ];


                    // =========================================
                    // ALWAYS ADD CURRENT YEAR
                    // =========================================

                    if (!years.includes(currentYear)) {
                        years.push(currentYear);
                    }


                    // =========================================
                    // SORT YEARS DESCENDING
                    // =========================================

                    years.sort(function(a, b) {
                        return b - a;
                    });


                    // =========================================
                    // ADD CURRENT YEAR WITH 12 ZERO MONTHS
                    // IF IT DOES NOT EXIST
                    // =========================================

                    if (!yearlySpendingData[currentYear]) {

                        yearlySpendingData[currentYear] = [];

                        for (let month = 1; month <= 12; month++) {

                            yearlySpendingData[currentYear].push({
                                year: currentYear,
                                month_number: month,
                                month_name: new Date(
                                    currentYear,
                                    month - 1,
                                    1
                                ).toLocaleString('en-US', {
                                    month: 'long'
                                }),
                                total_amount: 0
                            });

                        }
                    }


                    // =========================================
                    // UPDATE YEAR DROPDOWN
                    // =========================================

                    $('#yearFilter').empty();

                    years.forEach(function(year) {

                        $('#yearFilter').append(
                            $('<option>', {
                                value: year,
                                text: year
                            })
                        );

                    });


                    // =========================================
                    // ALWAYS SELECT CURRENT YEAR
                    // =========================================

                    $('#yearFilter').val(currentYear);


                    // =========================================
                    // UPDATE CHART FOR CURRENT YEAR
                    // =========================================

                    updateSpendingChart(currentYear);

                },

                error: function(xhr, status, error) {

                    console.log(
                        'Chart Load Error:',
                        error
                    );

                }
            });


            // =========================
            // DONUT CHART
            // =========================

            const tripCtx = document
                .getElementById("tripChart")
                .getContext("2d");

            const tripChart = new Chart(tripCtx, {

                type: "doughnut",

                data: {

                    labels: [
                        "Domestic Trips",
                        "International Trips",
                        "Upcoming Trips"
                    ],

                    datasets: [{

                        data: [0, 0, 0],

                        backgroundColor: [
                            "#5b5ff6",
                            "#1e88ff",
                            "#10c981"
                        ],

                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },

                options: {

                    responsive: true,

                    cutout: "72%",

                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });


            // =========================
            // ORIGINAL DONUT DATA
            // =========================

            const originalData = [0, 0, 0];


            // =========================
            // TRIP SUMMARY AJAX
            // =========================

            $.ajax({

                url: "ajax/trip_summary.php",

                type: "GET",

                dataType: "json",

                success: function(response) {

                    if(response.status && response.data) {

                        const domesticTrip =
                            parseInt(response.data.domestic_trip) || 0;

                        const internationalTrip =
                            parseInt(response.data.international_trip) || 0;

                        const upcomingTrip =
                            parseInt(response.data.upcoming_trip) || 0;

                        let bookingData = [
                            domesticTrip,
                            internationalTrip,
                            upcomingTrip
                        ];

                        // TOTAL
                        const totalTrips =
                            domesticTrip +
                            internationalTrip +
                            upcomingTrip;

                        // UPDATE CENTER TOTAL
                        document.getElementById("totalTripsCount")
                            .innerText = totalTrips;

                        // PERCENTAGES
                        const domesticPercent =
                            totalTrips > 0
                            ? ((domesticTrip / totalTrips) * 100).toFixed(1)
                            : 0;

                        const internationalPercent =
                            totalTrips > 0
                            ? ((internationalTrip / totalTrips) * 100).toFixed(1)
                            : 0;

                        const upcomingPercent =
                            totalTrips > 0
                            ? ((upcomingTrip / totalTrips) * 100).toFixed(1)
                            : 0;

                        // UPDATE LEGEND TEXT
                        document.getElementById("domesticTripText")
                            .innerText =
                            `${domesticTrip} (${domesticPercent}%)`;

                        document.getElementById("internationalTripText")
                            .innerText =
                            `${internationalTrip} (${internationalPercent}%)`;

                        document.getElementById("upcomingTripText")
                            .innerText =
                            `${upcomingTrip} (${upcomingPercent}%)`;

                        // IF NO TRIPS
                        if(totalTrips === 0) {

                            bookingData = [100];

                            tripChart.data.labels = [
                                "No Trips"
                            ];

                            tripChart.data.datasets[0]
                                .backgroundColor = [
                                    "#5b5ff6"
                                ];
                        }

                        // NORMAL DATA
                        else {

                            tripChart.data.labels = [
                                "Domestic Trips",
                                "International Trips",
                                "Upcoming Trips"
                            ];

                            tripChart.data.datasets[0]
                                .backgroundColor = [
                                    "#5b5ff6",
                                    "#1e88ff",
                                    "#10c981"
                                ];
                        }

                        // UPDATE DONUT
                        tripChart.data.datasets[0].data =
                            bookingData;

                        // STORE ORIGINAL
                        originalData[0] = domesticTrip;
                        originalData[1] = internationalTrip;
                        originalData[2] = upcomingTrip;

                        tripChart.update();
                    }
                },

                error: function() {

                    // FALLBACK DONUT
                    tripChart.data.labels = [
                        "No Trips"
                    ];

                    tripChart.data.datasets[0].data = [100];

                    tripChart.data.datasets[0]
                        .backgroundColor = [
                            "#5b5ff6"
                        ];

                    document.getElementById("totalTripsCount")
                        .innerText = 0;

                    document.getElementById("domesticTripText")
                        .innerText = "0 (0%)";

                    document.getElementById("internationalTripText")
                        .innerText = "0 (0%)";

                    document.getElementById("upcomingTripText")
                        .innerText = "0 (0%)";

                    tripChart.update();
                }
            });


            // =========================
            // DONUT LEGEND TOGGLE
            // =========================

            function tripAction(index, element) {

                const currentValue =
                    tripChart.data.datasets[0].data[index];

                // HIDE
                if(currentValue !== 0) {

                    tripChart.data.datasets[0].data[index] = 0;

                    element.classList.add("inactiveLegend");
                }

                // SHOW AGAIN
                else {

                    tripChart.data.datasets[0].data[index] =
                        originalData[index] || 0;

                    element.classList.remove("inactiveLegend");
                }

                tripChart.update();
            }



            // =========================
            // UPDATE SPENDING CHART
            // =========================

            function updateSpendingChart(selectedYear){

                // DEFAULT 12 MONTHS
                let monthData = [
                    0, 0, 0, 0, 0, 0,
                    0, 0, 0, 0, 0, 0
                ];

                // CHECK YEAR
                if(yearlySpendingData[selectedYear]){

                    yearlySpendingData[selectedYear]
                        .forEach(function(item){

                            const monthIndex =
                                parseInt(item.month_number) - 1;

                            monthData[monthIndex] =
                                parseFloat(item.total_amount);
                        });
                }

                // UPDATE CHART
                spendingChart.data.datasets[0].data =
                    monthData;

                spendingChart.update();
            }


            // =========================
            // YEAR FILTER
            // =========================

            $("#yearFilter").on("change", function () {

                updateSpendingChart(this.value);
            });

        </script>
        <!-- membership overview ajax -->
        <script>

            // MEMBER OVERVIEW AJAX
            $.ajax({

                url: "ajax/member_overview.php",

                type: "GET",

                dataType: "json",

                success: function(response) {

                    if(response.status && response.data) {

                        const data = response.data;

                        // VALUES
                        const totalVoucher =
                            parseInt(data.coupon_total) || 0;

                        const activeVoucher =
                            parseInt(data.active_coupon_total) || 0;

                        const usedVoucher =
                            parseInt(data.used_coupon_total) || 0;

                        const totalVoucherWorth =
                            parseFloat(data.coupon_total_value) || 0;

                        const activeVoucherWorth =
                            parseFloat(data.active_coupon_value) || 0;

                        const usedVoucherWorth =
                            parseFloat(data.used_coupon_value) || 0;

                        const totalTrips =
                            parseInt(data.total_trips) || 0;

                        // UPDATE TOTAL VOUCHERS
                        $("#totalVoucherCount")
                            .text(totalVoucher);

                        $("#totalVoucherWorth")
                            .html(`Worth &#8377;${totalVoucherWorth}`);

                        // UPDATE USED VOUCHERS
                        $("#usedVoucherCount")
                            .text(usedVoucher);

                        $("#usedVoucherWorth")
                            .html(`Worth &#8377;${usedVoucherWorth}`);

                        // UPDATE ACTIVE VOUCHERS
                        $("#activeVoucherCount")
                            .text(activeVoucher);

                        $("#activeVoucherWorth")
                            .html(`Worth &#8377;${activeVoucherWorth}`);

                        // UPDATE TRIPS
                        $("#totalTripsCompleted")
                            .text(totalTrips);
                    }
                }
            });

        </script>
        <!-- membership overview ajax -->
        <!-- dialer logic -->
        <!-- Sidebar Start -->
        <script>
            document.addEventListener("DOMContentLoaded", function () {

                const sidebar = document.querySelector(".navbar-menu");
                const hamburger = document.getElementById("topnav-hamburger-icon");
                const hamburgerIcon = document.querySelector(".hamburger-icon");
                const overlay = document.querySelector(".vertical-overlay");

                if (window.innerWidth > 1024) {
                    sidebar.classList.remove("sidebar-hidden");
                }

                hamburger.addEventListener("click", function () {

                    if (window.innerWidth <= 1024) {

                        /* BELOW 767 - YOUR ORIGINAL WORKING LOGIC */
                        if (window.innerWidth <= 767) {

                            sidebar.classList.toggle("sidebar-mobile-show");
                            hamburgerIcon.classList.toggle("open");

                            if (overlay) {
                                overlay.classList.toggle("active");
                            }
                        }

                        /* 768px TO 1024px */
                        else {

                            if (!sidebar.classList.contains("sidebar-mobile-show")) {

                                sidebar.classList.add("sidebar-mobile-show");

                                if (overlay) {
                                    overlay.classList.add("active");
                                }

                                /* SHOW 3 LINES */
                                hamburgerIcon.classList.add("open");

                            } else {

                                sidebar.classList.remove("sidebar-mobile-show");

                                if (overlay) {
                                    overlay.classList.remove("active");
                                }

                                /* SHOW ARROW */
                                hamburgerIcon.classList.remove("open");
                            }
                        }

                    } else {

                        /* DESKTOP */
                        sidebar.classList.toggle("sidebar-hidden");
                    }
                });

                if (overlay) {

                    overlay.addEventListener("click", function () {

                        sidebar.classList.remove("sidebar-mobile-show");
                        overlay.classList.remove("active");
                        hamburgerIcon.classList.remove("open");

                    });
                }

            });
        </script>
        <!-- Sidebar End -->
        <?php if($customer_type== 'Premium') { ?>
        <script src="js/com_progress.js"></script>
        <?php }?>
    </body>
</html>
