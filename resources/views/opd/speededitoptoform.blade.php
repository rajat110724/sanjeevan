<?php $starttime = microtime(true); ?>
<!DOCTYPE html>
<html lang="en" class="default-style {{ userGlobalInputStyleClass() }}">

<head>
    <title>{{projectTitle()}}</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=no,minimum-scale=1,maximum-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Codedthemes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('headerscript')
    <link rel="stylesheet" href="{{url('jquery-ui.css')}}">
    <script src="{{url('jquery-ui.min.js')}}"></script>
    <link rel="stylesheet" href="{{url('style.css')}}">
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
        border: 1px solid #4FAFB8;
        border-radius: 5px;
        margin: 20px 0 1px 0;
        padding: 7px;
        position: relative;
    }

    .form-control {
        min-height: 1px;
        height: 25px;

        font-size: 17px;
    }

    .table th,
    .table td {
        padding: 0.325rem;
        font-weight: bold;
    }

    label {
        font-weight: bold;
    }

    .select {
        height: 32px;
    }

    blink {
        -webkit-animation: 1s linear infinite condemned_blink_effect;
        /* for Safari 4.0 - 8.0 */
        animation: 1s linear infinite condemned_blink_effect;
    }

    /* for Safari 4.0 - 8.0 */
    @-webkit-keyframes condemned_blink_effect {
        0% {
            visibility: hidden;
        }

        50% {
            visibility: hidden;
        }

        100% {
            visibility: visible;
        }
    }

    @keyframes condemned_blink_effect {
        0% {
            visibility: hidden;
        }

        50% {
            visibility: hidden;
        }

        100% {
            visibility: visible;
        }
    }

    .lblclass {
        color: #8b888e;
        font-weight: 400;
    }

    .txtbold {
        font-weight: 600;
    }
    </style>
</head>

<?php 
 if(file_exists('json_files/json-file.json')){ 
    $json = file_get_contents('json_files/json-file.json');
    //Decode JSON
    $json_data = json_decode($json,true);
    $results = array();
    }

    if(file_exists('json_files/timetables_date.json')){ 
        $json2 = file_get_contents('json_files/timetables_date.json');
        //Decode JSON
        $json_data2 = json_decode($json2,true);
        $results2 = array();
        }
        

            //echo $json_data2['items'][0]['Treatment'];
        
    //$data[0]->ConfirmOpto = explode(",",$data[0]->ConfirmOpto);

    $CopyMrdno = Session::get('MrdNo');
    $CopyMrdno2 = Session::get('MrdNo2');
?>
<input type="hidden" value="{{$VisitNo}}" id="copyvisitno">
<input type="hidden" value="{{$VisitDate}}" id="copyvisitdate">
<input type="hidden" value="{{$MrdNo}}" id="copymrdno">

