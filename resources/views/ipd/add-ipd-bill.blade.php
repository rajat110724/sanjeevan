@include('header')
<div class="container-fluid flex-grow-1 container-p-y">
<style>
    .ipd-bill-form .table th,
    .ipd-bill-form .table td {
        padding: 5px 8px;
        vertical-align: middle;
    }
    .ipd-bill-header label {
        font-weight: 600;
        font-size: 12px;
        margin-bottom: 0.2rem;
        display: block;
    }
    .ipd-bill-header .form-group {
        margin-bottom: 0.65rem;
    }
</style>
    <h4 class="font-weight-bold py-3 mb-0">Create IPD Bill</h4>

    <form id="validation-form" novalidate="novalidate" method="POST" enctype="multipart/form-data" autocomplete="off"
        action="">

        <input type="hidden" name="actionvalue" value="Save">
        <input type="hidden" name="saveid" value="">
        <input type="hidden" name="Roll" value="{{$roll}}">
        @csrf
        <div class="card mb-12 mb-4 ipd-bill-form">
            <div class="card-body">
                <input type="hidden" id="BillId">

                <div class="ipd-bill-header border rounded p-2 mb-3">
                    <div class="row">
                        <div class="col-6 col-md-2 form-group">
                            <label for="Bill_No">Bill NO</label>
                            <input name="BillNo" id="Bill_No" type="text" class="form-control" value="{{ $BillNo }}" readonly>
                        </div>
                        <div class="col-6 col-md-2 form-group">
                            <label for="BillType">Bill Type</label>
                            <select class="form-control" name="BillType" id="BillType">
                                <option value="General">General</option>
                                <option value="Cashless">Cashless</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-2 form-group">
                            <label for="MrdNo">Mrd.No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="MrdNo" name="MrdNo" required>
                        </div>
                        <div class="col-12 col-md-4 form-group">
                            <label for="PatientName">Patient Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="PatientName" id="PatientName" required>
                        </div>
                        <div class="col-6 col-md-2 form-group">
                            <label for="AgeGender">Age/Gender <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="AgeGender" name="AgeGender" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 col-md-2 form-group">
                            <label for="BillDate">Bill Date <span class="text-danger">*</span></label>
                            <input type="date" name="BillDate" id="BillDate" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-6 col-md-2 form-group">
                            <label for="AdmissionDate">Admission Date</label>
                            <input type="date" name="AdmissionDate" id="AdmissionDate" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-6 col-md-2 form-group">
                            <label for="OperationDate">Operation Date <span class="text-danger">*</span></label>
                            <input type="date" name="OperationDate" id="OperationDate" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-6 col-md-2 form-group">
                            <label for="DischargeDate">Discharge Date</label>
                            <input type="date" id="DischargeDate" name="DischargeDate" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-12 col-md-4 form-group">
                            <label for="ConsultantId">Consultant Name</label>
                            <select class="form-control" name="Consultant" id="ConsultantId">
                                <option value="">Search Consultant</option>
                                @foreach($consultantList as $result)
                                <option value="{{ $result->id }}">{{ $result->Name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 form-group mb-0">
                            <label for="Diagnosis">Diagnosis</label>
                            <input type="text" class="form-control" id="Diagnosis" name="Diagnosis" value="">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12 form-group mb-0">
                            <label for="SurgeryDone">Procedure done</label>
                            <input type="text" class="form-control" id="SurgeryDone" name="SurgeryDone" value="">
                        </div>
                    </div>
                    @php
                        $selectedTpaCompany = $selectedTpaCompany ?? '';
                        $selectedInsuranceComp = $selectedInsuranceComp ?? '';
                        $tpaMasterNames = collect($tpaCompanyList ?? [])->pluck('Name')->all();
                        $insMasterNames = collect($insCompList ?? [])->pluck('Name')->all();
                    @endphp
                    <div class="row mt-3">
                        <div class="col-12 col-md-3 form-group mb-0">
                            <label for="TpaCompany">TPA Company</label>
                            <select class="form-control" name="TpaCompany" id="TpaCompany">
                                <option value="">Select</option>
                                @if($selectedTpaCompany && !in_array($selectedTpaCompany, $tpaMasterNames, true))
                                <option value="{{ $selectedTpaCompany }}" selected>{{ $selectedTpaCompany }}</option>
                                @endif
                                @foreach($tpaCompanyList ?? [] as $tpaOption)
                                <option value="{{ $tpaOption->Name }}" <?php if($selectedTpaCompany === $tpaOption->Name){ ?> selected <?php } ?>>{{ $tpaOption->Name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3 form-group mb-0">
                            <label for="InsuranceComp">Name OF Insurance Company</label>
                            <select class="form-control" name="InsuranceComp" id="InsuranceComp">
                                <option value="">Select</option>
                                @if($selectedInsuranceComp && !in_array($selectedInsuranceComp, $insMasterNames, true))
                                <option value="{{ $selectedInsuranceComp }}" selected>{{ $selectedInsuranceComp }}</option>
                                @endif
                                @foreach($insCompList ?? [] as $insCompOption)
                                <option value="{{ $insCompOption->Name }}" <?php if($selectedInsuranceComp === $insCompOption->Name){ ?> selected <?php } ?>>{{ $insCompOption->Name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3 form-group mb-0">
                            <label for="PolicyNo">Policy No</label>
                            <input type="text" class="form-control" name="PolicyNo" id="PolicyNo" value="">
                        </div>
                        <div class="col-12 col-md-3 form-group mb-0">
                            <label for="ClainNo">Claim ID No</label>
                            <input type="text" class="form-control" name="ClainNo" id="ClainNo" value="">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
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
                                <button class="btn btn-success btn-sm mb-3 btn-round" type="button"
                                    onclick="calCharges()"><i class="feather icon-plus"></i>
                                    Calculate</button>
                            </th> 
                            <th colspan="2" style="padding-top: 10px; white-space: nowrap;">
                                <button class="btn btn-success btn-sm mb-3 btn-round" type="button" id="btn-add-charge"
                                    onclick="saveBills()"><i class="feather icon-plus"></i> Add</button>
                            </th>


                            <!-- <th>
                                Balance Amount</th>
                            <th><input type="text" class="form-control" id="BalanceAmt" name="BalanceAmt" placeholder=""
                                    onKeyPress="return isNumberKey(event)">
                            </th> -->
                        </tr>

                        <tr>
                            <th width="13%">Charges Name <span class="text-danger">*</span></th>
                            <th width="25%"><input class="form-control" type="text" list="Charges"
                                    style="overflow-x:auto;" name="ChargesName" id="ChargesName"
                                    onchange="getChargesDetails(this.value)">
                                <datalist id="Charges">

                                </datalist>
                            </th>
                            <input type="hidden" class="form-control" name="Days" id="Days" placeholder=""
                                    value="1" onKeyPress="return isNumberKey(event)"
                                    oninput="getAmount(document.getElementById('Days').value,document.getElementById('Rate').value)" PackageName>
                            <!-- <th width="13%">Days / Unit <span class="text-danger">*</span></th>
                            <th width="25%"><input type="text" class="form-control" name="Days" id="Days" placeholder=""
                                    onKeyPress="return isNumberKey(event)"
                                    oninput="getAmount(document.getElementById('Days').value,document.getElementById('Rate').value)">
                            </th> -->
                            <th>Rate <span class="text-danger">*</span></th>
                            <th><input type="text" class="form-control" name="Rate" id="Rate" placeholder=""
                                    onKeyPress="return isNumberKey(event)"
                                    oninput="getAmount(document.getElementById('Days').value,document.getElementById('Rate').value)">
                            </th>

                            <th>Amount <span class="text-danger">*</span></th>
                            <th><input type="text" class="form-control" name="Amount" id="Amount" placeholder=""
                                    onKeyPress="return isNumberKey(event)" readonly></th>
                        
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
                </div>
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
    function updateCharges(id,name,amount){
        $('#Chargesid').val(id);
        $('#id').val(id);
        $('#btn-add-charge').text("Update");
        $('#action').val('Edit');
        $('#ChargesName').val(name);
        $('#Days').val(1);
        $('#Rate').val(amount);
        $('#Amount').val(amount);
    }

    function saveUpdateCharges(){
        var id =  $('#Chargesid').val();
        var name =  $('#ChargesName').val();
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
    if (!window.confirm("Recalculate will replace all current line items with the default breakdown for this package. Continue?")) {
        return;
    }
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

function procedure_lists(PackageName, done) {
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
            if (typeof done === 'function') {
                done();
            }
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
            $('#btn-add-charge').attr('disabled', 'disabled');
            $('#btn-add-charge').text('Please Wait...');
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
                $('#Days').val(1);
                $('#Rate').val('');
                $('#action').val('Save');

                $('#id').val('');
                $('#btn-add-charge').text("Add");
            } else {
                error_toast();
                //$('#modal-report').modal('show');
            }
            $('#btn-add-charge').attr('disabled', false);
            $('#btn-add-charge').text('Add');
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
    var PackageName = $('#PackageName').val();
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
            totSumBills();
            if (PackageName) {
                calBalanceAmt(PackageName);
            }
        }
    });
}

function setCashlessSelectValue(selector, value) {
    var $select = $(selector);
    value = value || '';
    if (!value) {
        $select.val('');
        return;
    }
    if ($select.find('option[value="' + value.replace(/\\/g, '\\\\').replace(/"/g, '\\"') + '"]').length === 0) {
        $select.append($('<option>', { value: value, text: value }));
    }
    $select.val(value);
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
                $('#Diagnosis').val(data.Diagnosis || '');
                $('#SurgeryDone').val(data.SurgeryDone || '');
                setCashlessSelectValue('#TpaCompany', data.TpaCompany || '');
                setCashlessSelectValue('#InsuranceComp', data.InsuranceComp || '');
                $('#PolicyNo').val(data.PolicyNo || '');
                $('#ClainNo').val(data.ClainNo || '');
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
                $('#SurgeryDone').val(data.OperationNotes || '');
            }
        });

    });

    function loadDischargeDetailsForBill(mrdNo) {
        if (!mrdNo) {
            return;
        }
        $.ajax({
            url: "{{ url('getDischargeDetailsForBill') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                MrdNo: mrdNo
            },
            dataType: "json",
            success: function(data) {
                if (!data) {
                    return;
                }
                if (data.Diagnosis) {
                    $('#Diagnosis').val(data.Diagnosis);
                }
                if (data.OperationNotes) {
                    $('#SurgeryDone').val(data.OperationNotes);
                }
                if (data.AdmissionDate) {
                    $('#AdmissionDate').val(data.AdmissionDate);
                }
                if (data.OperationDate) {
                    $('#OperationDate').val(data.OperationDate);
                }
                if (data.DischargeDate) {
                    $('#DischargeDate').val(data.DischargeDate);
                }
            }
        });
    }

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
                $('#btn-add-charge').text("Update");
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
                setCashlessSelectValue('#TpaCompany', result.TpaCompany || '');
                setCashlessSelectValue('#InsuranceComp', result.InsComp || result.InsuranceComp || '');
                $('#PolicyNo').val(result.PolicyNo || '');
                $('#ClainNo').val(result.ClainNo || '');
                loadDischargeDetailsForBill(result.MrdNo);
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
                loadDischargeDetailsForBill(data.MrdNo);
            }
        });

    });

});
</script>