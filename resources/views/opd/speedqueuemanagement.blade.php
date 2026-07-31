@include('header')
@php
$UserId = Session::get('UserId');
@endphp
<style>
    a{
        color:black;
    }
    /* .table-bordered th, .table-bordered td {
    border: 1px solid rgb(24 28 33);
} */
.style2 {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 18px;
	color: #FFFFFF;
	font-weight: bold;
}
    </style>
<input type="hidden" id="NewMrdNo" value="{{$NewMrdNo}}">
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row">
        <!-- customar project  start -->
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">

                    
                        <div class="form-row">


                        <table width="100%" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="10%" height="55" rowspan="2" align="center" valign="top" onclick="refreshQueue()" style="cursor: pointer;"><img src="VLOGO2.jpg" width="75" height="86" /></td>
    <td align="left" valign="top"><table width="100%" height="10%" border="0" cellspacing="8" cellpadding="2">
      <tr>
        <td width="60%"> <div class="input-group">
                                <input type="text" id="TopMrdNo" class="form-control" placeholder="Type MRD, then Tab or Enter — or scan (Enter)">
                                <div class="input-group-append">
                                    <span class="input-group-text" style="padding-left: 20px;
    padding-right: 20px;cursor: pointer;" data-toggle="modal"
                                            data-target="#modal-ptlist"><i class="feather icon-search navbar-icon align-middle"></i></span>
                                </div>
                            </div></td>
        <td width="10%" align="center" valign="top" bgcolor="#4FAFB8" style="padding-top: 5px;"><a class="style2" data-toggle="modal"
                                            data-target="#modal-report" id="add_button" style="color:white;cursor: pointer;"> <i
                                                class="feather icon-plus"></i>New Patient </a></td>
                                                <td></td>
        <td width="10%" align="center" valign="top" bgcolor="#416E6E" style="padding-top: 5px;"><span class="style2" id="totalPatient">Total : &nbsp; {{$totalPatient}}</span></td>
        <td></td>
        <td width="10%" align="center" valign="top" bgcolor="#416E6E" style="padding-top: 5px;"><span class="style2" id="totalChecked">Check : &nbsp; {{$totalCheckPatient}}</span></td>
        <td></td>
        <td width="10%" align="center" valign="top" bgcolor="#416E6E" style="padding-top: 5px;"><span class="style2" id="totalUnchecked">Uncheck : &nbsp;{{$totalUncheckPatient}}</span></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td align="left" valign="top">&nbsp;</td>
  </tr>
