<?php
    include_once (__DIR__.'/../dashboard_user_details.php');
?>
<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
    <head>

        <meta charset="utf-8" />
        <title> TE | F  List </title>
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
        <link rel="stylesheet" href="../assets/css/business_mentor.css" />
        <!-- Lists CSS -->
        <link rel="stylesheet" href="../assets/css/lists.css" />
        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- add on 10-06-2026 by SV -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
        
        <!-- add on 10-06-2026 by SV END-->
    </head>
    <body>
 
        <!-- Begin page -->
        <div id="layout-wrapper">

            <?php 
                    include_once 'business_mentor_header.php'; 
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
                    include_once 'business_mentor_sidebar.php'; 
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
                                <div class="lavenderBanner mb-3">
                                    <div class="imageDisaplay">
                                        <div class="iconBackgroundPurple">
                                            <img src="../assets/images/technoEnterprise/HouseIconTransparent.png" alt="" class="iconPurpleImg">
                                        </div>
                                        <img src="../assets/images/technoEnterprise/MountainCloudsTransparent.png" alt="" class="lavenderImg">
                                    </div>
                                    <div class="lavenderDetails">
                                        <div class="lavenderText">
                                            <h4 class="mb-0 fs-4 fw-bolder textPurpleTE">Techno Enterprise | Franchisee</h4>
                                            <p class="mb-0 textPurpleTE">Manage your Techno Enterprise | Franchisee (TE | F) - enroll new TEs,  track their status, and view active, inactive, and deactivated TEs in your network.</p>
                                        </div>
                                        <div class="lavenderBreadcrumb">
                                            <ol class="breadcrumb m-0">
                                                <li class="breadcrumb-item fw-bolder"><a href="business_mentor_dashboard.php"><i class="fa-solid fa-house me-2" style="color: #35239a;"></i>Dashboard</a></li>
                                                <li class="breadcrumb-item active textPurpleTE">View Techno Enterprise | Franchisee</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->
                        <!-- 4 cards for a techno enterprise list start -->
                        <div class="row">
                            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6 mb-3 cardWidth">
                                <div class="card rounded-4 mb-0 p-3 teCard teCard1">
                                    <div class="d-flex gap-3">
                                        <div class="teIcon teIcon1">
                                            <i class="fa-solid fa-user-group fa-xl"></i>
                                        </div>
                                        <div class="">
                                            <p class="mb-1 fs-6 fw-bolder">All TEs | Fs</p>
                                            <h4 class="mb-1 teText1" id="allTeCount">0</h4>
                                            <label class="mb-1 fs-6 fw-bold" style="color: #35239a;">All Records</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6 mb-3 cardWidth">
                                <div class="card rounded-4 mb-0 p-3 teCard teCard2">
                                    <div class="d-flex gap-3">
                                        <div class="teIcon teIcon2">
                                            <i class="fa-solid fa-hourglass-half fa-xl"></i>
                                        </div>
                                        <div class="">
                                            <p class="mb-1 fs-6 fw-bolder">Pending Registration</p>
                                            <h4 class="mb-1 teText2" id="pendingTeCount">0</h4>
                                            <label class="mb-1 fs-6 fw-bold" style="color: #35239a;">Awaiting Approval</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6 mb-3 cardWidth">
                                <div class="card rounded-4 mb-0 p-3 teCard teCard3">
                                    <div class="d-flex gap-3">
                                        <div class="teIcon teIcon3">
                                            <i class="fa-solid fa-circle-check fa-xl"></i>
                                        </div>
                                        <div class="">
                                            <p class="mb-1 fs-6 fw-bolder">Active TEs | Fs</p>
                                            <h4 class="mb-1 teText3" id="activeTeCount">0</h4>
                                            <label class="mb-1 fs-6 fw-bold" style="color: #35239a;">Currently Active</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-6 mb-3 cardWidth">
                                <div class="card rounded-4 mb-0 p-3 teCard teCard4">
                                    <div class="d-flex gap-3">
                                        <div class="teIcon teIcon4">
                                            <i class="fa-solid fa-user-xmark fa-xl"></i>
                                        </div>
                                        <div class="">
                                            <p class="mb-1 fs-6 fw-bolder">Deactived TEs | Fs</p>
                                            <h4 class="mb-1 teText4" id="deactiveTeCount">0</h4>
                                            <label class="mb-1 fs-6 fw-bold" style="color: #35239a;">Access Disabled</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- 4 cards for a techno enterprise list end -->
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
                                                        <h5 class="card-title text-dark mb-0">Pending Techno Enterprise | Franchisee  List</h5>
                                                        <p class="text-muted fs-6 mb-0">Techno Enterprise | Franchisee  pending for approval</p>
                                                    </div>
                                                </div>    
                                                <div class="card-body">
                                                    <table id="example-dataTable" class="table table-striped table-bordered dt-responsive nowrap align-middle" style="width:100%">
                                                        <thead>
                                                            <tr class="table-primary">
                                                                <th data-ordering="false">Full Name</th>
                                                                <!-- <th data-ordering="false">Reference ID & Name</th> -->
                                                                <th data-ordering="false">Phone & Email</th>
                                                                <th data-ordering="false">Joining Date</th>
                                                                <th data-ordering="false">Status</th>
                                                                <th data-ordering="false">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="teTableBody">
                                                            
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
                                                                    <h5 class="card-title text-dark mb-0">Registered Techno Enterprise | Franchisee  List</h5>
                                                                    <p class="text-muted fs-6 mb-0">All approved and active Techno Enterprise | Franchisees </p>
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
                                                                    <a href="#" class="text-decoration-none" id="exportte">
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
                                                                <th data-ordering="false">TE | F ID & Full Name</th>
                                                                <!-- <th data-ordering="false">Reference ID & Name</th> -->
                                                                <th data-ordering="false">Phone & Email</th>
                                                                <th data-ordering="false">Amt (&#8377;)</th>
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
                        <div class="btn" style="width: 25px; height: 25px; padding: 0px; position: fixed; bottom: 120px; right: 35px; border-radius: 50%;">
                            <a href="add_techno_enterprise.php" style="display: flex; justify-content: center; align-items: center; height: -webkit-fill-available;">
                                <i class="fa-solid fa-circle-plus fa-beat-fade fa-3x" style="color: #4b38b3;"></i>
                            </a>
                        </div>

                    </div> <!-- container-fluid -->

                </div><!-- End Page-content -->
                <?php 
                        include_once "business_mentor_footer.php"; 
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
         <!-- add on 10-06-2026 by SV END-->

        <script>
            function loadTechnoEnterpriseData() {

                $.ajax({
                    url: 'models/techno_enterprise/te_count_card_data.php', // Update API path
                    type: 'POST',
                    dataType: 'json',

                    beforeSend: function () {
                        $('#allTeCount, #pendingTeCount, #activeTeCount, #deactiveTeCount')
                            .text('...');
                    },

                    success: function (response) {

                        if (response.status === true) {

                            // Update dashboard counts
                            $('#allTeCount').text(response.counts.total ?? 0);

                            $('#pendingTeCount').text(response.counts.pending ?? 0);

                            $('#activeTeCount').text(response.counts.active ?? 0);

                            $('#deactiveTeCount').text(response.counts.deactivated ?? 0);

                            // Store records for further use if required
                            technoEnterpriseData = response.data || [];

                        } else {

                            $('#allTeCount, #pendingTeCount, #activeTeCount, #deactiveTeCount')
                                .text('0');

                            console.error(response.message || 'Unable to fetch Techno Enterprise data.');
                        }
                    },

                    error: function (xhr, status, error) {

                        $('#allTeCount, #pendingTeCount, #activeTeCount, #deactiveTeCount')
                            .text('0');

                        console.error('AJAX Error:', error);
                        console.error(xhr.responseText);
                    }
                });
            }
            const teTable = $('#example-dataTable').DataTable({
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

                            let badge = '';

                            if (data.user_type == 16) {

                                badge = '<span class="badge bg-primary ms-1">TE</span>';

                            } else if (data.user_type == 29) {

                                badge = '<span class="badge bg-success ms-1">F</span>';
                            } else if (data.user_type == 32) {

                                badge = '<span class="badge bg-info ms-1">I</span>';
                            }

                            return `
                                <p class="fs-6 mb-0">
                                    ${badge} ${data.firstname || ''} ${data.lastname || ''}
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
                    //                     ${data.business_mentor_id || '-'}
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
                                <form action="edit_techno_enterprise.php" method="POST" class="m-0">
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
                    // emptyTable: "No Pending Techno Enterprise | Franchisee Found"
                    emptyTable: `
                        <div class="technoPendingFoundPosition">
                            <div class="d-flex justify-content-center">
                                <img src="../assets/images/technoEnterprise/pendingTEClipboardIcon.png" alt="" class="pendingTEClipboardIcon">
                            </div>
                            <p class="mb-1 fs-4 fw-bolder text-center" style="color: #0d0538;">
                                No Pending Techno Enterprise | Franchisee Found
                            </p>
                            <p class="mb-1 fs-6 text-center" style="color: #35239a;">
                                There are no TE | F applications awaiting approval at the moment.
                            </p>
                        </div>
                    `
                }
            });
            function loadPendingTEList(){

                $.ajax({
                    url: 'models/techno_enterprise/ste_pending_te_table_data.php',
                    type: 'POST',
                    dataType: 'json',

                    success: function(res){

                        if(!res.status){

                            teTable.clear().draw();
                            
                            return;
                        }

                        teTable.clear();
                        teTable.rows.add(res.data);
                        teTable.draw();
                        teTable.columns.adjust().responsive.recalc();
                        
                    },

                    error: function(){

                        teTable.clear().draw();
                    }
                });

            }
            
            const teRegTable = $('#example-dataTable-2').DataTable({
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
                            let badge = '';

                            if (data.user_type == 16) {

                                badge = '<span class="badge bg-primary ms-1">TE</span>';

                            } else if (data.user_type == 29) {

                                badge = '<span class="badge bg-success ms-1">F</span>';
                            }else if (data.user_type == 32) {

                                badge = '<span class="badge bg-info ms-1">I</span>';
                            }
                            return `
                                <p class="fs-6 mb-0">
                                    ${badge} ${data.firstname || ''} ${data.lastname || ''}
                                </p>
                                <p class="fs-6 mb-0">
                                    ${data.teuser_id || ''}
                                </p>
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
                    //                     ${data.business_mentor_id || '-'}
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
                        data: 'amount',
                        render: function(data) {

                            if(!data || data == 0) {
                                return '-';
                            }

                            return `
                                <p class="fs-6 mb-0">
                                    ₹ ${Number(data).toLocaleString('en-IN', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    })}
                                </p>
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
                            let deldate ='';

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
                                <form action="edit_techno_enterprise.php" method="POST" class="m-0">
                                    
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="${data.teuser_id}"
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
                    // emptyTable: 'No Techno Enterprise | Franchisee Found'
                    emptyTable: `
                        <div class="technoPendingFoundPosition">
                            <div class="d-flex justify-content-center">
                                <img src="../assets/images/technoEnterprise/registerTEBadgeIcon.png" alt="" class="registerTEBadgeIcon">
                            </div>
                            <p class="mb-1 fs-4 fw-bolder text-center" style="color: #0d0538;">
                                No Registered Techno Enterprise | Franchisee Found
                            </p>
                            <p class="mb-1 fs-6 text-center" style="color: #35239a;">
                                There are no approved and active TE | F in your network yet.
                            </p>
                        </div>
                    `
                }
            });


            function loadRegisteredTEList(){

                $.ajax({

                    url: 'models/techno_enterprise/ste_registered_te_list.php',

                    type: 'POST',

                    dataType: 'json',

                    data: {
                        start_date: window.startDate,
                        end_date: window.endDate
                    },

                    success: function(res){

                        // console.log(res);

                        teRegTable.clear();

                        if(res.status && res.data.length > 0){

                            teRegTable.rows.add(res.data);
                            teRegTable.on('draw.dt', function () {
                                $('#rowCount').val(
                                    teRegTable.rows({ search: 'applied' }).count()
                                );
                            });
                            //$('#rowCount').val(res.data.length);

                        }

                        teRegTable.draw();
                        teRegTable.columns.adjust().responsive.recalc();

                    },

                    error: function(xhr){

                        // console.log(xhr.responseText);

                        teRegTable.clear().draw();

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
                loadTechnoEnterpriseData();
                loadPendingTEList();
                loadRegisteredTEList();

            });
            $('#exportte').on('click', function(){
                window.location.href =
                'models/common/download_registered_list.php?' +
                'type=te' +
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