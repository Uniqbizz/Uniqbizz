<?php
    include_once (__DIR__.'/../dashboard_user_details.php');
?>
<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
    <head>

        <meta charset="utf-8" />
        <title>TC | IBR List | Customer</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- App favicon -->
        <link rel="shortcut icon" href="../assets/images/fav.png">

        <!-- jsvectormap css -->
        <link href="../assets/libs/jsvectormap/css/jsvectormap.min.css" rel="stylesheet" type="text/css" />

        <!--Swiper slider css-->
        <link href="../assets/libs/swiper/swiper-bundle.min.css" rel="stylesheet" type="text/css" />

        <!-- DataTables -->
        <link href="../assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <!-- Responsive datatable examples -->
        <link href="../assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />  

        <!-- Layout config Js -->
        <script src="../assets/js/layout.js"></script>
        <!-- Bootstrap Css -->
        <link href="../assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="../assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- custom Css-->
        <link href="../assets/css/custom.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="../assets/css/app.min.css" rel="stylesheet" type="text/css" />
        <!-- custom Css developer-->
        <link rel="stylesheet" href="../assets/css/custom.css" />
        <!-- font-awesome -->
        <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css" />
        
        <!-- Customer Dashboard CSS -->
        <link rel="stylesheet" href="../assets/css/franchisee.css" />
        <!-- Lists CSS -->
        <link rel="stylesheet" href="../assets/css/lists.css" />
        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- add on 11-06-2026 by SV -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
        
        <!-- add on 11-06-2026 by SV END-->
    </head>
    <body>
 
        <!-- Begin page -->
        <div id="layout-wrapper">

            <?php
                    include_once 'institution_header.php'; 
            ?>

            <!-- removeNotificationModal -->
            <div id="removeNotificationModal" class="modal fade zoomIn" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="NotificationModalbtn-close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mt-2 text-center">
                                <lord-icon src="../../../../cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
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
            <?php 
                    include_once 'institution_sidebar.php'; 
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
                                <div class="lavenderBanner2 mb-3">
                                    <div class="imageDisaplay2">
                                        <img src="../assets/images/travelConsultant/travelConsultantImage.png" alt="" class="lavenderImg2">
                                    </div>
                                    <div class="lavenderDetails2">
                                        <div class="page-title-right mb-2">
                                            <ol class="breadcrumb m-0">
                                                <li class="breadcrumb-item fw-bolder"><a href="institution_dashboard.php"><i class="fa-solid fa-house me-2" style="color: #35239a;"></i>Dashboard</a></li>
                                                <li class="breadcrumb-item active">View TC | IBR</li>
                                            </ol>
                                        </div>
                                        <div class="lavenderText ms-0">
                                            <h4 class="mb-0 fs-3 fw-bolder textPurpleTE">Travel Consultants (TCs) | IBR</h4>
                                            <p class="mb-0 fw-semibold">Add and manage Travel Consultants | IBR in your network, review registrations, track their status, and monitor their activities and performance.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->
                        <!-- 2 card section Start -->
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-12 mb-3">
                                <div class="card rounded-4 mb-0 p-3 stCard1">
                                    <div class="d-flex gap-3">
                                        <div class="stTcIcon stTcIcon1">
                                            <i class="fa-solid fa-hourglass-half fa-2xl"></i>
                                        </div>
                                        <div class="">
                                            <p class="mb-1 fs-5 fw-bolder">Pending TC | IBR</p>
                                            <h4 class="fw-bolder text-dark mb-1 fs-1" id="pendingTC">0</h4>
                                            <!-- <a href="techno_enterprise_list.php" class="mb-1 fs-6 fw-bold">View Pending <i class="fa-solid fa-arrow-right"></i></a> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-12 mb-3">
                                <div class="card rounded-4 mb-0 p-3 stCard3">
                                    <div class="d-flex gap-3">
                                        <div class="stTcIcon stTcIcon2">
                                            <i class="fa-solid fa-users fa-2xl"></i>
                                        </div>
                                        <div class="">
                                            <p class="mb-1 fs-5 fw-bolder">Registered TC | IBR</p>
                                            <h4 class="fw-bolder text-dark mb-1 fs-1" id="registeredTC">0</h4>
                                            <!-- <a href="customers_list.php" class="mb-1 fs-6 fw-bold">View Registered <i class="fa-solid fa-arrow-right"></i></a> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- 2 card section End -->

                        <div class="row">
                            <div class="col">

                                <div class="h-100">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="card rounded-4 border-1">
                                                <div class="card-header border-bottom-dashed rounded-top-4 d-flex gap-3">
                                                    <div class="tePendingIcon tePendingIcon1">
                                                        <i class="fa-solid fa-hourglass-half fa-xl"></i>
                                                    </div>
                                                    <div class="align-content-end">
                                                        <h5 class="card-title text-dark mb-0">Pending TC | IBR List</h5>
                                                        <p class="text-muted fs-6 mb-0">TC | IBR pending for approval</p>
                                                    </div>
                                                </div>    
                                                <div class="card-body">
                                                    <table id="example-dataTable" class="table table-striped table-bordered dt-responsive nowrap align-middle" style="width:100%">
                                                        <thead>
                                                            <tr class="table-primary">
                                                                <th data-ordering="false">Full Name</th>
                                                                <!-- <th data-ordering="false">F ID & Name</th> -->
                                                                <th data-ordering="false">Phone & Email</th>
                                                                <th data-ordering="false">Joining Date</th>
                                                                <th data-ordering="false">Status</th>
                                                                <th data-ordering="false">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="tcTableBody">
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="card rounded-4 border-1">
                                                <div class="card-header border-bottom-dashed rounded-top-4">
                                                    <div class="row">
                                                        <div class="col-xl-5 col-lg-12 col-md-12 col-sm-12 col-12 mb-2">
                                                            <div class="d-flex gap-3">
                                                                <div class="tePendingIcon tePendingIcon2">
                                                                    <i class="ri-verified-badge-line" style="font-size: 30px;"></i>
                                                                </div>
                                                                <div class="align-content-end">
                                                                    <h5 class="card-title text-dark mb-0">Registered TC | IBR List</h5>
                                                                    <p class="text-muted fs-6 mb-0">All approved and active TC | IBRs</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-7 col-lg-12 col-md-12 col-sm-12 col-12 mb-2">
                                                            <div class="d-flex justify-content-end gap-2 teSectionSize">
                                                                <!-- Date Range -->
                                                                <div>
                                                                    <div id="reportrange"
                                                                        class="bg-primary text-white px-3 py-2 text-center dateRange"
                                                                        style="border-radius:6px; cursor:pointer;">
                                                                        <i class="fa fa-calendar"></i>
                                                                        &nbsp;
                                                                        <span id="selectedDate"></span>
                                                                        <i class="fa-solid fa-angle-down"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="countDownloadBtn gap-2">
                                                                    <div class="d-flex gap-2">
                                                                        <p class="fs-6 text-dark mb-1 align-content-center">Count</p>
                                                                        <input type="number" class="dateInput" id="rowCount" readonly>
                                                                    </div>
                                                                    <a href="#" class="text-decoration-none" id="exporttc">
                                                                        <div class="stWalletBtn rounded-3 py-2">
                                                                            <i class="fa-solid fa-download me-2"></i>
                                                                            <p class="fs-6 mb-0 fw-bolder pe-1">Download</p>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <table id="example-dataTable-2" class="table table-striped table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                                        <thead>
                                                            <tr class="table-primary">
                                                                <th data-ordering="false">TC ID & Full Name</th>
                                                                <!-- <th data-ordering="false">F ID & Name</th> -->
                                                                <th data-ordering="false">Phone & Email</th>
                                                                <th data-ordering="false">Joining Date</th>
                                                                <th data-ordering="false">Status</th>
                                                                <th data-ordering="false">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php

                            $sqlDownline = "
                                SELECT downline_tc, downline_ibr
                                FROM institute_downline_details
                                WHERE institution_id = :user_id
                                AND status = 1
                                LIMIT 1
                            ";

                            $stmtDownline = $conn->prepare($sqlDownline);

                            $stmtDownline->execute([
                                'user_id' => $userId
                            ]);

                            $downlineData = $stmtDownline->fetch(PDO::FETCH_ASSOC);

                            $downlineTC  = (int) ($downlineData['downline_tc'] ?? 0);
                            $downlineIBR = (int) ($downlineData['downline_ibr'] ?? 0);

                            // True if either or both values are 1
                            $downlineExists = ($downlineTC === 1 || $downlineIBR === 1);

                        ?>

                        <div class="btn"
                            style="width: 25px; height: 25px; padding: 0; position: fixed; bottom: 120px; right: 35px; border-radius: 50%;">

                            <a href="add_travel_consultant.php"
                            id="addTravelConsultantBtn"
                            data-downline-exists="<?= $downlineExists ? '1' : '0' ?>"
                            style="display: flex; justify-content: center; align-items: center; height: -webkit-fill-available;">

                                <i class="fa-solid fa-circle-plus fa-beat-fade fa-3x"
                                style="color: #4b38b3;"></i>

                            </a>

                        </div>

                        <script>
                        document.addEventListener('DOMContentLoaded', function () {

                            const addBtn = document.getElementById('addTravelConsultantBtn');

                            if (!addBtn) return;

                            addBtn.addEventListener('click', function (event) {

                                const downlineExists = this.dataset.downlineExists === '1';

                                if (!downlineExists) {
                                    event.preventDefault();

                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Downline Channel Not Set',
                                        text: 'Your downline channel has not been configured. Please contact the administrator.',
                                        confirmButtonText: 'OK',
                                        confirmButtonColor: '#4b38b3'
                                    });
                                }

                                // If a downline exists, the link redirects normally.
                            });

                        });
                        </script>
                        <!-- <div class="btn" style="width: 25px; height: 25px; padding: 0px; position: fixed; bottom: 120px; right: 35px; border-radius: 50%;">
                            <a href="add_travel_consultant.php" style="display: flex; justify-content: center; align-items: center; height: -webkit-fill-available;">
                                <i class="fa-solid fa-circle-plus fa-beat-fade fa-3x" style="color: #4b38b3;"></i>
                            </a>
                        </div> -->
                    </div> <!-- container-fluid -->

                </div><!-- End Page-content -->
                <?php 
                    include_once "institution_footer.php"; 
                ?>
            </div><!-- end main content-->
        </div><!-- END layout-wrapper -->

        <!--start back-to-top-->
        <button onclick="topFunction()" class="scrollToTop scroll-btn show btn" id="back-to-top">
            <i class="ri-arrow-up-line"></i>
        </button>
        <!--end back-to-top-->
        <!-- contact card pop up  start-->
        <!-- <button type="button" class="contactBtn btn" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            <i class="ri-phone-fill"></i>
        </button> -->
        <?php include (__DIR__.'/../contact_modal.php') ?>
        <!-- JAVASCRIPT -->
        <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/libs/simplebar/simplebar.min.js"></script>
        <script src="../assets/libs/node-waves/waves.min.js"></script>
        <script src="../assets/libs/feather-icons/feather.min.js"></script>
        <script src="../assets/js/jquery/jquery-3.7.1.min.js"></script>

        <!-- Required datatable js -->
        <script src="../assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="../assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
        
        <!-- Responsive examples -->
        <script src="../assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
        <script src="../assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
        <!-- !-- materialdesign icon js- -->
        <script src="../assets/js/pages/remix-icons-listing.js"></script>
        
        <!-- App js -->
        <script src="../assets/js/app.js"></script>
        <!-- add on 10-06-2026 by SV -->
        <script src="https://cdn.jsdelivr.net/npm/moment/min/moment.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
         <!-- add on 10-06-2026 by SV END-->

        <script>
            function loadTravelConsultantCounts() {

                $.ajax({
                    url: 'models/travel_consultant/tc_count_data.php',
                    type: 'POST',
                    dataType: 'json',

                    success: function (response) {

                        if (response.status) {

                            $('#pendingTC').text(
                                response.data.pending_count || 0
                            );

                            $('#registeredTC').text(
                                response.data.registered_count || 0
                            );

                        } else {

                            console.error('Travel Consultant Count Error:', response.message);

                            $('#pendingTC, #registeredTC').text(0);
                        }
                    },

                    error: function (xhr, status, error) {

                        console.error('AJAX Error:', error);
                        console.error(xhr.responseText);

                        $('#pendingTC, #registeredTC').text(0);
                    }
                });
            }
            const tcTable = $('#example-dataTable').DataTable({
                // destroy: true,
                // responsive: true,
                // processing: true,
                // searching: true,
                // paging: true,
                // ordering: false,
                // autoWidth: false,
                // scrollX: true,
                // scrollCollapse: true,
                // fixedHeader: false,
                // data: [],
                destroy: true,
                responsive: {
                    details: {
                        type: 'inline'
                    }
                },
                processing: true,
                searching: true,
                paging: true,
                ordering: false,
                autoWidth: false,
                scrollX: false,
                scrollCollapse: false,
                fixedHeader: false,
                data: [],
                columns: [

                    {
                        data: null,
                        render: function(data){

                            return `
                                <p class="fs-6 mb-0">
                                    ${data.firstname || ''} ${data.lastname || ''}
                                </p>
                            `;
                        }
                    },

                    // {
                    //     data: null,
                    //     render: function(data){

                    //         return `
                    //             <div>
                    //                 <p class="fs-6 mb-0">
                    //                     ${data.ref_firstname || ''} ${data.ref_lastname || ''}
                    //                 </p>

                    //                 <p class="fs-6 mb-0">
                    //                     ${data.techno_enterprise_id || '-'}
                    //                 </p>
                    //             </div>
                    //         `;
                    //     }
                    // },

                    {
                        data: null,
                        render: function(data){

                            return `
                                <div>
                                    <p class="fs-6 mb-0">
                                        <i class="fa-solid fa-phone me-2"></i>
                                        ${data.contact_no || '-'}
                                    </p>

                                    <p class="fs-6 mb-0">
                                        <i class="fa-regular fa-envelope me-2"></i>
                                        ${data.email || '-'}
                                    </p>
                                </div>
                            `;
                        }
                    },

                    {
                        data: 'added_on',
                        render: function(data){

                            if(!data) return '-';

                            return `
                                <p class="fs-6 mb-0">
                                    <i class="fa-solid fa-calendar-days me-2"></i>
                                    ${moment(data).format('DD MMM YYYY')}
                                </p>
                            `;
                        }
                    },

                    {
                        data: null,
                        render: function(data){

                            if(data.status == 2){

                                return `
                                    <p class="tePendingBtn rounded-pill text-center mb-0">
                                        Pending
                                    </p>
                                `;
                            }

                            else if(data.status == 4){

                                return `
                                    <p class="teDraftBtn rounded-pill text-center mb-0">
                                        Draft
                                    </p>
                                `;
                            }
                            else if(data.status == 0){

                                return `
                                    <p class="teDeletedBtn rounded-pill text-center mb-0">
                                        Deleted
                                    </p>
                                    <p>Deleted On:${data.deleted_date ?? ''}</p>
                                `;
                            }
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            

                            return `
                                <form action="edit_travel_consultant.php" method="POST" class="m-0">
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="${data.id}"
                                    >
                                    <input
                                        type="hidden"
                                        name="status"
                                        value="${data.status}"
                                    >
                                    <input
                                        type="hidden"
                                        name="edittype"
                                        value="${data.user_type}"
                                    >

                                    <button
                                        type="submit"
                                        class="border-0 bg-transparent p-0 w-100"
                                    >
                                        <p class="teViewBtn text-center fw-bold mb-0">
                                            <i class="fa-solid fa-eye me-2 mt-1"></i>${data.status == 4 ? 'Edit' : 'View'}
                                        </p>
                                    </button>
                                </form>
                            `;
                        }
                    }
                ],
                language: {
                    // emptyTable: "No Pending Travel Consultant Found"
                    emptyTable: `
                        <div class="technoPendingFoundPosition">
                            <div class="d-flex justify-content-center">
                                <img src="../assets/images/technoEnterprise/pendingTEClipboardIcon.png" alt="" class="pendingTEClipboardIcon">
                            </div>
                            <p class="mb-1 fs-4 fw-bolder text-center" style="color: #0d0538;">
                                No Pending Travel Consultants | IBR Found
                            </p>
                            <p class="mb-1 fs-6 text-center" style="color: #35239a;">
                                There are no TC | IBR registrations awaiting approval.
                            </p>
                        </div>
                    `
                }
            });
            function loadPendingTEList(){

                $.ajax({
                    url: 'models/travel_consultant/ste_pending_tc_table_data.php',
                    type: 'POST',
                    dataType: 'json',

                    success: function(res){

                        if(!res.status){

                            tcTable.clear().draw();
                            
                            return;
                        }

                        tcTable.clear();
                        tcTable.rows.add(res.data);
                        tcTable.draw();
                        tcTable.columns.adjust().responsive.recalc();
                        
                    },

                    error: function(){

                        tcTable.clear().draw();
                    }
                });

            }
            
            const tcRegTable = $('#example-dataTable-2').DataTable({
                // destroy: true,
                // responsive: true,
                // processing: true,
                // searching: true,
                // paging: true,
                // ordering: false,
                // autoWidth: false,
                // scrollX: true,
                // scrollCollapse: true,
                // fixedHeader: false,
                // data: [],
                destroy: true,
                responsive: {
                    details: {
                        type: 'inline'
                    }
                },
                processing: true,
                searching: true,
                paging: true,
                ordering: false,
                autoWidth: false,
                scrollX: false,
                scrollCollapse: false,
                fixedHeader: false,
                data: [],
                columns: [
                    {
                        data: null,
                        render: function(data) {
                            return `
                                <div>
                                
                                    <p class="fs-6 mb-0">
                                        <span class="badge rounded-pill text-white ${data.user_type == 11 ? 'bg-success' : data.user_type == 33 ? 'bg-primary' : 'bg-secondary'}">
                                            ${data.user_type == 11 ? 'TC' : data.user_type == 33 ? 'IBR' : ''}
                                        </span>
                                        ${data.firstname || ''} ${data.lastname || ''}
                                    </p>

                                    <p class="fs-6 mb-0">
                                        ${data.user_reference_id || '-'}
                                    </p>
                                </div>
                            `;
                        }
                    },
                    // {
                    //     data: null,
                    //     render: function(data) {
                    //         return `
                    //             <div>
                    //                 <p class="fs-6 mb-0">
                    //                     ${data.ref_firstname || '-'} ${data.ref_lastname || ''}
                    //                 </p>
                    //                 <p class="fs-6 mb-0">
                    //                     ${data.reference_id || '-'}
                    //                 </p>
                    //             </div>
                    //         `;
                    //     }
                    // },
                    {
                        data: null,
                        render: function(data) {
                            return `
                                <div>
                                    <p class="fs-6 mb-0">
                                        <i class="fa-solid fa-phone me-2"></i>
                                        ${data.contact_no || '-'}
                                    </p>
                                    <p class="fs-6 mb-0">
                                        <i class="fa-regular fa-envelope me-2"></i>
                                        ${data.email || '-'}
                                    </p>
                                </div>
                            `;
                        }
                    },
                    {
                        data: 'register_date',
                        render: function(data) {

                            if(!data) return '-';

                            return `
                                <p class="fs-6 mb-0">
                                    <i class="fa-solid fa-calendar-days me-2"></i>
                                    ${moment(data).format('DD MMM YYYY')}
                                </p>
                            `;
                        }
                    },
                    {
                        data: null,
                        render: function(data) {

                            let badge = 'tePendingBtn';
                            let text = 'Pending';
                            let deldate='';

                            if(data.status == 1){

                                badge = 'teActiveBtn';
                                text = 'Active';

                            }else if(data.status == 3){

                                badge = 'teDeletedBtn';
                                text = 'Deactivated';
                                deldate='<p>Deleted On:'+data.deleted_date ?? ''+'</p>';

                            }else{

                                badge = 'teDeletedBtn';
                                text = 'NA';
                                

                            }

                            return `
                                <p class="${badge} rounded-pill text-center mb-0">
                                    ${text}
                                </p>
                                ${deldate}
                            `;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data) {

                            return `
                                <form action="edit_travel_consultant.php" method="POST" class="m-0">
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="${data.user_reference_id}"
                                    >
                                    <input
                                        type="hidden"
                                        name="status"
                                        value="${data.status}"
                                    >
                                    <input
                                        type="hidden"
                                        name="edittype"
                                        value="${data.user_type}"
                                    >

                                    <button
                                        type="submit"
                                        class="border-0 bg-transparent p-0 w-100"
                                    >
                                        <p class="teViewBtn text-center fw-bold mb-0">
                                            <i class="fa-solid fa-eye me-2 mt-1"></i>View
                                        </p>
                                    </button>
                                </form>
                            `;
                        }
                    }
                ],
                language: {
                    // emptyTable: 'No Travel Consultant Found'
                    emptyTable: `
                        <div class="technoPendingFoundPosition">
                            <div class="d-flex justify-content-center">
                                <img src="../assets/images/travelConsultant/userIconTC.png" alt="" class="registerTCBadgeIcon">
                            </div>
                            <p class="mb-1 fs-4 fw-bolder text-center" style="color: #0d0538;">
                                No Travel Consultant | IBR Found
                            </p>
                            <p class="mb-1 fs-6 text-center" style="color: #35239a;">
                                Approved Travel Consultants | IBR will appear here.
                            </p>
                        </div>
                    `
                }
            });


            function loadRegisteredTEList(){

                $.ajax({

                    url: 'models/travel_consultant/ste_registered_tc_list.php',

                    type: 'POST',

                    dataType: 'json',

                    data: {
                        start_date: window.startDate,
                        end_date: window.endDate
                    },

                    success: function(res){

                        // console.log(res);

                        tcRegTable.clear();

                        if(res.status && res.data.length > 0){

                            tcRegTable.rows.add(res.data);
                            tcRegTable.on('draw.dt', function () {
                                $('#rowCount').val(
                                    tcRegTable.rows({ search: 'applied' }).count()
                                );
                            });
                            // $('#rowCount').val(res.data.length);

                        }

                        tcRegTable.draw();
                        tcRegTable.columns.adjust().responsive.recalc();

                    },

                    error: function(xhr){

                        // console.log(xhr.responseText);

                        tcRegTable.clear().draw();

                    }

                });

            }


           
            $(function () {

                let start = moment('2020-01-01');
                let end = moment();

                function cb(start, end) {

                    $('#selectedDate').html(
                        start.format('MMM D, YYYY') +
                        ' - ' +
                        end.format('MMM D, YYYY')
                    );

                    window.startDate = start.format('YYYY-MM-DD');
                    window.endDate = end.format('YYYY-MM-DD');

                    loadRegisteredTEList();
                }

                $('#reportrange').daterangepicker({
                    startDate: start,
                    endDate: end,

                    showDropdowns: true,
                    alwaysShowCalendars: true,
                    opens: 'left',

                    ranges: {
                        'Today': [
                            moment(),
                            moment()
                        ],
                        'Yesterday': [
                            moment().subtract(1, 'days'),
                            moment().subtract(1, 'days')
                        ],
                        'Last 7 Days': [
                            moment().subtract(6, 'days'),
                            moment()
                        ],
                        'Last 30 Days': [
                            moment().subtract(29, 'days'),
                            moment()
                        ],
                        'This Month': [
                            moment().startOf('month'),
                            moment().endOf('month')
                        ],
                        'Last Month': [
                            moment().subtract(1, 'month').startOf('month'),
                            moment().subtract(1, 'month').endOf('month')
                        ],
                        'Last Year': [
                            moment().subtract(1, 'year').startOf('year'),
                            moment().subtract(1, 'year').endOf('year')
                        ]
                    }
                }, cb);

                cb(start, end);

            });
            $(document).ready(function(){

                loadPendingTEList();
                loadRegisteredTEList();
                loadTravelConsultantCounts();

            });
            $('#exporttc').on('click', function(){
                window.location.href =
                'models/common/download_registered_list.php?' +
                'type=tc' +
                '&start_date=' + startDate +
                '&end_date=' + endDate;
            });
        </script>
        <!-- dialer logic scripts -->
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
        <!-- end dialer logic scripts -->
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
    </body>
</html>