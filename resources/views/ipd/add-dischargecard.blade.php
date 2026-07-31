@include('header')
@php
    $UserId = Session::get('UserId');
    $UserId = Session::get('UserId');
    if (file_exists('json_files/json-file.json')) {
        $json = file_get_contents('json_files/json-file.json');
        //Decode JSON
        $json_data = json_decode($json, true);
        $results = [];
    }

    if (file_exists('json_files/timetables_date.json')) {
        $json2 = file_get_contents('json_files/timetables_date.json');
        //Decode JSON
        $json_data2 = json_decode($json2, true);
        $results2 = [];
    }
@endphp
<style type="text/css">
    fieldset legend {
        background: inherit;
        font-family: "Lato", sans-serif;
        color: #650812;
        font-size: 15px;
        left: 10px;
        padding: 0 10px;
        position: absolute;
        top: -12px;
        font-weight: 400;
        width: auto !important;
        border: none !important;
    }

    fieldset {
        background: #ffffff;
        border: 1px solid #C43853;
        border-radius: 5px;
        margin: 17px 0 1px 0;
        padding: 15px;
        position: relative;
    }

    .form-control {
        min-height: 1px;
        height: 25px;
    }

    .container,
    .container-fluid {
        padding-right: 15px;
        padding-left: 15px;
    }

    .table th,
    .table td {
        padding: 1px;
        padding-left: 7px;
    }

    .autocomplete-list {
          border: 1px solid #ccc;
          max-height: 220px;
          overflow-y: auto;
          position: absolute;
          left: 0;
          right: 0;
          top: 100%;
          margin-top: 2px;
          background-color: white;
          z-index: 1000;
          width: 100%;
          box-sizing: border-box;
        }
    
        .autocomplete-item {
          padding: 8px;
          cursor: pointer;
        }
    
        .autocomplete-item:hover,
        .autocomplete-item.active {
          background-color: #98e6ed;
        }

    .dc-patient-lists-search-wrap {
        position: relative;
        width: 100%;
    }

    .dc-patient-list-input-wrap {
        position: relative;
        width: 100%;
    }

    .dc-patient-list-input-wrap.input-group .input-group-text {
        background: #fff;
        border-color: #ced4da;
        color: #6c757d;
        padding: 0 10px;
    }

    .dc-patient-list-input-wrap.input-group .form-control {
        height: 34px !important;
        min-height: 34px;
        border-color: #ced4da;
        font-size: 13px;
    }

    .dc-patient-list-input-wrap.input-group .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.15rem rgba(0, 123, 255, 0.15);
        z-index: 2;
    }

    .dc-patient-browse-btn {
        height: 34px;
        min-width: 38px;
        padding: 0 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-color: #ced4da;
        background: #f8f9fa;
        color: #495057;
    }

    .dc-patient-browse-btn:hover {
        background: #e9ecef;
        color: #212529;
        border-color: #ced4da;
    }

    tr.dc-patient-modal-row {
        cursor: pointer;
    }

    tr.dc-patient-modal-row:hover {
        background-color: #d1ecf1 !important;
    }
