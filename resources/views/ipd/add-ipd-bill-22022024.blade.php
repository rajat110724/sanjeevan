@include('header')
<div class="container-fluid flex-grow-1 container-p-y">
<style>
    .table th, .table td {
    padding: 5px;
    padding-left: 10px;
}
</style>
    <h4 class="font-weight-bold py-3 mb-0">Create IPD Bill</h4>

    <form id="validation-form" novalidate="novalidate" method="POST" enctype="multipart/form-data" autocomplete="off"
        action="">

        <input type="hidden" name="actionvalue" value="Save">
        <input type="hidden" name="saveid" value="">
        <input type="hidden" name="Roll" value="{{$roll}}">
        @csrf
        <div class="card mb-12 mb-4">
            <div class="card-body">
                <!-- <div class="row">
                    <div class="form-group col-md-6">
                        <label class="floating-label" for="Name">Search OT Note Patients <span
                                class="text-danger">*</span></label>
                        <input class="form-control" list="DataList2" id="CounId" name="CounId" autocomplete="off">
                        <datalist id="DataList2">
                            @foreach($counsellingList as $result)
                            <option value="{{$result->id}} / {{$result->PatientName}} - {{$result->MrdNo}}">
                                @endforeach
                        </datalist>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="floating-label" for="Name">Search Bill No <span
                                class="text-danger">*</span></label>
                        <input class="form-control" list="BillDataList" id="BillNo" autocomplete="off">
                        <datalist id="BillDataList">
                            @foreach($BillNoList as $result)
                            <option value="{{$result->BillNo}} / {{$result->PatientName}}">
                                @endforeach
                        </datalist>
                    </div>
                </div> -->

                <table class="table table-bordered table-striped mb-0">
                    <thead>

                        <tr>
                            <input type="hidden" id="BillId">
                            <th align="center" valign="top">Bill NO </th>
                            <th align="left" valign="top" style="width: 100px;"><input name="BillNo" id="Bill_No"
                                    type="text" class="form-control" placeholder="" value="{{$BillNo}}" readonly /></th>
                            <th align="center" valign="top">Bill Type </th>
                            <th align="left" valign="top">
                                <select class="form-control" name="BillType" id="BillType">
                                    <option value="General">General</option>
                                    <option value="Cashless">Cashless</option>
                                </select>
                            </th>
                            <th width="20" align="center" valign="top">Mrd.No </th>
                            <th width="150" align="center" valign="top" style="width: 100px;"><input type="text"
                                    class="form-control" placeholder="" value="" id="MrdNo" name="MrdNo" required>
                                <div class="clearfix"></div>
                            </th>
                            <!-- <th width="20" align="center" valign="top">IPD.No </th>
                                    <th width="50" align="center" valign="top"><input type="text" class="form-control"
                                            placeholder="" id="IpdNo" name="IpdNo" readonly>
                                        <div class="clearfix"></div>
                                    </th> -->
                            <th width="30" align="center" valign="top">Patient Name </th>
                            <th colspan="2" width="180" align="center" valign="top"><input type="text"
                                    class="form-control" placeholder="" required value="" name="PatientName" id="PatientName">
                                <div class="clearfix"></div>
                            </th>

                            <th width="50" align="center" valign="top">Age/Gender </th>
                            <th width="100" align="center" valign="top"><input type="text" class="form-control"
                                    placeholder="" id="AgeGender"  required value="" name="AgeGender">

                                <div class="clearfix"></div>
                            </th>

                        </tr>

                        <tr>

                            <th width="20" align="center" valign="top">Bill Date </th>
                            <th width="20" align="center" valign="top"><input type="date" name="BillDate" id="BillDate"
                                    class="form-control" value="{{date('Y-m-d')}}" required></th>

                            <th width="50" align="center" valign="top">Admission Date</th>
                            <th width="20" align="center" valign="top"><input type="date" name="AdmissionDate"
                                    id="AdmissionDate" class="form-control" value="{{date('Y-m-d')}}"></th>

                            <th width="50" align="center" valign="top">Operation Date</th>
                            <th width="50" align="center" valign="top"><input type="date" name="OperationDate"
                                    class="form-control" id="OperationDate" value="{{date('Y-m-d')}}" required></th>
                            <th width="30" align="center" valign="top">Discharge Date </th>
                            <th width="30" align="center" valign="top"><input type="date" id="DischargeDate"
                                    name="DischargeDate" class="form-control" value="{{date('Y-m-d')}}"></th>

                            <th width="30" align="center" valign="top">Consultant Name </th>
                            <th width="30" align="center" valign="top" colspan="2"><select class="form-control"
                                    name="Consultant" id="ConsultantId" required>
                                    <option value="" selected disabled>Search Consultant</option>
                                    @foreach($consultantList as $result)
                                    <option value="{{$result->id}}">{{$result->Name}}</option>
                                    @endforeach
                                </select></th>
                        </tr>

                        <tr>
                            <th>Diagnosis </th>
                            <th colspan="10"><input type="text" class="form-control" id="Diagnosis" placeholder=""
                                    name="Diagnosis" value=""></th>
                        </tr>

                    </thead>
                    <tbody>
                    </tbody>
                </table>

                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <input type="hidden" name="chargesaction" id="action" value="Save">
                        <input type="hidden" name="id" id="id" />
                        <tr>
                            <th>Package Name </th>
                            <th>
                                <select name="PackageName" id="PackageName"
                                                        class="form-control" onchange="getPackageDetails(this.value)">
