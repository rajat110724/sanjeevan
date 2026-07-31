@include('header')

<style>
    #cover-spin {
    position:fixed;
    width:100%;
    left:0;right:0;top:0;bottom:0;
    background-color: rgba(255,255,255,0.7);
    z-index:9999;
    display:none;
}

@-webkit-keyframes spin {
	from {-webkit-transform:rotate(0deg);}
	to {-webkit-transform:rotate(360deg);}
}

@keyframes spin {
	from {transform:rotate(0deg);}
	to {transform:rotate(360deg);}
}

#cover-spin::after {
    content:'';
    display:block;
    position:absolute;
    left:48%;top:40%;
    width:40px;height:40px;
    border-style:solid;
    border-color:rgb(79, 175, 184);
    border-top-color:transparent;
    border-width: 4px;
    border-radius:50%;
    -webkit-animation: spin .8s linear infinite;
    animation: spin .8s linear infinite;
}

/* Queue report — scrollable icon tabs */
.queue-report-shell {
    border: 1px solid #c5e3e6;
    border-radius: 8px;
    background: #fff;
    box-shadow: 0 2px 10px rgba(79, 175, 184, 0.1);
    overflow: hidden;
    margin-bottom: 1rem;
}
.queue-report-tab-scroll {
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
    padding: 8px 10px;
    background: linear-gradient(135deg, #ffffff 0%, #f3fafb 100%);
    border-bottom: 1px solid #c5e3e6;
}
.queue-report-tab-scroll::-webkit-scrollbar {
    height: 6px;
}
.queue-report-tab-scroll::-webkit-scrollbar-thumb {
    background: rgba(79, 175, 184, 0.45);
    border-radius: 6px;
}
.queue-report-tab-scroll::-webkit-scrollbar-track {
    background: rgba(79, 175, 184, 0.08);
    border-radius: 6px;
}
.queue-report-nav-tabs {
    display: flex;
    flex-wrap: nowrap;
    align-items: center;
    gap: 6px;
    margin: 0;
    padding: 0;
    list-style: none;
    border-bottom: none;
    min-width: max-content;
}
.queue-report-nav-tabs .nav-item {
    margin: 0;
    flex: 0 0 auto;
}
.queue-report-tab-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 38px;
    padding: 7px 14px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.2;
    letter-spacing: 0.02em;
    white-space: nowrap;
    color: #416e6e;
    background: #fff;
    border: 1px solid #e3ecee;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    text-decoration: none;
}
.queue-report-tab-link:hover,
.queue-report-tab-link:focus {
    color: #4fafb8;
    background: rgba(79, 175, 184, 0.08);
    border-color: #b8dde2;
    text-decoration: none;
}
.queue-report-tab-link.active {
    color: #fff !important;
    background: #4fafb8 !important;
    border-color: #4fafb8 !important;
    box-shadow: 0 2px 6px rgba(79, 175, 184, 0.35);
}
.queue-report-tab-link i {
    font-size: 14px;
    line-height: 1;
    flex-shrink: 0;
    color: #4fafb8;
}
.queue-report-tab-link:hover i,
.queue-report-tab-link:focus i {
    color: #4fafb8;
}
.queue-report-tab-link.active i {
    color: #fff !important;
}
.queue-report-tab-content {
    padding: 0;
}
.queue-report-tab-content > .tab-pane > .card-body {
    padding: 1rem 1.25rem 1.25rem;
}
</style>