<body class="{{ userGlobalInputStyleClass() }}">
    <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">
            <div class="layout-container">
                <!-- [ Layout content ] Start -->
                <div class="container-fluid flex-grow-1">
                    <div class="form-row align-items-center">
                        <div class="table-responsive" style="overflow-x: hidden;">
                            <div class="row">
                            <div class="col-lg-1">
                                <table id="report-table" class="table table-bordered table-striped mb-0" style="padding: 3px;">
                                        <tbody>
                                            <tr>
                                            <th style="padding: 13px;background-color: white;padding-left: 15px;">
                                <img src="{{url('VLOGO2.jpg')}}" width="75" height="86" />
                                </th>
                                </tr>
                                </tbody>
                                    </table>
                                </div>
                                <div class="col-lg-10" style="padding-left: 0px;">
                                    <table id="report-table" class="table table-bordered table-striped"
                                        style="margin-bottom: 1px;">
                                        <tbody>
                                            <tr >
                                                <td width="47"><input type="text" id="MrdNo" class="form-control"
                                                        placeholder="" value="{{$MrdNo}}" readonly="readonly"
                                                        style="height: 46px;font-size: 20px;font-weight: 700;"></td>
                                                <td width="170"><strong><input type="text" class="form-control"
                                                            placeholder=""
                                                            value="{{strtoupper($ptdata[0]->PatientName)}}"
                                                            readonly="readonly"
                                                            style="height: 46px;font-size: 20px;font-weight: 700;"></strong>
                                                </td>
                                                <td width="25"><input type="text" class="form-control" placeholder=""
                                                        value="{{$ptdata[0]->Age}}" readonly="readonly"
                                                        style="height: 46px;font-size: 20px;"></td>
                                                <td width="50"><input type="text" class="form-control" placeholder=""
                                                        value="{{$ptdata[0]->Gender}}" readonly="readonly"
                                                        style="height: 46px;font-size: 20px;"></td>
                                                <td width="50"><input type="text" class="form-control"
                                                        value="{{$VisitNo}}" id="VisitNo" placeholder=""
                                                        readonly="readonly" style="height: 46px;font-size: 20px;"></td>
                                                <td width="50"><input type="text" class="form-control" placeholder=""
                                                        value="{{$fees}}" id="Fees"
                                                        oninput="changeFees({{$VisitNo}},'{{$VisitDate}}',{{$MrdNo}})"
                                                        <?php if($VisitDate != date('Y-m-d')){?> disabled
                                                        <?php } else{?>disabled<?php } ?>
                                                        style="height: 46px;font-size: 20px;"></td>
                                                <td width="25"><input type="date" id="VisitDate" class="form-control"
                                                        placeholder="" value="{{$VisitDate}}" readonly="readonly"
                                                        style="height: 46px;font-size: 20px;"></td>
                                                <?php if($PtBal > 0){?>
                                                <td width="20" style="color:red;">Bal : {{$PtBal}}</td>
                                                <?php } ?>

                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="card mb-2">
                                        <div class="card-body"
                                            style="padding: 1px;padding-left: 6px;padding-right: 6px">
                                            <div class="card-header" style="padding-top: 5px">
                                                <ul class="nav nav-tabs card-header-tabs nav-responsive-md">
                                                    <li class="nav-item"><a
                                                            class="nav-link <?php if($_GET['page'] == 'tab1'){?>active<?php } else{}?>"
                                                            data-toggle="tab" href="#navs-wc-home" onclick="pressTab(1)"
                                                            style="font-weight: bold;">Optometrist</a></li>
                                                    <li class="nav-item"><a
                                                            class="nav-link <?php if($_GET['page'] == 'consult'){?>active<?php } else{}?>"
                                                            data-toggle="tab" href="#navs-wc-profile"
                                                            onclick="pressTab(2)"
                                                            style="font-weight: bold;">Consultant</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="javascript:void(0)"
                                                            onclick="viewSummary({{$MrdNo}})">OPD Summary</a></li>
                                                    <li class="nav-item"><a class="nav-link" href="javascript:void(0)"
                                                            style="font-weight: bold;"
                                                            onclick="showOTnotes({{$MrdNo}})">O.T. Notes</a></li>
                                                    <li class="nav-item"><a class="nav-link"
                                                            href="javascript:void(0)">O.T. Notes Other</a></li>
                                                            <li class="nav-item" style="background-color: rgb(65, 110, 110);height: 30px;"><a class="nav-link"
                                                            href="javascript:void(0)" id="prevoptcons" style="padding-top: 5px;color: white;"></a></li>
                                                            <li class="nav-item"><a class="nav-link"
                                                            href="javascript:void(0)"></a></li>
                                                            <li class="nav-item" style="background-color: rgb(79, 175, 184);height: 30px;"><a class="nav-link"
                                                            href="javascript:void(0)" style="padding-top: 5px;color: white;">Total : &nbsp; {{$totalPatient}}</a></li>
                                                            <li class="nav-item" style="background-color: rgb(65, 110, 110);height: 30px;"><a class="nav-link"
                                                            href="javascript:void(0)" style="padding-top: 5px;color: white;">Check : &nbsp; {{$totalCheckPatient}}</a></li>
                                                            <li class="nav-item" style="background-color: rgb(65, 110, 110);height: 30px;"><a class="nav-link"
                                                            href="javascript:void(0)" style="padding-top: 5px;color: white;">Uncheck : &nbsp; {{$totalUncheckPatient}}</a></li>


                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-lg-1" style="padding-left: 0px;">

                                    <table id="report-table" class="table table-bordered table-striped mb-0">
                                        <tbody style="height: 100px;display: inline-block;overflow: auto;">
                                            @foreach($visitList as $result)
                                            <tr 
                                            <?php if(date('Y-m-d') == $result->VisitDate){?> 
                                            style="cursor: pointer;background-color: cadetblue;"
                                            <?php } else{?>
                                                style="cursor: pointer;"
                                                <?php } ?> id="VisitCol{{$result->VisitNo}}"
                                                onclick="getVisitDetails({{$MrdNo}},{{$result->VisitNo}},'{{$result->VisitDate}}')">
                                                <th>{{$result->VisitNo}}</th>
                                                <th>{{date('d/m/Y', strtotime($result->VisitDate))}}</th>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                

                            </div>
                        </div>
                    </div>
                    <input type="hidden" value="{{$VisitNo}}" id="PrevVal">
                    <input type="hidden" value="{{date('Y-m-d')}}" id="CurrDate">
                    <input type="hidden" value="{{ canUpdateBackDate() ? '1' : '0' }}" id="CanUpdateBackDate">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-2">
                                <div class="card-body" style="padding: 1px;padding-left: 6px;padding-right: 6px">

                                    <input type="hidden" id="pageval" value="{{$_GET['page']}}">
                                    <div class="tab-content">
                                        <div class="tab-pane fade <?php if($_GET['page'] == 'tab1'){?>show active<?php }  else{}?>"
                                            id="navs-wc-home">
                                          
                                        </div><!-- Close Tab 1-->
                                        <!-- Open Tab 2 -->
                                        <div class="tab-pane fade <?php if($_GET['page'] == 'consult'){?>show active<?php } else{}?>"
                                            id="navs-wc-profile">
                                            
                                        </div>
                                        <div class="tab-pane fade" id="navs-wc-summary">
                                            <div class="col-sm-12 sub_btn"
                                                style="padding-top:10px;padding-bottom:10px;">
                                                <button class="btn btn-primary" type="button"
                                                    onclick="viewSummary({{$MrdNo}})">View Summary</button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- [ Layout content ] Start -->
    <!-- [ Layout container ] End -->
    <!-- Overlay -->
    <script src="{{url('assets/js/jquery-3.6.0.min.js')}}"></script>
   
    <div class="layout-overlay layout-sidenav-toggle"></div><!-- [ Layout wrapper] End -->
    <!-- Modal -->
    @include('footerscript')

    <script>
        function addNewSpClinic() {
        $('#Spaction').val('Save');
        $('#Spid').val('');
        $('#SpClinicName').val('');
        $('#SpName').val('');
        $('#drugbtn').text("Save");
        $('#specclinictitle').html(
            "Add <span class='font-weight-light'>Specility Clinic</span>");
            spec_clinic_lists();

    }

    function spec_clinic_lists() {
        $.ajax({
            url: "{{ url('viewSpecialityClinicList') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}'
            },
            success: function(data) {
                //console.log(data);
                $('#speccliniccustresult').html(data);
            }
        });
    }

    function cliniclists() {
        $.ajax({
            url: "{{ url('getSpecClinic') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}'
            },
            success: function(data) {
                //console.log(data);
                $('#ClinicName').html(data);
            }
        });
    }

  

    function saveSpecialityClinic() {
        var SpClinicName = $('#SpClinicName').val();
        var SpName = $('#SpName').val();
        var action = $('#Spaction').val();
        var id = $('#Spid').val();
        $.ajax({
            url: "{{ url('saveSpecialityClinic') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                ClinicName: SpClinicName,
                Name: SpName,
                action: action,
                id: id
            },
            beforeSend: function() {
                $('#specclinicbtn').attr('disabled', 'disabled');
                $('#specclinicbtn').text('Please Wait...');
            },
            success: function(data) {
                cliniclists();
                $('#ClinicName').attr("selected",true).val('');
                $('#SpecDocName').attr("selected",true).val('');
                $('#modal-report-spec').modal('hide');
                $('#Spaction').val('Save');
                $('#Spid').val('');
                $('#specclinicbtn').attr('disabled', false);
                $('#specclinicbtn').text('Submit');
                

            }
        });
    }

        function getSpecConsultant(val) {
        $.ajax({
            url: "{{ url('getSpecConsultant') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                val:val
            },
            success: function(data) {
                //console.log(data);
                $('#SpecDocName').html(data);
            }
        });
    }

        function getTreatmentList(){
        var query = $('#Treatment').val();
            var len = query.length;
            if(len > 0){
            if (query != '') {
                $.ajax({
                    url: "{{ url('fetchData') }}",
                    method: "POST",
                    data: {
                        query: query,
                        _token: '{{csrf_token()}}'
                    },
                    success: function(data) {
                        console.log(data);
                        $('#TreatmentList').fadeIn();
                        $('#TreatmentList').html(data);
                    }
                });
            }
        }
        else{
            $('#TreatmentList').fadeOut();
            getRecords(query);
        }
        
    }
   

    function dlRestoreValue(i) {

        let t = $('#' + i);
        if (t.val() === '') {

            if (t.attr('org-placeholder') !== t.attr('placeholder')) {
                t.val(t.attr('placeholder'));
            }

            t.attr('placeholder', '');
            if (t.val() === '') {
                t.attr('placeholder', t.attr('org-placeholder'));
            }

        }

    }

    function dlShowAllOnArrowClick(i) {

        $('#' + i)
            .on('click', function(e) {

                let t = $(this);
                if ((t.width() - (e.clientX - t.offset().left)) < 14) {
                    if (t.val() !== "") {
                        t.attr('placeholder', t.val());
                        t.val('');
                    }
                } else {
                    dlRestoreValue(i)
                }
            })

            .on('mouseleave', function() {
                dlRestoreValue(this.id);
            })


            .on('mouseenter', function() {
                if (!$(this).is("[org-placeholder]")) $(this).attr('org-placeholder', $(this).attr('placeholder'));
            })

    }
    dlShowAllOnArrowClick('ReOcMov');
    dlShowAllOnArrowClick('LeOcMov');
    dlShowAllOnArrowClick('ReLids');
    dlShowAllOnArrowClick('LeLids');
    dlShowAllOnArrowClick('ReConj');
    dlShowAllOnArrowClick('LeConj');
    dlShowAllOnArrowClick('ReCornea');
    dlShowAllOnArrowClick('LeCornea');
    dlShowAllOnArrowClick('ReCorneaRemark');
    dlShowAllOnArrowClick('ReAntChamber');
    dlShowAllOnArrowClick('LeAntChamber');
    dlShowAllOnArrowClick('ReIris');
    dlShowAllOnArrowClick('LeIris');
    dlShowAllOnArrowClick('RePupil');
    dlShowAllOnArrowClick('LePupil');
    dlShowAllOnArrowClick('ReLens');
    dlShowAllOnArrowClick('LeLens');
    dlShowAllOnArrowClick('ReLens2');
    dlShowAllOnArrowClick('LeLens2');
    dlShowAllOnArrowClick('ReNlp');
    dlShowAllOnArrowClick('LeNlp');



    function getDialated() {
        if ($('#Dialated').prop('checked') == true) {
            $('#ConsDialated').val(1).prop('checked', true);
            $('#Dialated').val(1).prop('checked', true);
        } else {
            $('#Dialated').val(0).prop('checked', false);
            $('#ConsDialated').val(0).prop('checked', false);
            $('#DiaEye').val('BE').attr("selected", true);
            $('#ConsDiaEye').val('BE').attr("selected", true);
        }
    }

    function getConsDialated() {
        if ($('#ConsDialated').prop('checked') == true) {
            $('#ConsDialated').val(1).prop('checked', true);
            $('#Dialated').val(1).prop('checked', true);
        } else {
            $('#Dialated').val(0).prop('checked', false);
            $('#ConsDialated').val(0).prop('checked', false);
            $('#DiaEye').val('BE').attr("selected", true);
            $('#ConsDiaEye').val('BE').attr("selected", true);
        }
    }

    function getDiaEye(val) {
        if (val === '' || val === null || val === undefined) {
            if ($('#ConsDiaEye option[value=""]').length) {
                $('#ConsDiaEye').val('').attr("selected", true);
            }
            $('#DiaEye').val('BE').attr("selected", true);
            $('#ConsDialated').prop('checked', false);
            $('#Dialated').prop('checked', false);
        } else {
            $('#DiaEye').val(val).attr("selected", true);
            $('#ConsDiaEye').val(val).attr("selected", true);
            $('#ConsDialated').prop('checked', true);
            $('#Dialated').prop('checked', true);
        }
    }

    function showOTnotes(mrdno) {
        setTimeout(function() {
            window.open(
                '/{{projectUrl()}}opdOtNotesReport/' + mrdno, 'popUpWindow3',
                'height=1000,width=900,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
            );
        }, 1);
    }
    function getPrevOptoCons(mrdno,visitdate){
        $.ajax({
            url: "{{ url('getPrevOptoCons') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                mrdno: mrdno,
                visitdate:visitdate
            },
            success: function(data) {
                //console.log(data);
                $('#prevoptcons').html(data);
            }
        });
    }
    function getOptoVisitDetails(mrdno, visitno, visitdate) {
        getPrevOptoCons(mrdno,visitdate);
        var CurrDate = $('#CurrDate').val();
        $.ajax({
            url: "{{ url('getVisitDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                mrdno: mrdno,
                visitno: visitno,
                visitdate: visitdate
            },
            success: function(data) {
                //console.log(data);
                var res = JSON.parse(data);
                var result = res.result;
                $('#id').val(result.id)
                $('#VisitNo').val(result.VisitNo)
                $('#VisitDate').val(result.VisitDate)
                $('#OptVisitNo').val(result.VisitNo)
                $('#OptVisitDate').val(result.VisitDate)
                $('#ConsVisitNo').val(result.VisitNo)
                $('#ConsVisitDate').val(result.VisitDate)
                $('#RefBy').val(result.RefBy);
                $('#ConfirmConsult').val(result.ConfirmConsult).attr("selected", true);
                $("#ConfirmOpto").val(result.ConfirmOpto).attr("selected", true);
                $('#Complaint1').val(result.Complaint1);
                $('#CompDays1').val(result.CompDays1).attr("selected", true);
                $('#CompEyes1').val(result.CompEyes1).attr("selected", true);
                $('#Complaint2').val(result.Complaint2);
                $('#CompDays2').val(result.CompDays2).attr("selected", true);
                $('#CompEyes2').val(result.CompEyes2).attr("selected", true);
                $('#Complaint3').val(result.Complaint3);
                $('#CompDays3').val(result.CompDays3).attr("selected", true);
                $('#CompEyes3').val(result.CompEyes3).attr("selected", true);
                $('#PastHistory').val(result.PastHistory);
                $('#SrSphRe').val(result.SrSphRe);
                $('#SrCylRe').val(result.SrCylRe);
                $('#SrAxisRe').val(result.SrAxisRe);
                $('#SrNearAddRe').val(result.SrNearAddRe);
                $('#SrVaGlassRe').val(result.SrVaGlassRe);
                $('#SrNvRe').val(result.SrNvRe);
                $('#SrSphLe').val(result.SrSphLe);
                $('#SrCylLe').val(result.SrCylLe);
                $('#SrAxisLe').val(result.SrAxisLe);
                $('#SrNearAddLe').val(result.SrNearAddLe);
                $('#SrVaGlassLe').val(result.SrVaGlassLe);
                $('#SrNvLe').val(result.SrNvLe);
                $('#GlassType').val(result.GlassType);
                $('#Uses').val(result.Uses);
                $('#Remarks').val(result.Remarks);
                $('#VaRe').val(result.VaRe);
                $('#VaReNear').val(result.VaReNear);
                $('#VaPhRe').val(result.VaPhRe);
                $('#OgRe').val(result.OgRe);
                $('#VaLe').val(result.VaLe);
                $('#VaLeNear').val(result.VaLeNear);
                $('#VaPhLe').val(result.VaPhLe);
                $('#OgLe').val(result.OgLe);
                $('#PgSphRe').val(result.PgSphRe);
                $('#PgCylRe').val(result.PgCylRe);
                $('#PgCylRe').val(result.PgCylRe);
                $("input[name='PgAxisRe']").val(result.PgAxisRe);
                $('#PgNearAddRe').val(result.PgNearAddRe);
                $('#PgSphLe').val(result.PgSphLe);
                $('#PgCylLe').val(result.PgCylLe);
                $('#PgNearAddLe').val(result.PgNearAddLe);
                $("input[name='PgAxisLe']").val(result.PgAxisLe);
                $('#ColorVision').val(result.ColorVision);
                $("input[name='IopNctRe']").val(result.IopNctRe);
                $("input[name='IopNctLe']").val(result.IopNctLe);
                $("input[name='IopAtRe']").val(result.IopAtRe);
                $("input[name='IopAtLe']").val(result.IopAtLe);
                $("input[name='RefSphRe']").val(result.RefSphRe);
                $("input[name='RefCylRe']").val(result.RefCylRe);
                $("input[name='RefAxisRe']").val(result.RefAxisRe);
                $("input[name='RefK1Re']").val(result.RefK1Re);
                $("input[name='RefK1AxisRe']").val(result.RefK1AxisRe);
                $("input[name='RefK2Re']").val(result.RefK2Re);
                $("input[name='RefK2AxisRe']").val(result.RefK2AxisRe);
                $("input[name='RefDiffRe']").val(result.RefDiffRe);
                $("input[name='RefSphLe']").val(result.RefSphLe);
                $("input[name='RefCylLe']").val(result.RefCylLe);
                $("input[name='RefAxisLe']").val(result.RefAxisLe);
                $("input[name='RefK1Le']").val(result.RefK1Le);
                $("input[name='RefK1AxisLe']").val(result.RefK1AxisLe);
                $("input[name='RefK2Le']").val(result.RefK2Le);
                $("input[name='RefK2AxisLe']").val(result.RefK2AxisLe);
                $("input[name='RefDiffLe']").val(result.RefDiffLe);
                if (result.ChkDm == 'DM') {
                    $("input[name='ChkDm']").val(result.ChkDm).attr('checked', true);
                } else {
                    $("input[name='ChkDm']").val(result.ChkDm).attr('checked', false);
                }

                if (result.ChkHt == 'HT') {
                    $("input[name='ChkHt']").val(result.ChkHt).attr('checked', true);
                } else {
                    $("input[name='ChkHt']").val(result.ChkHt).attr('checked', false);
                }

                if (result.ChkCad == 'C.A.D') {
                    $("input[name='ChkCad']").val(result.ChkCad).attr('checked', true);
                } else {
                    $("input[name='ChkCad']").val(result.ChkCad).attr('checked', false);
                }

                if (result.ChkProst == 'Prost.') {
                    $("input[name='ChkProst']").val(result.ChkProst).attr('checked', true);
                } else {
                    $("input[name='ChkProst']").val(result.ChkProst).attr('checked', false);
                }

                if (result.ChkCopd == 'COPD') {
                    $("input[name='ChkCopd']").val(result.ChkCopd).attr('checked', true);
                } else {
                    $("input[name='ChkCopd']").val(result.ChkCopd).attr('checked', false);
                }

                if (result.ChkOther == 'Other') {
                    $("input[name='ChkOther']").val(result.ChkOther).attr('checked', true);
                } else {
                    $("input[name='ChkOther']").val(result.ChkOther).attr('checked', false);
                }
                $('#dmtext').val(result.DmFrom);
                $('#dmtext2').val(result.HtFrom);
                $('#dmtext3').val(result.ProstFrom);
                $('#dmtext4').val(result.CopdFrom);
                $('#dmtext5').val(result.CadFrom);
                $('#dmtext6').val(result.OtherFrom);

                $('#DmPeriod').val(result.DmPeriod).attr('selected', true);
                $('#HtPeriod').val(result.HtPeriod).attr('selected', true);
                $('#CadPeriod').val(result.CadPeriod).attr('selected', true);
                $('#ProstPeriod').val(result.ProstPeriod).attr('selected', true);
                $('#CopdPeriod').val(result.CopdPeriod).attr('selected', true);
                $('#OtherPeriod').val(result.OtherPeriod).attr('selected', true);
                $('#AllergyHistory').val(result.AllergyHistory);
                $('#MedicalHistory').val(result.MedicalHistory);
                $('#convare').html(result.SrVaGlassRe)
                $('#convale').html(result.SrVaGlassLe)
                $('#connvre').html(result.IopNctRe)
                $('#connvle').html(result.IopNctLe)
                applyBackDateUi(visitdate);
            }
        });
    }

    function getConsultVisitDetails(mrdno, visitno, visitdate) {
        getPrevOptoCons(mrdno,visitdate);
        var CurrDate = $('#CurrDate').val();
        $.ajax({
            url: "{{ url('getConsultVisitDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                mrdno: mrdno,
                visitno: visitno,
                visitdate: visitdate
            },
            success: function(data) {
                console.log(data);

                var res = JSON.parse(data);
                var result = res.result;
                var result2 = res.result2;
                $('#consid').val(result.id)
                $('#VisitNo').val(result.VisitNo)
                $('#VisitDate').val(result.VisitDate)
                $('#OptVisitNo').val(result.VisitNo)
                $('#OptVisitDate').val(result.VisitDate)
                $('#ConsVisitNo').val(result.VisitNo)
                $('#ConsVisitDate').val(result.VisitDate)
                $('#ReOcMov').val(result.ReOcMov);
                $('#LeOcMov').val(result.LeOcMov);
                $('#OrbitalRe').val(result.OrbitalRe);
                $('#OrbitalLe').val(result.OrbitalLe);
                $('#ReLids').val(result.ReLids);
                $('#LeLids').val(result.LeLids);
                $('#ReConj').val(result.ReConj);
                $('#LeConj').val(result.LeConj);
                $('#ReCornea').val(result.ReCornea);
                $('#LeCornea').val(result.LeCornea);
                $('#ReCorneaRemark').val(result.ReCorneaRemark);
                $('#LeCorneaRemark').val(result.LeCorneaRemark);
                $('#ReAntChamber').val(result.ReAntChamber);
                $('#LeAntChamber').val(result.LeAntChamber);
                $('#ReIris').val(result.ReIris);
                $('#LeIris').val(result.LeIris);
                $('#RePupil').val(result.RePupil);
                $('#LePupil').val(result.LePupil);
                $('#ReLens').val(result.ReLens);
                $('#LeLens').val(result.LeLens);
                $('#ReLens2').val(result.ReLens2);
                $('#LeLens2').val(result.LeLens2);
                $('#ReNlp').val(result.ReNlp);
                $('#LeNlp').val(result.LeNlp);
                $('#CouncRemark').val(result.CouncRemark);
                $('#ReMedia').val(result.ReMedia);
                $('#LeMedia').val(result.LeMedia);
                $('#ReOptDisc').val(result.ReOptDisc);
                $('#LeOptDisc').val(result.LeOptDisc);
                $('#FundusRemark').val(result.FundusRemark);
                $("input[name='AlRe']").val(result.AlRe);
                $("input[name='AlLe']").val(result.AlLe);
                $("input[name='WtwRe']").val(result.WtwRe);
                $("input[name='WtwLe']").val(result.WtwLe);
                $("input[name='IOL1']").val(result.IOL1);
                $("input[name='IOL2']").val(result.IOL2);
                $("input[name='IOL4']").val(result.IOL4);
                $("input[name='IOL3']").val(result.IOL3);
                $("input[name='IOL5']").val(result.IOL5);
                $("input[name='IOL6']").val(result.IOL6);
                $("#Diagnosis").val(result.Diagnosis);
                $("#Advice").val(result.Advice);
                $("#Remark").val(result.Remark);
                $("#ReferTo").val(result.ReferTo);
                $('#InvStName').val(result.InvStName);
                $("#BP").val(result.BP);

                $("#Treatment").val(result2.Treatment);
                if (result2.TreatChk1 == 1) {
                    $("#TreatChk1").val(1).attr('checked', true);
                } else {
                    $("#TreatChk1").val(0).attr('checked', false);
                }
                $("#TreatName1").val(result2.TreatName1);
                $("#TreatType1").val(result2.TreatType1).attr('selected', true);
                $("#TreatDose1").val(result2.TreatDose1).attr('selected', true);
                $("#TreatFreq1").val(result2.TreatFreq1).attr('selected', true);
                $("#TreatDur1").val(result2.TreatDur1).attr('selected', true);
                $("#TreatEye1").val(result2.TreatEye1).attr('selected', true);

                if (result2.TreatChk2 == 1) {
                    $("#TreatChk2").val(1).attr('checked', true);
                } else {
                    $("#TreatChk2").val(0).attr('checked', false);
                }
                $("#TreatName2").val(result2.TreatName2);
                $("#TreatType2").val(result2.TreatType2).attr('selected', true);
                $("#TreatDose2").val(result2.TreatDose2).attr('selected', true);
                $("#TreatFreq2").val(result2.TreatFreq2).attr('selected', true);
                $("#TreatDur2").val(result2.TreatDur2).attr('selected', true);
                $("#TreatEye2").val(result2.TreatEye2).attr('selected', true);

                if (result2.TreatChk3 == 1) {
                    $("#TreatChk3").val(1).attr('checked', true);
                } else {
                    $("#TreatChk3").val(0).attr('checked', false);
                }
                $("#TreatName3").val(result2.TreatName3);
                $("#TreatType3").val(result2.TreatType3).attr('selected', true);
                $("#TreatDose3").val(result2.TreatDose3).attr('selected', true);
                $("#TreatFreq3").val(result2.TreatFreq3).attr('selected', true);
                $("#TreatDur3").val(result2.TreatDur3).attr('selected', true);
                $("#TreatEye3").val(result2.TreatEye3).attr('selected', true);

                if (result2.TreatChk4 == 1) {
                    $("#TreatChk4").val(1).attr('checked', true);
                } else {
                    $("#TreatChk4").val(0).attr('checked', false);
                }
                $("#TreatName4").val(result2.TreatName4);
                $("#TreatType4").val(result2.TreatType4).attr('selected', true);
                $("#TreatDose4").val(result2.TreatDose4).attr('selected', true);
                $("#TreatFreq4").val(result2.TreatFreq4).attr('selected', true);
                $("#TreatDur4").val(result2.TreatDur4).attr('selected', true);
                $("#TreatEye4").val(result2.TreatEye4).attr('selected', true);

                if (result2.TreatChk5 == 1) {
                    $("#TreatChk5").val(1).attr('checked', true);
                } else {
                    $("#TreatChk5").val(0).attr('checked', false);
                }
                $("#TreatName5").val(result2.TreatName5);
                $("#TreatType5").val(result2.TreatType5).attr('selected', true);
                $("#TreatDose5").val(result2.TreatDose5).attr('selected', true);
                $("#TreatFreq5").val(result2.TreatFreq5).attr('selected', true);
                $("#TreatDur5").val(result2.TreatDur5).attr('selected', true);
                $("#TreatEye5").val(result2.TreatEye5).attr('selected', true);

                if (result2.TreatChk6 == 1) {
                    $("#TreatChk6").val(1).attr('checked', true);
                } else {
                    $("#TreatChk6").val(0).attr('checked', false);
                }
                $("#TreatName6").val(result2.TreatName6);
                $("#TreatType6").val(result2.TreatType6).attr('selected', true);
                $("#TreatDose6").val(result2.TreatDose6).attr('selected', true);
                $("#TreatFreq6").val(result2.TreatFreq6).attr('selected', true);
                $("#TreatDur6").val(result2.TreatDur6).attr('selected', true);
                $("#TreatEye6").val(result2.TreatEye6).attr('selected', true);

                if (result2.TreatChk7 == 1) {
                    $("#TreatChk7").val(1).attr('checked', true);
                } else {
                    $("#TreatChk7").val(0).attr('checked', false);
                }
                $("#TreatName7").val(result2.TreatName7);
                $("#TreatType7").val(result2.TreatType7).attr('selected', true);
                $("#TreatDose7").val(result2.TreatDose7).attr('selected', true);
                $("#TreatFreq7").val(result2.TreatFreq7).attr('selected', true);
                $("#TreatDur7").val(result2.TreatDur7).attr('selected', true);
                $("#TreatEye7").val(result2.TreatEye7).attr('selected', true);

                if (result2.TreatChk8 == 1) {
                    $("#TreatChk8").val(1).attr('checked', true);
                } else {
                    $("#TreatChk8").val(0).attr('checked', false);
                }
                $("#TreatName8").val(result2.TreatName8);
                $("#TreatType8").val(result2.TreatType8).attr('selected', true);
                $("#TreatDose8").val(result2.TreatDose8).attr('selected', true);
                $("#TreatFreq8").val(result2.TreatFreq8).attr('selected', true);
                $("#TreatDur8").val(result2.TreatDur8).attr('selected', true);
                $("#TreatEye8").val(result2.TreatEye8).attr('selected', true);

                if (result2.TreatChk9 == 1) {
                    $("#TreatChk9").val(1).attr('checked', true);
                } else {
                    $("#TreatChk9").val(0).attr('checked', false);
                }
                $("#TreatName9").val(result2.TreatName9);
                $("#TreatType9").val(result2.TreatType9).attr('selected', true);
                $("#TreatDose9").val(result2.TreatDose9).attr('selected', true);
                $("#TreatFreq9").val(result2.TreatFreq9).attr('selected', true);
                $("#TreatDur9").val(result2.TreatDur9).attr('selected', true);
                $("#TreatEye9").val(result2.TreatEye9).attr('selected', true);

                if (result2.TreatChk10 == 1) {
                    $("#TreatChk10").val(1).attr('checked', true);
                } else {
                    $("#TreatChk10").val(0).attr('checked', false);
                }
                $("#TreatName10").val(result2.TreatName10);
                $("#TreatType10").val(result2.TreatType10).attr('selected', true);
                $("#TreatDose10").val(result2.TreatDose10).attr('selected', true);
                $("#TreatFreq10").val(result2.TreatFreq10).attr('selected', true);
                $("#TreatDur10").val(result2.TreatDur10).attr('selected', true);
                $("#TreatEye10").val(result2.TreatEye10).attr('selected', true);
                applyBackDateUi(visitdate);
                if (typeof syncConsCostCoatedFooter === 'function') {
                    syncConsCostCoatedFooter();
                }
           
            }
        });
    }

    function getVisitDetails(mrdno, visitno, visitdate) {
        //alert(visitno);alert(visitdate);
        var PrevVal = $('#PrevVal').val();
        //alert(PrevVal);
        $('#VisitCol' + PrevVal).css("background-color", "");
        $('#copymrdno').val(mrdno);
        $('#copyvisitno').val(visitno);
        $('#copyvisitdate').val(visitdate);
        $('#PrevVal').val(visitno);
        $('#VisitCol' + visitno).css("background-color", "cadetblue");
        var pageval = $('#pageval').val();
        // if (pageval == 'tab1') {
        //     getOptoVisitDetails(mrdno, visitno, visitdate);
        // } else {
        //     getConsultVisitDetails(mrdno, visitno, visitdate);
        // }
        getOptoVisitDetails(mrdno, visitno, visitdate);
        getConsultVisitDetails(mrdno, visitno, visitdate);
    }

    function corrRef(orgval, crval) {
        var val = $('#' + orgval).val();
        $('#' + crval).val(val);
    }

    function otNotes() {
        var MrdNo = $('#MrdNo').val();
        setTimeout(function() {
            window.open(
                '/{{projectUrl()}}addOtNotes2/' + MrdNo, 'otnotes',
                'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=1500, height=1000'
            );
        }, 1);
    }

    function otNotesOther() {
        var MrdNo = $('#MrdNo').val();
        setTimeout(function() {
            window.open(
                '/{{projectUrl()}}addOtNotesOther2/' + MrdNo, 'otnotesother',
                'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=1500, height=1000'
            );
        }, 1);
    }



    function treatcheck(val) {
        if ($('#' + val).prop('checked') == true) {
            $('#' + val).val(1);
        } else {
            $('#' + val).val(0);
        }
    }

    function addNewDrug() {
        $('#drugaction').val('Save');
        $('#drugid').val('');
        $('#DrugName').val('');
        $('#DrugType').val('').attr("selected", true);
        $('#DrugDose').val('').attr("selected", true);
        $('#DrugFreq').val('').attr("selected", true);
        $('#drugbtn').text("Save");
        $('#drugtitle').html(
            "Add <span class='font-weight-light'>Drug</span>");
        procedure_lists();

    }

    function procedure_lists() {
        $.ajax({
            url: "{{ url('viewDrugList') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}'
            },
            success: function(data) {
                //console.log(data);
                $('#drugcustresult').html(data);
            }
        });
    }

    function drugList() {
        $.ajax({
            url: "{{ url('saveDrugList') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}'
            },
            success: function(data) {
                $('.treatments').html(data);

            }
        });
    }

    function saveDrug() {
        var Type = $('#DrugType').val();
        var Name = $('#DrugName').val();
        var Dose = $('#DrugDose').val();
        var Freq = $('#DrugFreq').val();
        var MrdNo = $('#MrdNo').val();
        var VisitDate = $('#VisitDate').val();
        var VisitNo = $('#VisitNo').val();
        var action = $('#drugaction').val();
        var id = $('#drugid').val();
        $.ajax({
            url: "{{ url('saveDrug') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                Type: Type,
                Name: Name,
                Dose: Dose,
                Freq: Freq,
                action: action,
                id: id
            },
            beforeSend: function() {
                $('#drugbtn').attr('disabled', 'disabled');
                $('#drugbtn').text('Please Wait...');
            },
            success: function(data) {

                $('#modal-report656').modal('hide');
                $('#drugaction').val('Save');
                $('#drugid').val('');
                $('#drugbtn').attr('disabled', false);
                $('#drugbtn').text('Submit');
                drugList();
                //window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + VisitDate + "/" + VisitNo + "?page=consult";  

            }
        });
    }


    function addNewSpecInst(idval, type) {
        $('#specinstaction').val('Save');
        $('#specinstid').val('');
        $('#SpecInstName').val('');
        $('#SpecInstDetails').val('');
        $('#specinstcmbid').val(idval);
        $('#SpecInstType').val(type).attr("selecetd", true);
        $('#specinstbtn').text("Save");
        $('#specinsttitle').html(
            "Add <span class='font-weight-light'>New</span>");
        specinstlists(idval, type);

    }

    function specinstlists(idval, type) {
        $.ajax({
            url: "{{ url('viewSpecInstList') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                Type: type
            },
            success: function(data) {
                //console.log(data);
                $('#specinstcustresult').html(data);
            }
        });
    }

    function specInst_List() {
        var idval = $('#specinstcmbid').val();
        var Type = $('#SpecInstType').val();
        $.ajax({
            url: "{{ url('saveSpecInstList') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                Type: Type
            },
            success: function(data) {
                $('#' + idval).html(data);

            }
        });
    }

    function saveSpecInst() {
        var SpecInstName = $('#SpecInstName').val();
        var SpecInstDetails = $('#SpecInstDetails').val();
        var SpecInstType = $('#SpecInstType').val();
        var action = $('#specinstaction').val();
        var id = $('#specinstid').val();
        $.ajax({
            url: "{{ url('saveSpecInst') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                SpecInstName: SpecInstName,
                SpecInstDetails: SpecInstDetails,
                SpecInstType: SpecInstType,
                action: action,
                id: id
            },
            beforeSend: function() {
                $('#specinstbtn').attr('disabled', 'disabled');
                $('#specinstbtn').text('Please Wait...');
            },
            success: function(data) {

                $('#modal-report-inst').modal('hide');
                $('#specinstaction').val('Save');
                $('#specinstid').val('');
                $('#specinstbtn').attr('disabled', false);
                $('#specinstbtn').text('Submit');
                specInst_List();

                //window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + VisitDate + "/" + VisitNo + "?page=consult";  

            }
        });
    }


    function getSpecInstDetails(val, detailsid) {
        if (val == '') {
            $('#' + detailsid).val('');
        }
        $.ajax({
            url: "{{ url('getSpecInstDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                val: val
            },

            success: function(data) {
                //console.log(data);
                if (val != '') {
                    $('#' + detailsid).val(data);
                } else {
                    $('#' + detailsid).val('');
                }

            }
        });
    }

    function changeFees(visitno, visitdate, mrdno) {
        var Fees = $('#Fees').val();
        $.ajax({
            url: "{{ url('changeFees') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                visitno: visitno,
                visitdate: visitdate,
                mrdno: mrdno,
                Fees: Fees
            },

            success: function(data) {


            }
        });
    }

    function getReviewDays(val) {
        $.ajax({
            url: "{{ url('getReviewDays') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                val: val
            },
            success: function(data) {
                //console.log(data);
                var res = JSON.parse(data);
                var dayname = res.dayname;
                var days = res.days;
                if (dayname == 'Sun') {
                    $('#sundayerrormsg').show();
                    $('#alldaymsg').html('');
                } else {
                    $('#sundayerrormsg').hide();
                    $('#alldaymsg').html(dayname);
                }
                $('#ReviewDay').val(days);
                $('#Review').val('days').attr("selected",true);
            }
        });
    }

    function getTreatNameDetails(name, dose, freq) {
        var treatname = $('#' + name).val();
        $.ajax({
            url: "{{ url('getTreatNameDetails') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                name: treatname
            },
            dataType: "json",
            success: function(data) {
                //console.log(data);
                //$('#' + dose).val(data.Dose);
                //$('#' + freq).val(data.Freq);
            }
        });
    }

    function getOptoValue(optval, conval) {
        var opt_val = $('#' + optval).val();
        $('#' + conval).html(opt_val);
    }

    function success_toast() {
        var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
        $.growl.notice({
            title: 'Success',
            message: 'Record Saved Successfully!',
            location: isRtl ? 'tl' : 'tr'
        });
    }

    function axisComp(cyl, axis) {
        var cyl = $('#' + cyl).val();
        if (cyl != '') {
            $('#' + axis).attr('required', true);
        } else {
            $('#' + axis).attr('required', false);
        }
    }

    function pressTab(val) {
        if (val == 1) {
            $('#pageval').val('tab1');
        } else {
            $('#pageval').val('consult');
        }

    }

    function exitcoun() {
        window.close();
        window.opener.location.reload(true);
    }

    function copy() {
        var MrdNo = $('#copymrdno').val();
        var VisitNo = $('#copyvisitno').val();
        var VisitDate = $('#copyvisitdate').val();
        //alert(MrdNo);alert(VisionNo);alert(VisitDate);
        //window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + VisitDate + "/" + VisionNo + "?page=tab1&action=copy"; 

        $.ajax({
            url: "{{ url('copyRecord') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                MrdNo: MrdNo,
                VisitNo: VisitNo,
                VisitDate: VisitDate
            },
            beforeSend: function() {
                $('#copybutton').attr('disabled', 'disabled');
                $('#copybutton').text('...');
            },
            success: function(data) {
                //alert("Record Copied");
                // $('#pastebutton').attr('disabled', false);
                // $('#pastebutton').text('Paste');
                $('#copybutton').attr("disabled", false);
                $('#copybutton').text('Copy');

            }
        });
    }

    function paste() {
        // var MrdNo = $('#copymrdno').val();
        //  var VisitNo = $('#copymrdno').val();
        //   var VisitDate = $('#copyvisitdate').val();
        $.ajax({
            url: "{{ url('pasteRecord') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}'
            },
            beforeSend: function() {
                $('#pastebutton').attr('disabled', 'disabled');
                $('#pastebutton').text('...');
            },
            success: function(data) {
                //console.log(data);exit();
                //alert("Record Pasted Successfully!");
                $('#pastebutton').attr('disabled', false);
                $('#pastebutton').text('Paste');
                var res = JSON.parse(data);
                var result = res.result;
                $('#RefBy').val(result.RefBy);
                $('#ConfirmConsult').val(result.ConfirmConsult).attr("selected", true);
                $("#ConfirmOpto").val(result.ConfirmOpto).attr("selected", true);
                $('#Complaint1').val(result.Complaint1);
                $('#CompDays1').val(result.CompDays1).attr("selected", true);
                $('#CompEyes1').val(result.CompEyes1).attr("selected", true);
                $('#Complaint2').val(result.Complaint2);
                $('#CompDays2').val(result.CompDays2).attr("selected", true);
                $('#CompEyes2').val(result.CompEyes2).attr("selected", true);
                $('#Complaint3').val(result.Complaint3);
                $('#CompDays3').val(result.CompDays3).attr("selected", true);
                $('#CompEyes3').val(result.CompEyes3).attr("selected", true);
                $('#PastHistory').val(result.PastHistory);
                $('#SrSphRe').val(result.SrSphRe);
                $('#SrCylRe').val(result.SrCylRe);
                $('#SrAxisRe').val(result.SrAxisRe);
                $('#SrNearAddRe').val(result.SrNearAddRe);
                $('#SrVaGlassRe').val(result.SrVaGlassRe);
                $('#SrNvRe').val(result.SrNvRe);
                $('#SrSphLe').val(result.SrSphLe);
                $('#SrCylLe').val(result.SrCylLe);
                $('#SrAxisLe').val(result.SrAxisLe);
                $('#SrNearAddLe').val(result.SrNearAddLe);
                $('#SrVaGlassLe').val(result.SrVaGlassLe);
                $('#SrNvLe').val(result.SrNvLe);
                $('#GlassType').val(result.GlassType);
                $('#Uses').val(result.Uses);
                $('#Remarks').val(result.Remarks);
                $('#VaRe').val(result.VaRe);
                $('#VaReNear').val(result.VaReNear);
                $('#VaPhRe').val(result.VaPhRe);
                $('#OgRe').val(result.OgRe);
                $('#VaLe').val(result.VaLe);
                $('#VaLeNear').val(result.VaLeNear);
                $('#VaPhLe').val(result.VaPhLe);
                $('#OgLe').val(result.OgLe);
                $('#PgSphRe').val(result.PgSphRe);
                $('#PgCylRe').val(result.PgCylRe);
                $('#PgCylRe').val(result.PgCylRe);
                $("input[name='PgAxisRe']").val(result.PgAxisRe);
                $('#PgNearAddRe').val(result.PgNearAddRe);
                $('#PgSphLe').val(result.PgSphLe);
                $('#PgCylLe').val(result.PgCylLe);
                $('#PgNearAddLe').val(result.PgNearAddLe);
                $("input[name='PgAxisLe']").val(result.PgAxisLe);
                $('#ColorVision').val(result.ColorVision);
                $("input[name='IopNctRe']").val(result.IopNctRe);
                $("input[name='IopNctLe']").val(result.IopNctLe);
                $("input[name='IopAtRe']").val(result.IopAtRe);
                $("input[name='IopAtLe']").val(result.IopAtLe);
                $("input[name='RefSphRe']").val(result.RefSphRe);
                $("input[name='RefCylRe']").val(result.RefCylRe);
                $("input[name='RefAxisRe']").val(result.RefAxisRe);
                $("input[name='RefK1Re']").val(result.RefK1Re);
                $("input[name='RefK1AxisRe']").val(result.RefK1AxisRe);
                $("input[name='RefK2Re']").val(result.RefK2Re);
                $("input[name='RefK2AxisRe']").val(result.RefK2AxisRe);
                $("input[name='RefDiffRe']").val(result.RefDiffRe);
                $("input[name='RefSphLe']").val(result.RefSphLe);
                $("input[name='RefCylLe']").val(result.RefCylLe);
                $("input[name='RefAxisLe']").val(result.RefAxisLe);
                $("input[name='RefK1Le']").val(result.RefK1Le);
                $("input[name='RefK1AxisLe']").val(result.RefK1AxisLe);
                $("input[name='RefK2Le']").val(result.RefK2Le);
                $("input[name='RefK2AxisLe']").val(result.RefK2AxisLe);
                $("input[name='RefDiffLe']").val(result.RefDiffLe);
                $('#convare').html(result.SrVaGlassRe)
                $('#convale').html(result.SrVaGlassLe)
                $('#connvre').html(result.IopNctRe)
                $('#connvle').html(result.IopNctLe)
                if (result.ChkDm == 'DM') {
                    $("input[name='ChkDm']").val(result.ChkDm).attr('checked', true);
                } else {
                    $("input[name='ChkDm']").val(result.ChkDm).attr('checked', false);
                }

                if (result.ChkHt == 'HT') {
                    $("input[name='ChkHt']").val(result.ChkHt).attr('checked', true);
                } else {
                    $("input[name='ChkHt']").val(result.ChkHt).attr('checked', false);
                }

                if (result.ChkCad == 'C.A.D') {
                    $("input[name='ChkCad']").val(result.ChkCad).attr('checked', true);
                } else {
                    $("input[name='ChkCad']").val(result.ChkCad).attr('checked', false);
                }

                if (result.ChkProst == 'Prost.') {
                    $("input[name='ChkProst']").val(result.ChkProst).attr('checked', true);
                } else {
                    $("input[name='ChkProst']").val(result.ChkProst).attr('checked', false);
                }

                if (result.ChkCopd == 'COPD') {
                    $("input[name='ChkCopd']").val(result.ChkCopd).attr('checked', true);
                } else {
                    $("input[name='ChkCopd']").val(result.ChkCopd).attr('checked', false);
                }

                if (result.ChkOther == 'Other') {
                    $("input[name='ChkOther']").val(result.ChkOther).attr('checked', true);
                } else {
                    $("input[name='ChkOther']").val(result.ChkOther).attr('checked', false);
                }
                $('#dmtext').val(result.DmFrom);
                $('#dmtext2').val(result.HtFrom);
                $('#dmtext3').val(result.ProstFrom);
                $('#dmtext4').val(result.CopdFrom);
                $('#dmtext5').val(result.CadFrom);
                $('#dmtext6').val(result.OtherFrom);

                $('#DmPeriod').val(result.DmPeriod).attr('selected', true);
                $('#HtPeriod').val(result.HtPeriod).attr('selected', true);
                $('#CadPeriod').val(result.CadPeriod).attr('selected', true);
                $('#ProstPeriod').val(result.ProstPeriod).attr('selected', true);
                $('#CopdPeriod').val(result.CopdPeriod).attr('selected', true);
                $('#OtherPeriod').val(result.OtherPeriod).attr('selected', true);
                $('#AllergyHistory').val(result.AllergyHistory);
                $('#MedicalHistory').val(result.MedicalHistory);


                //window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + VisitDate + "/" + VisitNo + "?page=tab1";
            }
        });
    }


    function copy2() {
        var MrdNo = $('#copymrdno').val();
        var VisitNo = $('#copyvisitno').val();
        var VisitDate = $('#copyvisitdate').val();
        $.ajax({
            url: "{{ url('copyRecord2') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                MrdNo: MrdNo,
                VisitNo: VisitNo,
                VisitDate: VisitDate
            },
            beforeSend: function() {
                //$('#copybutton2').attr('disabled', 'disabled');
                $('#copybutton2').text('Please Wait...');
            },
            success: function(data) {
                //alert("Record Copied");
                //     $('#pastebutton2').attr('disabled', false);
                //    $('#pastebutton2').text('Paste');
                //     $('#copybutton2').attr("disabled",true);
                $('#copybutton2').text('Copy');
            }
        });
    }

    function paste2() {
        $.ajax({
            url: "{{ url('pasteRecord2') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}'
            },
            beforeSend: function() {
                // $('#pastebutton2').attr('disabled', 'disabled');
                $('#pastebutton2').text('Please Wait...');
            },
            success: function(data) {
                //console.log(data);
                var res = JSON.parse(data);
                var result = res.result;
                var result2 = res.result2;
                $('#ReOcMov').val(result.ReOcMov);
                $('#LeOcMov').val(result.LeOcMov);
                $('#OrbitalRe').val(result.OrbitalRe);
                $('#OrbitalLe').val(result.OrbitalLe);
                $('#ReLids').val(result.ReLids);
                $('#LeLids').val(result.LeLids);
                $('#ReConj').val(result.ReConj);
                $('#LeConj').val(result.LeConj);
                $('#ReCornea').val(result.ReCornea);
                $('#LeCornea').val(result.LeCornea);
                $('#ReCorneaRemark').val(result.ReCorneaRemark);
                $('#LeCorneaRemark').val(result.LeCorneaRemark);
                $('#ReAntChamber').val(result.ReAntChamber);
                $('#LeAntChamber').val(result.LeAntChamber);
                $('#ReIris').val(result.ReIris);
                $('#LeIris').val(result.LeIris);
                $('#RePupil').val(result.RePupil);
                $('#LePupil').val(result.LePupil);
                $('#ReLens').val(result.ReLens);
                $('#LeLens').val(result.LeLens);
                $('#ReLens2').val(result.ReLens2);
                $('#LeLens2').val(result.LeLens2);
                $('#ReNlp').val(result.ReNlp);
                $('#LeNlp').val(result.LeNlp);
                $('#CouncRemark').val(result.CouncRemark);
                $('#ReMedia').val(result.ReMedia);
                $('#LeMedia').val(result.LeMedia);
                $('#ReOptDisc').val(result.ReOptDisc);
                $('#LeOptDisc').val(result.LeOptDisc);
                $('#FundusRemark').val(result.FundusRemark);
                $("input[name='AlRe']").val(result.AlRe);
                $("input[name='AlLe']").val(result.AlLe);
                $("input[name='WtwRe']").val(result.WtwRe);
                $("input[name='WtwLe']").val(result.WtwLe);
                $("input[name='IOL1']").val(result.IOL1);
                $("input[name='IOL2']").val(result.IOL2);
                $("input[name='IOL4']").val(result.IOL4);
                $("input[name='IOL3']").val(result.IOL3);
                $("input[name='IOL5']").val(result.IOL5);
                $("input[name='IOL6']").val(result.IOL6);
                $("#Diagnosis").val(result.Diagnosis);
                $("#Advice").val(result.Advice);
                $("#Remark").val(result.Remark);
                $("#ReferTo").val(result.ReferTo);
                $('#InvStName').val(result.InvStName);
                $("#BP").val(result.BP);

                $("#Treatment").val(result2.Treatment);
                if (result2.TreatChk1 == 1) {
                    $("#TreatChk1").val(1).attr('checked', true);
                } else {
                    $("#TreatChk1").val(0).attr('checked', false);
                }
                $("#TreatName1").val(result2.TreatName1);
                $("#TreatType1").val(result2.TreatType1).attr('selected', true);
                $("#TreatDose1").val(result2.TreatDose1).attr('selected', true);
                $("#TreatFreq1").val(result2.TreatFreq1).attr('selected', true);
                $("#TreatDur1").val(result2.TreatDur1).attr('selected', true);
                $("#TreatEye1").val(result2.TreatEye1).attr('selected', true);

                if (result2.TreatChk2 == 1) {
                    $("#TreatChk2").val(1).attr('checked', true);
                } else {
                    $("#TreatChk2").val(0).attr('checked', false);
                }
                $("#TreatName2").val(result2.TreatName2);
                $("#TreatType2").val(result2.TreatType2).attr('selected', true);
                $("#TreatDose2").val(result2.TreatDose2).attr('selected', true);
                $("#TreatFreq2").val(result2.TreatFreq2).attr('selected', true);
                $("#TreatDur2").val(result2.TreatDur2).attr('selected', true);
                $("#TreatEye2").val(result2.TreatEye2).attr('selected', true);

                if (result2.TreatChk3 == 1) {
                    $("#TreatChk3").val(1).attr('checked', true);
                } else {
                    $("#TreatChk3").val(0).attr('checked', false);
                }
                $("#TreatName3").val(result2.TreatName3);
                $("#TreatType3").val(result2.TreatType3).attr('selected', true);
                $("#TreatDose3").val(result2.TreatDose3).attr('selected', true);
                $("#TreatFreq3").val(result2.TreatFreq3).attr('selected', true);
                $("#TreatDur3").val(result2.TreatDur3).attr('selected', true);
                $("#TreatEye3").val(result2.TreatEye3).attr('selected', true);

                if (result2.TreatChk4 == 1) {
                    $("#TreatChk4").val(1).attr('checked', true);
                } else {
                    $("#TreatChk4").val(0).attr('checked', false);
                }
                $("#TreatName4").val(result2.TreatName4);
                $("#TreatType4").val(result2.TreatType4).attr('selected', true);
                $("#TreatDose4").val(result2.TreatDose4).attr('selected', true);
                $("#TreatFreq4").val(result2.TreatFreq4).attr('selected', true);
                $("#TreatDur4").val(result2.TreatDur4).attr('selected', true);
                $("#TreatEye4").val(result2.TreatEye4).attr('selected', true);

                if (result2.TreatChk5 == 1) {
                    $("#TreatChk5").val(1).attr('checked', true);
                } else {
                    $("#TreatChk5").val(0).attr('checked', false);
                }
                $("#TreatName5").val(result2.TreatName5);
                $("#TreatType5").val(result2.TreatType5).attr('selected', true);
                $("#TreatDose5").val(result2.TreatDose5).attr('selected', true);
                $("#TreatFreq5").val(result2.TreatFreq5).attr('selected', true);
                $("#TreatDur5").val(result2.TreatDur5).attr('selected', true);
                $("#TreatEye5").val(result2.TreatEye5).attr('selected', true);

                if (result2.TreatChk6 == 1) {
                    $("#TreatChk6").val(1).attr('checked', true);
                } else {
                    $("#TreatChk6").val(0).attr('checked', false);
                }
                $("#TreatName6").val(result2.TreatName6);
                $("#TreatType6").val(result2.TreatType6).attr('selected', true);
                $("#TreatDose6").val(result2.TreatDose6).attr('selected', true);
                $("#TreatFreq6").val(result2.TreatFreq6).attr('selected', true);
                $("#TreatDur6").val(result2.TreatDur6).attr('selected', true);
                $("#TreatEye6").val(result2.TreatEye6).attr('selected', true);

                if (result2.TreatChk7 == 1) {
                    $("#TreatChk7").val(1).attr('checked', true);
                } else {
                    $("#TreatChk7").val(0).attr('checked', false);
                }
                $("#TreatName7").val(result2.TreatName7);
                $("#TreatType7").val(result2.TreatType7).attr('selected', true);
                $("#TreatDose7").val(result2.TreatDose7).attr('selected', true);
                $("#TreatFreq7").val(result2.TreatFreq7).attr('selected', true);
                $("#TreatDur7").val(result2.TreatDur7).attr('selected', true);
                $("#TreatEye7").val(result2.TreatEye7).attr('selected', true);

                if (result2.TreatChk8 == 1) {
                    $("#TreatChk8").val(1).attr('checked', true);
                } else {
                    $("#TreatChk8").val(0).attr('checked', false);
                }
                $("#TreatName8").val(result2.TreatName8);
                $("#TreatType8").val(result2.TreatType8).attr('selected', true);
                $("#TreatDose8").val(result2.TreatDose8).attr('selected', true);
                $("#TreatFreq8").val(result2.TreatFreq8).attr('selected', true);
                $("#TreatDur8").val(result2.TreatDur8).attr('selected', true);
                $("#TreatEye8").val(result2.TreatEye8).attr('selected', true);

                if (result2.TreatChk9 == 1) {
                    $("#TreatChk9").val(1).attr('checked', true);
                } else {
                    $("#TreatChk9").val(0).attr('checked', false);
                }
                $("#TreatName9").val(result2.TreatName9);
                $("#TreatType9").val(result2.TreatType9).attr('selected', true);
                $("#TreatDose9").val(result2.TreatDose9).attr('selected', true);
                $("#TreatFreq9").val(result2.TreatFreq9).attr('selected', true);
                $("#TreatDur9").val(result2.TreatDur9).attr('selected', true);
                $("#TreatEye9").val(result2.TreatEye9).attr('selected', true);

                if (result2.TreatChk10 == 1) {
                    $("#TreatChk10").val(1).attr('checked', true);
                } else {
                    $("#TreatChk10").val(0).attr('checked', false);
                }
                $("#TreatName10").val(result2.TreatName10);
                $("#TreatType10").val(result2.TreatType10).attr('selected', true);
                $("#TreatDose10").val(result2.TreatDose10).attr('selected', true);
                $("#TreatFreq10").val(result2.TreatFreq10).attr('selected', true);
                $("#TreatDur10").val(result2.TreatDur10).attr('selected', true);
                $("#TreatEye10").val(result2.TreatEye10).attr('selected', true);

                //    $('#pastebutton2').attr('disabled', true);
                $('#pastebutton2').text('Paste');
                //alert("Record Pasted Successfully!");
                //window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + VisitDate + "/" + VisitNo + "?page=consult";
            }
        });
    }

    function patientCheck(mrdno, visitno) {
        $.ajax({
            url: "{{ url('patientCheck') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                mrdno: mrdno,
                visitno: visitno
            },
            success: function(data) {
                //console.log(data);
                window.close();
                //window.location.href="/{{projectUrl()}}queuemanagement";
                window.opener.location.reload(true);

            }
        });
    }

    function viewSummary(mrdno) {
        setTimeout(function() {
            window.open(
                '/{{projectUrl()}}opdSummary/' + mrdno, 'popUpWindow2',
                'height=1000,width=1500,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
            );
            // window.open(
            //     '/{{projectUrl()}}ptsummary.html', 'popUpWindow2',
            //     'height=1000,width=1500,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
            // );
        }, 1);
    }

    function opdDetailPrint(mrdno, visitno) {
        setTimeout(function() {
            window.open(
                '/{{projectUrl()}}opdDetailPrint/' + mrdno + '/' + visitno, 'popUpWindow3',
                'height=1000,width=1000,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
            );
        }, 1);
    }

    function getConsultRec(val, visitno) {
        var MrdNo = $('#MrdNo').val();
        var page = $('#pageval').val();
        //alert(page);exit();
        $.ajax({
            url: "{{ url('getVisitNoDate') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                val: val
            },
            success: function(data) {
                var res = JSON.parse(data);
                var VisitDate = res.VisitDate;
                var VisionNo = res.VisionNo;
                //alert(VisitDate);alert(VisionNo);exit();

                window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + VisitDate + "/" +
                    VisionNo + "?page=" + page;
            }
        });
        //window.location.href = "/{{projectUrl()}}optoform/" + MrdNo + "/" + val + "/" + visitno + "?page=tab1";
    }

    function chkre_normal() {
        if ($('#ChkReNormal').prop('checked') == true) {
            $('#ChkReNormal').val(1);
            $('#ReOcMov').val('Normal');
            $('#ReLids').val('Flat');
            $('#ReConj').val('Normal');
            $('#ReCornea').val('Bright and Clear');
            $('#ReAntChamber').val('Normal Depth');
            $('#ReIris').val('Colour and Pattern Normal');
            $('#RePupil').val('NSRL');
            $('#ReLens').val('Transparent');
            $('#ReNlp').val('No Regurgitation');
            if ($('#ChkBeNormal').prop('checked') == true) {
                $('#LeOcMov').val('Normal');
                $('#LeLids').val('Flat');
                $('#LeConj').val('Normal');
                $('#LeCornea').val('Bright and Clear');
                $('#LeAntChamber').val('Normal Depth');
                $('#LeIris').val('Colour and Pattern Normal');
                $('#LePupil').val('NSRL');
                $('#LeLens').val('Transparent');
                $('#LeNlp').val('No Regurgitation');

            }
        } else {
            $('#ChkReNormal').val(0);
            $('#ReOcMov').val('');
            $('#ReLids').val('');
            $('#ReConj').val('');
            $('#ReCornea').val('');
            $('#ReAntChamber').val('');
            $('#ReIris').val('');
            $('#RePupil').val('');
            $('#ReLens').val('');
            $('#ReNlp').val('');
        }
    }

    function chkle_normal() {
        if ($('#ChkLeNormal').prop('checked') == true) {
            $('#ChkLeNormal').val(1);
            $('#LeOcMov').val('Normal');
            $('#LeLids').val('Flat');
            $('#LeConj').val('Normal');
            $('#LeCornea').val('Bright and Clear');
            $('#LeAntChamber').val('Normal Depth');
            $('#LeIris').val('Colour and Pattern Normal');
            $('#LePupil').val('NSRL');
            $('#LeLens').val('Transparent');
            $('#LeNlp').val('No Regurgitation');
        } else {
            $('#ChkLeNormal').val(0);
            $('#LeOcMov').val('');
            $('#LeLids').val('');
            $('#LeConj').val('');
            $('#LeCornea').val('');
            $('#LeAntChamber').val('');
            $('#LeIris').val('');
            $('#LePupil').val('');
            $('#LeLens').val('');
            $('#LeNlp').val('');
        }
    }

    function chkle_fundus() {
        if ($('#ChkLeFundus').prop('checked') == true) {
            $('#ChkLeFundus').val(1);
            $('#LeMedia').val('Hazy');
            $('#LeOptDisc').val('Details not seen');
            $('#LeMacBV').val('Details not seen');
            $('#LeBv').val('Details not seen');
            $('#LeMidPerPh').val('Details not Seen');
        } else {
            $('#ChkLeFundus').val(0);
            $('#LeMedia').val('Clear');
            $('#LeOptDisc').val('Normal');
            $('#LeMacBV').val('Foveal reflex healthy');
            $('#LeBv').val('Blood Vessels are normal');
            $('#LeMidPerPh').val('Details not Seen');
        }
    }

    function chkre_fundus() {
        if ($('#ChkReFundus').prop('checked') == true) {
            $('#ChkReFundus').val(1);
            $('#ReMedia').val('Hazy');
            $('#ReOptDisc').val('Details not seen');
            $('#ReMacBV').val('Details not seen');
            $('#ReBv').val('Details not seen');
            $('#ReMidPerPh').val('Details not seen');
        } else {
            $('#ChkReFundus').val(0);
            $('#ReMedia').val('Clear');
            $('#ReOptDisc').val('Normal');
            $('#ReMacBV').val('Foveal reflex healthy');
            $('#ReBv').val('Blood Vessels are normal');
            $('#ReMidPerPh').val('Details not Seen');
        }
    }
    // function chkbe_normal(){
    //     if ($('#ChkBeNormal').prop('checked') == true) {
    //     $('#ChkReNormal').val(1);
    //         $('#ReOcMov').val('Normal');
    //         $('#ReLids').val('Flat');
    //         $('#ReConj').val('Normal');
    //         $('#ReCornea').val('Bright and Clear');
    //         $('#ReAntChamber').val('Normal Depth');
    //         $('#ReIris').val('Colour and Pattern Normal');
    //         $('#RePupil').val('NSRL');
    //         $('#ReLens').val('Transparent');
    //         $('#ReNlp').val('No Regurgitation');

    //         $('#ChkLeNormal').val(1);
    //         $('#LeOcMov').val('Normal');
    //         $('#LeLids').val('Flat');
    //         $('#LeConj').val('Normal');
    //         $('#LeCornea').val('Bright and Clear');
    //         $('#LeAntChamber').val('Normal Depth');
    //         $('#LeIris').val('Colour and Pattern Normal');
    //         $('#LePupil').val('NSRL');
    //         $('#LeLens').val('Transparent');
    //         $('#LeNlp').val('No Regurgitation');
    //     }
    // }

    function copyValueLe(reval, leval) {
        if ($('#ChkBeNormal').prop('checked') == true) {
            var rightval = $('#' + reval).val();
            $('#' + leval).val(rightval);
        }
    }



    function getValue(val, idval) {
        $('#ModalValue').val(val);
        $('#ValueId').val(idval);
        $('#OldValue').val('');
        $('#search_text77').val('');
        $('#Ref_By').focus();
        desc_lists(val);
        $('.modal-title').html("Add <span class='font-weight-light'>New</span>");
    }

    function getValue2(val, idval) {
        $('#ModalValue2').val(val);
        $('#ValueId2').val(idval);
        $('#OldValue2').val('');
        $('#search_text772').val('');
        desc_lists2(val);
        $('.modal-title').html("Add <span class='font-weight-light'>New</span>");
    }

    function getAppDate2() {
        var Review = $('#Review').val();
        getAppDate(Review);
    }

    function getAppDate(val) {
        var CurrDate = $('#CurrDate').val();
        var ReviewDay = $('#ReviewDay').val();
        $.ajax({
            url: "{{ url('getAppDate') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                val: val,
                ReviewDay: ReviewDay
            },
            success: function(data) {
                //console.log(data);
                var res = JSON.parse(data);
                var dayname = res.dayname;
                var date = res.date;
                if (dayname == 'Sun') {
                    $('#sundayerrormsg').show();
                    $('#alldaymsg').html('');
                } else {
                    $('#sundayerrormsg').hide();
                    $('#alldaymsg').html(dayname);
                }
                $('#AppointDate').val(date);
            }
        });
    }

    function getRecords(val) {
        $.ajax({
            url: "{{ url('getTreatments') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                Treatment: val
            },
            success: function(data) {
                //console.log(data);
                $('#showTreatments').html(data);
                 $('#Treatment').val(val);
         $('#TreatmentList').fadeOut();
            }
        });
    }

    function getsaveprintval(val, btnval) {
        $('#saveprintval').val(val);
        $('#savebtnval').val(btnval);
    }

    function canUserUpdateBackDate() {
        return $('#CanUpdateBackDate').val() === '1';
    }

    function isVisitBackDated(visitdate) {
        var CurrDate = $('#CurrDate').val();
        visitdate = (visitdate || $('#VisitDate').val() || '').toString().substr(0, 10);
        return visitdate !== '' && CurrDate !== '' && visitdate < CurrDate;
    }

    function formatVisitDateDisplay(visitdate) {
        visitdate = (visitdate || '').toString().substr(0, 10);
        if (!/^\d{4}-\d{2}-\d{2}$/.test(visitdate)) {
            return visitdate;
        }
        var parts = visitdate.split('-');
        return parts[2] + '-' + parts[1] + '-' + parts[0];
    }

    function applyBackDateUi(visitdate) {
        visitdate = (visitdate || $('#VisitDate').val() || '').toString().substr(0, 10);
        var backDated = isVisitBackDated(visitdate);
        var canUpdate = canUserUpdateBackDate();
        var allowSave = !backDated || canUpdate;

        $('#saveopto').attr('disabled', !allowSave);
        $('#saveopto2').attr('disabled', !allowSave);

        if (backDated && !canUpdate) {
            $('#consbtns').hide();
            $('#consbtns2').show();
        } else {
            $('#consbtns').show();
            $('#consbtns2').hide();
        }
        if (typeof syncConsCostCoatedFooter === 'function') {
            syncConsCostCoatedFooter();
        }
    }

    function confirmBackDatePrint(visitdate, onConfirm) {
        visitdate = (visitdate || $('#VisitDate').val() || '').toString().substr(0, 10);
        if (!isVisitBackDated(visitdate)) {
            if (typeof onConfirm === 'function') {
                onConfirm();
            }
            return;
        }

        var displayDate = formatVisitDateDisplay(visitdate);
        swal({
            title: "Print Warning",
            text: "Do you want to print " + displayDate + " on that record?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-warning",
            confirmButtonText: "Yes, print",
            cancelButtonText: "No",
            closeOnConfirm: true,
            closeOnCancel: true
        }, function(isConfirm) {
            if (isConfirm && typeof onConfirm === 'function') {
                onConfirm();
            }
        });
    }

    function checkPreviousDetails(mrdno){
        printDetailPrint(mrdno);
    }

    function checkPreviousBrief(mrdno){
        printBriefPrint(mrdno);
    }

    function printDetailPrint(mrdno) {
        var visitno = $('#VisitNo').val();
        var visitdate = $('#VisitDate').val();
        confirmBackDatePrint(visitdate, function() {
            setTimeout(function() {
                window.open('/{{projectUrl()}}opdDetailPrint/' + mrdno +
                    '/' + visitno + '/' + visitdate, 'popUpWindow3',
                    'height=1000,width=1000,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
                );
            }, 1);
        });
    }

    function printBriefPrint(mrdno) {
        var visitno = $('#VisitNo').val();
        var visitdate = $('#VisitDate').val();
        confirmBackDatePrint(visitdate, function() {
            setTimeout(function() {
                window.open(
                    '/{{projectUrl()}}opdShortDetailPrint/' +
                    mrdno + '/' + visitno + '/' + visitdate,
                    'popUpWindow3',
                    'height=1000,width=1000,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
                );
            }, 1);
        });
    }

    function getCsrfToken() {
        return $('meta[name="csrf-token"]').attr('content')
            || $('#validation-form66 input[name="_token"]').val()
            || '';
    }

    function resetOptoSaveButtons() {
        var allowSave = !isVisitBackDated($('#VisitDate').val()) || canUserUpdateBackDate();
        $('#saveopto').attr('disabled', !allowSave);
        $('#saveopto').text('Save');
        $('#saveopto2').attr('disabled', !allowSave);
        $('#saveopto2').text('Save');
    }

    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': getCsrfToken()
            }
        });

        applyBackDateUi($('#VisitDate').val());

        //  $('#ChkReNormal').prop('checked',true);
        //  $('#ChkLeNormal').prop('checked',true);
        //  chkre_normal();
        //  chkle_normal();

        //  $('#ChkReFundus').prop('checked',true);
        //  $('#ChkLeFundus').prop('checked',true);
        //  chkre_fundus();
        //  chkle_fundus();

        $(document).on("shown.bs.modal", "#modal-report", function() {
            $('#search_text77').focus();
        });

        $(document).on("shown.bs.modal", "#modal-report22", function() {
            $('#search_text772').focus();
        });

        $(document).on("click", ".updatespecinst", function(event) {
            event.preventDefault();
            event.stopPropagation();
            var id = $(this).attr("data-id");
            var action = "fetch_record";
            $.ajax({
                url: "{{ url('editSpecInst') }}",
                method: "POST",
                data: {
                    _token: '{{csrf_token()}}',
                    id: id
                },
                dataType: "json",
                success: function(data) {
                    //console.log(data);
                    $('#SpecInstName').val(data.Name);
                    $('#SpecInstType').val(data.Type).attr("selected", true);
                    $('#SpecInstDetails').val(data.Details)
                    $('#specinstaction').val('Edit');

                    $('#specinstid').val(id);
                    $('#specinstbtn').text("Update");
                    $('#modal-report-inst').modal('show');
                    $('.modal-title').html(
                        "Update <span class='font-weight-light'>Record</span>");

                }
            });
        });



        $(document).on("click", ".deletespecinst", function(event) {
            event.preventDefault();
            var id = $(this).attr("data-id");
            var action = "delete";
            var idval = $('#specinstcmbid').val();
            var type = $('#SpecInstType').val();
            //alert(id);
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this Record!",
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
                        url: "{{ url('deleteSpecInst') }}",
                        method: "POST",
                        data: {
                            _token: '{{csrf_token()}}',
                            id: id
                        },

                        success: function(data) {
                            swal("Deleted!", "Record has been deleted.", "success");

                            addNewSpecInst(idval, type);
                            specInst_List();

                        }
                    });

                } else {
                    swal("Cancelled", "Record is safe :)", "error");
                }
            });


        });

        $(document).on("click", ".updatedrug", function(event) {
            event.preventDefault();
            event.stopPropagation();
            var id = $(this).attr("data-id");
            var action = "fetch_record";
            $.ajax({
                url: "{{ url('editDrug') }}",
                method: "POST",
                data: {
                    _token: '{{csrf_token()}}',
                    id: id
                },
                dataType: "json",
                success: function(data) {
                    $('#DrugName').val(data.Name);
                    $('#DrugType').val(data.Type).attr("selected", true);
                    $('#DrugDose').val(data.Dose).attr("selected", true);
                    $('#DrugFreq').val(data.Freq).attr("selected", true);
                    $('#drugaction').val('Edit');

                    $('#drugid').val(id);
                    $('#drugbtn').text("Update");
                    $('#modal-report656').modal('show');
                    $('.modal-title').html(
                        "Update <span class='font-weight-light'>Drug</span>");

                }
            });
        });



        $(document).on("click", ".deletedrug", function(event) {
            event.preventDefault();
            var id = $(this).attr("data-id");
            var action = "delete";
            //alert(id);
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this Drug!",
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
                        url: "{{ url('deleteDrug') }}",
                        method: "POST",
                        data: {
                            _token: '{{csrf_token()}}',
                            id: id
                        },

                        success: function(data) {
                            swal("Deleted!", "Drug has been deleted.", "success");

                            procedure_lists();

                        }
                    });

                } else {
                    swal("Cancelled", "Drug is safe :)", "error");
                }
            });


        });
        // $(document).on("input", "#Treatment", function(event) {
        //     var val = $(this).val();
        //     getRecords(val);
        // });


        $(document).on("click", ".updatespclinic", function(event) {
            event.preventDefault();
            event.stopPropagation();
            var id = $(this).attr("data-id");
            var action = "fetch_record";
            $.ajax({
                url: "{{ url('editSpecialityClinic') }}",
                method: "POST",
                data: {
                    _token: '{{csrf_token()}}',
                    id: id
                },
                dataType: "json",
                success: function(data) {
                    $('#SpClinicName').val(data.ClinicName);
                    $('#SpName').val(data.Name);
                    $('#Spaction').val('Edit');

                    $('#Spid').val(id);
                    $('#specclinicbtn').text("Update");
                    $('#modal-report-spec').modal('show');
                    $('#specclinictitle').html(
            "Update <span class='font-weight-light'>Specility Clinic</span>");
           

                }
            });
        });



        $(document).on("click", ".deletespclinic", function(event) {
            event.preventDefault();
            var id = $(this).attr("data-id");
            var action = "delete";
            //alert(id);
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this Record!",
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
                        url: "{{ url('deleteSpecialityClinic') }}",
                        method: "POST",
                        data: {
                            _token: '{{csrf_token()}}',
                            id: id
                        },

                        success: function(data) {
                            swal("Deleted!", "Speciality Clinic has been deleted.", "success");

                            spec_clinic_lists();
                   

                        }
                    });

                } else {
                    swal("Cancelled", "Speciality Clinic is safe :)", "error");
                }
            });


        });


        $('#validation-form55').on('submit', function(e) {
            e.preventDefault();
            if (isVisitBackDated($('#VisitDate').val()) && !canUserUpdateBackDate()) {
                swal("Not Allowed", "You are not allowed to save or update back-dated records.", "warning");
                return;
            }
            var saveprintval = $('#saveprintval').val();
            var savebtnval = $('#savebtnval').val();
            if (saveprintval == 2) {
                var btnname = "Detail Print";
            } else if (saveprintval == 3) {
                var btnname = "Brief Print";
            } else {
                var btnname = "Save";
            }
            $.ajax({
                url: "{{ url('saveConsultant') }}",
                method: "POST",
                data: new FormData(this),
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#' + savebtnval).attr('disabled', 'disabled');
                    $('#' + savebtnval).text('Please Wait...');
                },
                success: function(data) {
                    //console.log(data);
                    var res = JSON.parse(data);
                    var mrdno = res.mrdno;
                    var visitno = res.visitno;
                    var visitdate = res.visitdate;
                    success_toast();
                    $('#' + savebtnval).attr('disabled', false);
                    $('#' + savebtnval).text(btnname);
                    if (saveprintval == 2) {
                        printDetailPrint(mrdno);
                    }

                    if (saveprintval == 3) {
                        printBriefPrint(mrdno);
                    }
                },
                error: function(xhr) {
                    $('#' + savebtnval).attr('disabled', false);
                    $('#' + savebtnval).text(btnname);
                    var message = 'Unable to save consultant form. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    swal("Not Allowed", message, "warning");
                }
            });

        });

        $('#validation-form66').on('submit', function(e) {
            e.preventDefault();
            if (isVisitBackDated($('#VisitDate').val()) && !canUserUpdateBackDate()) {
                swal("Not Allowed", "You are not allowed to save or update back-dated records.", "warning");
                return;
            }
            var ConfirmOpto = $('#ConfirmOpto').val();
            if (ConfirmOpto == '') {
                error_toast();
            } else {
                var formData = new FormData(this);
                var token = getCsrfToken();
                if (token) {
                    formData.set('_token', token);
                }

                $.ajax({
                    url: "{{ url('saveOpto') }}",
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    beforeSend: function() {
                        $('#saveopto').attr('disabled', 'disabled');
                        $('#saveopto').text('Please Wait...');
                        $('#saveopto2').attr('disabled', 'disabled');
                        $('#saveopto2').text('Please Wait...');
                    },
                    success: function(data) {
                        //console.log(data);
                        success_toast();
                        resetOptoSaveButtons();
                    },
                    error: function(xhr) {
                        resetOptoSaveButtons();
                        if (xhr.status === 419) {
                            alert('Your session has expired. The page will reload — please click Save again.');
                            window.location.reload();
                            return;
                        }
                        var message = 'Unable to save opto form. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        swal("Not Allowed", message, "warning");
                    }
                });
            }

        });



        $('#add-drugs').click(function() {
            $('#DrugType').val('').attr("selected", true);
            $('#DrugName').val('');
            $('#DrugDose').val('').attr("selected", true);
            $('#DrugFreq').val('').attr("selected", true);
        });
    });

    function error_toast() {
        var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
        $.growl.error({
            title: 'Error',
            message: 'Please Select Optometric!',
            location: isRtl ? 'tl' : 'tr'
        });
    }
    function get_drug_name(srno){
        var query = $('#TreatName'+srno).val();
            var len = query.length;
            if(len > 0){
            if (query != '') {
                $.ajax({
                    url: "{{ url('fetchData2') }}",
                    method: "POST",
                    data: {
                        query: query,
                        _token: '{{csrf_token()}}',
                        srno:srno
                    },
                    success: function(data) {
                        console.log(data);
                        $('#DrugLists'+srno).fadeIn();
                        $('#DrugLists'+srno).html(data);
                    }
                });
            }
        }
        else{
            $('#DrugLists'+srno).fadeOut();
        }
        
    }

    function selectliValue(Name,srno){
        $('#TreatName'+srno).val(Name);
        $('#DrugLists'+srno).fadeOut();
    }
    </script>
</body>

</html>
<?php $endtime = microtime(true);
printf("Page loaded in %f seconds", $endtime - $starttime );
?>