<option value="" selected disabled>...</option>
                                                        @foreach($packagelist as $result)
                                                    <option value="{{$result->PackageName}}">{{$result->PackageName}}
                                                    </option>
                                                    @endforeach


</select>
                            <!-- <input type="text"  style="height: 33px;"
                                                        name="PackageName" list="package_list" id="PackageName"
                                                        class="form-control" placeholder="" value=""
                                                        oninput="getPackageDetails(document.getElementById('PackageName').value)">
                                                    <datalist id="package_list">
                                                    @foreach($packagelist as $result)
                                                    <option value="{{$result->PackageName}}">{{$result->PackageName}}
                                                    </option>
                                                    @endforeach
                                                    </datalist> -->
                            

                            </th>
                            <th>Package Amount </th>
                            <th><input type="text" class="form-control" id="PackageAmt" placeholder="" name="PackageAmt"
                                    onKeyPress="return isNumberKey(event)" required="" value="">
                            </th>
                           <th style="padding-top: 10px;">
                                <button class="btn btn-success btn-sm mb-3 btn-round" type="button" id="submit"
                                    onclick="calCharges()"><i class="feather icon-plus"></i>
                                    Calculate</button>
                            </th> 

                            <!-- <th>
                                Balance Amount</th>
                            <th><input type="text" class="form-control" id="BalanceAmt" name="BalanceAmt" placeholder=""
                                    onKeyPress="return isNumberKey(event)">
                            </th> -->
                        </tr>

                        <input type="hidden" class="form-control" placeholder="SubTotal" id="SubTotal" name="SubTotal"
                                    readonly>
                        <input type="hidden" class="form-control" placeholder="Discount" id="Discount" name="Discount" value="0">
                        <input type="hidden" class="form-control" placeholder="GrossAmt" id="GrossAmt" name="GrossAmt"
                                    readonly>
                        <input type="hidden" class="form-control" placeholder="PaidAmt" id="PaidAmt" name="PaidAmt" value="0">
                        
                        <tr>
                            <th colspan="10">
                            <div id="please_wait" class="password-tog-info" style="
    text-align: center;
    padding-top: 70px;display:none;">Please Wait... <img src="{{url('preload.gif')}}" style="width: 30px;height: 30px;"></div>
                                <div class="table-responsive" id="custresult">
                               
                                </div>
                            </th>
                        </tr>


                    </thead>

                </table>
                <br>
                <div class="col-sm-12">
                    <span style="color:red;display: none;" id="error_msg">Package Amount Not Matched
                        With Sub Total</span><br>
                    <button class="btn btn-primary" type="submit" id="submit_save">Submit</button>
                    <button class="btn btn-success" type="button" onclick="print()">Print</button>
                    <a href="/{{projectUrl()}}addIpdBill" class="btn btn-danger" type="button">Refresh</a>
                </div>

            </div>
        </div>







    </form>


</div>

@include('ipd/incbillchargesmodal')
@include('footerscript')
<script>
    function updateCharges(id,name){
        $('#Chargesid').val(id);
        $('#ChargesName').val(name);
        $('#modal-report656').modal("show");
    }

    function saveUpdateCharges(){
        var id =  $('#Chargesid').val();
        var name =  $('#ChargesName').val();
        var PackageName = $('#PackageName').val();
        $.ajax({
        url: "{{ url('saveUpdateCharges') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            id: id,
            name: name
        },
        success: function(data) {
            procedure_lists(PackageName);
            $('#modal-report656').modal("hide");
        }
    });

    }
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
        message: 'New Charges Added Successfully!',
        location: isRtl ? 'tl' : 'tr'
    });
}