<div class="container-fluid flex-grow-1 container-p-y">
    <div class="queue-report-shell">
        <div class="queue-report-tab-scroll">
            <ul class="nav nav-tabs queue-report-nav-tabs">
                <li class="nav-item">
                    <a class="nav-link queue-report-tab-link active" data-toggle="tab" href="#tab5"><i class="fas fa-chart-pie"></i><span>All Summary Report</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link queue-report-tab-link" data-toggle="tab" href="#tab1"><i class="fas fa-users"></i><span>OPD Patient Report</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link queue-report-tab-link" data-toggle="tab" href="#tab6"><i class="fas fa-microscope"></i><span>Investigation Receipt Report</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link queue-report-tab-link" data-toggle="tab" href="#tab3"><i class="fas fa-money-bill-wave"></i><span>Expenses Report</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link queue-report-tab-link" data-toggle="tab" href="#tab7"><i class="fas fa-file-invoice-dollar"></i><span>IPD Receipt Report</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link queue-report-tab-link" data-toggle="tab" href="#tab8"><i class="fas fa-hospital-alt"></i><span>IPD Madam Receipt Report</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link queue-report-tab-link" data-toggle="tab" href="#tab2"><i class="fas fa-file-alt"></i><span>OPD Summary Report</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link queue-report-tab-link" data-toggle="tab" href="#tab4"><i class="fas fa-chart-bar"></i><span>Expenses Summary Report</span></a>
                </li>
            </ul>
        </div>
        <div class="tab-content queue-report-tab-content">
            <div class="tab-pane fade" id="tab1">
                <div class="card-body">
                    <form id="validation-form22" method="post" enctype="multipart/form-data">
                        <div class="form-row">
                        <div class="form-group col-md-1">
                                <label class="form-label">Pay Mode </label>
                                <select class="form-control" style="width: 100%;margin-top: 3px !important;"
                                    data-allow-clear="true" name="PayMode" id="PayMode">
                                    <option value="all" selected="">All</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Coupon">Coupon</option>
                                    <option value="Mobile Payment">Mobile Payment</option>
                                </select>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group col-md-1">
                                <label class="form-label">Pt Type </label>
                                <select class="form-control" style="width: 100%;margin-top: 3px !important;"
                                    data-allow-clear="true" name="PatientType" id="PatientType">
                                    <option value="all" selected="">All</option>
                                    <option value="New">New</option>
                                    <option value="Old">Old</option>
                                   
                                </select>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="form-label">Consultant </label>
                                <select class="form-control" style="width: 100%;margin-top: 3px !important;"
                                    data-allow-clear="true" name="Consultant" id="ConsultantId">
                                    <option value="all" selected="">All</option>
                                    @foreach($consultantList as $result)
                                    <option value="{{$result->id}}">{{$result->Name}}</option>
                                    @endforeach
                                </select>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="form-label">Optometrist </label>
                                <select class="form-control" style="width: 100%;margin-top: 3px !important;"
                                    data-allow-clear="true" name="ConfirmOpto" id="ConfirmOpto">
                                    <option value="all" selected="">All</option>
                                    @foreach($optoList as $result)
                                    <option value="{{$result->id}}">{{$result->Name}}</option>
                                    @endforeach
                                </select>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="form-label">From Date </label>
                                <input type="date" name="FromDate" id="FromDate" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="form-label">To Date</label>
                                <input type="date" name="ToDate" id="ToDate" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>

                            <input type="hidden" name="Search" value="Search">
                            <div class="form-group col-md-2" style="padding-top:20px;">
                                <button type="button" id="filter" class="btn btn-primary btn-finish">Search</button>
                            </div>
                        </div>

                    </form>

                    <div class="card">
                        <div class="card-body">


                            <div class="table-responsive" id="custresult">


                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="tab2">
                <div class="card-body">
                    <form id="validation-form33" method="post" enctype="multipart/form-data">
                        <div class="form-row">

                            <div class="form-group col-md-2">
                                <label class="form-label">From Date </label>
                                <input type="date" name="FromDate2" id="FromDate2" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="form-label">To Date</label>
                                <input type="date" name="ToDate2" id="ToDate2" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>

                            <input type="hidden" name="Search" value="Search">
                            <div class="form-group col-md-2" style="padding-top:20px;">
                                <button type="button" id="filter2" class="btn btn-primary btn-finish">Search</button>
                            </div>
                        </div>

                    </form>

                    <div class="card">
                        <div class="card-body">


                            <div class="table-responsive" id="custresult2">


                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="tab3">
                <div class="card-body">
                    <form id="validation-form44" method="post" enctype="multipart/form-data">
                        <div class="form-row">

                            <div class="form-group col-md-2">
                                <label class="form-label">From Date </label>
                                <input type="date" name="FromDate3" id="FromDate3" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="form-label">To Date</label>
                                <input type="date" name="ToDate3" id="ToDate3" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>

                            <input type="hidden" name="Search" value="Search">
                            <div class="form-group col-md-2" style="padding-top:20px;">
                                <button type="button" id="filter3" class="btn btn-primary btn-finish">Search</button>
                            </div>
                        </div>

                    </form>

                    <div class="card">
                        <div class="card-body">


                            <div class="table-responsive" id="custresult3">


                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="tab4">
                <div class="card-body">
                    <form id="validation-form55" method="post" enctype="multipart/form-data">
                        <div class="form-row">

                            <div class="form-group col-md-2">
                                <label class="form-label">From Date </label>
                                <input type="date" name="FromDate4" id="FromDate4" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="form-label">To Date</label>
                                <input type="date" name="ToDate4" id="ToDate4" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>

                            <input type="hidden" name="Search" value="Search">
                            <div class="form-group col-md-2" style="padding-top:20px;">
                                <button type="button" id="filter4" class="btn btn-primary btn-finish">Search</button>
                            </div>
                        </div>

                    </form>

                    <div class="card">
                        <div class="card-body">


                            <div class="table-responsive" id="custresult4">


                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade show active" id="tab5">
                <div class="card-body">
                    <form id="validation-form66" method="post" enctype="multipart/form-data">
                        <div class="form-row">

                            <div class="form-group col-md-2">
                                <label class="form-label">From Date </label>
                                <input type="date" name="FromDate5" id="FromDate5" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="form-label">To Date</label>
                                <input type="date" name="ToDate5" id="ToDate5" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>

                            <input type="hidden" name="Search" value="Search">
                            <div class="form-group col-md-2" style="padding-top:20px;">
                                <button type="button" id="filter5" class="btn btn-primary btn-finish">Search</button>
                            </div>
                        </div>

                    </form>

                    <div class="card">
                        <div class="card-body">

                            <div class="row">
                                <div class="col-lg-5">
                                    <div class="table-responsive" id="custresult5">

                                    </div>
                                </div>
                                <div class="col-lg-7">
                                    <div class="table-responsive" id="custresult6">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="tab-pane fade" id="tab6">
                <div class="card-body">
                    <form id="validation-form66" method="post" enctype="multipart/form-data">
                        <div class="form-row">
                        <div class="form-group col-md-2">
                                <label class="form-label">Pay Mode </label>
                                <select class="form-control" style="width: 100%;margin-top: 3px !important;"
                                    data-allow-clear="true" name="PayMode6" id="PayMode6">
                                    <option value="all" selected="">All</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Mobile Payment">Mobile Payment</option>
                                </select>
                                <div class="clearfix"></div>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="form-label">From Date </label>
                                <input type="date" name="FromDate6" id="FromDate6" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="form-label">To Date</label>
                                <input type="date" name="ToDate6" id="ToDate6" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>

                            <input type="hidden" name="Search" value="Search">
                            <div class="form-group col-md-2" style="padding-top:20px;">
                                <button type="button" id="filter6" class="btn btn-primary btn-finish">Search</button>
                            </div>
                        </div>

                    </form>

                    <div class="card">
                        <div class="card-body">


                            <div class="table-responsive" id="custresult7">


                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="tab-pane fade" id="tab7">
                <div class="card-body">
                    <form id="validation-form44" method="post" enctype="multipart/form-data">
                        <div class="form-row">

                        <div class="form-group col-md-2">
                                <label class="form-label">Pay Mode </label>
                                <select class="form-control" style="width: 100%;margin-top: 3px !important;"
                                    data-allow-clear="true" name="PayMode7" id="PayMode7">
                                    <option value="all" selected="">All</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Cheque">Cheque</option>
                                    <option value="Mobile Payment">Mobile Payment</option>
                                </select>
                                <div class="clearfix"></div>
                            </div>

                            <div class="form-group col-md-2">
                                <label class="form-label">From Date </label>
                                <input type="date" name="FromDate7" id="FromDate7" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="form-label">To Date</label>
                                <input type="date" name="ToDate7" id="ToDate7" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>

                            <input type="hidden" name="Search" value="Search">
                            <div class="form-group col-md-2" style="padding-top:20px;">
                                <button type="button" id="filter7" class="btn btn-primary btn-finish">Search</button>
                            </div>
                        </div>

                    </form>

                    <div class="card">
                        <div class="card-body">


                            <div class="table-responsive" id="custresult8">


                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="tab-pane fade" id="tab8">
                <div class="card-body">
                    <form id="validation-form44" method="post" enctype="multipart/form-data">
                        <div class="form-row">

                        <div class="form-group col-md-2">
                                <label class="form-label">Pay Mode </label>
                                <select class="form-control" style="width: 100%;margin-top: 3px !important;"
                                    data-allow-clear="true" name="PayMode8" id="PayMode8">
                                    <option value="all" selected="">All</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Cheque">Cheque</option>
                                    <option value="Mobile Payment">Mobile Payment</option>
                                </select>
                                <div class="clearfix"></div>
                            </div>

                            <div class="form-group col-md-2">
                                <label class="form-label">From Date </label>
                                <input type="date" name="FromDate8" id="FromDate8" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="form-label">To Date</label>
                                <input type="date" name="ToDate8" id="ToDate8" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>

                            <input type="hidden" name="Search" value="Search">
                            <div class="form-group col-md-2" style="padding-top:20px;">
                                <button type="button" id="filter8" class="btn btn-primary btn-finish">Search</button>
                            </div>
                        </div>

                    </form>

                    <div class="card">
                        <div class="card-body">


                            <div class="table-responsive" id="custresult9">


                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div id="cover-spin"></div>

    <input type="hidden" value="Mobile" id="PrevVal">