</table>
                        

                            <!-- <div class="form-group">
                           
                                            <div class="input-group">
                                                <input type="text" id="TopMrdNo" oninput="getPatientVal()" class="form-control" placeholder="Mrd No">
                                                <span class="input-group-append">
                                                    <button class="btn btn-secondary" type="button" data-toggle="modal"
                                            data-target="#modal-ptlist">List</button>
                                                </span>
                                            </div>
                                        </div>

                            <div class="form-group col-md-6">
                                <div class="row" style="padding-left: 50px;">
                                    <div class="col-sm-5 text-left">
                                        <button class="btn btn-success btn-sm mb-3 btn-round" data-toggle="modal"
                                            data-target="#modal-report" id="add_button"><i
                                                class="feather icon-plus"></i> New
                                            Patient</button>

                                            <button class="btn btn-info btn-sm mb-3 btn-round" onclick="refreshQueue()"><i
                                                class="feather icon-refresh-cw"></i> Refresh</button>
                                    </div>


                                    <div class="col-sm-7 text-right">
                                        <a href="javascript:void(0)" class="badge badge-pill badge-danger"
                                            style="font-size:20px;" id="totalPatient">Tot :
                                            {{$totalPatient}}</a>
                                        <a href="javascript:void(0)" class="badge badge-pill badge-success"
                                            style="font-size:20px;" id="totalChecked">Chk : {{$totalCheckPatient}}</a>
                                        <a href="javascript:void(0)" class="badge badge-pill badge-info"
                                            style="font-size:20px;" id="totalUnchecked">Un
                                            Chk : {{$totalUncheckPatient}}</a>
                                    </div>
                                </div>

                            </div> -->
                        </div>
                        <form id="validation-form2" novalidate="novalidate" method="POST" enctype="multipart/form-data"
                        autocomplete="off" action="" name="myForm" onsubmit="return validation(this);">
                        <input type="hidden" name="action" value="SaveOldQueue">

                        @csrf
                        <div class="form-row">
                            <div class="form-group col-md-3 showoldfields" style="display:none;">
                                <label class="floating-label" for="Name">Mrd No <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="MRD_NO" name="MRD_NO" class="form-control" value="" readonly="">
                                <div class="clearfix"></div>
                            </div>

                            <div class="form-group col-md-3 showoldfields" style="display:none;">
                                <label class="floating-label" for="Name">Patient Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="PatientName" name="PatientName" class="form-control"
                                    placeholder="" readonly="">
                                <div class="clearfix"></div>
                            </div>
                          
                            <div class="form-group col-md-3 showoldfields" style="display:none;">
                                <label class="floating-label" for="Name">Age <span class="text-danger">*</span></label>
                                <input type="text" id="PatientAge" name="PatientAge" class="form-control" placeholder=""
                                    required>
                                <div class="clearfix"></div>
                            </div>

                            <div class="form-group col-md-3 showoldfields" style="display:none;">
                                <label class="floating-label" for="gender">Gender <span
                                        class="text-danger">*</span></label>
                                <select class="form-control" id="PatGender" name="PatGender" required>
                                    <option value="" disabled="" selected="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>


                            



                            <div class="form-group col-md-1 showoldfields" style="display:none;">
                                <label class="floating-label" for="Name">Fees <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rs.</span>
                                    </div>
                                    <input type="text" list="Feeslist" class="form-control" name="Fees" id="ConsFees"
                                        onKeyPress="return isNumberKey(event)" value="" required>
                                    <datalist id="Feeslist">

                                        <option value="400">
                                        <option value="150">
                                        <option value="600">
                                        <option value="0">

                                    </datalist>

                                    <div class="clearfix"></div>
                                </div>
                            </div>

                            <div class="form-group col-md-2 showoldfields" style="display:none;">
                                <label class="floating-label" for="gender">Type</label>
                                <select class="form-control" id="OpdType" name="OpdType">
                                   
                                    <option value="1" selected="">OPD</option>
                                    <option value="2">Appointment</option>
                                   
                                </select>
                            </div> 

                            <div class="form-group col-md-2 showoldfields" style="display:none;">
                                <label class="floating-label" for="gender">Payment Mode</label>
                                <select class="form-control" id="PayMode" name="PayMode">
                                    <!-- <option value="" disabled="" selected="">Select Payment Mode</option> -->
                                    <option value="Cash" selected="">Cash</option>
                                    <option value="Coupon">Coupon</option>
                                    <option value="Mobile Payment">Mobile Payment</option>
                                </select>
                            </div>

                            <div class="form-group col-md-3 showoldfields" style="display:none;">
                                <label class="floating-label" for="Name">Address <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="PatientAddress" name="PatientAddress" class="form-control"
                                    placeholder="">
                                <div class="clearfix"></div>
                            </div>
                            

                            <div class="form-group col-md-4 showoldfields" style="display:none;padding-top:20px;">
                                <button type="submit" id="submit2" class="btn btn-primary btn-finish">Add In
                                    Queue</button>
                                <button type="button" id="prevsumbtn" class="btn btn-success btn-finish"
                                    onclick="viewOpdDetails()">View Prev Summary</button>
                            </div>
                        </div>
                        <input type="hidden" id="visitno">
                    </form>
                    <hr>


                    <input type="hidden" id="CurrDate" value="{{date('Y-m-d')}}">
                    <button type="button" class="btn btn-secondary" id="please_wait" disabled style="text-align: center;display:none;"><span class="spinner-border spinner-border-sm" role="status"></span> &nbsp;Please Wait</button>
                    <div class="table-responsive" id="custresult">



                    </div>
                </div>
            </div>
        </div>
        <!-- customar project  end -->
    </div>
</div>

@include('opd/incnewpatient')
@include('opd/incqueuepatient')
@include('opd/incoldpatientlistmodal')
@include('footerscript')
@include('opd.partials.dilation-queue-assets')
<script type="text/javascript">
function mapCashlessSelectValue(raw) {
    var c = raw === undefined || raw === null ? '' : String(raw).trim();
    if (c === 'Cashless' || c === 'Yes' || c.toLowerCase() === 'cashless') {
        return 'Cashless';
    }
    if (c === 'Routine' || c === 'No' || c.toLowerCase() === 'routine') {
        return 'Routine';
    }
    return 'Routine';
}