function error_toast() {
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
    $.growl.error({
        title: 'Error',
        message: 'Charges Already Exists',
        location: isRtl ? 'tl' : 'tr'
    });
}

function updateBill() {
    var BillId = $('#BillId').val();
    var SubTotal = $('#SubTotal').val();
    var Discount = $('#Discount').val();
    var GrossAmt = $('#GrossAmt').val();
    var PaidAmt = $('#PaidAmt').val();
    var BalAmt = $('#BalAmt').val();
    var PayMode = $('#PayMode').val();
    var Narration = $('#Narration').val();
    var BillDate = $('#BillDate').val();
    var AdmissionDate = $('#AdmissionDate').val();
    var OperationDate = $('#OperationDate').val();
    var DischargeDate = $('#DischargeDate').val();
    var ConsultantId = $('#ConsultantId').val();
    var PatientName = $('#PatientName').val();
    var AgeGender = $('#AgeGender').val();
    $.ajax({
        url: "{{ url('updateIpdBill') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            BillId: BillId,
            SubTotal: SubTotal,
            Discount: Discount,
            GrossAmt: GrossAmt,
            PaidAmt: PaidAmt,
            BalAmt: BalAmt,
            PayMode: PayMode,
            Narration: Narration,
            BillDate: BillDate,
            AdmissionDate: AdmissionDate,
            OperationDate: OperationDate,
            DischargeDate: DischargeDate,
            ConsultantId: ConsultantId,
            PatientName: PatientName,
            AgeGender: AgeGender
        },
        success: function(data) {
            setTimeout(function() {
                window.open(
                    '/{{projectUrl()}}ipdBillPrint/' + BillId, 'popUpWindow3',
                    'height=1000,width=1000,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
                );
            }, 1);
        }
    });
}

function getAmount(days, rate) {
    var Amount = Number(days) * Number(rate);
    $('#Amount').val(Amount);
}

function calCharges(){
    var PackageName = $('#PackageName').val();
    var PackageAmt = $('#PackageAmt').val();
    $.ajax({
        url: "{{ url('getBillPackageDetails2') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            PackageName: PackageName,
            PackageAmt: PackageAmt
        },
        beforeSend:function(){
     $('#please_wait').show();
    },
        success: function(data) {
            $('#please_wait').hide();
            //alert(data);
            //console.log(data);exit();
            if (PackageName == 'Cashless') {

            } else {
                //$('#PackageAmt').val(PackageAmt);
            }
            //$('#BalanceAmt').val(data.BalanceAmt);
            calBalanceAmt(PackageName);
            totSumBills();
            procedure_lists(PackageName);
            
        }
    });
}
function getPackageDetails(val) {
    //alert(val);exit();
    var PackageAmt = $('#PackageAmt').val();
    $.ajax({
        url: "{{ url('getBillPackageDetails') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            PackageName: val,
            PackageAmt: PackageAmt
        },
        dataType: "json",
        success: function(data) {
            //alert(data);
            console.log(data);
            if (val == 'Cashless') {

            } else {
                $('#PackageAmt').val(data.PackageAmt);
            }
            //$('#BalanceAmt').val(data.BalanceAmt);
            procedure_lists(val);
            calBalanceAmt(val);
            totSumBills();
        }
    });
}

function calBalanceAmt(PackageName) {
    var PackageAmt = $('#PackageAmt').val();
    //alert(PackageName);
    $.ajax({
        url: "{{ url('calBillBalanceAmt') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            PackageName: PackageName,
            PackageAmt: PackageAmt
        },
        success: function(data) {
            //alert(data);
            //$('#BalanceAmt').val(data);
            if (data == 0) {
                $('#submit_save').attr('disabled', false);
                $('#error_msg').hide();
            } else {
                $('#submit_save').attr('disabled', false);
                $('#error_msg').hide();
            }
        }
    });
}

function totSumBills() {
    var Discount = $('#Discount').val();
    var GrossAmt = $('#GrossAmt').val();
    var PaidAmt = $('#PaidAmt').val();
    var BillNo = $('#Bill_No').val();
    $.ajax({
        url: "{{ url('totSumBills') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}'
        },
        success: function(data) {
            $('#SubTotal').val(data);
            netAmount(data, Discount, GrossAmt, PaidAmt);
            //balBillAmt();
        }
    });
}