<input type="hidden" value="{{date('Y-m-d')}}" id="CurrDate">
<input type="hidden" id="canEditOpdQueueFees" value="{{ !empty($canEditOpdQueueFees) && $canEditOpdQueueFees ? '1' : '0' }}">

</div>

@include('footerscript')
@include('excelscript')
<script>
$(document).ready(function() {
    opdExpenseReport('Cash');
var FromDate = $('#CurrDate').val();
var ToDate = $('#CurrDate').val();
    queueList5(FromDate, ToDate);
    $('#filter').click(function() {
        var FromDate = $('#FromDate').val();
        var ToDate = $('#ToDate').val();
        var Consultant = $('#ConsultantId').val();
        var PayMode = $('#PayMode').val();
        var ConfirmOpto = $('#ConfirmOpto').val();
        var PatientType = $('#PatientType').val();
        if (FromDate != '' && ToDate != '') {
            //$('.yajra-datatable').DataTable().destroy();
            //load_data(FromDate, ToDate);
            $('#cover-spin').show(0);
            queueList(FromDate, ToDate, Consultant,PayMode,ConfirmOpto,PatientType);
        } else {
            alert('Both Date is required');
        }
    });

    $('#refresh').click(function() {
        $('#FromDate').val('');
        $('#ToDate').val('');
        $('#ConsultantId').val('all').attr("selected", true);
        $('#PayMode').val('all').attr("selected", true);
        $('#ConfirmOpto').val('all').attr("selected", true);
        $('#PatientType').val('all').attr("selected", true);
        //$('.yajra-datatable').DataTable().destroy();
        //load_data();
        queueList();
    });

    function queueList(FromDate = '', ToDate = '', Consultant = 'all', PayMode = 'all', ConfirmOpto = 'all', PatientType = 'all') {
        $.ajax({
            url: "{{ url('viewDailyQueueReport') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                FromDate: FromDate,
                ToDate: ToDate,
                Consultant: Consultant,
                PayMode: PayMode,
                ConfirmOpto: ConfirmOpto,
                PatientType:PatientType
            },
            success: function(data) {
                //console.log(data);
                $('#custresult').html(data);
                $('#cover-spin').hide(0);
            }
        });
    }



    $('#filter2').click(function() {
        var FromDate = $('#FromDate2').val();
        var ToDate = $('#ToDate2').val();
        if (FromDate != '' && ToDate != '') {
            $('#cover-spin').show(0);
            queueList2(FromDate, ToDate);
        } else {
            alert('Both Date is required');
        }
    });

    $('#refresh2').click(function() {
        $('#FromDate2').val('');
        $('#ToDate2').val('');
        queueList2();
    });

    function queueList2(FromDate = '', ToDate = '') {
        $.ajax({
            url: "{{ url('viewQueueSummaryReport') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                FromDate: FromDate,
                ToDate: ToDate
            },
            success: function(data) {

                $('#custresult2').html(data);
                $('#cover-spin').hide(0);
            }
        });
    }


    $('#filter3').click(function() {
        var FromDate = $('#FromDate3').val();
        var ToDate = $('#ToDate3').val();
        if (FromDate != '' && ToDate != '') {
            $('#cover-spin').show(0);
            queueList3(FromDate, ToDate);
        } else {
            alert('Both Date is required');
        }
    });

    $('#refresh3').click(function() {
        $('#FromDate3').val('');
        $('#ToDate3').val('');
        queueList3();
    });

    function queueList3(FromDate = '', ToDate = '') {
        $.ajax({
            url: "{{ url('viewExpensesReport') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                FromDate: FromDate,
                ToDate: ToDate
            },
            success: function(data) {
                //console.log(data);
                $('#custresult3').html(data);
                $('#cover-spin').hide(0);
            }
        });
    }

    $('#filter4').click(function() {
        var FromDate = $('#FromDate4').val();
        var ToDate = $('#ToDate4').val();
        if (FromDate != '' && ToDate != '') {
            $('#cover-spin').show(0);
            queueList4(FromDate, ToDate);
        } else {
            alert('Both Date is required');
        }
    });

    $('#refresh4').click(function() {
        $('#FromDate4').val('');
        $('#ToDate4').val('');
        queueList4();
    });

    function queueList4(FromDate = '', ToDate = '') {
        $.ajax({
            url: "{{ url('viewExpensesSummaryReport') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                FromDate: FromDate,
                ToDate: ToDate
            },
            success: function(data) {
                //console.log(data);
                $('#custresult4').html(data);
                $('#cover-spin').hide(0);
            }
        });
    }

    $('#filter5').click(function() {
        var FromDate = $('#FromDate5').val();
        var ToDate = $('#ToDate5').val();
        if (FromDate != '' && ToDate != '') {
            $('#cover-spin').show(0);
            queueList5(FromDate, ToDate);
            opdExpenseReport('Cash');
        } else {
            alert('Both Date is required');
        }
    });

    $('#refresh5').click(function() {
        $('#FromDate5').val('');
        $('#ToDate5').val('');
        queueList5();
    });

    function queueList5(FromDate = '', ToDate = '') {
        $.ajax({
            url: "{{ url('allSummaryReport') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                FromDate: FromDate,
                ToDate: ToDate
            },
            success: function(data) {
                //console.log(data);
                $('#custresult5').html(data);
                $('#cover-spin').hide(0);
            }
        });
    }
});