function initOpdQueueDilationTable() {
    var $t = $('#custresult').find('table#example');
    if (!$t.length) {
        return;
    }
    if (typeof $.fn.dataTable !== 'undefined' && $.fn.dataTable.isDataTable($t)) {
        $t.DataTable().destroy();
    }
    $t.DataTable({
        responsive: true,
        pageLength: 50,
        order: [[12, 'asc']],
        drawCallback: function() {
            if (window.tickDilationQueueTimers) { window.tickDilationQueueTimers(); }
        }
    });
    if (window.tickDilationQueueTimers) { window.tickDilationQueueTimers(); }
}
    function stickerPrint(MrdNo) {
        setTimeout(function() {
        window.open(
            '/{{projectUrl()}}stickerPrint/' + MrdNo, 'stickerPrint',
            'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=800, height=800'
        );
    }, 1);
    }
function goWhatsApp(Phone) {
    setTimeout(function() {
        window.open(
            'https://api.whatsapp.com/send?phone=+91' + Phone + '&text=Hi', 'whatsapp',
            'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=1500, height=1000'
        );
    }, 1);
}

function viewOpdDetails() {
    var mrdno = $('#MRD_NO').val();
    var visitno = $('#visitno').val();
    setTimeout(function() {
        window.open(
            '/{{projectUrl()}}opdDetailPrint/' + mrdno + '/' + visitno, 'popUpWindow3',
            'height=1000,width=1000,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
        );
    }, 1);
}

var patientListTimer = null;
var patientListXhr = null;

function showPatientListLoader(show) {
    if (show) {
        $('#patientlist-loader').addClass('is-visible');
    } else {
        $('#patientlist-loader').removeClass('is-visible');
    }
}

function getPatientListHint(message) {
    return '<div class="patientlist-hint">' + message + '</div>';
}

function getPatientList() {
    var Patient_Name = $.trim($('#Patient_Name').val() || '');

    if (patientListTimer) {
        clearTimeout(patientListTimer);
    }
    if (patientListXhr) {
        patientListXhr.abort();
        patientListXhr = null;
    }

    if (Patient_Name.length < 2) {
        showPatientListLoader(false);
        $('#patientlist').html(getPatientListHint('Type at least 2 characters to search patients.'));
        return;
    }

    showPatientListLoader(true);

    patientListTimer = setTimeout(function() {
        patientListXhr = $.ajax({
            url: "{{ url('getPatientList') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                Patient_Name: Patient_Name
            },
            success: function(data) {
                $('#patientlist').html(data);
            },
            error: function(xhr) {
                if (xhr.statusText === 'abort') {
                    return;
                }
                $('#patientlist').html(getPatientListHint('Unable to load patients. Please try again.'));
            },
            complete: function() {
                showPatientListLoader(false);
                patientListXhr = null;
            }
        });
    }, 300);
}

$(document).on('input', '#Patient_Name', function() {
    getPatientList();
});

$('#modal-ptlist').on('hidden.bs.modal', function() {
    if (patientListTimer) {
        clearTimeout(patientListTimer);
        patientListTimer = null;
    }
    if (patientListXhr) {
        patientListXhr.abort();
        patientListXhr = null;
    }
    showPatientListLoader(false);
    $('#Patient_Name').val('');
    $('#patientlist').html(getPatientListHint('Type at least 2 characters to search patients.'));
});

function getLastVisit(mrdno) {
    $.ajax({
        url: "{{ url('getLastVisit') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            mrdno: mrdno
        },
        success: function(data) {
            $('#visitno').val(data);
        }
    });
}
$('body').click(function(e) {
    if (!$(e.target).closest('#showpatient').length) {
        $('#showpatient').html('');
    }
});

function dailyReport() {
    //$('#modal-daily-report').modal('show');
    var FromDate = $('#FromDate').val();
    var CurrDate = $('#CurrDate').val();
    if (FromDate == '') {
        var SearchDate = CurrDate;
    } else {
        var SearchDate = FromDate;
    }
    setTimeout(function() {
        window.open(
            '/{{projectUrl()}}dailyReport/' + SearchDate, 'name',
            'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=1500, height=1000'
        );
    }, 1);
}