function netAmount(SubTotal, Discount, GrossAmt, PaidAmt) {
    var GrossAmt = Number(SubTotal) - Number(Discount);
    $('#GrossAmt').val(GrossAmt);
    $('#PaidAmt').val(SubTotal);
    var BalAmt = Number(GrossAmt) - Number(PaidAmt);
    $('#BalAmt').val(BalAmt);
    //balBillAmt();

}

function procedure_lists(PackageName) {
    //alert(PackageName);
    $.ajax({
        url: "{{ url('billChargesView2') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            PackageName: PackageName
        },
        success: function(data) {
            //console.log(data);
            $('#custresult').html(data);
        }
    });
}

function saveBills() {
    var action = $('#action').val();
    var id = $('#id').val();
    var PackageName = $('#PackageName').val();
    var PackageAmt = $('#PackageAmt').val();
    var BalanceAmt = $('#BalanceAmt').val();
    var ChargesName = $('#ChargesName').val();
    var Amount = $('#Amount').val();
    var Days = $('#Days').val();
    var Rate = $('#Rate').val();
    var BillNo = $('#Bill_No').val();
    var MrdNo = $('#MrdNo').val();
    $.ajax({
        url: "{{ url('saveTempBills') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            action: action,
            id: id,
            PackageName: PackageName,
            PackageAmt: PackageAmt,
            BalanceAmt: BalanceAmt,
            ChargesName: ChargesName,
            Amount: Amount,
            Days: Days,
            Rate: Rate,
            BillNo: BillNo,
            MrdNo: MrdNo
        },
        beforeSend: function() {
            $('#submit').attr('disabled', 'disabled');
            $('#submit').text('Please Wait...');
        },
        success: function(data) {
            //console.log(data);exit();
            if (data == 1) {
                //$('#modal-report').modal('hide');
                success_toast();
                //getBillCharges(BillNo);
                procedure_lists(PackageName);
                calBalanceAmt(PackageName);
                totSumBills();
                $('#ChargesName').val('');
                $('#Amount').val('');
                $('#Days').val('');
                $('#Rate').val('');
                $('#action').val('Save');

                $('#id').val('');
                $('#submit').text("Add");
            } else {
                error_toast();
                //$('#modal-report').modal('show');
            }
            $('#submit').attr('disabled', false);
            $('#submit').text('Add');
        }
    });
}

function print() {
    var BillId = $('#BillId').val();
    setTimeout(function() {
        window.open(
            '/{{projectUrl()}}ipdBillPrint/' + BillId, 'popUpWindow3',
            'height=1000,width=1000,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
        );
    }, 1);
}

