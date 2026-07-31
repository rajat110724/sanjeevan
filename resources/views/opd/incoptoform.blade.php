<form id="validation-form66" novalidate="novalidate" method="POST" enctype="multipart/form-data" autocomplete="off"
    action="">
    <input type="hidden" name="action" id="action" value="Edit"> <input type="hidden" name="id" id="id"
        value="{{ $OptoId ?? ($opto_data['items']['id'] ?? '') }}">
    @csrf
    <input type="hidden" name="MrdNo" id="MrdNo" class="form-control" placeholder="" value="{{$MrdNo}}"
        readonly="readonly"> <input type="hidden" name="PatientName" class="form-control" placeholder=""
        value="{{$pt_data['items']['PatientName']}}" readonly="readonly"> <input type="hidden" name="Age" class="form-control"
        placeholder="" value="{{$pt_data['items']['Age']}}" readonly="readonly"> <input type="hidden" name="Gender"
        class="form-control" placeholder="" value="{{$pt_data['items']['Gender']}}" readonly="readonly"> <input type="hidden"
        name="VisitNo" id="OptVisitNo" class="form-control" value="{{$VisitNo}}" placeholder="" readonly="readonly"> <input
        type="hidden" name="VisitDate" id="OptVisitDate" class="form-control" placeholder="" value="{{$VisitDate}}" readonly="readonly">
    <div class="form-row">
        <div class="form-group col-md-12" style="margin-bottom: 0rem">
            <fieldset>
                <legend></legend>
                <div class="row">
                    <div class="col-lg-2">
                        <label class="floating-label lblclass" for="Sex">Referred
                            By</label>
                            <select class="form-control txtbold" style="width: 100%;height:35px;" id="RefBy" name="RefBy">
                            <option value="" selected>Select Refered By </option>
                            @foreach($refdoclist as $refdoclists)
                            <option value="{{$refdoclists->id}}" <?php if($opto_data['items']['RefBy'] == $refdoclists->id){?> selected <?php } ?>>{{$refdoclists->Name}} - ({{$refdoclists->City}})</option>
                            @endforeach
                        </select> 
                         <!-- <input type="text" list="refbylist" class="form-control txtbold" id="RefBy" name="RefBy"
                            value="{{$opto_data['items']['RefBy']}}" style="height: 35px;">
                        <datalist id="refbylist">
                        <?php
                            foreach($json_data['JsonData']['ReferBy'] as $result) {?>
                            <option value="<?php echo $result['RefBy']; ?>"
                                <?php if($opto_data['items']['RefBy'] == $result['RefBy']){?> selected <?php } ?>>
                                {{$result['RefBy']}}</option>
                            <?php } ?>
                        </datalist>  -->
                    </div>
                    <div class="col-lg-2">
                        <label class="floating-label lblclass">Consultant</label>
                        <select class="form-control txtbold" style="width: 100%;height:35px;" data-allow-clear="true"
                            name="ConfirmConsult" id="ConfirmConsult">
                            @foreach($consultantList as $result)
                            <option value="{{$result->id}}" <?php if($opto_data['items']['ConfirmConsult'] == $result->id){?>
                                selected <?php } ?>>{{$result->Name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3">
                        <label class="floating-label lblclass">Optometrist</label>
                        <!-- Multiple -->

                        <select class="form-control txtbold"
                            style="width: 100%;height:35px;" name="ConfirmOpto"
                            id="ConfirmOpto" required>

                            <!-- <option value="0" <?php if(0 == $opto_data['items']['ConfirmOpto']){?> selected <?php } ?>>None
                            </option> -->
                            @foreach($optometristList as $result)
                            <option value="{{$result->id}}" <?php if($result->id == $opto_data['items']['ConfirmOpto']){?>
                                selected <?php } ?>>{{$result->Name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <label class="floating-label lblclass" for="Sex">To
                            Dilate</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <input type="checkbox" name="Dialated" value="1"
                                        <?php if($opto_data['items']['Dialated'] == 1) {?> checked <?php } ?> onclick="getDialated()">
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                            <select class="form-control txtbold" name="DiaEye" id="DiaEye" style="height:35px;" onchange="getDiaEye(this.value)">
                            <option value="BE" <?php if($opto_data['items']['DiaEye'] == 'BE') {?> selected="selected"
                                    <?php } ?>>BE
                                </option>
                                <option value="RE" <?php if($opto_data['items']['DiaEye'] == 'RE') {?> selected="selected"
                                    <?php } ?>>RE
                                </option>
                                <option value="LE" <?php if($opto_data['items']['DiaEye'] == 'LE') {?> selected="selected"
                                    <?php } ?>>LE
                                </option>
                               
                            </select>
                            <div class="clearfix"></div>

                        </div>
                    </div>
                    <div class="col-lg-3">
                        <button class="btn btn-info opto-action-btn" type="button" id="copybutton" style="background-color: rgb(79, 175, 184);"
                            onclick="copy()"><i class="fas fa-copy"></i><span class="opto-action-btn-text">Copy</span></button>
                        &nbsp; <button class="btn btn-success opto-action-btn" type="button"
                            onclick="paste()" id="pastebutton" style="background-color: rgb(65, 110, 110);"
                            ><i class="fas fa-paste"></i><span class="opto-action-btn-text">Paste</span></button>&nbsp;&nbsp;
                        <button class="btn btn-primary opto-action-btn" type="submit" name="submit" id="saveopto2"
                            style="float: right;background-color: rgb(79, 175, 184);"><i class="fas fa-save"></i><span class="opto-action-btn-text">Save</span></button>



                    </div>
                </div>
            </fieldset>
        </div>
        <div class="form-group col-md-6" style="margin-bottom: 0rem">
            <fieldset>
                <legend>Presenting Complaints</legend>
                <div class="row">
                    <div class="col-md-7">
                        <div class="row">
                            <div class="col-lg-11"><textarea class="form-control txtbold" id="Complaint1" name="Complaint1"
                                    style="height: 35px">{{$opto_data['items']['Complaint1']}}</textarea>
                            </div>
                            <div class="col-lg-1"><span class="input-group-append"><button class="btn btn-secondary"
                                        type="button" data-toggle="modal" data-target="#modal-report" id="add_button"
                                        onclick="getValue('Complaint','Complaint1')">...</button></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="row">
                            <div class="col-lg-12" style="padding-left: 30px">
                                <input type="text" list="Comp_Days" name="CompDays1" class="form-control txtbold" id="CompDays1"
                                    value="{{$opto_data['items']['CompDays1']}}" style="height:35px;">
                                <datalist id="Comp_Days">
                                <?php
                                    foreach($json_data['JsonData']['DurationDays'] as $result) {?>
                                    <option value="<?php echo $result['Name']; ?>">
                                    <?php } ?>
                                </datalist>


                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="row">
                            <div class="col-lg-12">
                                <select class="form-control txtbold" name="CompEyes1" id="CompEyes1" style="height:35px;">
                                    <option selected="" value="">...
                                    </option>
                                    <option value="RE" <?php if($opto_data['items']['CompEyes1'] == 'RE') {?> selected="selected"
                                        <?php } ?>>RE
                                    </option>
                                    <option value="LE" <?php if($opto_data['items']['CompEyes1'] == 'LE') {?> selected="selected"
                                        <?php } ?>>LE
                                    </option>
                                    <option value="BE" <?php if($opto_data['items']['CompEyes1'] == 'BE') {?> selected="selected"
                                        <?php } ?>>BE
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div><br>
                <div class="row">
                    <div class="col-md-7">
                        <div class="row">
                            <div class="col-lg-11"><textarea class="form-control txtbold" id="Complaint2" name="Complaint2"
                                    style="height: 35px">{{$opto_data['items']['Complaint2']}}</textarea>
                            </div>
                            <div class="col-lg-1"><span class="input-group-append"><button class="btn btn-secondary"
                                        type="button" data-toggle="modal" data-target="#modal-report" id="add_button"
                                        onclick="getValue('Complaint','Complaint2')">...</button></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="row">
                            <div class="col-lg-12" style="padding-left: 30px">
                                <input type="text" list="Comp_Days" name="CompDays2" class="form-control txtbold" id="CompDays2"
                                    value="{{$opto_data['items']['CompDays2']}}" style="height:35px;">

                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="row">
                            <div class="col-lg-12"><select class="form-control txtbold" name="CompEyes2" id="CompEyes2"
                                    style="height:35px;">
                                    <option selected="" value="">...
                                    </option>
                                    <option value="RE" <?php if($opto_data['items']['CompEyes2'] == 'RE') {?> selected="selected"
                                        <?php } ?>>RE
                                    </option>
                                    <option value="LE" <?php if($opto_data['items']['CompEyes2'] == 'LE') {?> selected="selected"
                                        <?php } ?>>LE
                                    </option>
                                    <option value="BE" <?php if($opto_data['items']['CompEyes2'] == 'BE') {?> selected="selected"
                                        <?php } ?>>BE
                                    </option>
                                </select></div>
                        </div>
                    </div>
                </div><br>
                <div class="row">
                    <div class="col-md-7">
                        <div class="row">
                            <div class="col-lg-11"><textarea class="form-control txtbold" id="Complaint3" name="Complaint3"
                                    style="height: 35px">{{$opto_data['items']['Complaint3']}}</textarea>
                            </div>
                            <div class="col-lg-1"><span class="input-group-append"><button class="btn btn-secondary"
                                        type="button" data-toggle="modal" data-target="#modal-report" id="add_button"
                                        onclick="getValue('Complaint','Complaint3')">...</button></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="row">
                            <div class="col-lg-12" style="padding-left: 30px">
                                <input type="text" list="Comp_Days" name="CompDays3" class="form-control txtbold" id="CompDays3"
                                    value="{{$opto_data['items']['CompDays3']}}" style="height:35px;">

                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="row">
                            <div class="col-lg-12"><select class="form-control txtbold" name="CompEyes3" id="CompEyes3"
                                    style="height:35px;">
                                    <option selected="" value="">...
                                    </option>
                                    <option value="RE" <?php if($opto_data['items']['CompEyes3'] == 'RE') {?> selected="selected"
                                        <?php } ?>>RE
                                    </option>
                                    <option value="LE" <?php if($opto_data['items']['CompEyes3'] == 'LE') {?> selected="selected"
                                        <?php } ?>>LE
                                    </option>
                                    <option value="BE" <?php if($opto_data['items']['CompEyes3'] == 'BE') {?> selected="selected"
                                        <?php } ?>>BE
                                    </option>
                                </select></div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <table width="700" class="table table-bordered table-striped mb-0" id="report-table">
                            <tbody>
                                <tr>
                                    <td width="141" align="left" valign="top" class="lblclass">Past Ocular History
                                    </td>
                                    <td width="547"><textarea class="form-control txtbold" id="PastHistory" rows="2"
                                            name="PastHistory" style="height: 75px">{{$opto_data['items']['PastHistory']}}</textarea>
                                    </td>
                                    <td>
                                        <div class="col-lg-1"><span class="input-group-append"><button
                                                    class="btn btn-secondary" type="button" data-toggle="modal"
                                                    data-target="#modal-report" id="add_button"
                                                    onclick="getValue('OcularHistory','PastHistory')">...</button></span>
                                        </div>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </fieldset>
        </div>
        <div class="form-group col-md-6" style="margin-bottom: 0rem">
            <fieldset>
                <legend>Medical History</legend>
                <div class="row">
                    <div class="col-lg-12">
                        <table width="723" class="table table-bordered table-striped mb-0" id="report-table">
                            <thead>
                                <tr>
                                    <th width="113" class="lblclass"><input type="checkbox" value="DM" name="ChkDm" id="ChkDm"
                                            <?php if($opto_data['items']['ChkDm'] == 'DM') {?> checked <?php } ?> > DM</th>
                                    <th width="128" class="lblclass"><input type="checkbox" value="HT" name="ChkHt"
                                            <?php if($opto_data['items']['ChkHt'] == 'HT') {?> checked <?php } ?> > HT</th>
                                    <th width="109" class="lblclass"><input type="checkbox" value="C.A.D" name="ChkCad"
                                            <?php if($opto_data['items']['ChkCad'] == 'C.A.D') {?> checked <?php } ?> >
                                        C.A.D</th>
                                    <th width="146" class="lblclass"><input type="checkbox" value="Prost." name="ChkProst"
                                            <?php if($opto_data['items']['ChkProst'] == 'Prost.') {?> checked <?php } ?> >
                                        Prostate</th>
                                    <th width="88" class="lblclass"><input type="checkbox" value="COPD" name="ChkCopd"
                                            <?php if($opto_data['items']['ChkCopd'] == 'COPD') {?> checked <?php } ?>>
                                        C.O.P.D</th>
                                    <th width="111" class="lblclass"><input type="checkbox" name="ChkOther" value="Other"
                                            <?php if($opto_data['items']['ChkOther'] == 'Other') {?> checked <?php } ?>>
                                        Others</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><input class="form-control txtbold" name="DmFrom" id="dmtext"
                                            value="{{$opto_data['items']['DmFrom']}}">
                                    </td>
                                    <td><input class="form-control txtbold" name="HtFrom" id="dmtext2"
                                            value="{{$opto_data['items']['HtFrom']}}">
                                    </td>
                                    <td><input class="form-control txtbold" name="CadFrom" id="dmtext5"
                                            value="{{$opto_data['items']['CadFrom']}}">
                                    </td>
                                    <td><input class="form-control txtbold" name="ProstFrom" id="dmtext3"
                                            value="{{$opto_data['items']['ProstFrom']}}">
                                    </td>
                                    <td><input class="form-control txtbold" name="CopdFrom" id="dmtext4"
                                            value="{{$opto_data['items']['CopdFrom']}}">
                                    </td>
                                    <td><input class="form-control txtbold" name="OtherFrom" id="dmtext6"
                                            value="{{$opto_data['items']['OtherFrom']}}">
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <select class="form-control txtbold" name="DmPeriod" id="DmPeriod" style="height:35px;">
                                            <option selected="" value="">...
                                            </option>
                                            <option value="Days" <?php if($opto_data['items']['DmPeriod'] == 'Days') {?>
                                                selected="selected" <?php } ?>>Days</option>
                                            <option value="Months" <?php if($opto_data['items']['DmPeriod'] == 'Months') {?>
                                                selected="selected" <?php } ?>>Months</option>
                                            <option value="Years" <?php if($opto_data['items']['DmPeriod'] == 'Years') {?>
                                                selected="selected" <?php } ?>>Years</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control txtbold" name="HtPeriod" id="HtPeriod" style="height:35px;">
                                            <option selected="" value="">...
                                            </option>
                                            <option value="Days" <?php if($opto_data['items']['HtPeriod'] == 'Days') {?>
                                                selected="selected" <?php } ?>>Days</option>
                                            <option value="Months" <?php if($opto_data['items']['HtPeriod'] == 'Months') {?>
                                                selected="selected" <?php } ?>>Months</option>
                                            <option value="Years" <?php if($opto_data['items']['HtPeriod'] == 'Years') {?>
                                                selected="selected" <?php } ?>>Years</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control txtbold" name="CadPeriod" id="CadPeriod"
                                            style="height:35px;">
                                            <option selected="" value="">...
                                            </option>
                                            <option value="Days" <?php if($opto_data['items']['CadPeriod'] == 'Days') {?>
                                                selected="selected" <?php } ?>>Days</option>
                                            <option value="Months" <?php if($opto_data['items']['CadPeriod'] == 'Months') {?>
                                                selected="selected" <?php } ?>>Months</option>
                                            <option value="Years" <?php if($opto_data['items']['CadPeriod'] == 'Years') {?>
                                                selected="selected" <?php } ?>>Years</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control txtbold" name="ProstPeriod" id="ProstPeriod"
                                            style="height:35px;">
                                            <option selected="" value="">...
                                            </option>
                                            <option value="Days" <?php if($opto_data['items']['ProstPeriod'] == 'Days') {?>
                                                selected="selected" <?php } ?>>Days</option>
                                            <option value="Months" <?php if($opto_data['items']['ProstPeriod'] == 'Months') {?>
                                                selected="selected" <?php } ?>>Months</option>
                                            <option value="Years" <?php if($opto_data['items']['ProstPeriod'] == 'Years') {?>
                                                selected="selected" <?php } ?>>Years</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control txtbold" name="CopdPeriod" id="CopdPeriod"
                                            style="height:35px;">
                                            <option selected="" value="">...
                                            </option>
                                            <option value="Days" <?php if($opto_data['items']['CopdPeriod'] == 'Days') {?>
                                                selected="selected" <?php } ?>>Days</option>
                                            <option value="Months" <?php if($opto_data['items']['CopdPeriod'] == 'Months') {?>
                                                selected="selected" <?php } ?>>Months</option>
                                            <option value="Years" <?php if($opto_data['items']['CopdPeriod'] == 'Years') {?>
                                                selected="selected" <?php } ?>>Years</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control txtbold" name="OtherPeriod" id="OtherPeriod"
                                            style="height:35px;">
                                            <option selected="" value="">...
                                            </option>
                                            <option value="Days" <?php if($opto_data['items']['OtherPeriod'] == 'Days') {?>
                                                selected="selected" <?php } ?>>Days</option>
                                            <option value="Months" <?php if($opto_data['items']['OtherPeriod'] == 'Months') {?>
                                                selected="selected" <?php } ?>>Months</option>
                                            <option value="Years" <?php if($opto_data['items']['OtherPeriod'] == 'Years') {?>
                                                selected="selected" <?php } ?>>Years</option>
                                        </select>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-lg-12">
                        <table width="700" class="table table-bordered table-striped mb-0" id="report-table">
                            <thead>
                                <tr>
                                    <!-- <th width="167">Addictions</th> -->
                                    <th width="217" class="lblclass">Allergy History</th>
                                    <th width="300" class="lblclass">Medical History
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    
                                    <td><textarea class="form-control txtbold" id="AllergyHistory" rows="2"
                                            name="AllergyHistory"
                                            style="height:76px;">{{$opto_data['items']['AllergyHistory']}}</textarea>
                                    </td>
                                    <td><textarea class="form-control txtbold" id="MedicalHistory" rows="2"
                                            name="MedicalHistory"
                                            style="height:76px;">{{$opto_data['items']['MedicalHistory']}}</textarea>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </fieldset>

        </div>

        <div class="form-group col-md-3" style="margin-bottom: 0rem">
            <fieldset>
                <legend>Visual Actuity</legend>
                <div class="table-responsive" style="overflow-x:auto">
                    <table id="report-table" class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr align="center">
                                <th width="10"></th>
                                <th width="80" class="lblclass"> Dist.</th>
                                <th width="80" class="lblclass"> Near.</th>
                                <th width="80" class="lblclass">Pin Hole</th>
                                <!-- <th width="80" class="lblclass">Old Gls</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="lblclass">RE</td>
                                <td>
                                    <input type="text" list="datalist1" name="VaRe" class="form-control txtbold" id="VaRe"
                                        value="{{$opto_data['items']['VaRe']}}">
                                    <datalist id="datalist1">
                                        <?php foreach($json_data['JsonData']['VA'] as $result) {?>
                                        <option value="{{$result['Values']}}">
                                            <?php } ?>
                                    </datalist>


                                </td>
                                <td>
                                    <input type="text" list="datalist2" name="VaReNear" class="form-control txtbold"
                                        id="VaReNear" value="{{$opto_data['items']['VaReNear']}}">
                                    <datalist id="datalist2">
                                        <?php foreach($json_data['JsonData']['NV'] as $result) {?>
                                        <option value="{{$result['Values']}}">
                                            <?php } ?>
                                    </datalist>


                                </td>
                                <td>
                                    <input type="text" list="datalist1" name="VaPhRe" class="form-control txtbold" id="VaPhRe"
                                        value="{{$opto_data['items']['VaPhRe']}}">


                                </td>
                                <!-- <td>
                                    <input type="text" list="datalist1" name="OgRe" class="form-control txtbold" id="OgRe"
                                        value="{{$opto_data['items']['OgRe']}}">

                                </td> -->
                            </tr>
                            <tr>
                                <td class="lblclass">LE</td>
                                <td>
                                    <input type="text" list="datalist1" name="VaLe" class="form-control txtbold" id="VaLe"
                                        value="{{$opto_data['items']['VaLe']}}">

                                </td>
                                <td>
                                    <input type="text" list="datalist2" name="VaLeNear" class="form-control txtbold"
                                        id="VaLeNear" value="{{$opto_data['items']['VaLeNear']}}">


                                </td>
                                <td>
                                    <input type="text" list="datalist1" name="VaPhLe" class="form-control txtbold" id="VaPhLe"
                                        value="{{$opto_data['items']['VaPhLe']}}">

                                </td>
                                <!-- <td>
                                    <input type="text" list="datalist1" name="OgLe" class="form-control txtbold" id="OgLe"
                                        value="{{$opto_data['items']['OgLe']}}">

                                </td> -->
                            </tr>
                        </tbody>
                    </table>
                </div>
            </fieldset>
        </div>
        <div class="form-group col-md-4" style="margin-bottom: 0rem">
            <fieldset>
                <legend>Previous Glasses</legend>
                <div class="table-responsive" style="overflow-x:auto">
                    <table id="report-table" class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr align="center">
                                <th width="10" class="lblclass"></th>
                                <th width="80" class="lblclass">SPH</th>
                                <th width="80" class="lblclass">CYL</th>
                                <th width="80" class="lblclass">AXIS</th>
                                <th width="80" class="lblclass">ADD</th>
                                <th width="80" class="lblclass">VA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="lblclass">RE</td>
                                <td>
                                    <input type="text" list="datalist3" name="PgSphRe" class="form-control txtbold" id="PgSphRe"
                                        value="{{$opto_data['items']['PgSphRe']}}">
                                    <datalist id="datalist3">
                                        <?php foreach($json_data['JsonData']['SPH'] as $result) {?>
                                        <option value="{{$result['Values']}}">
                                            <?php } ?>
                                    </datalist>


                                </td>
                                <td>
                                    <input type="text" list="datalist4" name="PgCylRe" class="form-control txtbold" id="PgCylRe"
                                        value="{{$opto_data['items']['PgCylRe']}}">
                                    <datalist id="datalist4">
                                        <?php foreach($json_data['JsonData']['CYL'] as $result) {?>
                                        <option value="{{$result['Values']}}">
                                            <?php } ?>
                                    </datalist>



                                </td>
                                <td><input type="text" class="form-control txtbold" placeholder="" name="PgAxisRe"
                                        value="{{$opto_data['items']['PgAxisRe']}}"></td>
                                <td>
                                    <input type="text" list="datalist5" name="PgNearAddRe" class="form-control txtbold"
                                        id="PgNearAddRe" value="{{$opto_data['items']['PgNearAddRe']}}">
                                    <datalist id="datalist5">
                                        <?php foreach($json_data['JsonData']['NearAdd'] as $result) {?>
                                        <option value="{{$result['Values']}}">
                                            <?php } ?>
                                    </datalist>

                                </td>
                                <td>
                                    <input type="text" list="datalist1" name="OgRe" class="form-control txtbold" id="OgRe"
                                        value="{{$opto_data['items']['OgRe']}}">

                                </td>
                            </tr>
                            <tr>
                                <td class="lblclass">LE</td>
                                <td>
                                    <input type="text" list="datalist3" name="PgSphLe" class="form-control txtbold" id="PgSphLe"
                                        value="{{$opto_data['items']['PgSphLe']}}">

                                </td>
                                <td>
                                    <input type="text" list="datalist4" name="PgCylLe" class="form-control txtbold" id="PgCylLe"
                                        value="{{$opto_data['items']['PgCylLe']}}">

                                </td>
                                <td>

                                    <input type="text" class="form-control txtbold" placeholder="" name="PgAxisLe"
                                        value="{{$opto_data['items']['PgAxisLe']}}">
                                    <div class="clearfix"></div>
                                </td>
                                <td>
                                    <input type="text" list="datalist5" name="PgNearAddLe" class="form-control txtbold"
                                        id="PgNearAddLe" value="{{$opto_data['items']['PgNearAddLe']}}">


                                </td>
                                <td>
                                    <input type="text" list="datalist1" name="OgLe" class="form-control txtbold" id="OgLe"
                                        value="{{$opto_data['items']['OgLe']}}">

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="col-lg-12" style="padding-left: 30px">
                                <input type="text" list="Comp_Days22" name="Addictions" class="form-control txtbold" id="CompDays1"
                                    value="{{$opto_data['items']['Addictions']}}" style="height:35px;">
                                <datalist id="Comp_Days22">
                               
                                    <option value="Bifocal">
                                    <option value="Progressive">
                                    <option value="Reader">
                                   
                                </datalist>


                            </div>
            </fieldset>
        </div>

        <div class="form-group col-md-5" style="margin-bottom: 0rem">
            <fieldset>
                <legend>Refraction </legend>
                <div class="table-responsive" style="overflow-x:auto">
                    <table id="report-table" class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr align="center">
                                <th width="10"></th>
                                <th width="80" class="lblclass">SPH</th>
                                <th width="80" class="lblclass">CYL</th>
                                <th width="80" class="lblclass">AXIS</th>
                                <th width="80" class="lblclass">ADD</th>
                                <th width="80" class="lblclass">V.A</th>
                                <th width="80" class="lblclass">N.V</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="lblclass">RE</td>
                                <td>
                                    <input type="text" list="datalist3" name="SrSphRe" class="form-control txtbold" id="SrSphRe"
                                        value="{{$opto_data['items']['SrSphRe']}}" oninput="corrRef('SrSphRe','CrSrSphRe')">

                                </td>
                                <td>
                                    <input type="text" list="datalist4" name="SrCylRe" class="form-control txtbold" id="SrCylRe"
                                        value="{{$opto_data['items']['SrCylRe']}}" oninput="axisComp('SrCylRe','SrAxisRe'),corrRef('SrCylRe','CrSrCylRe')">

                                </td>
                                <td>

                                    <input type="text" class="form-control txtbold" placeholder="" name="SrAxisRe" id="SrAxisRe"
                                        value="{{$opto_data['items']['SrAxisRe']}}" style="height: 25px" oninput="corrRef('SrAxisRe','CrSrAxisRe')">
                                </td>
                                <td>
                                    <input type="text" list="datalist5" name="SrNearAddRe" class="form-control txtbold"
                                        id="SrNearAddRe" value="{{$opto_data['items']['SrNearAddRe']}}" oninput="corrRef('SrNearAddRe','CrSrNearAddRe')">


                                </td>
                                <td>
                                    <input type="text" list="datalist1" name="SrVaGlassRe" class="form-control txtbold"
                                        id="SrVaGlassRe" value="{{$opto_data['items']['SrVaGlassRe']}}"
                                        oninput="getOptoValue('SrVaGlassRe','convare'),corrRef('SrVaGlassRe','CrSrVaGlassRe')">


                                </td>
                                <td>
                                    <input type="text" list="datalist2" name="SrNvRe" class="form-control txtbold" id="SrNvRe"
                                        value="{{$opto_data['items']['SrNvRe']}}" oninput="corrRef('SrNvRe','CrSrNvRe')">

                                </td>
                            </tr>
                            <tr>
                                <td class="lblclass">LE</td>
                                <td>
                                    <input type="text" list="datalist3" name="SrSphLe" class="form-control txtbold" id="SrSphLe"
                                        value="{{$opto_data['items']['SrSphLe']}}" oninput="corrRef('SrSphLe','CrSrSphLe')">

                                </td>
                                <td>
                                    <input type="text" list="datalist4" name="SrCylLe" class="form-control txtbold" id="SrCylLe"
                                        value="{{$opto_data['items']['SrCylLe']}}" oninput="axisComp('SrCylLe','SrAxisLe'),corrRef('SrCylLe','CrSrCylLe')">

                                </td>
                                <td>

                                    <input type="text" class="form-control txtbold" placeholder="" name="SrAxisLe" id="SrAxisLe"
                                        value="{{$opto_data['items']['SrAxisLe']}}" style="height: 25px" oninput="corrRef('SrAxisLe','CrSrAxisLe')">
                                    <div class="clearfix"></div>
                                </td>
                                <td>
                                    <input type="text" list="datalist5" name="SrNearAddLe" class="form-control txtbold"
                                        id="SrNearAddLe" value="{{$opto_data['items']['SrNearAddLe']}}" oninput="corrRef('SrNearAddLe','CrSrNearAddLe')">


                                </td>
                                <td>
                                    <input type="text" list="datalist1" name="SrVaGlassLe" class="form-control txtbold"
                                        id="SrVaGlassLe" value="{{$opto_data['items']['SrVaGlassLe']}}"
                                        oninput="getOptoValue('SrVaGlassLe','convale'),corrRef('SrVaGlassLe','CrSrVaGlassLe')">


                                </td>
                                <td>
                                    <input type="text" list="datalist2" name="SrNvLe" class="form-control txtbold" id="SrNvLe"
                                        value="{{$opto_data['items']['SrNvLe']}}" oninput="getOptoValue('SrNvLe','connvle'),corrRef('SrNvLe','CrSrNvLe')">

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="accordion">
                <div class="card mb-2">
                    <div class="card-header" style="padding: 1px 1rem;padding-top: 5px;"><a class="d-flex justify-content-between text-dark" data-toggle="collapse"
                            aria-expanded="true" href="#accordion-2">Corrected Refraction<div class="collapse-icon"></div>
                        </a></div>
                    <div id="accordion-2" class="collapse" data-parent="#accordion">
                    <div class="table-responsive" style="overflow-x:auto">
                    <table id="report-table" class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr align="center">
                                <th width="10"></th>
                                <th width="80">SPH</th>
                                <th width="80">CYL</th>
                                <th width="80">AXIS</th>
                                <th width="80">ADD</th>
                                <th width="80">V.A</th>
                                <th width="80">N.V</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>RE</td>
                                <td>
                                    <input type="text" list="datalist3" name="CrSrSphRe" class="form-control" id="CrSrSphRe"
                                        value="{{$opto_data['items']['CrSrSphRe']}}">

                                </td>
                                <td>
                                    <input type="text" list="datalist4" name="CrSrCylRe" class="form-control" id="CrSrCylRe"
                                        value="{{$opto_data['items']['CrSrCylRe']}}" oninput="axisComp('CrSrCylRe','CrSrAxisRe')">

                                </td>
                                <td>

                                    <input type="text" class="form-control" placeholder="" name="CrSrAxisRe" id="CrSrAxisRe"
                                        value="{{$opto_data['items']['CrSrAxisRe']}}" style="height: 25px">
                                </td>
                                <td>
                                    <input type="text" list="datalist5" name="CrSrNearAddRe" class="form-control"
                                        id="CrSrNearAddRe" value="{{$opto_data['items']['CrSrNearAddRe']}}">


                                </td>
                                <td>
                                    <input type="text" list="datalist1" name="CrSrVaGlassRe" class="form-control"
                                        id="CrSrVaGlassRe" value="{{$opto_data['items']['CrSrVaGlassRe']}}"
                                        oninput="getOptoValue('CrSrVaGlassRe','convare')">


                                </td>
                                <td>
                                    <input type="text" list="datalist2" name="CrSrNvRe" class="form-control" id="CrSrNvRe"
                                        value="{{$opto_data['items']['CrSrNvRe']}}">

                                </td>
                            </tr>
                            <tr>
                                <td>LE</td>
                                <td>
                                    <input type="text" list="datalist3" name="CrSrSphLe" class="form-control" id="CrSrSphLe"
                                        value="{{$opto_data['items']['CrSrSphLe']}}">

                                </td>
                                <td>
                                    <input type="text" list="datalist4" name="CrSrCylLe" class="form-control" id="CrSrCylLe"
                                        value="{{$opto_data['items']['CrSrCylLe']}}" oninput="axisComp('CrSrCylLe','CrSrAxisLe')">

                                </td>
                                <td>

                                    <input type="text" class="form-control" placeholder="" name="CrSrAxisLe" id="CrSrAxisLe"
                                        value="{{$opto_data['items']['CrSrAxisLe']}}" style="height: 25px">
                                    <div class="clearfix"></div>
                                </td>
                                <td>
                                    <input type="text" list="datalist5" name="CrSrNearAddLe" class="form-control"
                                        id="CrSrNearAddLe" value="{{$opto_data['items']['CrSrNearAddLe']}}">


                                </td>
                                <td>
                                    <input type="text" list="datalist1" name="CrSrVaGlassLe" class="form-control"
                                        id="CrSrVaGlassLe" value="{{$opto_data['items']['CrSrVaGlassLe']}}"
                                        oninput="getOptoValue('CrSrVaGlassLe','convale')">


                                </td>
                                <td>
                                    <input type="text" list="datalist2" name="CrSrNvLe" class="form-control" id="CrSrNvLe"
                                        value="{{$opto_data['items']['CrSrNvLe']}}" oninput="getOptoValue('CrSrNvLe','connvle')">

                                </td>
                                
                            </tr>
                            <tr>
                                <td> <input type="checkbox" class="" id="PrintCrRef" name="PrintCrRef" value="1"
                                    <?php if($opto_data['items']['PrintCrRef'] == 1) {?> checked <?php } ?> 
                                    style="transform: scale(1);margin-left: 10px;margin-right: 10px;">
                                <label for="PrintCrRef">PRINT</label></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                    </div>
                </div>
            </div>
            </fieldset>

            

        </div>
        <div class="form-group col-md-3" style="margin-bottom: 0rem">

            <fieldset class="opto-panel-stretch">
                <legend></legend>
                <div class="opto-fieldset-body">
                <label class="form-label lblclass">Color Vision</label>
                <input class="form-control txtbold" name="ColorVision" id="ColorVision" value="{{$opto_data['items']['ColorVision']}}">
                <br>
                <div class="table-responsive" style="overflow-x:auto">
                    <table id="report-table" class="table table-bordered table-striped mb-0">
                                            @if($opto_data['items']['IopReTime'] !='')
                                            @php $IopReTime = $opto_data['items']['IopReTime'];@endphp
                                            @else 
                                            @php $IopReTime = "mm of hg @ ".date('h:i:s a');@endphp
                                            @endif

                                            <tbody>
                        <tr>
                                <td class="lblclass">&nbsp;</td>
                                <td class="lblclass">NCT&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; AT</td>  
                                <td class="lblclass">&nbsp;</td>
                             

                            </tr>
                            <tr>
                                <td class="lblclass">IOP RE</td>
                                <td colspan="2">
                                <div class="input-group">
                                   
                                    <input type="text" class="form-control txtbold" placeholder="NCT" name="IopNctRe" id="IopNctRe"
                                        value="{{$opto_data['items']['IopNctRe']}}" oninput="getOptoValue('IopNctRe','connvre')">
                                        <input type="text" class="form-control txtbold" placeholder="AT" name="IopAtRe2" id="IopAtRe2"
                                        value="{{$opto_data['items']['IopAtRe2']}}" oninput="getOptoValue('IopAtRe2','conatre')">
                                    <span class="input-group-append">
                                    <input type="text" class="form-control txtbold" placeholder="" name="IopReTime" id="IopReTime"
                                        value="{{$IopReTime}}" style="width: 155px;font-size: 13px;">
                                    </span>
                                </div>
                                
                                </td>
                                

                            </tr>
                            @if($opto_data['items']['IopLeTime'] !='')
                                            @php $IopLeTime = $opto_data['items']['IopLeTime'];@endphp
                                            @else 
                                            @php $IopLeTime = "mm of hg @ ".date('h:i:s a');@endphp
                                            @endif
                            <tr>
                                <td  class="lblclass">IOP LE</td>
                                <td colspan="2">
                                <div class="input-group">
                                   
                                <input type="text" class="form-control txtbold" placeholder="NCT" name="IopNctLe" id="IopNctLe"
                                        value="{{$opto_data['items']['IopNctLe']}}" oninput="getOptoValue('IopNctLe','connvle')">
                                        <input type="text" class="form-control txtbold" placeholder="AT" name="IopAtLe2" id="IopAtLe2"
                                        value="{{$opto_data['items']['IopAtLe2']}}" oninput="getOptoValue('IopAtLe2','conatle')">
                                    <span class="input-group-append">
                                    <input type="text" class="form-control txtbold" placeholder="" name="IopLeTime" id="IopLeTime"
                                        value="{{$IopLeTime}}" style="width: 155px;font-size: 13px;">
                                    </span>
                                </div>
                                
                                </td>
                               

                            </tr>

                            <tr>
                                <td class="lblclass">PACHY</td>
                                <td><input type="text" class="form-control txtbold" placeholder="" name="IopAtRe"
                                        value="{{$opto_data['items']['IopAtRe']}}">
                                </td>
                                <td><input type="text" class="form-control txtbold" placeholder="" name="IopAtLe"
                                        value="{{$opto_data['items']['IopAtLe']}}">
                                </td>

                            </tr>
                        </tbody>
                    </table>
                </div>
                </div>
            </fieldset>
        </div>



        <div class="form-group col-md-4" style="margin-bottom: 0rem">
            <fieldset class="opto-panel-stretch">
                <legend>Autoref</legend>
                <div class="opto-fieldset-body">
                <div class="form-group mb-2">
                    <select class="form-control txtbold" id="AutorefId" name="AutorefId" style="height: 35px;">
                        <option value="">Select Autoref</option>
                        @foreach(($autorefmasterlist ?? []) as $autoref)
                        <option value="{{ $autoref->id }}" <?php if(($opto_data['items']['AutorefId'] ?? '') == $autoref->id){ ?> selected <?php } ?>>{{ $autoref->Name }}</option>
                        @endforeach
                    </select>
                </div>
                <datalist id="autorefSphList"></datalist>
                <datalist id="autorefCylList"></datalist>
                <div class="table-responsive" style="overflow-x:auto">
                    <table id="report-table" class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr align="center">
                                <th width="10"></th>
                                <th width="80" class="lblclass">SPH</th>
                                <th width="80" class="lblclass">CYL</th>
                                <th width="80" class="lblclass">AXIS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="lblclass">RE</td>
                                <td><input type="text" list="autorefSphList" class="form-control txtbold" placeholder="" name="AutorefSphRe"
                                        value="{{ $opto_data['items']['AutorefSphRe'] ?? '' }}">
                                </td>
                                <td><input type="text" list="autorefCylList" class="form-control txtbold" placeholder="" name="AutorefCylRe"
                                        value="{{ $opto_data['items']['AutorefCylRe'] ?? '' }}">
                                </td>
                                <td><input type="text" class="form-control txtbold" placeholder="" name="AutorefAxisRe"
                                        value="{{ $opto_data['items']['AutorefAxisRe'] ?? '' }}">
                                </td>
                            </tr>
                            <tr>
                                <td class="lblclass">LE</td>
                                <td><input type="text" list="autorefSphList" class="form-control txtbold" placeholder="" name="AutorefSphLe"
                                        value="{{ $opto_data['items']['AutorefSphLe'] ?? '' }}">
                                </td>
                                <td><input type="text" list="autorefCylList" class="form-control txtbold" placeholder="" name="AutorefCylLe"
                                        value="{{ $opto_data['items']['AutorefCylLe'] ?? '' }}">
                                </td>
                                <td><input type="text" class="form-control txtbold" placeholder="" name="AutorefAxisLe"
                                        value="{{ $opto_data['items']['AutorefAxisLe'] ?? '' }}">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                </div>
            </fieldset>
        </div>

        <div class="form-group col-md-5" style="margin-bottom: 0rem">
            <fieldset class="opto-panel-stretch">
                <legend>Instruction To Dispensing Optician</legend>
                <div class="opto-fieldset-body">
                <table class="table table-bordered table-striped mb-0">
                    <!-- <thead>
                        <tr>
                            <td width="141" align="left" valign="top">
                                Glass Type </td>
                            <td width="547" colspan="3">
                                <textarea class="form-control" id="GlassType" rows="2" name="GlassType"
                                    style="height: 36px;">{{$opto_data['items']['GlassType']}}</textarea>
                            </td>
                            <td> <button class="btn btn-secondary" type="button" data-toggle="modal"
                                    data-target="#modal-report" id="add_button"
                                    onclick="getValue('GlassType','GlassType')">...</button>
                            </td>
                        </tr>
                        <tr>
                            <td width="141" align="left" valign="top">
                                Uses </td>
                            <td width="547" colspan="3"><textarea class="form-control" id="Uses" rows="2" name="Uses"
                                    style="height: 36px;">{{$opto_data['items']['Uses']}}</textarea>
                            </td>
                            <td> <button class="btn btn-secondary" type="button" data-toggle="modal"
                                    data-target="#modal-report" id="add_button"
                                    onclick="getValue('Uses','Uses')">...</button>
                            </td>
                        </tr>
                    </thead> -->
                    <tbody>
                        @if($opto_data['items']['Remarks']!='')
                        @php $Remark = $opto_data['items']['Remarks'];@endphp
                        @else
                        @php $Remark = "- Mount lenses as per IPD.";@endphp
                        @endif
                        <tr>

                            <td colspan="4"><textarea class="form-control" id="Remarks" name="Remarks"
                                    style="height:130px;">{{$Remark}}</textarea>
                            </td>
                            <td style="width:1px;"> <button class="btn btn-secondary" type="button" data-toggle="modal"
                                    data-target="#modal-report22" id="add_button"
                                    onclick="getValue2('Remarks','Remarks')"
                                    style="float: right;">Sep. Inst</button><br><br>

                                <input type="checkbox" class="" name="PrintGls" value="1"
                                    <?php if($opto_data['items']['PrintGls'] == 1) {?> checked <?php } ?> checked
                                    style="transform: scale(1);margin-left: 10px;margin-right: 10px;">
                                PRINT<br><br>
                                <div class="col-sm-12 sub_btn" style="float: right;"><button class="btn btn-primary opto-action-btn"
                                        type="submit" name="submit" id="saveopto" style="background-color: rgb(79, 175, 184);"><i class="fas fa-save"></i><span class="opto-action-btn-text">Save</span></button>
                                    </label>
                            </td>

                        </tr>

                    </tbody>
                </table>
                </div>
            </fieldset>

        </div>



    </div>
</form>