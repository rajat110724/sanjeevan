@php $page="all";
$UserType = Session::get('UserType');
@endphp
{{authUser()}}
<!DOCTYPE html>

<html lang="en" class="default-style {{ userGlobalInputStyleClass() }}">

<head>
    <title>{{projectTitle()}}</title>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('headerscript')
</head>

<body class="{{ userGlobalInputStyleClass() }}">
    <!-- [ Preloader ] Start -->
    <div class="page-loader">
        <div class="bg-primary"></div>
    </div>
    <!-- [ Preloader ] End -->

    <!-- [ Layout wrapper ] Start -->
    <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">
            <!-- [ Layout sidenav ] Start -->
            @section('topheader')

            <!-- [ Layout navbar ( Header ) ] End -->
            @show
            @section('header')
            <div class="sidenav bg-dark align-items-lg-center">
                <div id="layout-sidenav"
                    class=" container layout-sidenav-horizontal sidenav-horizontal flex-grow-0 bg-dark" style="max-width: 1200px;">

                    <!-- Links -->
                    <ul class="sidenav-inner">
                        <!-- Dashboards -->

                        <!-- Layouts -->
                        <li class="sidenav-divider mb-1"></li>
                        <li class="sidenav-header small font-weight-semibold">UI Components</li>



                        <!-- <li class="sidenav-item">
                            <a href="/{{projectUrl()}}dashboard" class="sidenav-link">
                                <div>Dashboard</div>

                            </a>
                        </li> -->
                        <li class="sidenav-item">
                            <a href="javascript:" class="sidenav-link sidenav-toggle">
                                <div>MASTER</div>
                            </a>
                            <ul class="sidenav-menu">
                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('usermaster','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>User Master</div>

                                    </a></li>


                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('treatmentmaster','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Disease Wise Treatment</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('drugs','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Drugs Master</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('packagemaster','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Package Master</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('procedure','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Procedure Master</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('surgerynotes','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Surgery Notes Master</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('pterygiummaster','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Pterygium Master</div>

                                    </a></li>




                            </ul>
                        </li>
                        <li class="sidenav-item">
                            <a href="javascript:void()"
                            onclick="openNewWindow('queuemanagement','1000', '1500', '100', '40', '100', '100')"   class="sidenav-link">
                                <div>Queue Management</div>

                            </a>
                        </li> 


                        <!-- <li class="sidenav-item"><a href="javascript:void()"
                                onclick="openNewWindow('opdAppointment','600', '1300', '20', '40', '20', '100')"
                                class="sidenav-link">
                                <div>Appointment</div>

                            </a></li> -->


                        <li class="sidenav-item"><a href="javascript:void()"
                                onclick="openNewWindow('OpdReceipt','600', '1300', '20', '40', '20', '100')"
                                class="sidenav-link">
                                <div>OPD Receipt</div>

                            </a></li>

                            <li class="sidenav-item">
                            <a href="javascript:" class="sidenav-link sidenav-toggle">
                                <!--  <i class="sidenav-icon feather icon-book"></i> -->
                                <div>IPD</div>
                            </a>
                            <ul class="sidenav-menu">
                               

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('addOtNotes','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>O.T. Notes</div>

                                    </a></li>

                                <!-- <li class="sidenav-item"><a href="/{{projectUrl()}}addOtNotesOther"
                                        class="sidenav-link">
                                        <div>O.T. Notes Other</div>

                                    </a></li> -->



                                <!-- <li class="sidenav-item"><a href="/{{projectUrl()}}tempBill" class="sidenav-link">
                                        <div>Bill</div>

                                    </a></li> -->

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('bill','600', '1200', '70', '50', '100', '100')"
                                        class="sidenav-link">
                                        <div>IPD Bill</div>

                                    </a></li>
                                 <li class="sidenav-item"><a href="/{{projectUrl()}}IpdReceipt" class="sidenav-link">
                                        <div>IPD Receipt</div>

                                    </a></li>

                                

                            </ul>
                        </li>

                       

                        

                        <li class="sidenav-item"><a href="javascript:void()"
                                onclick="openNewWindow('queueReport','600', '1200', '70', '50', '100', '100')"
                                class="sidenav-link">
                                <div>Daily Report</div>

                            </a></li>
                        @if($UserType != 'Optical')
                        

                        <li class="sidenav-item ">
                            <a href="javascript:" class="sidenav-link sidenav-toggle">
                                <div>Utility</div>
                            </a>
                            <ul class="sidenav-menu">




                      
<!-- 
                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('opdAppointment','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>OPD Appointment</div>

                                    </a></li> -->

                                

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('OpdExpense','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>OPD Expenses</div>

                                    </a></li>

                                <!-- <li class="sidenav-item"><a href="/{{projectUrl()}}counselling" class="sidenav-link"
                                        onclick="openCounselling()">
                                        <div>Counselling</div>

                                    </a></li> -->

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('patientPrevSummary','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Patient Summary</div>

                                    </a></li>


                            </ul>
                        </li>



                        

                        <li class="sidenav-item">
                            <a href="javascript:" class="sidenav-link sidenav-toggle">
                                <div>LENSE</div>
                            </a>
                            <ul class="sidenav-menu">

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('stockIn','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Stock In</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('stockOut','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Stock Out</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('lenseReport','600', '1300', '20', '50', '50', '100')"
                                        class="sidenav-link">
                                        <div>Lense Report</div>

                                    </a></li>



                            </ul>
                        </li>

                        <li class="sidenav-item"><a href="javascript:void()"
                                onclick="openNewWindow('OtScheduled','600', '1300', '20', '40', '20', '100')"
                                class="sidenav-link">
                                <div>O.T. Schedule</div>

                            </a></li>

                        <li class="sidenav-item"><a href="/{{projectUrl()}}OtList" class="sidenav-link">
                                <div>OT List</div>
                            </a></li>
                        @endif

                        @if($UserType == 'Optical' || $UserType == 'Consultant')
                        <!-- <li class="sidenav-item">
                            <a href="javascript:" class="sidenav-link sidenav-toggle">
                                <div>Optical</div>
                            </a>
                            <ul class="sidenav-menu">

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('itemMaster','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Item Master</div>

                                    </a></li>
                                <li class="sidenav-item"><a href="javascript:void(0)" class="sidenav-link"
                                        onclick="openSaleBill()">
                                        <div>Sale Bill</div>

                                    </a></li>
                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('makeOrder','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Make Order</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('opticalReceipt','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Receipt</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('opticalStockLedger','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Stock Ledger</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('opticalSaleLedger','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Sale Ledger</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('opticalCollectionReport','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Daily Collection Report</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('opticalOutstandingReport','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Outstanding Report</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('opticalSellReport','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Optical Sell Report</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('opticalSaleReport','600', '1300', '20', '40', '20', '100')"
                                        class="sidenav-link">
                                        <div>Sale Report</div>

                                    </a></li>


                            </ul>
                        </li> -->
                        @endif

                        @if($UserType != 'Optical')
                        <!-- <li class="sidenav-item">
                            <a href="javascript:" class="sidenav-link sidenav-toggle" data-toggle="tooltip" title="">
                                <div>REPORT</div>
                            </a>
                            <ul class="sidenav-menu">

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('queueReport','600', '1200', '70', '50', '100', '100')"
                                        class="sidenav-link">
                                        <div>OPD Patient Report</div>

                                    </a></li>

                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('ipdBillReport','600', '1200', '70', '50', '100', '100')"
                                        class="sidenav-link">
                                        <div>IPD Bill Report</div>

                                    </a></li>



                            </ul>
                        </li> -->

                        <!-- <li class="sidenav-item">
                            <a href="javascript:" class="sidenav-link sidenav-toggle">

                                <div>CERTIFICATE</div>
                            </a>
                            <ul class="sidenav-menu">
                                <li class="sidenav-item"><a href="javascript:void()"
                                        onclick="openNewWindow('medicalCertificate','600', '1200', '70', '50', '100', '100')"
                                        class="sidenav-link">
                                        <div>Medical Certificate</div>
                                    </a></li>

                            </ul>
                        </li> -->



                        <!-- <li class="sidenav-item">
                        <a href="javascript:" class="sidenav-link sidenav-toggle">
                           
                            <div>UTILITY</div>
                        </a>
                        <ul class="sidenav-menu">
                            <li class="sidenav-item"><a href="javascript:void(0)" class="sidenav-link">
                                    <div>Data Backup</div>
                                </a></li>
                       
                        </ul>
                    </li> -->
                        @endif
                        <li class="sidenav-item">
                            <a href="/{{projectUrl()}}logout" class="sidenav-link">
                                <div>Log Out</div>

                            </a>
                        </li>




                    </ul>
                </div>
            </div>

            
            @show
            <!-- [ Layout sidenav ] End -->
            <!-- [ Layout container ] Start -->
            <div class="layout-container">
                <!-- [ Layout navbar ( Header ) ] Start -->

                <!-- [ Layout content ] Start -->
                <div class="layout-content">

                    <!-- [ content ] Start -->

                    @section('content')
                    @show

                    <!-- [ content ] End -->
                    @section('footer')
                    <!-- [ Layout footer ] Start -->
                    <nav class="layout-footer footer footer-light">
                        <div
                            class="container-fluid d-flex flex-wrap justify-content-between text-center container-p-x pb-3">
                            <div class="pt-3">
                                <span class="float-md-right d-none d-lg-block">&copy; {{projectTitle()}} <i
                                        class="fas fa-heart text-danger mr-2"></i></span>
                            </div>

                        </div>
                    </nav>
                    <!-- [ Layout footer ] End -->
                    @show
                </div>
                <!-- [ Layout content ] Start -->
            </div>
            <!-- [ Layout container ] End -->
        </div>
        <!-- Overlay -->
        <div class="layout-overlay layout-sidenav-toggle"></div>
    </div>

    @include('footerscript')
    @section('scriptcontent')

    @show
    <script>
    function openNewWindow(val, height, width, left, top, right, bottom) {
        setTimeout(function() {
            window.open(
                '/{{projectUrl()}}' + val, val,
                'height=' + height + ',width=' + width + ',left=' + left + ',top=' + top + ',right=' +
                right + ',bottom=' + bottom +
                ',resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
            );
        }, 1);
    }
    </script>
</body>

</html>