function getBillCharges(billno) {
    $.ajax({
        url: "{{ url('getBillCharges') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            billno: billno
        },
        success: function(data) {
            console.log(data);
            $('#custresult').html(data);
        }
    });
}
$(document).ready(function() {
    var PackageName = $('#PackageName').val();
    getPackageDetails(PackageName);

    $(document).on("change", "#BillType", function(event) {
        var val = this.value;
        if (val == 'Cashless') {
            $('#PackageName').attr("selected", true).val('Cashless');
            getPackageDetails(val)
        }
        else{
            $('#PackageName').attr("selected", true).val('M1');
            getPackageDetails('M1')
        }
    });

    $(document).on("change", "#BillNo", function(event) {
        var val = this.value;

        $.ajax({
            url: "{{ url('getBillDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                id: val
            },
            dataType: "json",
            success: function(data) {
                //console.log(data);
                $('#BillId').val(data.id);
                $('#Bill_No').val(data.BillNo);
                $('#MrdNo').val(data.MrdNo);
                $('#BillType').val(data.BillType).attr("selected", true);
                $('#PatientName').val(data.PatientName);
                $('#AgeGender').val(data.AgeGender);
                $('#BillDate').val(data.BillDate);
                $('#AdmissionDate').val(data.AdmissionDate);
                $('#OperationDate').val(data.OperationDate);
                $('#DischargeDate').val(data.DischargeDate);
                $('#ConsultantId').val(data.Consultant).attr("selected", true);
                $('#PackageName').val(data.PackageName);
                $('#PackageAmt').val(data.PackageAmt);
                $('#SubTotal').val(data.SubTotal);
                $('#Discount').val(data.Discount);
                $('#GrossAmt').val(data.GrossAmt);
                $('#PaidAmt').val(data.PaidAmt);
                $('#BalAmt').val(data.BalAmt);
                $('#PayMode').val(data.PayMode).attr("selected", true);
                $('#Narration').val(data.Narration);
                getBillCharges(data.BillNo);
            }
        });
    });
    $(document).on("change", "#PatientId", function(event) {
        var val = this.value;
        $.ajax({
            url: "{{ url('getIpdPatientDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                id: val
            },
            dataType: "json",
            success: function(data) {
                //console.log(data);
                var AgeGender = data.Age + "/" + data.Gender;
                $('#IpdNo').val(data.IpdNo);
                $('#MrdNo').val(data.MrdNo);
                $('#PatientName').val(data.PatientName);
                $('#AgeGender').val(data.AgeGender);
                $('#AdmissionDate').val(data.AdmissionDate);
                $('#DischargeDate').val(data.DischargeDate);
                $('#ConsultantId').val(data.Consultant).attr("selected", true);
                $('#Diagnosis').val(data.Diagnosis);
            }
        });

    });

    $(document).on("click", ".update", function(event) {
        event.preventDefault();
        event.stopPropagation();
        var id = $(this).attr("data-id");
        var action = "fetch_record";

        $.ajax({
            url: "{{ url('fetchBillChargesRecord') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                id: id
            },
            dataType: "json",
            success: function(data) {
                //console.log(data);
                $('#ChargesName').val(data.Name);
                $('#Days').val(data.Days);
                $('#Rate').val(data.Rate);
                $('#Amount').val(data.Amount);
                $('#action').val('Edit');

                $('#id').val(id);
                $('#submit').text("Update");
                $('#modal-report').modal('show');
                $('.modal-title').html(
                    "Update <span class='font-weight-light'>Charges</span>");

            }
        });
    });



    $(document).on("click", ".delete", function(event) {
        event.preventDefault();
        var id = $(this).attr("data-id");
        var action = "delete";
        var PackageName = $('#PackageName').val();
        var BillNo = $('#Bill_No').val();
        //alert(id);
        swal({
            title: "Are you sure?",
            text: "You will not be able to recover this Charges!",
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
                    url: "{{ url('deleteBillChargesRecord') }}",
                    method: "POST",
                    data: {
                        _token: '{{csrf_token()}}',
                        id: id
                    },

                    success: function(data) {
                        //console.log(data);
                        swal("Deleted!", "Charges has been deleted.", "success");

                        procedure_lists(PackageName);
                        calBalanceAmt(PackageName);
                        totSumBills();

                    }
                });

            } else {
                swal("Cancelled", "Charges is safe :)", "error");
            }
        });
    });


    $(document).on("change", "#CounId", function(event) {
        var val = this.value;
        $.ajax({
            url: "{{ url('checkOtPatient') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                id: val
            },
            success: function(data) {
                //console.log(data);
                var res = JSON.parse(data);
                var result = res.result;
                var AgeGender = result.Age + "/" + result.Gender;

                $('#MrdNo').val(result.MrdNo);
                $('#PatientName').val(result.PatientName);
                $('#AgeGender').val(AgeGender);
                $('#PackageName').val(result.Package);
                $('#PackageAmt').val(result.PkgAmt);
                $('#Diagnosis').val(result.Diagnosis);
                getPackageDetails(result.Package);
            }
        });
    });


    $('#validation-form').on('submit', function(e) {
        e.preventDefault();
        if ($('#validation-form').valid()) {
            $.ajax({
                url: "{{ url('saveIpdBill') }}",
                method: "POST",
                data: new FormData(this),
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#submit_save').attr('disabled', 'disabled');
                    $('#submit_save').text('Please Wait...');
                },
                success: function(data) {
                    setTimeout(function() {
                        window.open(
                            '/{{projectUrl()}}ipdBillPrint/' + data,
                            'popUpWindow3',
                            'height=1000,width=800,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
                        );
                    }, 1);
                    // $('#actionvalue').val('Edit');
                    $('#saveid').val(data);
                    $('#BillId').val(data);
                    $('#printbtn').attr("disabled", false);
                    $('#submit_save').attr('disabled', true);
                    $('#submit_save').text('Submit');
                    //     $('#billbtn').attr("disabled", false);
                    // $('#receiptbtn').attr("disabled", false);
                    //window.parent.close();
                    //window.opener.location.reload(true);
                }
            });
        }

    });

    $(document).on("input", "#MrdNo", function(event) {
        var val = this.value;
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
                $('#MrdNo').val(data.MrdNo);
                $('#PatientName').val(data.PatientName);
                $('#Phone').val(data.Phone);
                $('#AgeGender').val(data.Age + "/" + data.Gender);

            }
        });

    });

});
</script>