</style>
<div class="container-fluid flex-grow-1 container-p-y" style="padding-top: 10px !important;">
    <!-- <h4 class="font-weight-bold py-3 mb-0">Discharge Card</h4> -->
    <form id="validation-form" novalidate="novalidate" method="POST" enctype="multipart/form-data" autocomplete="off"
        action="">
        <input type="hidden" name="actionvalue" id="actionvalue" value="Save">
        <input type="hidden" name="saveid" id="saveid" value="">
        <input type="hidden" name="IpdNo" id="IpdNo" value="{{ $IpdNo ?? '' }}">

        @csrf

        <div class="card mb-12 mb-1">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label>Discharge Patient Lists</label>
                        <div class="dc-patient-lists-search-wrap">
                            <div class="dc-patient-list-input-wrap input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fas fa-search" aria-hidden="true"></i>
                                    </span>
                                </div>
                                <input type="text" class="form-control" name="PatientId" id="PatientId"
                                    autocomplete="off" placeholder="Search by ID, MRD, name, mobile…"
                                    onclick="this.select();">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-secondary dc-patient-browse-btn"
                                        id="btnOpenDischargeListModal" title="Browse discharge cards (latest 50)"
                                        aria-label="Browse discharge patient list">
                                        <i class="fas fa-list" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <div id="autocomplete-list" class="autocomplete-list" style="display: none;"></div>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-9">


                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>

                                    <th width="10" align="center" valign="top">Mrd.No </th>
                                    <th width="30" align="center" valign="top">Patient Name </th>
                                    <th width="30" align="center" valign="top">Age/Gender </th>
                                    <th width="30" align="center" valign="top">Mobile</th>
                                    <th width="30" align="center" valign="top">Address</th>
                                </tr>

                                <tr>



                                    <th width="50" align="center" valign="top"><input type="text"
                                            class="form-control" placeholder="Type MRD No" id="MrdNo" name="MrdNo"
                                            value="" autocomplete="off" oninput="onDischargeMrdNoInput()"
                                            onkeydown="if(event.key==='Enter'){event.preventDefault();loadPatientByMrdNo();}">
                                        <div class="clearfix"></div>
                                    </th>

                                    <th width="100" align="center" valign="top"><input type="text"
                                            class="form-control" placeholder="" name="PatientName" id="PatientName"
                                            value="">
                                        <div class="clearfix"></div>
                                    </th>

                                    <th width="20" align="center" valign="top"><input type="text"
                                            class="form-control" placeholder="" id="AgeGender" name="AgeGender"
                                            value="">

                                    <th width="100" align="center" valign="top"><input type="text"
                                            class="form-control" placeholder="" id="Phone" name="Mobile"
                                            value="">
                                        <div class="clearfix"></div>
                                    </th>

                                    <th width="100" align="center" valign="top"><input type="text"
                                            class="form-control" placeholder="" id="Address" name="Address"
                                            value="">
                                        <div class="clearfix"></div>
                                    </th>
                                </tr>

                            </thead>

                        </table>



                    </div>

                    <div class="col-md-12" style="padding-top: 7px;">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>

                                <tr>
                                    <th width="175" align="center" valign="top">Date of Admission </th>
                                    <th width="50" align="center" valign="top"><input type="date"
                                            name="AdmissionDate" class="form-control" id="AdmissionDate"
                                            value=""></th>

                                    <th width="126" align="center" valign="top">Date of Operation </th>
                                    <th width="50" align="center" valign="top"><input type="date"
                                            name="OperationDate" id="OperationDate" class="form-control"
                                            value=""></th>
                                    <th width="194" align="center" valign="top">Date of Discharge </th>
                                    <th width="50" align="center" valign="top"><input type="date"
                                            name="DischargeDate" class="form-control" id="DischargeDate"
                                            value=""></th>
                                    <th width="194" align="center" valign="top">Follow up Date </th>
                                    <th width="50" align="center" valign="top"><input type="date"
                                            name="FollowUpDate1" class="form-control" id="FollowUpDate1"
                                            value=""></th>
                                    <th width="50" align="center" valign="top">Time </th>
                                    <th width="150" align="center" valign="top"><input type="text"
                                            name="CreatedTime" class="form-control" id="CreatedTime" value="">
                                    </th>
                                </tr>


                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">


            <div class="col-md-12">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="row">
                            <div class="col-md-12">
                                <fieldset style="padding-bottom: 0px;">
                                    <legend>Diagnosis</legend>
                                    <div class="row">
                                        <div class="col-lg-10">
                                            <div class="form-group">
                                                <textarea class="form-control" placeholder="Search for..." name="Diagnosis" id="Diagnosis"></textarea>

                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <span class="input-group-append">
                                                <button class="btn btn-secondary" type="button" data-toggle="modal"
                                                    data-target="#modal-report" id="add_button"
                                                    onclick="getValue('Diagnosis','Diagnosis')">...</button>
                                            </span>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                            <div class="col-md-12">
                                <fieldset style="padding-bottom: 0px;">
                                    <legend>Operation Notes</legend>
                                    <div class="row">
                                        <div class="col-lg-10">
                                            <div class="form-group">
                                                <textarea class="form-control" placeholder="Search for..." name="OperationNotes" id="OperationNotes"></textarea>

                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <span class="input-group-append">
                                                <button class="btn btn-secondary" type="button" data-toggle="modal"
                                                    data-target="#modal-report" id="add_button"
                                                    onclick="getValue('OperationNotes','OperationNotes')">...</button>
                                            </span>
                                        </div>
                                    </div>


                                </fieldset>
                            </div>

                            <div class="col-md-12">
                                <fieldset style="padding-bottom: 0px;">
                                    <legend>Slit Lamp Examination after surgery</legend>
                                    <div class="row">
                                        <div class="col-lg-10">
                                            <div class="form-group">
                                                <textarea class="form-control" placeholder="Search for..." name="SlitLamp" id="SlitLamp"></textarea>

                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <span class="input-group-append">
                                                <button class="btn btn-secondary" type="button" data-toggle="modal"
                                                    data-target="#modal-report" id="add_button"
                                                    onclick="getValue('SlitLamp','SlitLamp')">...</button>
                                            </span>
                                        </div>
                                    </div>


                                </fieldset>
                            </div>

                            <div class="col-md-12">
                                <fieldset style="padding-bottom: 0px;">
                                    <legend>Special Instructions</legend>
                                    <div class="row">
                                        <div class="col-lg-10">
                                            <div class="form-group">
                                                <textarea class="form-control" placeholder="Search for..." name="txtremark" id="txtremark"></textarea>

                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <span class="input-group-append">
                                                <button class="btn btn-secondary" type="button" data-toggle="modal"
                                                    data-target="#modal-report" id="add_button"
                                                    onclick="getValue('otremark','txtremark')">...</button>
                                            </span>
                                        </div>
                                    </div>


                                </fieldset>
                            </div>

                            <div class="col-md-12">
                                <fieldset style="padding-bottom: 0px;">
                                    <legend>Sticker Print</legend>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <input type="checkbox" class="" name="StickerPrint"
                                                    id="StickerPrint" value="1"
                                                    style="transform: scale(1);margin-left: 10px;margin-right: 10px;">
                                                <label for="StickerPrint">Sticker Print</label>

                                            </div>
                                        </div>

                                    </div>


                                </fieldset>
                            </div>

                            <div class="col-md-12">
                                <fieldset style="padding-bottom: 0px;">
                                    <legend>Send Pdf</legend>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <input type="checkbox" class="" name="PdfSend" id="PdfSend"
                                                    value="1"
                                                    style="transform: scale(1);margin-left: 10px;margin-right: 10px;">
                                                <label for="PdfSend">

                                                    <select class="form-control" name="FileId" id="FileId"
                                                        style="height:31px;width: 250px;">

                                                        <option value="" selected="">...</option>
                                                        @foreach ($pdf_file_list as $files)
                                                            <option value="{{ $files->id }}">{{ $files->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </label>

                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <textarea class="form-control" placeholder="" name="txtmsg" id="txtmsg"></textarea>

                                            </div>
                                        </div>

                                    </div>


                                </fieldset>
                            </div>

                            <div class="col-md-12">
                                <fieldset style="padding-bottom: 0px;">
                                    <legend>Send Youtube Link</legend>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                {{-- <input type="checkbox" class="" name="PdfSend" id="PdfSend"
                                                    value="1"
                                                    style="transform: scale(1);margin-left: 10px;margin-right: 10px;"> --}}
                                                <label for="PdfSend">

                                                    <select class="form-control" name="YoutubeLink" id="YoutubeLink"
                                                        style="height:31px;width: 250px;">

                                                        <!-- <option value="" selected="">...</option> -->
                                                        @foreach($youtubelinkList as $result)
                                                        <option value="{{$result->id}}">{{$result->Name}}</option>
                                                        @endforeach
                                                    </select>
                                                </label>

                                            </div>
                                        </div>

                                        

                                    </div>


                                </fieldset>
                            </div>




                            <div class="col-md-12">
                                <fieldset>
                                    <button class="btn btn-primary" type="submit" name="submit"
                                        id="submit">Save</button>
                                    <button class="btn btn-success" onclick="printOt()" id="printbtn"
                                        type="button" disabled>Print</button>
                                    <button class="btn btn-secondary" type="button" onclick="ipdReceipt()"
                                        id="receiptbtn" disabled>IPD Receipt
                                        Card</button>
                                    <button class="btn btn-danger" type="button" onclick="ipdBill()" id="billbtn"
                                        disabled>IPD
                                        Bill
                                    </button>
                                </fieldset>
                            </div>




                        </div>
                    </div>


                    <div class="col-lg-7">
                        <div class="row">
                            <div class="col-md-12">
                                <fieldset>
                                    <legend>Investigation</legend>
                                    <div class="row">
                                        <table class="table table-bordered table-striped mb-0">
                                            <thead>

                                                <tr>
                                                    <th width="50" align="center" valign="top">B.S</th>

                                                    <th width="113" align="center" valign="top"><input
                                                            type="text" name="txtbsfasting" id="txtbsfasting"
                                                            class="form-control" placeholder="" value="">
                                                        <div class="clearfix"></div>
                                                        </td>
                                                    </th>
                                                    <th width="50" align="center" valign="top">U.S </th>

                                                    <th width="105" align="center" valign="top"><input
                                                            type="text" name="txtusfasting" id="txtusfasting"
                                                            class="form-control" placeholder="" value="">
                                                        <div class="clearfix"></div>
                                                        </td>
                                                    </th>

                                                    <th width="50" align="center" valign="top">B.P </th>
                                                    <th width="129" align="center" valign="top"><input
                                                            type="text" name="txtbp" id="txtbp"
                                                            class="form-control" placeholder="" value="">
                                                        <div class="clearfix"></div>
                                                        </td>
                                                    </th>
                                                </tr>

                                            </thead>
                                            <thead>

                                                <tr>
                                                    <th width="50" align="center" valign="top">IOP</th>

                                                    <th width="113" align="center" valign="top"><input
                                                            type="text" name="IopRe" id="IopRe"
                                                            class="form-control" placeholder="" value="">
                                                        <div class="clearfix"></div>
                                                        </td>
                                                    </th>
                                                    <th width="113" align="center" valign="top"><input
                                                            type="text" name="IopLe" id="IopLe"
                                                            class="form-control" placeholder="" value="">
                                                        <div class="clearfix"></div>
                                                        </td>
                                                    </th>
                                                    <th width="50" align="center" valign="top">IOL Power</th>

                                                    <th width="105" align="center" valign="top"><input
                                                            type="text" name="IolPowerRe" id="IolPowerRe"
                                                            class="form-control" placeholder="" value="">
                                                        <div class="clearfix"></div>
                                                        </td>
                                                    </th>


                                                    <th width="129" align="center" valign="top"><input
                                                            type="text" name="IolPowerLe" id="IolPowerLe"
                                                            class="form-control" placeholder="" value="">
                                                        <div class="clearfix"></div>
                                                        </td>
                                                    </th>
                                                </tr>

                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>


                                </fieldset>
                            </div>




                            <div class="col-md-12">
                                @include('ipd/inctreatments')
                            </div>

                        </div>
                        <div>

                        </div>

                    </div>
                </div>
            </div>



            <input type="hidden" id="CurrDate" value="{{ date('Y-m-d') }}">


    </form>
</div>
</div>
</div>

<div class="modal fade" id="modalDischargeList" tabindex="-1" role="dialog" aria-labelledby="modalDischargeListTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title" id="modalDischargeListTitle">Discharge cards — browse</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-2">
                    <label class="small text-muted mb-0" for="modalDischargeSearchInput">Search entire discharge list</label>
                    <input type="text" class="form-control form-control-sm" id="modalDischargeSearchInput"
                        autocomplete="off" placeholder="ID, MRD, patient name, mobile, address…">
                </div>
                <p class="small text-muted mb-2" id="modalDischargeSearchHint">Latest 50 records. Type above to search all records (up to 200 matches).</p>
                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-sm table-bordered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>MRD</th>
                                <th>Patient</th>
                                <th>Mobile</th>
                                <th>Admission</th>
                            </tr>
                        </thead>
                        <tbody id="modalDischargeTableBody">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- [ Layout content ] Start -->

</div>
<!-- [ Layout container ] End -->

</div>
<!-- Overlay -->

<div class="layout-overlay layout-sidenav-toggle"></div>
</div>
<script src="{{ url('assets/js/jquery-3.6.0.min.js') }}"></script>
@include('masters/inccommonmodal')
@include('footerscript')
<script>
    function success_toast(message) {
        var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
        $.growl.notice({
            title: 'Success',
            message: message || 'Discharge card saved successfully',
            location: isRtl ? 'tl' : 'tr'
        });
    }

    function error_toast(message) {
        var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
        $.growl.error({
            title: 'Error',
            message: message || 'Unable to save discharge card',
            location: isRtl ? 'tl' : 'tr'
        });
    }

    let currentFocus = -1;
    let dcPatientListSearchTimer = null;
    let modalDischargeSearchTimer = null;

$(document).ready(function () {
    $("#PatientId").on("input", function () {
        let RefBy = $(this).val().trim();
        const $list = $("#autocomplete-list");

        if (RefBy.length === 0) {
            clearTimeout(dcPatientListSearchTimer);
            $list.hide().empty();
            return;
        }

        clearTimeout(dcPatientListSearchTimer);
        dcPatientListSearchTimer = setTimeout(function () {
        $.ajax({
            url: "{{ url('getDischargePatientList') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                RefBy: RefBy
            },
            dataType: "json",
            success: function (data) {
                $list.empty();
                currentFocus = -1;

                if (!Array.isArray(data) || data.length === 0) {
                    $list.hide();
                    return;
                }

                data.forEach(function (item) {
                    const text = item.PatientNameFull || '';
                    $('<div class="autocomplete-item"></div>')
                        .text(text)
                        .on('mousedown', function (e) {
                            e.preventDefault();
                            $("#PatientId").val(text);
                            $list.hide();
                            checkDcPatient(text);
                        })
                        .appendTo($list);
                });
                $list.show();
            }
        });
        }, 280);
    });

    $("#PatientId").on("keydown", function (e) {
        const $ac = $("#autocomplete-list");
        if (!$ac.is(":visible")) {
            return;
        }
        let items = $ac.find(".autocomplete-item");
        if (items.length === 0) {
            return;
        }

        if (e.key === "ArrowDown") {
            currentFocus++;
            if (currentFocus >= items.length) currentFocus = 0;
            setActive(items);
            e.preventDefault();
        } else if (e.key === "ArrowUp") {
            currentFocus--;
            if (currentFocus < 0) currentFocus = items.length - 1;
            setActive(items);
            e.preventDefault();
        } else if (e.key === "Enter") {
            e.preventDefault();
            if (currentFocus > -1 && items[currentFocus]) {
                items.eq(currentFocus).trigger("mousedown");
            }
        }
    });

    function setActive(items) {
        items.removeClass("active");
        if (currentFocus >= 0 && currentFocus < items.length) {
            items.eq(currentFocus).addClass("active");
            const el = items.eq(currentFocus)[0];
            if (el && typeof el.scrollIntoView === "function") {
                el.scrollIntoView({ block: "nearest" });
            }
        }
    }

    $(document).click(function (e) {
        if (!$(e.target).closest("#PatientId, #autocomplete-list, .dc-patient-list-input-wrap").length) {
            $("#autocomplete-list").hide();
        }
    });

    $('#btnOpenDischargeListModal').on('click', function () {
        $('#modalDischargeList').modal('show');
    });

    $('#modalDischargeList').on('show.bs.modal', function () {
        $('#modalDischargeSearchInput').val('');
    });

    $('#modalDischargeList').on('shown.bs.modal', function () {
        loadDischargeModalRecent();
        setTimeout(function () {
            $('#modalDischargeSearchInput').trigger('focus');
        }, 150);
    });

    $('#modalDischargeSearchInput').on('input', function () {
        const q = $(this).val().trim();
        clearTimeout(modalDischargeSearchTimer);
        modalDischargeSearchTimer = setTimeout(function () {
            if (q === '') {
                loadDischargeModalRecent();
                return;
            }
            $.ajax({
                url: "{{ url('searchDischargeModal') }}",
                method: "POST",
                data: { _token: '{{ csrf_token() }}', RefBy: q },
                dataType: "json",
                success: function (data) {
                    renderDischargeModalRows(Array.isArray(data) ? data : []);
                    $('#modalDischargeSearchHint').text('Search results (up to 200). Clear the search box to load the latest 50 again.');
                }
            });
        }, 280);
    });
});

function renderDischargeModalRows(rows) {
    var $tb = $('#modalDischargeTableBody');
    $tb.empty();
    if (!rows.length) {
        $tb.append('<tr><td colspan="5" class="text-center text-muted">No records found</td></tr>');
        return;
    }
    rows.forEach(function (row) {
        var full = row.PatientNameFull || '';
        $('<tr class="dc-patient-modal-row"></tr>')
            .append($('<td></td>').text(row.id || ''))
            .append($('<td></td>').text(row.MrdNo || ''))
            .append($('<td></td>').text(row.PatientName || ''))
            .append($('<td></td>').text(row.Mobile || ''))
            .append($('<td></td>').text(row.AdmissionDate || ''))
            .on('click', function () {
                $('#PatientId').val(full);
                $('#modalDischargeList').modal('hide');
                checkDcPatient(full);
            })
            .appendTo($tb);
    });
}

function loadDischargeModalRecent() {
    $('#modalDischargeSearchHint').text('Latest 50 records. Type above to search all records (up to 200 matches).');
    $.ajax({
        url: "{{ url('getDischargeModalRecent') }}",
        method: "POST",
        data: { _token: '{{ csrf_token() }}' },
        dataType: "json",
        success: function (data) {
            renderDischargeModalRows(Array.isArray(data) ? data : []);
        }
    });
}
    function checkTap(previd, id) {
        var PrevTreatDate = $('#TreatDate' + previd).val();
        var TreatDate = $('#TreatDate' + id).val();
        var TreatDur = $('#TreatDur' + id).val();
        //console.log(TreatDate,TreatDur);
        if ($('#Tapchk' + id).prop('checked') == true) {
            $.ajax({
                url: "{{ url('getTapDate') }}",
                method: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    TreatDate: TreatDate,
                    TreatDur: TreatDur,
                    PrevTreatDate: PrevTreatDate
                },
                success: function(data) {
                    $('#TreatDate' + id).val(data);
                    console.log(data);
                }
            });
        } else {
            $.ajax({
                url: "{{ url('getUnchkTapDate') }}",
                method: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    TreatDate: TreatDate,
                    TreatDur: TreatDur
                },
                success: function(data) {
                    $('#TreatDate' + id).val(data);
                    console.log(data);
                }
            });
        }
    }

    function getTreatDate(id, val) {
        //alert(id);alert(val);
        $.ajax({
            url: "{{ url('getTreatDate') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                val: val
            },
            success: function(data) {
                //console.log(data);
                $('#TreatDate' + id).val(data);
            }
        });
    }

    function printOt() {
        var id = $('#saveid').val();
        setTimeout(function() {
            window.open(
                '/{{ projectUrl() }}printDischargeCard/' + id, 'popUpWindow2',
                'height=1000,width=750,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
            );
        }, 1);
    }


    function ipdBill() {
        var dcid = $('#saveid').val();
        var otid = $('#IpdNo').val();
        var mrdno = $('#MrdNo').val();
        setTimeout(function() {
            window.open(
                '/{{ projectUrl() }}addIpdBill2/' + mrdno + '/' + otid + '/' + dcid, 'popUpWindow4',
                'height=1000,width=1500,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
            );
        }, 1);
    }

    function ipdReceipt() {
        var otid = $('#IpdNo').val();
        var mrdno = $('#MrdNo').val();
        setTimeout(function() {
            window.open(
                '/{{ projectUrl() }}addIpdReceipt/' + mrdno + '/' + otid, 'popUpWindow5',
                'height=1000,width=1500,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
            );
        }, 1);
    }

    function getValue(val, idval) {
        $('#ModalValue').val(val);
        $('#ValueId').val(idval);
        $('#OldValue').val('');
        $('#search_text77').val('');
        $('#Ref_By').focus();
        desc_lists(val);
    }


    function loadDefaultDcTreatment() {
        var defaultTreatment = 'DC Cat Paid';
        $('#Treatment').val(defaultTreatment);
        getRecords(defaultTreatment);
    }

    function getRecords(val) {
        $.ajax({
            url: "{{ url('getTreatments2') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                Treatment: val
            },
            success: function(data) {
                console.log(data);
                $('#showTreatments').html(data);
            }
        });
    }

    function getPatientTreatment(val) {
        $.ajax({
            url: "{{ url('getPatientTreatment') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                id: val
            },
            success: function(data) {
                console.log(data);
                var res = JSON.parse(data);
                var result = res.data;
                var Diagnosis = res.Diagnosis;
                $('#Diagnosis').val(Diagnosis || '');
                if ($('#actionvalue').val() === 'Save' && !$('#saveid').val()) {
                    loadDefaultDcTreatment();
                    return;
                }
                if (!result) {
                    return;
                }
                $('#Treatment').val(result.Treatment);
                if (result.TreatChk1 == 1) {
                    $('#TreatChk1').prop("checked", true);
                } else {
                    $('#TreatChk1').prop("checked", false);
                }
                $('#TreatType1').val(result.TreatType1);
                $('#TreatName1').val(result.TreatName1);
                $('#TreatDose1').val(result.TreatDose1);
                $('#TreatFreq1').val(result.TreatFreq1);
                $('#TreatDur1').val(result.TreatDur1);
                $('#TreatEye1').val(result.TreatEye1);
                $('#TreatDate1').val(result.TreatDate1);
                if (result.Tapchk1 == 1) {
                    $('#Tapchk1').prop("checked", true);
                } else {
                    $('#Tapchk1').prop("checked", false);
                }


                if (result.TreatChk2 == 1) {
                    $('#TreatChk2').prop("checked", true);
                } else {
                    $('#TreatChk2').prop("checked", false);
                }
                $('#TreatType2').val(result.TreatType2);
                $('#TreatName2').val(result.TreatName2);
                $('#TreatDose2').val(result.TreatDose2);
                $('#TreatFreq2').val(result.TreatFreq2);
                $('#TreatDur2').val(result.TreatDur2);
                $('#TreatEye2').val(result.TreatEye2);
                $('#TreatDate2').val(result.TreatDate2);
                if (result.Tapchk2 == 1) {
                    $('#Tapchk2').prop("checked", true);
                } else {
                    $('#Tapchk2').prop("checked", false);
                }

                if (result.TreatChk3 == 1) {
                    $('#TreatChk3').prop("checked", true);
                } else {
                    $('#TreatChk3').prop("checked", false);
                }
                $('#TreatType3').val(result.TreatType3);
                $('#TreatName3').val(result.TreatName3);
                $('#TreatDose3').val(result.TreatDose3);
                $('#TreatFreq3').val(result.TreatFreq3);
                $('#TreatDur3').val(result.TreatDur3);
                $('#TreatEye3').val(result.TreatEye3);
                $('#TreatDate3').val(result.TreatDate3);
                if (result.Tapchk3 == 1) {
                    $('#Tapchk3').prop("checked", true);
                } else {
                    $('#Tapchk3').prop("checked", false);
                }

                if (result.TreatChk4 == 1) {
                    $('#TreatChk4').prop("checked", true);
                } else {
                    $('#TreatChk4').prop("checked", false);
                }
                $('#TreatType4').val(result.TreatType4);
                $('#TreatName4').val(result.TreatName4);
                $('#TreatDose4').val(result.TreatDose4);
                $('#TreatFreq4').val(result.TreatFreq4);
                $('#TreatDur4').val(result.TreatDur4);
                $('#TreatEye4').val(result.TreatEye4);
                $('#TreatDate4').val(result.TreatDate4);
                if (result.Tapchk4 == 1) {
                    $('#Tapchk4').prop("checked", true);
                } else {
                    $('#Tapchk4').prop("checked", false);
                }

                if (result.TreatChk5 == 1) {
                    $('#TreatChk5').prop("checked", true);
                } else {
                    $('#TreatChk5').prop("checked", false);
                }
                $('#TreatType5').val(result.TreatType5);
                $('#TreatName5').val(result.TreatName5);
                $('#TreatDose5').val(result.TreatDose5);
                $('#TreatFreq5').val(result.TreatFreq5);
                $('#TreatDur5').val(result.TreatDur5);
                $('#TreatEye5').val(result.TreatEye5);
                $('#TreatDate5').val(result.TreatDate5);
                if (result.Tapchk5 == 1) {
                    $('#Tapchk5').prop("checked", true);
                } else {
                    $('#Tapchk5').prop("checked", false);
                }

                if (result.TreatChk6 == 1) {
                    $('#TreatChk6').prop("checked", true);
                } else {
                    $('#TreatChk6').prop("checked", false);
                }
                $('#TreatType6').val(result.TreatType6);
                $('#TreatName6').val(result.TreatName6);
                $('#TreatDose6').val(result.TreatDose6);
                $('#TreatFreq6').val(result.TreatFreq6);
                $('#TreatDur6').val(result.TreatDur6);
                $('#TreatEye6').val(result.TreatEye6);
                $('#TreatDate6').val(result.TreatDate6);
                if (result.Tapchk6 == 1) {
                    $('#Tapchk6').prop("checked", true);
                } else {
                    $('#Tapchk6').prop("checked", false);
                }

                if (result.TreatChk7 == 1) {
                    $('#TreatChk7').prop("checked", true);
                } else {
                    $('#TreatChk7').prop("checked", false);
                }
                $('#TreatType7').val(result.TreatType7);
                $('#TreatName7').val(result.TreatName7);
                $('#TreatDose7').val(result.TreatDose7);
                $('#TreatFreq7').val(result.TreatFreq7);
                $('#TreatDur7').val(result.TreatDur7);
                $('#TreatEye7').val(result.TreatEye7);
                $('#TreatDate7').val(result.TreatDate7);
                if (result.Tapchk7 == 1) {
                    $('#Tapchk7').prop("checked", true);
                } else {
                    $('#Tapchk7').prop("checked", false);
                }

                if (result.TreatChk8 == 1) {
                    $('#TreatChk8').prop("checked", true);
                } else {
                    $('#TreatChk8').prop("checked", false);
                }
                $('#TreatType8').val(result.TreatType8);
                $('#TreatName8').val(result.TreatName8);
                $('#TreatDose8').val(result.TreatDose8);
                $('#TreatFreq8').val(result.TreatFreq8);
                $('#TreatDur8').val(result.TreatDur8);
                $('#TreatEye8').val(result.TreatEye8);
                $('#TreatDate8').val(result.TreatDate8);
                if (result.Tapchk8 == 1) {
                    $('#Tapchk8').prop("checked", true);
                } else {
                    $('#Tapchk8').prop("checked", false);
                }

                if (result.TreatChk9 == 1) {
                    $('#TreatChk9').prop("checked", true);
                } else {
                    $('#TreatChk9').prop("checked", false);
                }
                $('#TreatType9').val(result.TreatType9);
                $('#TreatName9').val(result.TreatName9);
                $('#TreatDose9').val(result.TreatDose9);
                $('#TreatFreq9').val(result.TreatFreq9);
                $('#TreatDur9').val(result.TreatDur9);
                $('#TreatEye9').val(result.TreatEye9);
                $('#TreatDate9').val(result.TreatDate9);
                if (result.Tapchk9 == 1) {
                    $('#Tapchk9').prop("checked", true);
                } else {
                    $('#Tapchk9').prop("checked", false);
                }

                if (result.TreatChk10 == 1) {
                    $('#TreatChk10').prop("checked", true);
                } else {
                    $('#TreatChk10').prop("checked", false);
                }
                $('#TreatType10').val(result.TreatType10);
                $('#TreatName10').val(result.TreatName10);
                $('#TreatDose10').val(result.TreatDose10);
                $('#TreatFreq10').val(result.TreatFreq10);
                $('#TreatDur10').val(result.TreatDur10);
                $('#TreatEye10').val(result.TreatEye10);
                $('#TreatDate10').val(result.TreatDate10);
                if (result.Tapchk10 == 1) {
                    $('#Tapchk10').prop("checked", true);
                } else {
                    $('#Tapchk10').prop("checked", false);
                }
            }
        });
    }


    function getPatientTreatment2(val) {
        $.ajax({
            url: "{{ url('getPatientTreatment2') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                id: val
            },
            success: function(data) {
                //console.log(data);
                var res = JSON.parse(data);
                var result = res.data;
                //var Diagnosis = res.Diagnosis;
                //$('#Diagnosis').val(Diagnosis);
                $('#Treatment').val(result.Treatment);
                if (result.TreatChk1 == 1) {
                    $('#TreatChk1').prop("checked", true);
                } else {
                    $('#TreatChk1').prop("checked", false);
                }
                $('#TreatType1').val(result.TreatType1);
                $('#TreatName1').val(result.TreatName1);
                $('#TreatDose1').val(result.TreatDose1);
                $('#TreatFreq1').val(result.TreatFreq1);
                $('#TreatDur1').val(result.TreatDur1);
                $('#TreatEye1').val(result.TreatEye1);
                $('#TreatDate1').val(result.TreatDate1);
                if (result.Tapchk1 == 1) {
                    $('#Tapchk1').prop("checked", true);
                } else {
                    $('#Tapchk1').prop("checked", false);
                }


                if (result.TreatChk2 == 1) {
                    $('#TreatChk2').prop("checked", true);
                } else {
                    $('#TreatChk2').prop("checked", false);
                }
                $('#TreatType2').val(result.TreatType2);
                $('#TreatName2').val(result.TreatName2);
                $('#TreatDose2').val(result.TreatDose2);
                $('#TreatFreq2').val(result.TreatFreq2);
                $('#TreatDur2').val(result.TreatDur2);
                $('#TreatEye2').val(result.TreatEye2);
                $('#TreatDate2').val(result.TreatDate2);
                if (result.Tapchk2 == 1) {
                    $('#Tapchk2').prop("checked", true);
                } else {
                    $('#Tapchk2').prop("checked", false);
                }

                if (result.TreatChk3 == 1) {
                    $('#TreatChk3').prop("checked", true);
                } else {
                    $('#TreatChk3').prop("checked", false);
                }
                $('#TreatType3').val(result.TreatType3);
                $('#TreatName3').val(result.TreatName3);
                $('#TreatDose3').val(result.TreatDose3);
                $('#TreatFreq3').val(result.TreatFreq3);
                $('#TreatDur3').val(result.TreatDur3);
                $('#TreatEye3').val(result.TreatEye3);
                $('#TreatDate3').val(result.TreatDate3);
                if (result.Tapchk3 == 1) {
                    $('#Tapchk3').prop("checked", true);
                } else {
                    $('#Tapchk3').prop("checked", false);
                }

                if (result.TreatChk4 == 1) {
                    $('#TreatChk4').prop("checked", true);
                } else {
                    $('#TreatChk4').prop("checked", false);
                }
                $('#TreatType4').val(result.TreatType4);
                $('#TreatName4').val(result.TreatName4);
                $('#TreatDose4').val(result.TreatDose4);
                $('#TreatFreq4').val(result.TreatFreq4);
                $('#TreatDur4').val(result.TreatDur4);
                $('#TreatEye4').val(result.TreatEye4);
                $('#TreatDate4').val(result.TreatDate4);
                if (result.Tapchk4 == 1) {
                    $('#Tapchk4').prop("checked", true);
                } else {
                    $('#Tapchk4').prop("checked", false);
                }

                if (result.TreatChk5 == 1) {
                    $('#TreatChk5').prop("checked", true);
                } else {
                    $('#TreatChk5').prop("checked", false);
                }
                $('#TreatType5').val(result.TreatType5);
                $('#TreatName5').val(result.TreatName5);
                $('#TreatDose5').val(result.TreatDose5);
                $('#TreatFreq5').val(result.TreatFreq5);
                $('#TreatDur5').val(result.TreatDur5);
                $('#TreatEye5').val(result.TreatEye5);
                $('#TreatDate5').val(result.TreatDate5);
                if (result.Tapchk5 == 1) {
                    $('#Tapchk5').prop("checked", true);
                } else {
                    $('#Tapchk5').prop("checked", false);
                }

                if (result.TreatChk6 == 1) {
                    $('#TreatChk6').prop("checked", true);
                } else {
                    $('#TreatChk6').prop("checked", false);
                }
                $('#TreatType6').val(result.TreatType6);
                $('#TreatName6').val(result.TreatName6);
                $('#TreatDose6').val(result.TreatDose6);
                $('#TreatFreq6').val(result.TreatFreq6);
                $('#TreatDur6').val(result.TreatDur6);
                $('#TreatEye6').val(result.TreatEye6);
                $('#TreatDate6').val(result.TreatDate6);
                if (result.Tapchk6 == 1) {
                    $('#Tapchk6').prop("checked", true);
                } else {
                    $('#Tapchk6').prop("checked", false);
                }

                if (result.TreatChk7 == 1) {
                    $('#TreatChk7').prop("checked", true);
                } else {
                    $('#TreatChk7').prop("checked", false);
                }
                $('#TreatType7').val(result.TreatType7);
                $('#TreatName7').val(result.TreatName7);
                $('#TreatDose7').val(result.TreatDose7);
                $('#TreatFreq7').val(result.TreatFreq7);
                $('#TreatDur7').val(result.TreatDur7);
                $('#TreatEye7').val(result.TreatEye7);
                $('#TreatDate7').val(result.TreatDate7);
                if (result.Tapchk7 == 1) {
                    $('#Tapchk7').prop("checked", true);
                } else {
                    $('#Tapchk7').prop("checked", false);
                }

                if (result.TreatChk8 == 1) {
                    $('#TreatChk8').prop("checked", true);
                } else {
                    $('#TreatChk8').prop("checked", false);
                }
                $('#TreatType8').val(result.TreatType8);
                $('#TreatName8').val(result.TreatName8);
                $('#TreatDose8').val(result.TreatDose8);
                $('#TreatFreq8').val(result.TreatFreq8);
                $('#TreatDur8').val(result.TreatDur8);
                $('#TreatEye8').val(result.TreatEye8);
                $('#TreatDate8').val(result.TreatDate8);
                if (result.Tapchk8 == 1) {
                    $('#Tapchk8').prop("checked", true);
                } else {
                    $('#Tapchk8').prop("checked", false);
                }

                if (result.TreatChk9 == 1) {
                    $('#TreatChk9').prop("checked", true);
                } else {
                    $('#TreatChk9').prop("checked", false);
                }
                $('#TreatType9').val(result.TreatType9);
                $('#TreatName9').val(result.TreatName9);
                $('#TreatDose9').val(result.TreatDose9);
                $('#TreatFreq9').val(result.TreatFreq9);
                $('#TreatDur9').val(result.TreatDur9);
                $('#TreatEye9').val(result.TreatEye9);
                $('#TreatDate9').val(result.TreatDate9);
                if (result.Tapchk9 == 1) {
                    $('#Tapchk9').prop("checked", true);
                } else {
                    $('#Tapchk9').prop("checked", false);
                }

                if (result.TreatChk10 == 1) {
                    $('#TreatChk10').prop("checked", true);
                } else {
                    $('#TreatChk10').prop("checked", false);
                }
                $('#TreatType10').val(result.TreatType10);
                $('#TreatName10').val(result.TreatName10);
                $('#TreatDose10').val(result.TreatDose10);
                $('#TreatFreq10').val(result.TreatFreq10);
                $('#TreatDur10').val(result.TreatDur10);
                $('#TreatEye10').val(result.TreatEye10);
                $('#TreatDate10').val(result.TreatDate10);
                if (result.Tapchk10 == 1) {
                    $('#Tapchk10').prop("checked", true);
                } else {
                    $('#Tapchk10').prop("checked", false);
                }
            }
        });
    }

    var dischargeMrdTimer = null;

    function onDischargeMrdNoInput() {
        clearTimeout(dischargeMrdTimer);
        dischargeMrdTimer = setTimeout(function() {
            loadPatientByMrdNo();
        }, 400);
    }

    function resetDischargeFormForNew() {
        var CurrDate = $('#CurrDate').val();
        $('#actionvalue').val('Save');
        $('#saveid').val('');
        $('#printbtn').attr("disabled", true);
        $('#billbtn').attr("disabled", true);
        $('#receiptbtn').attr("disabled", true);
        // Keep next IPD no when creating a fresh card from MRD
        if (!$('#IpdNo').val()) {
            $('#IpdNo').val('{{ $IpdNo ?? '' }}');
        }
        $('#PatientName').val('');
        $('#AgeGender').val('');
        $('#Phone').val('');
        $('#Address').val('');
        $('#AdmissionDate').val(CurrDate);
        $('#AdmissionTime').val('');
        $('#OperationDate').val(CurrDate);
        $('#OperationTime').val('');
        $('#DischargeDate').val(CurrDate);
        $('#DischargeTime').val('');
        $('#FollowUpDate1').val('');
        $('#Diagnosis').val('');
        $('#SurgeryPerformed').val('');
        $('#CondDischarge').val('');
        $('#cmbbsrandom').val('');
        $('#txtbsfasting').val('');
        $('#cmbusrandom').val('');
        $('#txtusfasting').val('');
        $('#cmbhbsag').val('');
        $('#txtbp').val('');
        $('#cmbbspostmeal').val('');
        $('#txtbspostmeal').val('');
        $('#cmbuspostmeal').val('');
        $('#txtuspostmeal').val('');
        $('#cmbecg').val('');
        $('#cmbhiv').val('');
        $('#txtfitnessby').val('');
        $('#txtother').val('');
        $('#IolPower').val('');
        $('#CylToric').val('');
        $('#Axis').val('');
        $('#Multifocal').val('');
        $('#Constant').val('');
        $('#IopRe').val('');
        $('#IopLe').val('');
        $('#OperationNotes').val('');
        $('#SlitLamp').val('');
        $('#txtremark').val('');
        $('#IolPowerRe').val('');
        $('#IolPowerLe').val('');
        $('#CreatedTime').val('');
        $('#StickerPrint').attr('checked', false);
        loadDefaultDcTreatment();
    }

    function fillPatientFromDetails(data) {
        if (!data || !data.MrdNo) {
            return false;
        }
        var AgeGender = (data.Age || '') + "/" + (data.Gender || '');
        $('#MrdNo').val(data.MrdNo);
        $('#PatientName').val(data.PatientName || '');
        $('#AgeGender').val(AgeGender);
        $('#Phone').val(data.Phone || '');
        $('#Address').val(data.Address || '');
        getPatientTreatment(data.MrdNo);
        return true;
    }

    function loadPatientByMrdNo() {
        var mrd = $.trim($('#MrdNo').val() || '');
        if (mrd === '') {
            return;
        }
        $.ajax({
            url: "{{ url('getDischargePatientByMrd') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                MrdNo: mrd
            },
            dataType: "json",
            success: function(res) {
                if (!res || !res.Status || !res.patient) {
                    error_toast('Patient not found for MRD No: ' + mrd);
                    return;
                }
                resetDischargeFormForNew();
                fillPatientFromDetails(res.patient);
                $('#PatientId').val('');
            }
        });
    }

    function getPatientDetails(val) {
        $.ajax({
            url: "{{ url('getPatientDetails') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                id: val
            },
            dataType: "json",
            success: function(data) {
                fillPatientFromDetails(data);
            }
        });
    }

    function checkDcPatient(val) {
        var CurrDate = $('#CurrDate').val();
        $.ajax({
            url: "{{ url('checkDcPatient2') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                id: val
            },
            success: function(data) {
                var res = JSON.parse(data);
                var Status = res.Status;
                var result = res.result;
                console.log(result);
                if (Status == 0) {
                    resetDischargeFormForNew();
                    // List value format: DC id / MrdNo / PatientName [/ Phone]
                    var parts = String(val || '').split(' / ');
                    var mrdFromList = parts.length > 1 ? $.trim(parts[1]) : $.trim(parts[0] || '');
                    if (mrdFromList !== '') {
                        $('#MrdNo').val(mrdFromList);
                        loadPatientByMrdNo();
                    } else {
                        getPatientDetails(val);
                    }
                } else {
                    $('#actionvalue').val('Edit');
                    $('#printbtn').attr("disabled", false);
                    $('#billbtn').attr("disabled", false);
                    $('#receiptbtn').attr("disabled", false);
                    $('#saveid').val(result.id);
                    $('#IpdNo').val(result.IpdNo);
                    $('#MrdNo').val(result.MrdNo);
                    $('#PatientName').val(result.PatientName);
                    $('#AgeGender').val(result.AgeGender);
                    $('#Phone').val(result.Mobile);
                    $('#Address').val(result.Address);
                    $('#OptEye').val(result.OptEye).attr("selected", true);
                    $('#AdmissionDate').val(result.AdmissionDate);
                    $('#AdmissionTime').val(result.AdmissionTime);
                    $('#OperationDate').val(result.OperationDate);
                    $('#OperationTime').val(result.OperationTime);
                    $('#DischargeDate').val(result.DischargeDate);
                    $('#DischargeTime').val(result.DischargeTime);
                    $('#FollowUpDate1').val(result.FollowUpDate1);
                    $('#Diagnosis').val(result.Diagnosis);
                    $('#OtNotes').val(result.OtNotes).attr("selected", true);
                    $('#SurgeryPerformed').val(result.SurgeryPerformed);
                    $('#CondDischarge').val(result.CondDischarge);
                    $('#cmbbsrandom').val(result.cmbbsrandom);
                    $('#txtbsfasting').val(result.txtbsfasting);
                    $('#cmbusrandom').val(result.cmbusrandom);
                    $('#txtusfasting').val(result.txtusfasting);
                    $('#cmbhbsag').val(result.cmbhbsag);
                    $('#txtbp').val(result.txtbp);
                    $('#cmbbspostmeal').val(result.cmbbspostmeal);
                    $('#txtbspostmeal').val(result.txtbspostmeal);
                    $('#cmbuspostmeal').val(result.cmbuspostmeal);
                    $('#txtuspostmeal').val(result.txtuspostmeal);
                    $('#cmbecg').val(result.cmbecg);
                    $('#cmbhiv').val(result.cmbhiv);
                    $('#txtfitnessby').val(result.txtfitnessby);
                    $('#txtother').val(result.txtother);
                    $('#IolPower').val(result.IolPower);
                    $('#CylToric').val(result.CylToric);

                    $('#Axis').val(result.Axis);
                    $('#Multifocal').val(result.Multifocal);
                    $('#Constant').val(result.Constant);
                    $('#IopRe').val(result.IopRe);
                    $('#IopLe').val(result.IopLe);
                    $('#OperationNotes').val(result.OperationNotes);
                    $('#SlitLamp').val(result.SlitLamp);
                    $('#txtremark').val(result.txtremark);
                    $('#IolPowerRe').val(result.IolPowerRe);
                    $('#IolPowerLe').val(result.IolPowerLe);
                    $('#CreatedTime').val(result.CreatedTime);
                    //alert(result.StickerPrint);
                    if (result.StickerPrint == 1) {
                        $('#StickerPrint').attr('checked', true);
                    } else {
                        $('#StickerPrint').attr('checked', false);
                    }
                    getPatientTreatment2(result.id);

                }
            }
        });
    }

    $(document).ready(function() {
        loadDefaultDcTreatment();

        $(document).on("input", "#Treatment", function(event) {
            var val = $(this).val();
            getRecords(val);
        });

        $(document).on("change", "#OptEye", function(event) {
            var eye = this.value;
            var val = $('#PatientId').val();
            checkDcPatient(val);
        });
        $(document).on("change", "#PatientId", function(event) {
            var val = this.value;
            //var eye = $('#OptEye').val();
            checkDcPatient(val);

        });

        $('#validation-form').on('submit', function(e) {
            e.preventDefault();
            if (!$('#MrdNo').val() || !$.trim($('#MrdNo').val())) {
                error_toast('Please enter MRD No');
                $('#MrdNo').focus();
                return;
            }
            if ($('#validation-form').valid()) {
                $.ajax({
                    url: "{{ url('saveDischargeCard') }}",
                    method: "POST",
                    data: new FormData(this),
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#submit').attr('disabled', 'disabled');
                        $('#submit').text('Please Wait...');
                    },
                    success: function(data) {
                        if (data && typeof data === 'object' && data.status === 0) {
                            error_toast(data.message || 'Unable to save discharge card');
                            return;
                        }
                        $('#actionvalue').val('Edit');
                        $('#saveid').val(data);
                        $('#IpdNo').val($('#IpdNo').val() || '{{ $IpdNo ?? '' }}');
                        $('#printbtn').attr("disabled", false);
                        $('#submit').attr('disabled', false);
                        $('#submit').text('Save');
                        $('#billbtn').attr("disabled", false);
                        $('#receiptbtn').attr("disabled", false);
                        success_toast('Discharge card saved successfully');
                    },
                    error: function(xhr) {
                        var msg = 'Unable to save discharge card';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        error_toast(msg);
                    },
                    complete: function() {
                        $('#submit').attr('disabled', false);
                        $('#submit').text('Save');
                    }
                });
            }

        });


        // $(document).on("change", "#PatientId", function(event) {
        //     var val = this.value;
        //     $.ajax({
        //         url: "{{ url('getPatientDetails') }}",
        //         method: "POST",
        //         data: {
        //             _token: '{{ csrf_token() }}',
        //             id: val
        //         },
        //         dataType: "json",
        //         success: function(data) {
        //             var AgeGender = data.Age + "/" + data.Gender;
        //             $('#MrdNo').val(data.MrdNo);
        //             $('#PatientName').val(data.PatientName);
        //             $('#AgeGender').val(AgeGender);
        //             $('#Phone').val(data.Phone);
        //             $('#Address').val(data.Address);
        //             getPatientTreatment(data.MrdNo);
        //         }
        //     });

        // });



    });
</script>