function showOptoForm(mrdno, qid, indate) {
    //alert(indate);exit();
    //var visitdate = $('#CurrDate').val();
    var visitdate = indate;
    $.ajax({
        url: "{{ url('getMaxVisitNo') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            mrdno: mrdno,
            visitdate: visitdate,
            qid: qid
        },
        success: function(data) {
            //alert(data);exit();
            setTimeout(function() {
                window.open(
                    '/{{projectUrl()}}speedoptoform/' + mrdno + '/' + visitdate + '/' + data +
                    '?page=tab1', 'name',
                    'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=1500, height=1000'
                );
            }, 1);
        }
    });

}

function patientOut(id, mrdno, indate, ptname) {
    swal({
        title: "" + ptname + " - " + mrdno,
        text: "Are you sure you want to out this patient?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Patient Out",
        cancelButtonText: "No, cancel",
        closeOnConfirm: false,
        closeOnCancel: false
    }, function(isConfirm) {
        if (isConfirm) {
            $.ajax({
                url: "{{ url('patientOut') }}",
                method: "POST",
                data: {
                    _token: '{{csrf_token()}}',
                    id: id,
                    mrdno: mrdno,
                    indate: indate
                },
                beforeSend: function() {
                    $('.confirm').attr('disabled', 'disabled');
                    $('.confirm').text('Please Wait...');
                },
                success: function(data) {
                    var res = JSON.parse(data);
                    var Status = res.Status;
                    var totalPatient = res.totalPatient;
                    var totalCheckPatient = res.totalCheckPatient;
                    var totalUncheckPatient = res.totalUncheckPatient;

                    $('#totalPatient').html('Total :' + totalPatient);
                    $('#totalChecked').html('Checked :' + totalCheckPatient);
                    $('#totalUnchecked').html('Un Checked :' + totalUncheckPatient);
                    queueList();
                    swal("Patient Out!", "Successfully", "success");
                }
            });
        } else {
            swal("Cancelled", "Record is safe :)", "error");
        }
    });
}

function newPatientList() {
    $.ajax({
        url: "{{ url('newPatientDataList') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}'
        },
        success: function(data) {
            //console.log(data);
            $('#PatientId').html(data);
        }
    });
}

function getAge(val) {
    var dob = new Date(val);
    //calculate month difference from current date in time  
    var month_diff = Date.now() - dob.getTime();

    //convert the calculated difference in date format  
    var age_dt = new Date(month_diff);

    //extract year from date      
    var year = age_dt.getUTCFullYear();

    //now calculate the age of the user  
    var age = Math.abs(year - 1970);

    $('#Age').val(age);
    //alert(age);
}

function findCurrAge(mrdno) {
    $.ajax({
        url: "{{ url('findCurrAge') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            mrdno: mrdno
        },
        success: function(data) {
            console.log(data);
            $('#PatientAge').val(data);
        }
    });
}

function normalizeMrdBarcodeInputSpeed(raw) {
    if (raw === undefined || raw === null) {
        return '';
    }
    var s = String(raw).trim();
    s = s.replace(/\r\n|\r|\n/g, '');
    s = s.replace(/\t/g, '');
    s = s.replace(/[\x00-\x08\x0B\x0C\x0E-\x1F]/g, '');
    return s.trim();
}

function getPatientVal() {
    var val = normalizeMrdBarcodeInputSpeed($('#TopMrdNo').val());
    if (val !== $('#TopMrdNo').val()) {
        $('#TopMrdNo').val(val);
    }
    var requestVal = val;
    $('#showpatient').html('');
    if (val == '') {
        $('.showoldfields').hide();
        return;
    }
    $('.showoldfields').show();
    $.ajax({
        url: "{{ url('getPatientDetails') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            id: val
        },
        dataType: "json",
        success: function(data) {
            if (!data || data.MrdNo === undefined || data.MrdNo === null) {
                return;
            }
            if (normalizeMrdBarcodeInputSpeed($('#TopMrdNo').val()) !== requestVal) {
                return;
            }
            $('#MRD_NO').val(data.MrdNo);
            $('#PatientName').val(data.PatientName);
            $('#PatientAge').val(data.Age);
            $('#PatGender').val(data.Gender).attr("selected", "selected");
            $('#PatientAddress').val(data.Address);
            $('#PatientCity').val(data.City);
            getLastVisit(data.MrdNo);
        }
    });
}

