<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo '<script>location.href = "../index";</script>';
}
$date = date('Y');
?>
<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from rn53themes.net/themes/demo/travelz/admin/user-all.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 20 Apr 2021 08:21:19 GMT -->

<head>
    <title>Channels | Admin Dashboard</title>
    <!--== META TAGS ==-->
    <!-- <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    == FAV ICON ==-->
    <!-- <link rel="shortcut icon" href="../images/fav.ico"> -->

    <!-- GOOGLE FONTS -->
    <!-- <link href="../../../../../fonts.googleapis.com/cssbcc5.css?family=Open+Sans:300,400,600|Quicksand:300,400,500" rel="stylesheet"> -->

    <!-- FONT-AWESOME ICON CSS -->
    <!-- <link rel="stylesheet" href="../css/font-awesome.min.css"> -->

    <!--== ALL CSS FILES ==-->
    <!--<link rel="stylesheet" href="../css/mob.css">
    <link rel="stylesheet" href="../css/bootstrap.css">-->
    <link rel="stylesheet" href="../assets/css/materialize.css" />
    <!-- <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/styles2.css"> -->
    <link rel="stylesheet" href="../assets/css/level-accordian.css"> 
    <!-- App favicon -->
    <link rel="shortcut icon" href="../assets/images/fav.png">

    <!-- bootstrap-datepicker css -->
    <link href="../assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css">

    <!-- Bootstrap Css -->
    <link href="../assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="../assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="../assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
    <!-- Loading Screen and Images size css  -->
    <link rel="stylesheet" href="../assets/css/loadingScreen.css" rel="stylesheet" type="text/css" />
    <!-- App js -->
    <!-- <script src="../assets/js/plugin.js"></script> -->

    <!-- Font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet">
    <style>

        /* ==========================================
        SELECT2 BOOTSTRAP 5 DESIGN
        ========================================== */

        .select2-container {
            width: 100% !important;
        }

        .select2-container--default .select2-selection--single {
            height: 42px !important;
            border: 1px solid #ced4da !important;
            border-radius: 5px !important;
            background-color: #fff !important;
            display: flex !important;
            align-items: center !important;
            padding: 0 10px !important;
        }

        .select2-container--default .select2-selection--single
        .select2-selection__rendered {
            color: #495057 !important;
            line-height: 40px !important;
            padding-left: 2px !important;
            padding-right: 25px !important;
            font-size: 14px;
        }

        .select2-container--default .select2-selection--single
        .select2-selection__placeholder {
            color: #6c757d !important;
        }

        .select2-container--default .select2-selection--single
        .select2-selection__arrow {
            height: 40px !important;
            right: 8px !important;
        }

        .select2-container--default.select2-container--focus
        .select2-selection--single {
            border-color: #86b7fe !important;
            outline: 0 !important;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15) !important;
        }

        /* Dropdown search box */
        .select2-container--default .select2-search--dropdown
        .select2-search__field {
            border: 1px solid #ced4da !important;
            border-radius: 4px !important;
            padding: 7px 10px !important;
            outline: none !important;
        }

        /* Dropdown options */
        .select2-container--default .select2-results__option {
            padding: 9px 12px !important;
            font-size: 14px;
        }

        /* Highlight selected/hover option */
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: #556ee6 !important;
            color: #fff !important;
        }

        /* Selected option */
        .select2-container--default .select2-results__option--selected {
            background-color: #e9ecef !important;
            color: #343a40 !important;
        }

        /* Dropdown border */
        .select2-dropdown {
            border: 1px solid #ced4da !important;
            border-radius: 5px !important;
            overflow: hidden;
        }

        /* Disabled dropdown */
        .select2-container--default.select2-container--disabled
        .select2-selection--single {
            background-color: #e9ecef !important;
            cursor: not-allowed;
        }
        .select2-container {
            width: 100% !important;
        }
        #user_id_name {
            flex: 1;
            min-width: 0;
            width: 100%;
        }
        #designation {
            flex: 1;
            min-width: 0;
            width: 100%;
        }

        /* dataTable, action col, dropdown align right  */
        @media screen and (max-width: 992px) and (min-width: 914px) {
            .dropdown-menu-end-1[style] {
                left: 25% !important;
                right: 25% !important;
            }
        }

        @media screen and (max-width: 1256px) and (min-width: 1176px) {
            .dropdown-menu-end-1[style] {
                left: 25% !important;
                right: 25% !important;
            }
        }

        @media screen and (max-width: 1345px) and (min-width: 1264px) {
            .dropdown-menu-end-2[style] {
                left: 25% !important;
                right: 25% !important;
            }
        }
    </style>

