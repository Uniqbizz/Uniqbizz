<?php
    session_start();

    if(!isset($_SESSION['username'])){
        echo '<script>location.href = "../login.php";</script>';
    }

    require '../connect.php';
    //current full date
    $today = date('Y-m-d');

    //current year
    $date = date('Y'); 

    // Calculate 20 years before the current date
    $dateTwentyYearsAgo = strtotime("-20 years");

    // Format the result as a human-readable date
    $ageLimit = date("Y-m-d", $dateTwentyYearsAgo);  // Outputs the date 20 years before today
?>
<!doctype html>
<html lang="en">

    <head>
        
        <meta charset="utf-8" />
        <title>Add Techno Enterprise / Franchisee | Admin Dashboard </title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- App favicon -->
        <link rel="shortcut icon" href="../assets/images/fav.png">

        <!-- Bootstrap Css -->
        <link href="../assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="../assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="../assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
        <!-- Loading Screen and Images size css  -->
        <link href="../assets/css/loadingScreen.css" rel="stylesheet" type="text/css" />
        <!-- App js -->
        <!-- <script src="../assets/js/plugin.js"></script> -->

        <!-- Plugins css -->
        <!-- <link href="../assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" /> -->

    </head>

    <body data-sidebar="dark">

        <div id="testemails"></div>

        <!-- <body data-layout="horizontal" data-topbar="dark"> -->

        <!-- Begin page -->
        <div id="layout-wrapper">

            <?php 
                // top header logo, hamberger menu, fullscreen icon, profile
                include_once '../header.php';

                // sidebar navigation menu 
                include_once '../sidebar.php';
            ?>
            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Techno Enterprise / Franchisee </h4>
                                </div>
                            </div>
                        </div>

                        <!-- add customer form start -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <form>
                                            <h3>Add Techno Enterprise / Franchisee </h3>
                                            <div class="row">
                                                <div class="col-md-12 col-sm-12 d-flex justify-content-end">
                                                    <div class="input-block mb-3 form-check">
                                                        <input class="form-check-input" type="checkbox" id="is_converted">
                                                        <label class="form-check-label" for="is_converted">
                                                            Converted
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-3 col-sm-6 col-12">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="registered">Registering As<span class="text-danger">*</span></label>
                                                        <select id="registered" class="form-select">
                                                            <option value="">--Select --</option>
                                                            <option value="corporate_agency">Techno Enterprise </option>
                                                            <option value="te_lite">Techno Enterprise Lite </option>
                                                            <option value="sub_franchisee">Franchisee</option>
                                                            <!-- <option value="institution">Institution</option> -->
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-sm-6 col-12">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="designation"> Designation<span class="text-danger">*</span></label>
                                                        <select id="designation1" class="form-select" disabled>
                                                            <option value="">--Select Designation--</option>
                                                            <option value="business_development_manager">Business Development Manager </option>
                                                            <option value="business_mentor">Business Mentor</option>
                                                            <option value="super_techno_enterprise">Super Techno Enterprise</option>
                                                        </select>
                                                        <select id="designation2" class="form-select d-none">
                                                            <option value="">--Select Designation--</option>
                                                            <option value="business_mentor">Business Mentor</option>
                                                            <option value="sponsor_franchisee">Sponsor Franchisee</option>
                                                            <option value="master_franchisee">Master Franchisee</option>
                                                            <option value="business_development_manager">Business Development Manager </option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group col-md-3 col-sm-6 col-12">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label">User ID & Name<span class="text-danger">*</span></label>
                                                        <select id="user_id_name" class="form-select"> 
                                                            <option value="">--Select Designation First--</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-sm-6 col-12">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="reference_name"> Referance Name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="reference_name" placeholder="No Referance selected for the user" value="" readonly>
                                                    </div>    
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="firstname">First Name<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="firstname" placeholder="Enter First Name">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="lastname">Last Name<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="lastname" placeholder="Enter Last Name">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="nominee_name">Nominee Name<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="nominee_name" placeholder="Enter Nominee First Name">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="nominee_relation">Nominee Relation<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="nominee_relation" placeholder="Enter Nominee Relation">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="email">Email address<span class="text-danger">*</span></label>
                                                        <input type="email" class="form-control" id="email" placeholder="Enter Email address">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="dob">Date of Birth<span class="text-danger">*</span></label>
                                                        <input type="date" class="form-control" id="dob" max="<?php echo $ageLimit ?>" placeholder="Enter Date of Birth">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-12">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="business_package_amount">Business Package/Amount<span class="text-danger">*</span></label>
                                                        <select id="business_package_amount1" class="form-select" disabled>
                                                            <option value="">--Select Business Package/Amount--</option> 
                                                            <option value="200000">2,00,000/-</option> 
                                                            <option value="300000">3,00,000/-</option> 
                                                            <option value="500000">5,00,000/-</option> 
                                                        </select>
                                                        <select id="business_package_amount2" class="form-select d-none"> 
                                                            <option value="">--Select Business Package/Amount--</option> 
                                                            <option value="FOC">FOC</option> 
                                                            <option value="200000">2,00,000/-</option> 
                                                            <option value="300000">3,00,000/-</option> 
                                                            <option value="400000">4,00,000/-</option> 
                                                            <option value="500000">5,00,000/-</option> 
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-12">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="flex_amount">Enter Amount<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="flex_amount" placeholder="Enter Amount" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-12">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="gst_no">GST No</label>
                                                        <input type="text" class="form-control" id="gst_no" placeholder="GST NO">
                                                    </div>
                                                </div>
                                                <div class="row d-none" id="te_lite_div">
                                                    <div class="col-md-4 col-sm-12">
                                                        <div class="form-group mb-3">
                                                            <label class="col-form-label d-block">GST:(18%)<span class="text-danger">*</span></label>
                                                            <div class="form-control d-flex justify-content-around">
                                                                <label class="radio-inline mb-0 ms-3" for="wgst"><input class="form-check-input gstSection" type="radio" name="gstSection" id="wgst" value="1">&nbsp;&nbsp;&nbsp;With GST</label>
                                                                <label class="radio-inline mb-0 ms-3" for="wogst"><input class="form-check-input gstSection" type="radio" name="gstSection" id="wogst" value="0">&nbsp;&nbsp;&nbsp;Without GST</label>
                                                            </div>    
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 col-sm-12">
                                                        <div class="form-group mb-3">
                                                            <label class="col-form-label d-block">
                                                                Tab:
                                                            </label>
    
                                                            <div class="form-control">
                                                                <label class="radio-inline mb-0 ms-0" for="tabSection">
                                                                    <input
                                                                        class="form-check-input"
                                                                        type="checkbox"
                                                                        name="tabSection"
                                                                        id="tabSection"
                                                                        value="1"
                                                                        disabled
                                                                    >
                                                                    &nbsp;&nbsp;&nbsp;Tab Included
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-5 col-sm-12">
                                                        <div class="input-block mb-3">
                                                            <label class="col-form-label" for="total_amount">Total Amount<span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="total_amount" placeholder="Amount" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12">
                                                    <div class="form-group mb-3">
                                                        <label class="col-form-label d-block">Gender:<span class="text-danger">*</span></label>
                                                        <div class="form-control d-flex justify-content-around">
                                                            <label class="radio-inline mb-0 ms-3" for="test3"><input class="gender form-check-input" type="radio" name="gender" id="test3" value="male">&nbsp;&nbsp;&nbsp;Male</label>
                                                            <label class="radio-inline mb-0 ms-3" for="test4"><input class="gender form-check-input" type="radio" name="gender" id="test4" value="female">&nbsp;&nbsp;&nbsp;Female</label>
                                                            <label class="radio-inline mb-0 ms-3" for="test5"><input class="gender form-check-input" type="radio" name="gender" id="test5" value="others">&nbsp;&nbsp;&nbsp;Others</label>
                                                        </div>    
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-12 mb-3">
                                                    <div class="row">
                                                        <div class="col-md-4 col-sm-4 col-3">
                                                            <div class="input-block">
                                                                <?php
                                                                    $stmt = $conn->prepare("SELECT * FROM countries WHERE status = 1 ORDER BY country_name ASC");
                                                                    $stmt->execute();                                            
                                                                    $stmt->setFetchMode(PDO::FETCH_ASSOC);
                                                                ?>
                                                                <label class="col-form-label" for="country_cd">Code:</label>
                                                                <select class="form-control" id="country_cd">
                                                                    <?php 
                                                                        if($stmt->rowCount()>0){
                                                                            foreach (($stmt->fetchAll()) as $key => $row) {  
                                                                                echo '<option value="'.$row['country_code'].'">+'.$row['country_code'].' ('.$row['sortname'].')</option>'; 
                                                                            } 
                                                                        }else{ 
                                                                            echo '<option value="">Country not available</option>'; 
                                                                        } 
                                                                    ?>
                                                                </select>
                                                            </div> 
                                                        </div>
                                                        <div class="col-md-8 col-sm-8 col-9">
                                                            <div class="input-block">
                                                                <label class="col-form-label">Phone Number<span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" id="phone" placeholder="Enter Phone Number">
                                                            </div>
                                                        </div>  
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <?php
                                                            $stmt = $conn->prepare("SELECT * FROM countries WHERE status = 1 ORDER BY country_name ASC");
                                                            $stmt->execute();                                         
                                                            $stmt->setFetchMode(PDO::FETCH_ASSOC);
                                                        ?>
                                                        <label class="col-form-label" for="country">Country<span class="text-danger">*</span></label>
                                                        <select class="form-select" id="country">
                                                            <option value="" selected>--Select Country--</option>
                                                            <?php 
                                                                if($stmt->rowCount()>0){
                                                                    foreach (($stmt->fetchAll()) as $key => $row) {  
                                                                        echo '<option value="'.$row['id'].'">'.$row['country_name'].'</option>'; 
                                                                    } 
                                                                }else{ 
                                                                    echo '<option value="">Country not available</option>'; 
                                                                } 
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3"> 
                                                        <label class="col-form-label" for="mystate">State<span class="text-danger">*</span></label>
                                                        <select class="form-select" id="mystate" aria-label="Floating label select example">
                                                            <option value="">--Select country first--</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="city">City<span class="text-danger">*</span></label>
                                                        <select class="form-select" id="city" aria-label="Floating label select example">
                                                            <option value="">--Select state first--</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="pin">Pincode<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="pin" placeholder="Pincode" readonly >
                                                    </div>
                                                </div>
                                                <div class="col-md-12 col-sm-12">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label" for="address">Address<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="address" placeholder="Enter Address">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <label class="fw-bold col-form-label">Payment Mode: <span class="text-danger">*</span></label>
                                                    <div class="form-control radioBtn d-flex justify-content-around" id="paymentMode">
                                                        <label class="mb-0" for="cashPayment"><input type="radio" id="cashPayment" class="form-check-input payment me-3" name="payment" value="cash">Cash</label>
                                                        <label class="mb-0" for="chequePayment"><input type="radio" id="chequePayment"  class="form-check-input payment me-3" name="payment" value="cheque">Cheque</label>
                                                        <label class="mb-0" for="onlinePayment"><input type="radio" id="onlinePayment"  class="form-check-input payment me-3" name="payment" value="online">UPI/NEFT</label>
                                                    </div>
                                                </div>
                                                <div class="pb-3">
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
                                                                    <input type="text" class="form-control" id="chequeDate" placeholder="Enter Date On Cheque">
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

                                                <!-- Attachments -->
												<h4 class="my-2">Attachments</h4>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label"><b>Profile Picture</b></label><br/>
                                                        <input class="form-control" type="file" name="file1" id="upload_file1">
                                                    </div>
                                                    <input type="hidden" id="img_path1" value="">
                                                    <div id="preview1" style="display: none;">
                                                        <div id="image_preview1">
                                                            <img alt="Preview" class="imgSize" id="img_pre1">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label"><b>Aadhaar Card</b></label><br/>
                                                        <input class="form-control" type="file" name="file2" id="upload_file2">
                                                    </div>
                                                    <input type="hidden" id="img_path2" value="">
                                                    <div id="preview2" style="display: none;">
                                                        <div id="image_preview2">
                                                            <img alt="Preview" class="imgSize" id="img_pre2">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label"><b>Pan Card</b></label><br/>
                                                        <input class="form-control" type="file" name="file3" id="upload_file3">
                                                    </div>
                                                    <input type="hidden" id="img_path3" value="">
                                                    <div id="preview3" style="display: none;">
                                                        <div id="image_preview3">
                                                            <img alt="Preview" class="imgSize" id="img_pre3">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label"><b>Bank Passbook</b></label><br/>
                                                        <input class="form-control" type="file" name="file4" id="upload_file4">
                                                    </div>
                                                    <input type="hidden" id="img_path4" value="">
                                                    <div id="preview4" style="display: none;">
                                                        <div id="image_preview4">
                                                            <img alt="Preview" class="imgSize" id="img_pre4">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label"><b>Voting Card</b></label><br/>
                                                        <input class="form-control" type="file" name="file5" id="upload_file5">
                                                    </div>
                                                    <input type="hidden" id="img_path5" value="">
                                                    <div id="preview5" style="display: none;">
                                                        <div id="image_preview5">
                                                            <img alt="Preview" class="imgSize" id="img_pre5">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-sm-6">
                                                    <div class="input-block mb-3">
                                                        <label class="col-form-label"><b>Payment Proof</b></label><br/>
                                                        <input class="form-control" type="file" name="file6" id="upload_file6">
                                                    </div>
                                                    <input type="hidden" id="img_path6" value="">
                                                    <div id="preview6" style="display: none;">
                                                        <div id="image_preview6">
                                                            <img alt="Preview" class="imgSize" id="img_pre6">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12">
                                                <div class="input-block mb-3">
                                                    <label class="col-form-label" for="flex_amount">Extra Notes<span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="note" placeholder="Enter Note">
                                                </div>
                                            </div>

                                            <input type="hidden" id="testValue" name="testValue" value="16"> <!-- CA -->
                                            <div class="d-flex justify-content-center mb-4">
                                                <button type="submit" class="btn btn-primary px-5 py-2" id="addCorporateAgency">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <!-- container-fluid -->
                </div>
                <!-- End Page-content -->
                <?php include_once "../footer.php" ?>
            </div>
            <!-- end main content-->

        </div>

        <!-- loading screen -->
        <div id="loading-overlay">
            <div class="loading-icon"></div>
        </div>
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

        <!-- add data to database js file -->
        <script type="text/javascript" src="../assets/js/submitdata.js"></script>

        <!-- apexcharts -->
        <!-- <script src="../assets/libs/apexcharts/apexcharts.min.js"></script> -->

        <!-- dashboard init -->
        <!-- <script src="assets/js/pages/dashboard.init.js"></script> -->

        <!-- App js -->
        <script src="../assets/js/app.js"></script>

        <!-- file upload code js file -->
        <script src="../../uploading/upload.js"></script>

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
            }
            );

        </script>
        <!-- ** designation user, user name on designation select / get country, state, city, pincode **  -->
        <script>
            //select Register as
            $('#registered').on('change',function(){
                var register_type=$(this).val();
                if(register_type == 'corporate_agency'){
                    $('#designation1').prop('disabled', false);
                    $('#designation1').removeClass('d-none');
                    $('#designation2').addClass('d-none');
                    $('#business_package_amount1').prop('disabled', false);
                    $('#business_package_amount1').removeClass('d-none');
                    $('#business_package_amount2').addClass('d-none');
                    $('.gender').prop('disabled', false);
                    $('#te_lite_div').addClass('d-none');
                }else if(register_type == 'sub_franchisee'){
                    $('#designation1').addClass('d-none');
                    $('#designation2').removeClass('d-none');
                    // Remove Super Techno Enterprise option
                    $('#designation2 option[value="super_techno_enterprise"]').remove();
                    $('#business_package_amount2').removeClass('d-none');
                    $('#business_package_amount1').addClass('d-none');
                    $('.gender').prop('disabled', false);
                    $('#te_lite_div').addClass('d-none');
                    // var business_package_amount = $('#business_package_amount2').val();
                    // $('#flex_amount').val(business_package_amount);
                } else if (register_type == 'te_lite') {

                    $('#designation1').addClass('d-none');
                    $('#designation2').removeClass('d-none');

                    // Add Super Techno Enterprise option if it doesn't already exist
                    if ($('#designation2 option[value="super_techno_enterprise"]').length === 0) {
                        $('#designation2').append(
                            '<option value="super_techno_enterprise">Super Techno Enterprise</option>'
                        );
                    }

                    $('#business_package_amount1').prop('disabled', false);
                    $('#business_package_amount1').removeClass('d-none');

                    // Show only ₹2,00,000 for TE Lite
                    $('#business_package_amount1 option').hide();
                    $('#business_package_amount1 option[value=""]').show();
                    $('#business_package_amount1 option[value="200000"]').show();

                    $('#business_package_amount2').addClass('d-none');
                    $('#te_lite_div').removeClass('d-none');
                    $('.gender').prop('disabled', false);
                }
                // else if(register_type == 'institution'){
                //     $('#designation1').addClass('d-none');
                //     $('#designation2').removeClass('d-none');
                //     $('#business_package_amount2').removeClass('d-none');
                //     $('#business_package_amount1').addClass('d-none');
                //     const val = $("#test5").val();

                //     $('.gender[value="' + val + '"]').prop('checked', true);
                //     $('.gender').prop('disabled', true);
                // }
                    
            });
            
            //select Designation
            $('#designation1').on('change', function() {
                var designation = $('#designation1').val();
                console.log(designation);
                $.ajax({
                    type:'POST',
                    url:'../agents/get_user_Franchisee.php',
                    data: "designation="+designation,
                    success:function (e) {
                        console.log(e);
                        $('#user_id_name').html(e); 
                    },
                    error: function(err){
                        console.log(err);
                    },
                });
            });

            $('#designation2').on('change', function() {
                var designation = $('#designation2').val();
                console.log(designation);
                $.ajax({
                    type:'POST',
                    url:'../agents/get_user_Franchisee.php',
                    data: "designation="+designation,
                    success:function (e) {
                        console.log(e);
                        $('#user_id_name').html(e); 
                    },
                    error: function(err){
                        console.log(err);
                    },
                });
            });

            // fetch User based on selected designation
            $('#user_id_name').on('change', function(){
                var user_id_name = $(this).val();
                var designation = !$('#designation1').hasClass('d-none') 
                ? $('#designation1').val() 
                : $('#designation2').val();
                console.log(user_id_name);

                // var designation = 'franchisee';
                // console.log(designation);

                $.ajax({
                    type:'POST',
                    url:'../agents/getUsers.php',
                    data: 'user_id_name=' + user_id_name + '&designation=' + designation ,
                    success:function(response){
                    // console.log(response);
                        $('#pin').html(response);
                        $('#reference_name').val(response); 
                    }
                }); 
               
            }); 

            $('#country').on('change', function(){
                var countryID = $(this).val();
                if(countryID){
                    $.ajax({
                        type:'POST',
                        url:'../address/countrydata.php',
                        data:'country_id='+countryID,
                        success:function(htmll){
                            $('#mystate').html(htmll); 
                            $('#city').html('<option value="">Select state first</option>'); 
                        }
                    }); 
                }else{
                    $('#mystate').html('<option value="">Select country first</option>');
                    $('#city').html('<option value="">Select state first</option>');
                    $('#pin').val('');   
                }
            });
                
            $('#mystate').on('change', function(){
                // alert();
                var stateID = $(this).val();
                if(stateID){
                    $.ajax({
                        type:'POST',
                        url:'../address/countrydata.php',
                        data:'state_id='+stateID,
                        success:function(html){
                            $('#city').html(html);
                        }
                    }); 
                }else{
                    $('#city').html('<option value="">Select state first</option>');
                    $('#pin').val('');   
                }
            });

            $('#city').on('change', function(){
                var cityID = $(this).val();
                if(cityID){
                    $.ajax({
                        type:'POST',
                        url:'../address/pincode.php',
                        data:'city_id='+cityID,
                        success:function(response){
                            // $('#pin').html(response);
                            $('#pin').val(response); 
                        }
                    }); 
                }else{
                    $('#city').html('<option value="">Select state first</option>');
                    $('#pin').val('');
                }
            });

            $('#business_package_amount1').on('change', function(){
                var business_package_amount = $(this).val();
                $('#flex_amount').val(business_package_amount);
            });
            
            $('#business_package_amount2').on('change', function(){
                var business_package_amount = $(this).val();
                $('#flex_amount').val(business_package_amount);
            });
            

            $('#paymentMode').on('click', function(){
                var paymentMode = $(".payment:checked").val();
                // console.log(paymentMode);
                if(paymentMode == "cheque"){
                    $("#chequeOpt").removeClass("d-none");
                    $("#onlineOpt").addClass("d-none");
                    $("#transactionNo").val("");
                }else if(paymentMode == "online"){
                    $("#onlineOpt").removeClass("d-none");
                    $("#chequeOpt").addClass("d-none");
                    $("#chequeNo").val("");
                    $("#chequeDate").val("");
                    $("#bankName").val("");
                } else {
                    $("#chequeOpt").addClass("d-none");
                    $("#onlineOpt").addClass("d-none");
                    $("#chequeNo").val("");
                    $("#chequeDate").val("");
                    $("#bankName").val("");
                    $("#transactionNo").val("");
                }
            });
            //te lite cal
            function calculateTotal() {

                let amount = parseFloat($('#flex_amount').val()) || 0;
                let gst = $('input[name="gstSection"]:checked').val();

                let total = amount;

                // Add 18% GST only when With GST is selected
                if (gst === '1') {
                    total += amount * 0.18;
                }

                // Add Rs. 14,000 when Tab is selected
                if ($('#tabSection').is(':checked')) {
                    total += 14000;
                }

                $('#total_amount').val(total.toFixed(2));
            }

            // GST selection
            $('input[name="gstSection"]').on('change', function () {

                if ($('#wgst').is(':checked')) {

                    // Enable Tab when With GST is selected
                    $('#tabSection').prop('disabled', false);

                } else {

                    // Disable and uncheck Tab when Without GST is selected
                    $('#tabSection')
                        .prop('checked', false)
                        .prop('disabled', true);
                }

                calculateTotal();

            });

            // Tab selection
            $('#tabSection').on('change', function () {
                calculateTotal();
            });

            // Amount change
            $('#flex_amount').on('input', function () {
                calculateTotal();
            });

        </script>
        
    </body>

</html>