function getPatientVal2(val) {
    //$('#SearchPatientName').val(val);
   // var val = $('#TopMrdNo').val();
    $('#showpatient').html('');
    //var val = this.value;
    if (val == '') {
        $('.showoldfields').hide();
    } else {
        $('.showoldfields').show();
    }
    $.ajax({
        url: "{{ url('getPatientDetails') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            id: val
        },
        dataType: "json",
        success: function(data) {
            //console.log(data);
            $('#MRD_NO').val(data.MrdNo);
            $('#PatientName').val(data.PatientName);
            $('#PatientAge').val(data.Age);
            $('#PatGender').val(data.Gender).attr("selected", "selected");
            $('#PatientAddress').val(data.Address);
            $('#PatientCity').val(data.City);
            getLastVisit(data.MrdNo);
            $('#modal-ptlist').modal("hide");
            $('#TopMrdNo').val('');
            //$('#PartStateId').html(data);
            //findCurrAge(data.MrdNo);
        }
    });
}

$(document).ready(function() {
    $(document).on('keydown', '#TopMrdNo', function(e) {
        if (e.which === 13 || e.keyCode === 13) {
            e.preventDefault();
            getPatientVal();
            return false;
        }
    });
    $(document).on('blur', '#TopMrdNo', function() {
        getPatientVal();
    });
    $(document).on('paste', '#TopMrdNo', function() {
        var el = this;
        setTimeout(function() {
            var v = normalizeMrdBarcodeInputSpeed($(el).val());
            $(el).val(v);
            getPatientVal();
        }, 0);
    });
    $(document).on("keyup", "#SearchPatientName", function(event) {
        var val = this.value;
        if (val == '') {
            $('#showpatient').html('');
            $('.showoldfields').hide();
        } else {
            $.ajax({
                url: "{{ url('patientList') }}",
                method: "POST",
                data: {
                    _token: '{{csrf_token()}}',
                    val: val
                },
                success: function(data) {
                    //console.log(data);
                    if (data == 0) {
                        $('#showpatient').html('');
                    } else {
                        $('#showpatient').html(data);
                    }

                }
            });
        }
    });

    $(document).on("change", "#ConsultantId", function(event) {
        var val = this.value;
        $.ajax({
            url: "{{ url('consultantDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                val: val
            },
            dataType: "json",
            success: function(data) {
                //console.log(data);
                $('#ConsFees').val(data.Fees);
            }
        });

    });

    $(document).on("change", "#Consultant", function(event) {
        var val = this.value;
        $.ajax({
            url: "{{ url('consultantDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                val: val
            },
            dataType: "json",
            success: function(data) {
                //console.log(data);
                $('#Fees').val(data.Fees);
            }
        });

    });

    $(document).on("click", ".update2", function(event) {
        event.preventDefault();
        event.stopPropagation();
        var id = $(this).attr("data-id");
        $.ajax({
            url: "{{ url('fetchQueuePatientDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                id: id
            },
            dataType: "json",
            success: function(data) {
                console.log(data);
                $('#id2').val(data.id);
                $('#Mrd_No2').val(data.MrdNo);
                $('#PatientName2').val(data.PatientName);
                $('#Gender2').val(data.Gender).attr("selected", true);

                $('#Age2').val(data.Age);

                $('#Consultant2').val(data.Consultant).attr("selected", true);
                $('#Fees2').val(data.Amount);
                $('#PayMode2').val(data.PayMode).attr("selected", true);
                var allowedLang2 = ['English', 'Marathi', 'Hindi'];
                var lang2 = (data.Language || '').toString().trim();
                $('#Language2').val(allowedLang2.indexOf(lang2) !== -1 ? lang2 : 'English');
                $('#Cashless2').val(mapCashlessSelectValue(data.Cashless));

                $('#action2').val('UpdateQueue');
                $('#submit4').text("Update");
                $('.insert_frm4').modal('show');
                $('.modal-title4').html(
                    "Update <span class='font-weight-light'>Patient</span>");

            }
        });
    });


    $(document).on("click", ".update", function(event) {
        event.preventDefault();
        event.stopPropagation();
        var id = $(this).attr("data-id");
        $.ajax({
            url: "{{ url('fetchPatientDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                id: id
            },
            dataType: "json",
            success: function(data) {
                console.log(data);
                $('#id').val(data.id);
                $('#MrdNo').val(data.MrdNo);
                $('#Suffix').val(data.Suffix).attr("selected", true);
                $('#Fname').val(data.Fname);
                $('#Mname').val(data.Mname);
                $('#Lname').val(data.Lname);
                $('#Gender').val(data.Gender).attr("selected", true);
                $('#Dob').val(data.Dob);
                $('#Age').val(data.Age);
                $('#AgeMonth').val(data.AgeMonth);
                $('#AgeDay').val(data.AgeDay);
                $('#Phone').val(data.Phone);
                $('#Phone2').val(data.Phone2);
                $('#Address').val(data.Address);
                $('#City').val(data.City).attr("selected", true);
                $('#State').val(data.State).attr("selected", true);
                $('#Consultant').val(data.Consultant).attr("selected", true);
                $('#Fees').val(data.Fees);
                $('#PayMode').val(data.PayMode).attr("selected", true);
                $('#RefBy').val(data.RefBy);
                var allowedLang = ['English', 'Marathi', 'Hindi'];
                var lang = (data.Language || '').toString().trim();
                $('#NewPtLanguage').val(allowedLang.indexOf(lang) !== -1 ? lang : 'English');
                $('#NewPtCashless').val(mapCashlessSelectValue(data.Cashless));

                $('#action').val('EditQueue');
                $('#submit').text("Update");
                $('.insert_frm').modal('show');
                $('.modal-title').html(
                    "Update <span class='font-weight-light'>Patient</span> <span style='padding-left: 10px;'><button class='btn btn-success btn-sm mb-3 btn-round' onclick='viewOpdQueue()'>view OPD Queue</button></span>"
                    );

            }
        });
    });

    $(document).on("click", ".delete", function(event) {
        event.preventDefault();
        var id = $(this).attr("data-id");
        var action = "delete";
        //alert(id);
        swal({
            title: "Are you sure?",
            text: "You will not be able to recover this Queue Record!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Yes, delete",
            cancelButtonText: "No, cancel",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: "{{ url('deletqueue') }}",
                    method: "POST",
                    data: {
                        _token: '{{csrf_token()}}',
                        id: id
                    },
                    beforeSend: function() {
                        $('.confirm').attr('disabled', 'disabled');
                        $('.confirm').text('Please Wait...');
                    },

                    success: function(data) {
                        var res = JSON.parse(data);
                        var Status = res.Status;
                        var totalPatient = res.totalPatient;
                        var totalCheckPatient = res.totalCheckPatient;
                        var totalUncheckPatient = res.totalUncheckPatient;
                        $('#totalPatient').html('Tot :' + totalPatient);
                        $('#totalChecked').html('Chk :' + totalCheckPatient);
                        $('#totalUnchecked').html('Un Chk :' +
                            totalUncheckPatient);
                        swal("Deleted!", "Record has been deleted.", "success");
                        //window.location.href = "/queuemanagement";
                        queueList();



                    }
                });

            } else {
                swal("Cancelled", "Record is safe :)", "error");
            }
        });


    });

    $(document).on("change", "#PatientId", function(event) {
        var val = this.value;
        getPatientVal(val);

    });

});