</head>

<body data-sidebar="dark">
    <!--== MAIN CONTRAINER ==-->
    <?php include '../sidebar.php'; ?>

    <!--== BODY CONTNAINER ==-->
    <!--       <div class="container-fluid sb2">
        <div class="row"> -->
    <?php include '../header.php'; ?>

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0 font-size-18">Channels</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-sm-6">
                                    <div class="search-box me-2 mb-2 d-inline-block">
                                        <div class="position-relative">
                                            <h4>Pending Customers List</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <form>
                                <div class="row">
                                    <div class="form-group col-md-6 col-sm-12">
                                        <div class="d-flex align-items-center gap-3">
                                            <label class="text-dark fs-5"> Designation</label>
                                            <select id="designation" class="selectdesign">
                                                <option value="">--Select Designation--</option>
                                                <option value="bcm">Business Channel manager</option>
                                                <option value="cte">Cheif Techno enterprise</option>
                                                <option value="ete">Executive Techno enterprise</option>
                                                <option value="ste">Super Techno enterprise</option>
                                                <option value="bdm">Business Development manager</option>
                                                <option value="business_mentor">Business Mentor</option>
                                                <option value="master_franchisee">Master Franchisee</option>
                                                <option value="sponsor_franchisee">Sponsor Franchisee</option>
                                                <option value="corporate_agency">Techno Enterprise</option>
                                                <option value="sub_franchisee">Franchisee</option>
                                                <option value="institution">Institution</option>
                                                <option value="institution_branch_manager">Institution Branch Manager</option>
                                                <option value="ca_travelagency">Travel Consultant</option>
                                                <option value="ca_customer">Customer</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6 col-sm-12 mb-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <label for="user_id_name" class="text-dark fs-5 mb-0 text-nowrap">
                                                User ID & Name
                                            </label>

                                            <select id="user_id_name" class="form-select">
                                                <option value="">--Select Designation First--</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="row">
                                <!-- accordian starts -->
                                <div id="accordian_container">
                                    <span id="display-accordian"></span>
                                </div>
                                <!-- accordian ends -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include_once "../footer.php" ?>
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


    <!--======== SCRIPT FILES =========-->
    <!-- JAVASCRIPT -->
    <script src="../assets/js/materialize.min.js"></script>
    <script src="../assets/libs/jquery/jquery.min.js"></script>
    <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="../assets/libs/simplebar/simplebar.min.js"></script>
    <script src="../assets/libs/node-waves/waves.min.js"></script>
    <!-- bootstrap-datepicker js -->
    <script src="../assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>


    <!-- App js -->
    <script src="../assets/js/app.js"></script>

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
    <script type="text/javascript">
        //accordian
        var acc = document.getElementsByClassName("accordion");
        var i;

        for (i = 0; i < acc.length; i++) {
            acc[i].addEventListener("click", function() {
                this.classList.toggle("active");
                var panel = this.nextElementSibling;
                if (panel.style.display === "block") {
                    panel.style.display = "none";
                } else {
                    panel.style.display = "block";
                }
            });
        }

        //to close accordian
        function closeBtn() {
            document.getElementById("display-accordian").style.display = "none";
        }

        var designation = '';
        var user_id = '';
        $(document).ready(function () {

            $('#user_id_name').select2({
                placeholder: '--Select User ID & Name--',
                allowClear: true,
                width: '100%'
            });
            $('#designation').select2({
                placeholder: '--Select Designation First--',
                allowClear: true,
                width: '100%'
            });

        });
        
        // ==========================================
        // GET USERS BASED ON DESIGNATION
        // ==========================================

        $('#designation').on('change', function () {

            const designation = $(this).val();

            // Clear previous accordions
            $('#accordian_container').empty();

            // Reset user dropdown
            $('#user_id_name')
                .empty()
                .append('<option value=""></option>')
                .val('')
                .trigger('change');

            if (!designation) {
                return;
            }

            $.ajax({
                type: 'POST',
                url: '../payout/forms/get_users.php',
                data: {
                    designation: designation
                },
                dataType: 'html',

                success: function (response) {

                    response = $.trim(response);

                    if (response === 'no_users' || response === '') {

                        $('#user_id_name')
                            .empty()
                            .append('<option value="">No Users Found</option>')
                            .val('')
                            .trigger('change');

                        Swal.fire({
                            icon: 'info',
                            title: 'No Users Found',
                            text: 'There are no users available for this designation.',
                            confirmButtonColor: '#3085d6'
                        });

                        return;
                    }

                    // Load options returned by get_users.php
                    $('#user_id_name')
                        .html(response)
                        .val('')
                        .trigger('change');

                },

                error: function (xhr, status, error) {

                    console.error('Get Users Error:', xhr.responseText);

                    Swal.fire({
                        icon: 'error',
                        title: 'Request Failed',
                        text: 'Unable to fetch users. Please try again.'
                    });

                }
            });

        });


        // ==========================================
        // GET CHANNELS BASED ON SELECTED USER
        // ==========================================

        $('#user_id_name').on('change', function () {

            const designation = $('#designation').val();
            const user_id = $(this).val();

            // Clear previous accordions
            $('#accordian_container').empty();

            // Do not continue without designation and user
            if (!designation || !user_id) {
                return;
            }

            const userTypeMap = {
                bcm: 24,
                bdm: 25,
                cte: 36,
                ete: 34,
                ste: 35,
                business_mentor: 26,
                master_franchisee: 28,
                sponsor_franchisee: 30,
                corporate_agency: 16,
                sub_franchisee: 29,
                ca_travelagency: 11,
                ca_customer: 10,
                institution: 32,
                institution_branch_manager: 33
            };

            const user_type = userTypeMap[designation];

            if (!user_type) {

                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Designation',
                    text: 'Unable to identify the selected user type.'
                });

                return;
            }

            $.ajax({
                type: 'POST',
                url: 'get_channels.php',
                data: {
                    user_id: user_id,
                    user_role: designation,
                    user_type: user_type
                },
                dataType: 'html',

                success: function (response) {

                    $('#accordian_container').html(response);

                },

                error: function (xhr, status, error) {

                    console.error('Get Channels Error:', xhr.responseText);

                    Swal.fire({
                        icon: 'error',
                        title: 'Request Failed',
                        text: 'Unable to load channel details. Please try again.'
                    });

                }
            });

        });


        //-------------------- accordian start --------------------
        function showPannel(e) {
            // console.log(e);
            var accordian = e;
            accordian.classList.toggle("active");

            var panel = e.nextElementSibling;
            if (panel.style.display === "block") {
                panel.style.display = "none";
            } else {
                panel.style.display = "block";
            }
        }

        // close accordian
        function closeBtn() {
            document.getElementById("display-accordian").style.display = "none";
        }
        // makes tr elements active on select
        function selectedRow() {
            var index,
                table = document.getElementById("userTable");

            for (var i = 1; i < table.rows.length; i++) {
                table.rows[i].onclick = function() {
                    // remove the background from the previous selected row
                    if (typeof index !== "undefined") {
                        table.rows[index].classList.toggle("selected");
                    }
                    index = this.rowIndex; // get the selected row index
                    this.classList.toggle("selected"); // add class selected to the row
                    // console.log(typeof index);

                    // get referrals customer ID
                    var cell_month = this.getElementsByTagName("td")[0];
                    var cell_year = this.getElementsByTagName("td")[1];
                    var month = cell_month.innerHTML;
                    var year = cell_year.innerHTML;

                    // set data
                    var data = {
                        beneficiary: beneficiary,
                        user_id: user_id
                    }
                    data.dataType = 'accordian_list';
                    data.business_scheme_name_id = month;
                    data.userType = year;

                    // get accordian data
                    // $.ajax({
                    //     type: "POST",
                    //     url: "forms/get_data",
                    //     data: JSON.stringify(data),
                    //     success: function (res) {
                    //         $("#accordian_container").html(res);
                    //     },
                    // });
                }
            }
        }
        //-------------------- accordian end --------------------
    </script>
</body>


<!-- Mirrored from rn53themes.net/themes/demo/travelz/admin/user-all.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 20 Apr 2021 08:21:20 GMT -->

</html>