function opdReport(val) {

    var PrevVal = $('#PrevVal').val();
    $('#' + PrevVal).css("background-color", "white");

    var FromDate = $('#FromDate5').val();
    var ToDate = $('#ToDate5').val();
    $.ajax({
        url: "{{ url('opdReport') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            FromDate: FromDate,
            ToDate: ToDate,
            val: val
        },
        success: function(data) {
            //console.log(data);
            $('#PrevVal').val(val);
            $('#' + val).css("background-color", "antiquewhite");
            $('#custresult6').html(data);
            $('#cover-spin').hide(0);
        }
    });
}

function opdReceiptReport(val) {
    var FromDate = $('#FromDate5').val();
    var ToDate = $('#ToDate5').val();
    var PrevVal = $('#PrevVal').val();
    $('#' + PrevVal).css("background-color", "white");
    $.ajax({
        url: "{{ url('opdReceiptReport') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            FromDate: FromDate,
            ToDate: ToDate,
            val:val
        },
        success: function(data) {
            //console.log(data);
            $('#PrevVal').val('Receipt');
            $('#Receipt' + val).css("background-color", "antiquewhite");
            $('#custresult6').html(data);
            $('#cover-spin').hide(0);
        }
    });
}

function opdExpenseReport(val) {
    var FromDate = $('#FromDate5').val();
    var ToDate = $('#ToDate5').val();
    var PrevVal = $('#PrevVal').val();
    $('#' + PrevVal).css("background-color", "white");
    $.ajax({
        url: "{{ url('opdExpenseReport') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            FromDate: FromDate,
            ToDate: ToDate,
            val:val
        },
        success: function(data) {
            //console.log(data);
            $('#PrevVal').val('Expense');
            $('#Expense' + val).css("background-color", "antiquewhite");
            $('#custresult6').html(data);
            $('#cover-spin').hide(0);
        }
    });
}