function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}

function success_toast() {
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
    $.growl.notice({
        title: 'Success',
        message: 'New User Added Successfully!',
        location: isRtl ? 'tl' : 'tr'
    });
}

function error_toast() {
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
    $.growl.error({
        title: 'Error',
        message: 'Patient Name Already Exists',
        location: isRtl ? 'tl' : 'tr'
    });
}
</script>

<script type="text/javascript">
$(document).ready(function() {

    //load_data();
    queueList();

    function load_data(FromDate = '', ToDate = '') {
        $('.yajra-datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('queue.listing') }}",
                data: {
                    FromDate: FromDate,
                    ToDate: ToDate
                }
            },
            columns: [

                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },

                {
                    data: 'MrdNo',
                    name: 'MrdNo'
                },
                {
                    data: 'PatientName',
                    name: 'PatientName'
                },
                {
                    data: 'Gender',
                    name: 'Gender'
                },
                {
                    data: 'PatientType',
                    name: 'PatientType'
                },
                {
                    data: 'Consultant_Name',
                    name: 'Consultant'
                },
                {
                    data: 'InTime',
                    name: 'InTime'
                },
                {
                    data: 'Age',
                    name: 'Age'
                },
                {
                    data: 'Amount',
                    name: 'Amount'
                },
                {
                    data: 'DT_RowIndex',
                    name: 'Rwno'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: true,
                    searchable: true
                },
            ]
        });
    }

    $('#filter').click(function() {
        var FromDate = $('#FromDate').val();
        var ToDate = $('#ToDate').val();
        if (FromDate != '') {
            //$('.yajra-datatable').DataTable().destroy();
            //load_data(FromDate, ToDate);
            queueList(FromDate, ToDate);
        } else {
            alert('Date is required');
        }
    });

    $('#refresh').click(function() {
        $('#FromDate').val('');
        $('#ToDate').val('');
        //$('.yajra-datatable').DataTable().destroy();
        //load_data();
        queueList();
    });


    $('#validation-form2').on('submit', function(e) {
        e.preventDefault();
        if ($('#validation-form2').valid()) {
            $.ajax({
                url: "{{ url('saveOldQueue') }}",
                method: "POST",
                data: new FormData(this),
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#submit2').attr('disabled', 'disabled');
                    $('#submit2').text('Please Wait...');
                },
                success: function(data) {
                    console.log(data);
                    var res = JSON.parse(data);
                    var Status = res.Status;
                    var totalPatient = res.totalPatient;
                    var totalCheckPatient = res.totalCheckPatient;
                    var totalUncheckPatient = res.totalUncheckPatient;
                    var NewMrdNo = res.NewMrdNo;

                    if (Status == 0) {
                        alert('Patient already in queue list. Please out patient first!');
                    } else {
                        $('#NewMrdNo').val(NewMrdNo);
                        $('#totalPatient').html('Tot :' + totalPatient);
                        $('#totalChecked').html('Chk :' + totalCheckPatient);
                        $('#totalUnchecked').html('Un Chk :' + totalUncheckPatient);
                        $('#PatientId').val('');
                        $('#PatGender').val('');
                        $('#showpatient').html('');
                        $('.showoldfields').hide();
                        //$('.yajra-datatable').DataTable().destroy();
                        //load_data();
                        queueList();
                    }
                    $('#submit2').attr('disabled', false);
                    $('#submit2').text('Add In Queue');
                }
            });
        }
    });

    $('#validation-form').on('submit', function(e) {
        e.preventDefault();
        var action = $('#action').val();
        if (action == 'SaveQueue') {
            var url = "{{ url('saveQueue') }}";
        } else {
            var url = "{{ url('EditQueue') }}";
        }

        if ($('#validation-form').valid()) {
            $.ajax({
                url: url,
                method: "POST",
                data: new FormData(this),
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#submit').attr('disabled', 'disabled');
                    $('#submit').text('Please Wait...');
                },
                success: function(data) {
                    //console.log(data);exit()
                    var res = JSON.parse(data);
                    var Status = res.Status;
                    var MrdNo = res.MrdNo;
                    if (Status == 1) {
                        var totalPatient = res.totalPatient;
                        var totalCheckPatient = res.totalCheckPatient;
                        var totalUncheckPatient = res.totalUncheckPatient;
                        var NewMrdNo = res.NewMrdNo;
                        $('#NewMrdNo').val(NewMrdNo);
                        $('#totalPatient').html('Tot :' + totalPatient);
                        $('#totalChecked').html('Chk :' + totalCheckPatient);
                        $('#totalUnchecked').html('Un Chk :' + totalUncheckPatient);
                        $('#PatientId').val('');
                        $('#PatGender').val('');
                        $('#showpatient').html('');
                        $('.showoldfields').hide();
                        $('#MrdNo').val('');
                        $('#id').val('');
                        $('#PageVal').val('');
                        $('#Suffix').val('').attr("selected", true);
                        $('#Fname').val('');
                        $('#Mname').val('');
                        $('#Lname').val('');
                        $('#Gender').val('').attr("selected", true);
                        $('#Dob').val('');
                        $('#Age').val('');
                        $('#Phone').val('');
                        $('#Phone2').val('');
                        $('#City').val('');
                        $('#State').val('');
                        $('#Address').val('');
                        $('#Consultant').val(19).attr("selected", true);
                        $('#Fees').val('');
                        $('#PayMode').val('').attr("selected", true);
                        $('#RefBy').val('');
                        $('#action').val('SaveQueue');

                        //$('.yajra-datatable').DataTable().destroy();
                        //load_data();
                        $('#modal-report').modal('hide');
                        queueList();
                        newPatientList();
                        if (action == 'SaveQueue') {
                        setTimeout(function() {
        window.open(
            '/{{projectUrl()}}stickerPrint/' + MrdNo, 'stickerPrint',
            'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=800, height=800'
        );
    }, 1);
}
                    } else {
                        error_toast();
                    }
                    $('#submit').attr('disabled', false);
                    $('#submit').text('Add');
                }
            });
        }
    });


    $('#add_button').click(function() {
        var NewMrdNo = $('#NewMrdNo').val();
        //$('.modal-title').html("Add <span class='font-weight-light'>Patient</span><button class='btn btn-success btn-sm mb-3 btn-round'>view OPD Queue</button>");
        $('#id').val('');
        $('#submit').text('Submit');
        $('#PatientId').val('');
        $('#PatGender').val('');
        $('#showpatient').html('');
        $('.showoldfields').hide();
        $('#MrdNo').val(NewMrdNo);
        $('#id').val('');
        $('#PageVal').val('');
        $('#Suffix').val('').attr("selected", true);
        $('#Fname').val('');
        $('#Mname').val('');
        $('#Lname').val('');
        $('#Gender').val('').attr("selected", true);
        $('#Dob').val('');
        $('#Age').val('');
        $('#Phone').val('');
        $('#Phone2').val('');
        $('#City').val('');
        $('#State').val('');
        $('#Address').val('');
        $('#Consultant').val(19).attr("selected", true);
        $('#Fees').val('');
        $('#PayMode').val('').attr("selected", true);
        $('#RefBy').val('');
        $('#action').val('SaveQueue');


    })

    $('#validation-form4').on('submit', function(e) {
        e.preventDefault();
        if ($('#validation-form4').valid()) {
            $.ajax({
                url: "{{ url('updateQueueDetails') }}",
                method: "POST",
                data: new FormData(this),
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#submit4').attr('disabled', 'disabled');
                    $('#submit4').text('Please Wait...');
                },
                success: function(data) {
                    //console.log(data);
                    var res = JSON.parse(data);
                    var Status = res.Status;
                    var totalPatient = res.totalPatient;
                    var totalCheckPatient = res.totalCheckPatient;
                    var totalUncheckPatient = res.totalUncheckPatient;

                    $('#totalPatient').html('Tot :' + totalPatient);
                    $('#totalChecked').html('Chk :' + totalCheckPatient);
                    $('#totalUnchecked').html('Un Chk :' + totalUncheckPatient);
                    $('#id2').val('');
                    $('#MrdNo2').val('');
                    $('#PatientName2').val('');
                    $('#Gender2').val('').attr("selected", true);

                    $('#Age2').val('');

                    $('#Consultant2').val('').attr("selected", true);
                    $('#Fees2').val('');
                    $('#PayMode2').val('').attr("selected", true);
                    $('#Language2').val('English');
                    $('#Cashless2').val('Routine');
                    $('#modal-report4').modal('hide');
                    queueList();

                    $('#submit4').attr('disabled', false);
                    $('#submit4').text('Update');
                }
            });
        }
    });

});