$('#filter6').click(function() {
        var FromDate = $('#FromDate6').val();
        var ToDate = $('#ToDate6').val();
        var PayMode = $('#PayMode6').val();
        if (FromDate != '' && ToDate != '') {
            $('#cover-spin').show(0);
            queueList6(FromDate, ToDate,PayMode);
        } else {
            alert('Both Date is required');
        }
    });

    $('#refresh6').click(function() {
        $('#FromDate6').val('');
        $('#ToDate6').val('');
        $('#PayMode6').val('');
        queueList6();
    });

    function queueList6(FromDate = '', ToDate = '', PayMode = 'all') {
        $.ajax({
            url: "{{ url('viewReceiptReport') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                FromDate: FromDate,
                ToDate: ToDate,
                PayMode:PayMode
            },
            success: function(data) {
                //console.log(data);
                $('#custresult7').html(data);
                $('#cover-spin').hide(0);
            }
        });
    }




    $('#filter7').click(function() {
        var FromDate = $('#FromDate7').val();
        var ToDate = $('#ToDate7').val();
        var PayMode = $('#PayMode7').val();
        if (FromDate != '' && ToDate != '') {
            $('#cover-spin').show(0);
            queueList7(FromDate, ToDate,PayMode);
        } else {
            alert('Both Date is required');
        }
    });

    $('#refresh7').click(function() {
        $('#FromDate7').val('');
        $('#ToDate7').val('');
        $('#PayMode7').val('');
        queueList7();
    });

    function queueList7(FromDate = '', ToDate = '', PayMode = 'all') {
        $.ajax({
            url: "{{ url('viewIpd_ReceiptReport') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                FromDate: FromDate,
                ToDate: ToDate,
                PayMode:PayMode
            },
            success: function(data) {
                //console.log(data);
                $('#custresult8').html(data);
                $('#cover-spin').hide(0);
            }
        });
    }

    $('#filter8').click(function() {
        var FromDate = $('#FromDate8').val();
        var ToDate = $('#ToDate8').val();
        var PayMode = $('#PayMode8').val();
        if (FromDate != '' && ToDate != '') {
            $('#cover-spin').show(0);
            queueList8(FromDate, ToDate,PayMode);
        } else {
            alert('Both Date is required');
        }
    });

    $('#refresh8').click(function() {
        $('#FromDate8').val('');
        $('#ToDate8').val('')
        $('#PayMode7').val('');
        queueList8();
    });

    function queueList8(FromDate = '', ToDate = '', PayMode = 'all') {
        $.ajax({
            url: "{{ url('viewIpd_Madam_ReceiptReport') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                FromDate: FromDate,
                ToDate: ToDate,
                PayMode:PayMode
            },
            success: function(data) {
                //console.log(data);
                $('#custresult9').html(data);
                $('#cover-spin').hide(0);
            }
        });
    }

    function formatInrNumber(n) {
        var s = Number(n).toFixed(2).split('.');
        s[0] = s[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        return s.join('.');
    }

    if ($('#canEditOpdQueueFees').val() === '1') {
        $(document).on('click', '#custresult td.queue-fee-editable', function (e) {
            if ($(e.target).is('input')) {
                return;
            }
            var $td = $(this);
            if ($td.find('input.queue-fee-input').length) {
                return;
            }
            var $span = $td.find('span.queue-fee-val');
            if (!$span.length) {
                return;
            }
            var oldAmt = parseFloat($td.attr('data-amount'));
            if (isNaN(oldAmt)) {
                oldAmt = 0;
            }
            var $inp = $('<input type="number" class="form-control form-control-sm queue-fee-input" min="0" step="0.01" />');
            $inp.css({ maxWidth: '7rem', display: 'inline-block' });
            $inp.val(oldAmt);
            $span.replaceWith($inp);
            $inp.focus();
            $inp.select();

            function finishCancel() {
                $inp.replaceWith(
                    $('<span class="queue-fee-val" />').html('&#8377;' + formatInrNumber(oldAmt))
                );
            }

            $inp.on('blur', function () {
                if (!$td.find('input.queue-fee-input').length) {
                    return;
                }
                var v = $inp.val();
                var newAmt = parseFloat(v);
                if (v === '' || isNaN(newAmt) || newAmt < 0) {
                    finishCancel();
                    return;
                }
                newAmt = Math.round(newAmt * 100) / 100;
                var id = $td.attr('data-queue-id');
                if (!id) {
                    finishCancel();
                    return;
                }
                if (newAmt === oldAmt) {
                    $inp.replaceWith(
                        $('<span class="queue-fee-val" />').html('&#8377;' + formatInrNumber(oldAmt))
                    );
                    return;
                }
                $.ajax({
                    url: "{{ url('updateOpdQueueFee') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        amount: newAmt
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (!res || res.status != 1) {
                            var msg = (res && res.message) ? res.message : 'Update failed';
                            alert(msg);
                            finishCancel();
                            return;
                        }
                        var a = res.amount;
                        $td.attr('data-amount', a);
                        $td.find('input.queue-fee-input').replaceWith(
                            $('<span class="queue-fee-val" />').html('&#8377;' + formatInrNumber(a))
                        );
                        var $th = $('#opd-queue-fee-total');
                        if ($th.length) {
                            var totalTxt = $th.text().replace(/[^0-9.]/g, '');
                            var tot = parseFloat(totalTxt) || 0;
                            var nextTot = tot - oldAmt + a;
                            if (isNaN(nextTot)) {
                                nextTot = 0;
                            }
                            $th.html('&#8377;' + formatInrNumber(nextTot));
                        }
                    },
                    error: function (xhr) {
                        var msg = 'Update failed';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        } else if (xhr.responseText) {
                            try {
                                var j = JSON.parse(xhr.responseText);
                                if (j && j.message) { msg = j.message; }
                            } catch (err) { /* ignore */ }
                        }
                        alert(msg);
                        finishCancel();
                    }
                });
            });

            $inp.on('keydown', function (ev) {
                if (ev.key === 'Enter' || ev.keyCode === 13) {
                    ev.preventDefault();
                    $inp.trigger('blur');
                }
                if (ev.key === 'Escape' || ev.keyCode === 27) {
                    ev.preventDefault();
                    ev.stopPropagation();
                    if ($td.find('input.queue-fee-input').length) {
                        finishCancel();
                    }
                }
            });
        });
    }
</script>