function queueList(FromDate = '', ToDate = '') {
    $.ajax({
        url: "{{ url('viewSpeedQueueList') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            FromDate: FromDate,
            ToDate: ToDate
        },
        beforeSend:function(){
     $('#please_wait').show();
    },
        success: function(data) {
            //console.log(data);
            $('#custresult').html(data);
            $('#please_wait').hide();
            initOpdQueueDilationTable();
        }
    });
}

function refreshQueue() {
    $.ajax({
        url: "{{ url('refreshQueue') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}'
        },
        success: function(data) {
            queueList();
            var res = JSON.parse(data);
            var Status = res.Status;
            var totalPatient = res.totalPatient;
            var totalCheckPatient = res.totalCheckPatient;
            var totalUncheckPatient = res.totalUncheckPatient;
            var NewMrdNo = res.NewMrdNo;
            $('#NewMrdNo').val(NewMrdNo);
            $('#totalPatient').html('Total : ' + totalPatient);
            $('#totalChecked').html('Check : ' + totalCheckPatient);
            $('#totalUnchecked').html('Un Check : ' + totalUncheckPatient);
        }
    });
}

function viewOpdQueue() {
    setTimeout(function() {
        window.open(
            '/{{projectUrl()}}viewOpdQueue', 'opdqueue',
            'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=1500, height=1000'
        );
    }, 1);

}
</script>