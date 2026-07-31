<form id="validation-form55" novalidate="novalidate" method="POST" enctype="multipart/form-data" autocomplete="off"
    action="">
    <input type="hidden" name="action" id="action" value="Edit"> <input type="hidden" name="id" id="consid"
        value="{{$consult_data['items']['id']}}">
    @csrf
    <input type="hidden" name="MrdNo" id="MrdNo" class="form-control" placeholder="" value="{{$MrdNo}}"
        readonly="readonly"> <input type="hidden" name="PatientName" id="PatientName" class="form-control" placeholder=""
        value="{{$pt_data['items']['PatientName']}}" readonly="readonly"> <input type="hidden" name="Age" class="form-control"
        placeholder="" value="{{$pt_data['items']['Age']}}" readonly="readonly"> <input type="hidden" name="Gender"
        class="form-control" placeholder="" value="{{$pt_data['items']['Gender']}}" readonly="readonly"> <input type="hidden"
        name="VisitNo" id="ConsVisitNo" class="form-control" value="{{$VisitNo}}" placeholder="" readonly="readonly">
    <input type="hidden" name="VisitDate" id="ConsVisitDate" class="form-control" placeholder="" value="{{$VisitDate}}"
        readonly="readonly">
    <div class="form-row">

        <div class="col-lg-5">

            <div id="accordion">
                <div class="card mb-2">
                    <div class="card-header"><a class="d-flex justify-content-between text-dark" data-toggle="collapse"
                            aria-expanded="true" href="#accordion-1">DETAIL FINDINGS<div class="collapse-icon"></div>
                        </a></div>
                    <div id="accordion-1" class="collapse" data-parent="#accordion">
                        <div class="table-responsive" style="overflow-x:auto">
                            <table id="report-table" class="table table-bordered table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th width="5">
                                            <!-- <label class="custom-control custom-checkbox"><input
                                                    type="checkbox" class="custom-control-input" value="1"
                                                    id="ChkBeNormal" name="ChkBeNormal" onclick="chkbe_normal()"
                                                    >
                                                <span class="custom-control-label">Bilateral Same</span></label> -->
                                        </th>
                                        <th width="250">
                                            <label class="custom-control custom-checkbox"><input type="checkbox"
                                                    class="custom-control-input" value="1" id="ChkReNormal"
                                                    name="ChkReNormal" onclick="chkre_normal()" checked>
                                                <span class="custom-control-label">RE</span></label>

                                        </th>
                                        <th width="250">
                                            <label class="custom-control custom-checkbox"><input type="checkbox"
                                                    class="custom-control-input" value="1" id="ChkLeNormal"
                                                    name="ChkLeNormal" onclick="chkle_normal()" checked>
                                                <span class="custom-control-label">LE</span></label>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($consult_data['items']['DfFe'] != 1)
                                    @php $ReOcMov = 'Normal'; @endphp
                                    @else
                                    @php $ReOcMov = $consult_data['items']['ReOcMov']; @endphp
                                    @endif
                                    <tr>
                                        <td>Ocular Movement</td>
                                        <td><input class="form-control datalist" list="ocmre" name="ReOcMov"
                                                id="ReOcMov" value="{{$ReOcMov}}"
                                                oninput="copyValueLe('ReOcMov','LeOcMov')">
                                            <datalist id="ocmre">
                                                <?php
        foreach($json_data['JsonData']['OcularMov'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist>
                                        </td>

                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LeOcMov = 'Normal'; @endphp
                                        @else
                                        @php $LeOcMov = $consult_data['items']['LeOcMov']; @endphp
                                        @endif

                                        <td><input class="form-control" list="ocmle" name="LeOcMov" id="LeOcMov"
                                                value="{{$LeOcMov}}"><datalist id="ocmle">
                                                <?php
        foreach($json_data['JsonData']['OcularMov'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist></td>
                                    </tr>

                                    

                                    <tr>
                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $ReLids = 'Flat'; @endphp
                                        @else
                                        @php $ReLids = $consult_data['items']['ReLids']; @endphp
                                        @endif
                                        <td>Lids</td>
                                        <td><input class="form-control" list="lidsre" name="ReLids" id="ReLids"
                                                value="{{$ReLids}}" oninput="copyValueLe('ReLids','LeLids')"><datalist
                                                id="lidsre">
                                                <?php
        foreach($json_data['JsonData']['Lids'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>

                                            </datalist></td>

                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LeLids = 'Flat'; @endphp
                                        @else
                                        @php $LeLids = $consult_data['items']['LeLids']; @endphp
                                        @endif

                                        <td><input class="form-control" list="lidsle" name="LeLids" id="LeLids"
                                                value="{{$LeLids}}"><datalist id="lidsle">
                                                <?php
        foreach($json_data['JsonData']['Lids'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist></td>
                                    </tr>
                                    <tr>

                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $ReConj = 'Normal'; @endphp
                                        @else
                                        @php $ReConj = $consult_data['items']['ReConj']; @endphp
                                        @endif

                                        <td>Conjunctiva</td>
                                        <td><input class="form-control" list="conjre" name="ReConj" id="ReConj"
                                                value="{{$ReConj}}" oninput="copyValueLe('conjre','LeConj')"><datalist
                                                id="conjre">
                                                <?php
        foreach($json_data['JsonData']['Conjunctiva'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist></td>

                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LeConj = 'Normal'; @endphp
                                        @else
                                        @php $LeConj = $consult_data['items']['LeConj']; @endphp
                                        @endif
                                        <td><input class="form-control" list="conjle" name="LeConj" id="LeConj"
                                                value="{{$LeConj}}"><datalist id="conjle">
                                                <?php
        foreach($json_data['JsonData']['Conjunctiva'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist></td>
                                    </tr>
                                    <tr>

                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $ReCornea = 'Bright and Clear'; @endphp
                                        @else
                                        @php $ReCornea = $consult_data['items']['ReCornea']; @endphp
                                        @endif
                                        <td>Cornea</td>
                                        <td><input class="form-control" list="corre" name="ReCornea" id="ReCornea"
                                                value="{{$ReCornea}}"
                                                oninput="copyValueLe('ReCornea','LeCornea')"><datalist id="corre">
                                                <?php
        foreach($json_data['JsonData']['Cornea'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist> </td>


                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LeCornea = 'Bright and Clear'; @endphp
                                        @else
                                        @php $LeCornea = $consult_data['items']['LeCornea']; @endphp
                                        @endif
                                        <td><input class="form-control" list="corle" name="LeCornea" id="LeCornea"
                                                value="{{$LeCornea}}"><datalist id="corle">
                                                <?php
        foreach($json_data['JsonData']['Cornea'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist></td>
                                    </tr>
                                    <tr>
                                        <td>Cornea Remark</td>
                                        <td><input type="text" class="form-control" id="ReCorneaRemark" name="ReCorneaRemark"
                                                value="{{$consult_data['items']['ReCorneaRemark']}}"
                                                oninput="copyValueLe('ReCorneaRemark','LeCorneaRemark')"></td>
                                        <td><input type="text" class="form-control" id="LeCorneaRemark" name="LeCorneaRemark"
                                                value="{{$consult_data['items']['LeCorneaRemark']}}"></td>
                                    </tr>
                                    <tr>

                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $ReAntChamber = 'Normal Depth'; @endphp
                                        @else
                                        @php $ReAntChamber = $consult_data['items']['ReAntChamber']; @endphp
                                        @endif
                                        <td>Ant. Chamber</td>
                                        <td><input class="form-control" list="antchbre" name="ReAntChamber"
                                                id="ReAntChamber" value="{{$ReAntChamber}}"
                                                oninput="copyValueLe('ReAntChamber','LeAntChamber')"><datalist
                                                id="antchbre">
                                                <?php
        foreach($json_data['JsonData']['AntChamber'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist></td>


                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LeAntChamber = 'Normal Depth'; @endphp
                                        @else
                                        @php $LeAntChamber = $consult_data['items']['LeAntChamber']; @endphp
                                        @endif
                                        <td><input class="form-control" list="antchble" name="LeAntChamber"
                                                id="LeAntChamber" value="{{$LeAntChamber}}"><datalist id="antchble">
                                                <?php
        foreach($json_data['JsonData']['AntChamber'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist></td>
                                    </tr>
                                    <tr>


                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $ReIris = 'Colour and Pattern Normal'; @endphp
                                        @else
                                        @php $ReIris = $consult_data['items']['ReIris']; @endphp
                                        @endif
                                        <td>Iris</td>
                                        <td><input class="form-control" list="irisre" name="ReIris" id="ReIris"
                                                value="{{$ReIris}}" oninput="copyValueLe('ReIris','LeIris')"><datalist
                                                id="irisre">
                                                <?php
        foreach($json_data['JsonData']['Iris'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist></td>


                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LeIris = 'Colour and Pattern Normal'; @endphp
                                        @else
                                        @php $LeIris = $consult_data['items']['LeIris']; @endphp
                                        @endif
                                        <td><input class="form-control" list="irisle" name="LeIris" id="LeIris"
                                                value="{{$LeIris}}">
                                            <datalist id="irisle">
                                                <?php
        foreach($json_data['JsonData']['Iris'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist>
                                        </td>
                                    </tr>
                                    <tr>

                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $RePupil = 'NSRL'; @endphp
                                        @else
                                        @php $RePupil = $consult_data['items']['RePupil']; @endphp
                                        @endif
                                        <td>Pupil</td>
                                        <td><input class="form-control" list="pupilre" name="RePupil" id="RePupil"
                                                value="{{$RePupil}}"
                                                oninput="copyValueLe('RePupil','LePupil')"><datalist id="pupilre">
                                                <?php
        foreach($json_data['JsonData']['Pupil'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist></td>


                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LePupil = 'NSRL'; @endphp
                                        @else
                                        @php $LePupil = $consult_data['items']['LePupil']; @endphp
                                        @endif
                                        <td><input class="form-control" list="pupille" name="LePupil" id="LePupil"
                                                value="{{$LePupil}}"><datalist id="pupille">
                                                <?php
        foreach($json_data['JsonData']['Pupil'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist></td>
                                    </tr>
                                   
                                    <tr>

                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $ReLens = 'Transparent'; @endphp
                                        @else
                                        @php $ReLens = $consult_data['items']['ReLens']; @endphp
                                        @endif
                                        <td>Lens</td>
                                        <td>
                                            <input class="form-control" list="lensre" name="ReLens" id="ReLens"
                                                value="{{$ReLens}}" oninput="copyValueLe('ReLens','LeLens')">
                                            <datalist id="lensre">
                                                <?php
        foreach($json_data['JsonData']['Lens'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist>
                                        </td>

                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LeLens = 'Transparent'; @endphp
                                        @else
                                        @php $LeLens = $consult_data['items']['LeLens']; @endphp
                                        @endif
                                        <td>
                                            <input class="form-control" list="lensle" name="LeLens" id="LeLens"
                                                value="{{$LeLens}}">

                                            <datalist id="lensle">
                                                <?php
        foreach($json_data['JsonData']['Lens'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td>Lens 2</td>
                                        <td><input class="form-control" list="lensre2" name="ReLens2" id="ReLens2"
                                                value="{{$consult_data['items']['ReLens2']}}"
                                                oninput="copyValueLe('ReLens2','LeLens2')"><datalist id="lensre2">
                                                <?php
        foreach($json_data['JsonData']['Lens2'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist></td>
                                        <td><input class="form-control" list="lensle2" name="LeLens2" id="LeLens2"
                                                value="{{$consult_data['items']['LeLens2']}}"><datalist id="lensle2">
                                                <?php
        foreach($json_data['JsonData']['Lens2'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist></td>
                                    </tr>
                                    <tr>
                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $ReNlp = 'No Regurgitation'; @endphp
                                        @else
                                        @php $ReNlp = $consult_data['items']['ReNlp']; @endphp
                                        @endif
                                        <td>NLP</td>
                                        <td><input class="form-control" list="NLPRE" name="ReNlp" id="ReNlp"
                                                value="{{$ReNlp}}" oninput="copyValueLe('ReNlp','LeNlp')">
                                            <datalist id="NLPRE">
                                                <?php
        foreach($json_data['JsonData']['NLP'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist>
                                        </td>


                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LeNlp = 'No Regurgitation'; @endphp
                                        @else
                                        @php $LeNlp = $consult_data['items']['LeNlp']; @endphp
                                        @endif
                                        <td><input class="form-control" list="NLPLE" name="LeNlp" id="LeNlp"
                                                value="{{$LeNlp}}"><datalist id="NLPLE">
                                                <?php
        foreach($json_data['JsonData']['NLP'] as $result) {?>
                                                <option value="<?php echo $result['Values']; ?>">
                                                    <?php } ?>
                                            </datalist></td>
                                    </tr>
                                    <tr>
                                        <td>Remark</td>
                                        <td colspan="2"><input type="text" class="form-control" id="CouncRemark"
                                                name="CouncRemark"
                                                placeholder="Remark" value="{{$consult_data['items']['CouncRemark']}}"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


            <div id="accordion">
                <div class="card mb-2">
                    <div class="card-header"><a class="d-flex justify-content-between text-dark" data-toggle="collapse"
                            aria-expanded="true" href="#accordion-2">FUNDUS EXAMINATION<div class="collapse-icon"></div>
                        </a></div>
                    <div id="accordion-2" class="collapse" data-parent="#accordion">
                        <div>
                            <table id="report-table" class="table table-bordered table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th width="2">&nbsp;</th>
                                        <th width="220"><label class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input"  value="1"
                                                    id="ChkReFundus" name="ChkReFundus" onclick="chkre_fundus()">
                                                <span class="custom-control-label">RE</span></label>
                                        </th>
                                        <th width="220"><label class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input"  value="1"
                                                    id="ChkLeFundus" name="ChkLeFundus" onclick="chkle_fundus()">
                                                <span class="custom-control-label">LE</span></label>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @if($consult_data['items']['DfFe'] != 1)
                                    @php $ReMedia = 'Clear'; @endphp
                                    @else
                                    @php $ReMedia = $consult_data['items']['ReMedia']; @endphp
                                    @endif
                                    <tr>
                                        <td>Media</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <div class="form-group">
                                                        <textarea class="form-control" placeholder="" name="ReMedia"
                                                            id="ReMedia">{{$ReMedia}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <span class="input-group-append"><button class="btn btn-secondary"
                                                            type="button" data-toggle="modal"
                                                            data-target="#modal-report" id="add_button"
                                                            onclick="getValue('Media','ReMedia')">...</button></span>
                                                </div>
                                            </div>
                                        </td>
                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LeMedia = 'Clear'; @endphp
                                        @else
                                        @php $LeMedia = $consult_data['items']['LeMedia']; @endphp
                                        @endif
                                        <td>
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <div class="form-group">
                                                        <textarea class="form-control" placeholder="" name="LeMedia"
                                                            id="LeMedia">{{$LeMedia}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <span class="input-group-append"><button class="btn btn-secondary"
                                                            type="button" data-toggle="modal"
                                                            data-target="#modal-report" id="add_button"
                                                            onclick="getValue('Media','LeMedia')">...</button></span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $ReOptDisc = 'Normal'; @endphp
                                        @else
                                        @php $ReOptDisc = $consult_data['items']['ReOptDisc']; @endphp
                                        @endif
                                        <td>Optic Disc</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <div class="form-group">
                                                        <textarea class="form-control" placeholder="" name="ReOptDisc"
                                                            id="ReOptDisc">{{$ReOptDisc}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <span class="input-group-append"><button class="btn btn-secondary"
                                                            type="button" data-toggle="modal"
                                                            data-target="#modal-report" id="add_button"
                                                            onclick="getValue('OptDisc','ReOptDisc')">...</button></span>
                                                </div>
                                            </div>
                                        </td>
                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LeOptDisc = 'Normal'; @endphp
                                        @else
                                        @php $LeOptDisc = $consult_data['items']['LeOptDisc']; @endphp
                                        @endif
                                        <td>
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <div class="form-group">
                                                        <textarea class="form-control" placeholder="" name="LeOptDisc"
                                                            id="LeOptDisc">{{$LeOptDisc}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <span class="input-group-append"><button class="btn btn-secondary"
                                                            type="button" data-toggle="modal"
                                                            data-target="#modal-report" id="add_button"
                                                            onclick="getValue('OptDisc','LeOptDisc')">...</button></span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $ReMacBV = 'Foveal reflex Healthy'; @endphp
                                        @else
                                        @php $ReMacBV = $consult_data['items']['ReMacBV']; @endphp
                                        @endif
                                        <td>Macula</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <div class="form-group">
                                                        <textarea class="form-control" placeholder="Search for..."
                                                            name="ReMacBV" id="ReMacBV">{{$ReMacBV}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <span class="input-group-append"><button class="btn btn-secondary"
                                                            type="button" data-toggle="modal"
                                                            data-target="#modal-report" id="add_button"
                                                            onclick="getValue('MacBV','ReMacBV')">...</button></span>
                                                </div>
                                            </div>
                                        </td>
                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LeMacBV = 'Foveal reflex Healthy'; @endphp
                                        @else
                                        @php $LeMacBV = $consult_data['items']['LeMacBV']; @endphp
                                        @endif
                                        <td>
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <div class="form-group">
                                                        <textarea class="form-control" placeholder="Search for..."
                                                            name="LeMacBV" id="LeMacBV">{{$LeMacBV}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <span class="input-group-append"><button class="btn btn-secondary"
                                                            type="button" data-toggle="modal"
                                                            data-target="#modal-report" id="add_button"
                                                            onclick="getValue('MacBV','LeMacBV')">...</button></span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $ReBv = 'Blood Vessels are normal'; @endphp
                                        @else
                                        @php $ReBv = $consult_data['items']['ReBv']; @endphp
                                        @endif
                                        <td>B.V</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <div class="form-group">
                                                        <textarea class="form-control" placeholder="Search for..."
                                                            name="ReBv" id="ReBv">{{$ReBv}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <span class="input-group-append"><button class="btn btn-secondary"
                                                            type="button" data-toggle="modal"
                                                            data-target="#modal-report" id="add_button"
                                                            onclick="getValue('BV','ReBv')">...</button></span>
                                                </div>
                                            </div>
                                        </td>
                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LeBv = 'Blood Vessels are normal'; @endphp
                                        @else
                                        @php $LeBv = $consult_data['items']['LeBv']; @endphp
                                        @endif
                                        <td>
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <div class="form-group">
                                                        <textarea class="form-control" placeholder="Search for..."
                                                            name="LeBv" id="LeBv">{{$LeBv}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <span class="input-group-append"><button class="btn btn-secondary"
                                                            type="button" data-toggle="modal"
                                                            data-target="#modal-report" id="add_button"
                                                            onclick="getValue('BV','LeBv')">...</button></span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $ReMidPerPh = 'Normal'; @endphp
                                        @else
                                        @php $ReMidPerPh = $consult_data['items']['ReMidPerPh']; @endphp
                                        @endif
                                        <td>Periphery</td>
                                        <td>
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <div class="form-group">
                                                        <textarea class="form-control" placeholder="Search for..."
                                                            name="ReMidPerPh" id="ReMidPerPh">{{$ReMidPerPh}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <span class="input-group-append"><button class="btn btn-secondary"
                                                            type="button" data-toggle="modal"
                                                            data-target="#modal-report" id="add_button"
                                                            onclick="getValue('MidPerPh','ReMidPerPh')">...</button></span>
                                                </div>
                                            </div>
                                        </td>
                                        @if($consult_data['items']['DfFe'] != 1)
                                        @php $LeMidPerPh = 'Normal'; @endphp
                                        @else
                                        @php $LeMidPerPh = $consult_data['items']['LeMidPerPh']; @endphp
                                        @endif
                                        <td>
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <div class="form-group">
                                                        <textarea class="form-control" placeholder="Search for..."
                                                            name="LeMidPerPh" id="LeMidPerPh">{{$LeMidPerPh}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <span class="input-group-append"><button class="btn btn-secondary"
                                                            type="button" data-toggle="modal"
                                                            data-target="#modal-report" id="add_button"
                                                            onclick="getValue('MidPerPh','LeMidPerPh')">...</button></span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4">
                                            <div class="row">
                                                <div class="col-lg-9">
                                                    <div class="form-group">
                                                        <textarea class="form-control" placeholder=""
                                                            name="FundusRemark"
                                                            id="FundusRemark">{{$consult_data['items']['FundusRemark']}}</textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <span class="input-group-append"><button class="btn btn-secondary"
                                                            type="button" data-toggle="modal"
                                                            data-target="#modal-report" id="add_button"
                                                            onclick="getValue('FundusRemark','FundusRemark')">...</button></span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td colspan="4">
                                            <input type="checkbox" value="1" id="FundusDraw" name="FundusDraw"
                                                <?php if($consult_data['items']['FundusDraw'] == 1){?> checked <?php } ?>>&nbsp;<label
                                                for="FundusDraw">Fundus Drawing</label>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>



            <div class="form-group col-md-12" style="margin-bottom: 0rem">
                <fieldset class="cons-invest-fieldset">
                    <legend>Investigation Done</legend>
                    <div class="row">
                        <div class="col-lg-10">
                        <textarea class="d-none" id="ReferTo" name="ReferTo">{!! $consult_data['items']['ReferTo'] !!}</textarea>
                        <div class="form-control advice-rich-editor cons-invest-editor" id="ReferToEditor" contenteditable="true"></div>
                        </div>
                        <div class="col-lg-1"><span class="input-group-append"><button class="btn btn-secondary"
                                    type="button" data-toggle="modal" data-target="#modal-report" id="add_button"
                                    onclick="getValue('ReferTo','ReferTo')">...</button></span>
                        </div>

                    </div>

                </fieldset>
            </div>

            <div class="form-group col-md-12" style="margin-bottom: 0rem">
                <fieldset class="cons-invest-fieldset">
                    <legend>Investigation Advice</legend>
                    <div class="row">
                        <div class="col-lg-10">
                            <div class="form-group">
                                <textarea class="d-none" placeholder="" name="InvStName"
                                    id="InvStName">{!! $consult_data['items']['InvStName'] !!}</textarea>
                                <div class="form-control advice-rich-editor cons-invest-editor" id="InvStNameEditor" contenteditable="true"></div>
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <span class="input-group-append">
                                <button class="btn btn-secondary" type="button" data-toggle="modal"
                                    data-target="#modal-report" id="add_button"
                                    onclick="getValue('InvSt','InvStName')">...</button>
                            </span>
                        </div>
                    </div>
                </fieldset>
            </div>

            <div class="form-group col-md-12" style="margin-bottom: 0rem">
                <fieldset class="cons-plan-fieldset cons-trio-fieldset">
                    <legend>Diagnosis</legend>
                   
                    <div class="row" style="padding-top:10px;">
                        <div class="col-lg-10">
                            <textarea class="d-none" id="Diagnosis" name="Diagnosis">{!! $consult_data['items']['Diagnosis'] !!}</textarea>
                            <div class="form-control advice-rich-editor cons-plan-editor" id="DiagnosisEditor" contenteditable="true"></div>
                        </div>
                        <div class="col-lg-1"><span class="input-group-append"><button class="btn btn-secondary"
                                    type="button" data-toggle="modal" data-target="#modal-report" id="add_button"
                                    onclick="getValue('Diagnosis','Diagnosis')">...</button></span>
                        </div>
                    </div>
                </fieldset>
            </div>
  
            <div class="form-group col-md-12" style="margin-bottom: 0rem">
                <fieldset class="cons-plan-fieldset cons-trio-fieldset">
                    <legend>Plan Of Management</legend>
                    <div class="row">
                        <div class="col-lg-10">
                            <select class="form-control" style="height: 35px;" id="CmbPlanOfMang" name="CmbPlanOfMang"
                                onchange="getSpecInstDetails(this.value,'Advice')">
                                <option value="">...</option>
                                @foreach($pomspecinstList as $result)
                                <option <?php if($consult_data['items']['CmbPlanOfMang'] == $result->id){?> selected <?php } ?> value="{{$result->id}}">{{$result->Name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-1"><span class="input-group-append"><button class="btn btn-secondary"
                                    type="button" data-toggle="modal" data-target="#modal-report-inst"
                                    onclick="addNewSpecInst('CmbPlanOfMang','PlanOfMang')">+</button></span>
                        </div>
                    </div>
                    <div class="row" style="padding-top:10px;">
                        <div class="col-lg-10">
                            <textarea class="d-none" id="Advice" name="Advice">{!! $consult_data['items']['Advice'] !!}</textarea>
                            <div class="form-control advice-rich-editor cons-plan-editor" id="AdviceEditor" contenteditable="true"></div>
                        </div>
                        <div class="col-lg-1"><span class="input-group-append"><button class="btn btn-secondary"
                                    type="button" data-toggle="modal" data-target="#modal-report" id="add_button"
                                    onclick="getValue('Advice','Advice')">...</button></span>
                        </div>
                    </div>
                </fieldset>
            </div>
            <div class="form-group col-md-12" style="margin-bottom: 0rem">
                <fieldset class="cons-plan-fieldset cons-trio-fieldset">
                    <legend>Special Instructions</legend>
                    <div class="row">
                        <div class="col-lg-10">
                            <select class="form-control" style="height: 35px;" id="CmbRemark" name="CmbRemark"
                                onchange="getSpecInstDetails(this.value,'Remark')">
                                <option value="">...</option>
                                @foreach($remarkspecinstList as $result)
                                <option <?php if($consult_data['items']['CmbRemark'] == $result->id){?> selected <?php } ?> value="{{$result->id}}">{{$result->Name}}</option>
                                @endforeach

                            </select>
                        </div>
                        <div class="col-lg-1"><span class="input-group-append"><button class="btn btn-secondary"
                                    type="button" data-toggle="modal" data-target="#modal-report-inst"
                                    onclick="addNewSpecInst('CmbRemark','Remark')">+</button></span>
                        </div>
                    </div>
                    <div class="row" style="padding-top:10px;">
                        <div class="col-lg-10">
                            <textarea class="d-none" id="Remark" name="Remark">{!! $consult_data['items']['Remark'] !!}</textarea>
                            <div class="form-control advice-rich-editor cons-plan-editor" id="RemarkEditor" contenteditable="true"></div>
                        </div>
                        <div class="col-lg-1"><span class="input-group-append"><button class="btn btn-secondary"
                                    type="button" data-toggle="modal" data-target="#modal-report" id="add_button"
                                    onclick="getValue('AdviceRemark','Remark')">...</button></span>
                        </div>
                    </div>
                </fieldset>
            </div>

            <!-- <div class="form-group col-md-12" style="margin-bottom: 0rem">
                <fieldset>
                    <legend>Cost Quote</legend>
                    <div class="row">
                        <div class="col-lg-12">
                        <input type="text" id="CostCoated" name="CostCoated" value="{{$consult_data['items']['CostCoated']}}"
                                class="form-control" placeholder="">
                        </div>
                    </div>
                </fieldset>
            </div> -->

            

          
        </div>

        <div class="col-lg-7 cons-right-col">

            <div class="row">

                <div class="col-lg-12">
                    @if($opto_data['items']['AllergyHistory']!='No history of allergy')
                    <span style="color:red;">
                        <blink>{{$opto_data['items']['AllergyHistory']}}</blink>
                    </span>
                    @endif
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th>Vision</th>
                            <th>IOP</th>
                            <th>AT</th>
                            <th>BP</th>
                            <th style="width: 150px;">To Dilate</th>
                            <th></th>
                        </tr>
                        <tr>
                            <td><strong>RE : </strong><span id="convare">{{$opto_data['items']['SrVaGlassRe']}}</span>&nbsp;&nbsp;
                                <strong>LE : </strong><span id="convale">{{$opto_data['items']['SrVaGlassLe']}}</span>
                            </td>
                            <td><strong>RE : </strong><span id="connvre">
                                <?php if($opto_data['items']['IopNctRe'] > 20 || $opto_data['items']['IopNctRe'] == 'err' || $opto_data['items']['IopNctRe'] == 'Err'){
                                echo '<blink style="color:red;">'.$opto_data['items']['IopNctRe'].'</blink>';
                                } else{
                                echo $opto_data['items']['IopNctRe']; 
                                } ?>
                                <!-- <blink style="color:red;"> Here is your text that has to blink. </blink> -->
                            </span> &nbsp;&nbsp;
                                <strong>LE : </strong><span id="connvle">
                                <?php if($opto_data['items']['IopNctLe'] > 20 || $opto_data['items']['IopNctLe'] == 'err' || $opto_data['items']['IopNctLe'] == 'Err'){
                                echo '<blink style="color:red;">'.$opto_data['items']['IopNctLe'].'</blink>';
                                } else{
                                echo $opto_data['items']['IopNctLe']; 
                                } ?>
                                </span>
                            </td>

                            <td><strong>RE : </strong><span id="conatre">
                                <?php if($opto_data['items']['IopAtRe2'] > 20 || $opto_data['items']['IopAtRe2'] == 'err' || $opto_data['items']['IopAtRe2'] == 'Err'){
                                echo '<blink style="color:red;">'.$opto_data['items']['IopAtRe2'].'</blink>';
                                } else{
                                echo $opto_data['items']['IopAtRe2']; 
                                } ?>
                                <!-- <blink style="color:red;"> Here is your text that has to blink. </blink> -->
                            </span> &nbsp;&nbsp;
                                <strong>LE : </strong><span id="conatle">
                                <?php if($opto_data['items']['IopAtLe2'] > 20 || $opto_data['items']['IopAtLe2'] == 'err' || $opto_data['items']['IopAtLe2'] == 'Err'){
                                echo '<blink style="color:red;">'.$opto_data['items']['IopAtLe2'].'</blink>';
                                } else{
                                echo $opto_data['items']['IopAtLe2']; 
                                } ?>
                                </span>
                            </td>

                          
                            <td><input type="text" class="form-control" placeholder="" name="BP"
                                    value="{{$consult_data['items']['BP']}}"></td>
                            <td>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <input type="checkbox" name="ConsDialated" value="1" id="ConsDialated"
                                                <?php if($consult_data['items']['ConsDialated'] == 1) {?> checked <?php } ?>
                                                onclick="getConsDialated()">
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>
                                    <select class="form-control" name="ConsDiaEye" id="ConsDiaEye" style="height:35px;"
                                        onchange="getDiaEye(this.value)">
                                        <option selected="" value="">...
                                        </option>
                                        <option value="RE" <?php if($consult_data['items']['ConsDiaEye'] == 'RE') {?>
                                            selected="selected" <?php } ?>>RE
                                        </option>
                                        <option value="LE" <?php if($consult_data['items']['ConsDiaEye'] == 'LE') {?>
                                            selected="selected" <?php } ?>>LE
                                        </option>
                                        <option value="BE" <?php if($consult_data['items']['ConsDiaEye'] == 'BE') {?>
                                            selected="selected" <?php } ?>>BE
                                        </option>
                                    </select>
                                    <div class="clearfix"></div>

                                </div>
                            </td>
                            <td><button class="btn btn-info opto-action-btn" type="button" id="copybutton2" onclick="copy2()"
                                    style="background-color: rgb(79, 175, 184);"><i class="fas fa-copy"></i><span class="opto-action-btn-text">Copy</span></button>
                                &nbsp;&nbsp;&nbsp; <button class="btn btn-success opto-action-btn" type="button" onclick="paste2()"
                                    id="pastebutton2" style="background-color: rgb(65, 110, 110);"><i class="fas fa-paste"></i><span class="opto-action-btn-text">Paste</span></button></td>
                        </tr>
                    </table>
                </div>
            </div>

            @include('opd/incedittreatments')

            <div class="form-group col-md-12 cons-review-section" style="margin-bottom: 0rem">
                <div class="row cons-review-fields-row">

                    <div class="col-md-3 col-lg-3 cons-review-after-col">

                        <div class="form-group">
                            <label class="floating-label cons-review-after-label" for="ReviewDay">Review After<br><span class="cons-exclusive-sunday">(exclusive sunday)</span></label>
                            <div class="input-group cons-review-day-group">

                                <input type="number" id="ReviewDay" name="ReviewDay" value="{{$consult_data['items']['ReviewDay']}}"
                                    class="form-control cons-review-day-input" placeholder="" required min="0" oninput="getAppDate2()">
                                <select class="form-control cons-review-unit-select" data-allow-clear="true"
                                    name="Review" id="Review" onchange="getAppDate(this.value)">
                                    <!-- <option value="" selected="">...</option> -->
                                    <option value="days" <?php if($consult_data['items']['Review'] == 'days') {?> selected <?php } ?>>
                                        Days
                                    </option>
                                    <option value="month" <?php if($consult_data['items']['Review'] == 'month') {?> selected
                                        <?php } ?>>
                                        Month
                                    </option>
                                    <option value="year" <?php if($consult_data['items']['Review'] == 'year') {?> selected <?php } ?>>
                                        Year
                                    </option>


                                </select>
                            </div>
                        </div>
          
                    </div>

                    @if($consult_data['items']['AppointDate'] != '')
                    @php $ReviewDate = $consult_data['items']['AppointDate']; @endphp
                    @else
                    @php $ReviewDate = date('Y-m-d'); @endphp
                    @endif
                    @php $initialDayName = date('D', strtotime($ReviewDate)); @endphp
                    @php
                        $onDateDayClass = ($initialDayName == 'Sun') ? 'text-danger' : 'cons-on-date-day-normal';
                        $onDateDayText = ' (' . $initialDayName . ')';
                        $onDateRequiredStyle = ($initialDayName == 'Sun') ? 'style="display:none;"' : '';
                    @endphp
                    <div class="col-md-2 col-lg-2 cons-on-date-col">
                        <div class="form-group">
                            <label class="floating-label cons-on-date-label" for="AppointDate" id="OnDateLabel">On Date<span id="OnDateDay" class="{{ $onDateDayClass }}">{{ $onDateDayText }}</span><span class="text-danger" id="OnDateRequired" {!! $onDateRequiredStyle !!}>*</span></label>
                            <input type="date" id="AppointDate" name="ReviewDate" value="{{$ReviewDate}}"
                                class="form-control cons-on-date-input" placeholder="" onchange="getReviewDays(this.value)">
                            <span class="cons-field-msg" id="sundayerrormsg" style="display:none;"></span>
                            <span class="cons-field-msg cons-field-msg-warn" id="alldaymsg2"></span>
                        </div>

                    </div>

                    

                    <div class="col-md-7 col-lg-7 cons-clinic-time-col">
                        <div class="form-group">
                            <div class="cons-clinic-time-labels">
                                <label class="floating-label" for="ClinicName">Speciality Clinic</label>
                                <label class="floating-label cons-time-label" for="AppTime">Time</label>
                            </div>
                            <div class="input-group cons-clinic-time-group">
                                <select class="form-control cons-clinic-select" data-allow-clear="true"
                                    name="ClinicName" id="ClinicName" onchange="getSpecConsultant(this.value)">
                                    <option value="" selected="">...</option>
                                    @foreach($clinicnameList as $result)
                                    <option value="{{$result->ClinicName}}"
                                        <?php if($consult_data['items']['ClinicName'] == $result->ClinicName) {?> selected <?php } ?>>
                                        {{$result->ClinicName}}
                                    </option>
                                    @endforeach
                                </select>
                                <select class="form-control cons-clinic-select" data-allow-clear="true"
                                    name="SpecDocName" id="SpecDocName">
                                    <option value="" selected="">...</option>
                                    @foreach($clinicdocnameList as $result)
                                    <option value="{{$result->Name}}"
                                        <?php if($consult_data['items']['SpecDocName'] == $result->Name) {?> selected <?php } ?>>
                                        {{$result->Name}}
                                    </option>
                                    @endforeach
                                </select>
                                <span class="input-group-append">
                                    <button class="btn btn-secondary" type="button" data-toggle="modal"
                                        data-target="#modal-report-spec" id="add-spec-clinic"
                                        onclick="addNewSpClinic()">+</button>
                                </span>
                                <input type="time" id="AppTime" name="AppTime" value="{{$consult_data['items']['AppTime']}}"
                                    class="form-control cons-time-input" placeholder="">
                            </div>
                        </div>
                    </div>


                </div>

                <div class="cons-footer-wrap">
                    <input type="hidden" id="saveprintval" value="1">
                    <input type="hidden" id="savebtnval" value="savecoun">
                    <div class="cons-footer-row cons-footer-actions" id="consbtns">
                        <div class="cons-cost-quote-inline">
                            <label for="CostCoated">Cost Quote</label>
                            <input type="text" id="CostCoated" name="CostCoated" value="{{$consult_data['items']['CostCoated']}}"
                                class="form-control cons-cost-input" placeholder="">
                        </div>
                        <button class="btn cons-footer-btn cons-footer-btn-teal" type="submit" name="submit" id="savecoun"
                            onclick="getsaveprintval(1,'savecoun')"><i class="fas fa-save"></i><span class="cons-btn-text">Save</span></button>
                        <button class="btn cons-footer-btn cons-footer-btn-slate cons-footer-btn-print" type="submit" name="submit" id="saveprintcoun"
                            onclick="getsaveprintval(2,'saveprintcoun')"><i class="fas fa-print"></i><span class="cons-btn-text">Detail Print</span></button>
                        <button class="btn cons-footer-btn cons-footer-btn-slate cons-footer-btn-print" type="submit" name="submit" id="saveshortprintcoun"
                            onclick="getsaveprintval(3,'saveshortprintcoun')"><i class="fas fa-file-alt"></i><span class="cons-btn-text">Brief Print</span></button>
                        <?php $fromReferredQueue = !empty($referAssignId) && (int) $referAssignId > 0; ?>
                        <?php if($opto_data['items']['Checked'] != 1 || $fromReferredQueue){ ?>
                        <button class="btn cons-footer-btn cons-footer-btn-teal cons-footer-btn-sm" type="button" onclick="openOptoSendToModal(true)"><i class="fas fa-sign-out-alt"></i><span class="cons-btn-text">Out</span></button>
                        <?php } ?>
                        <button type="button" class="btn cons-footer-btn cons-footer-btn-slate cons-footer-btn-sm" onclick="exitcoun()"><i class="fas fa-times-circle"></i><span class="cons-btn-text">Exit</span></button>
                        <button type="button" class="btn cons-footer-btn cons-footer-btn-teal cons-footer-btn-sm" onclick="openOptoSendToModal(false)"><i class="fas fa-paper-plane"></i><span class="cons-btn-text">Send</span></button>
                        <button type="button" class="btn cons-footer-btn cons-footer-btn-slate cons-footer-btn-sm" onclick="openWhatsappModal()"><i class="fab fa-whatsapp"></i><span class="cons-btn-text">Whatsapp</span></button>
                    </div>

                    <div class="cons-footer-row cons-footer-actions" style="display:none;" id="consbtns2">
                        <div class="cons-cost-quote-inline">
                            <label for="CostCoated2">Cost Quote</label>
                            <input type="text" id="CostCoated2" name="CostCoated" value="{{$consult_data['items']['CostCoated']}}"
                                class="form-control cons-cost-input" placeholder="" disabled>
                        </div>
                        <button class="btn cons-footer-btn cons-footer-btn-slate cons-footer-btn-print" type="button" id="saveprintcoun2"
                            onclick="checkPreviousDetails({{$MrdNo}})"><i class="fas fa-print"></i><span class="cons-btn-text">Detail Print</span></button>
                        <button class="btn cons-footer-btn cons-footer-btn-slate cons-footer-btn-print" type="button" id="saveshortprintcoun2"
                            onclick="checkPreviousBrief({{$MrdNo}})"><i class="fas fa-file-alt"></i><span class="cons-btn-text">Brief Print</span></button>
                        <button type="button" class="btn cons-footer-btn cons-footer-btn-slate cons-footer-btn-sm" onclick="exitcoun()"><i class="fas fa-times-circle"></i><span class="cons-btn-text">Exit</span></button>
                        <button type="button" class="btn cons-footer-btn cons-footer-btn-teal cons-footer-btn-sm" onclick="openOptoSendToModal(false)"><i class="fas fa-paper-plane"></i><span class="cons-btn-text">Send</span></button>
                        <button type="button" class="btn cons-footer-btn cons-footer-btn-slate cons-footer-btn-sm" onclick="openWhatsappModal()"><i class="fab fa-whatsapp"></i><span class="cons-btn-text">Whatsapp</span></button>
                    </div>
                </div>

            </div>

        </div>




    </div>
</form>

@include('opd/inc-opto-send-to-modal')

<div class="modal fade" id="modal-cons-whatsapp" tabindex="-1" role="dialog" aria-labelledby="consWhatsappModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="consWhatsappModalLabel">Whatsapp</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="floating-label cons-footer-label" for="YoutubeLink">Title</label>
                    <select class="form-control cons-footer-input" id="YoutubeLink" name="YoutubeLink">
                        <option value="">...</option>
                        @foreach($youtubelinkList as $result)
                        <option value="{{$result->id}}">{{$result->Name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label class="floating-label cons-footer-label" for="WhatsappNo">Whatsapp No</label>
                    <input type="text" id="WhatsappNo" name="WhatsappNo" value="{{$pt_data['items']['Phone']}}"
                        class="form-control cons-footer-input" placeholder="">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn cons-footer-btn cons-footer-btn-close" data-dismiss="modal"><i class="fas fa-times"></i><span class="cons-btn-text">Close</span></button>
                <button class="btn cons-footer-btn cons-footer-btn-teal cons-footer-btn-send" type="button" id="sendlinkbtn"
                    onclick="sendYoutubeLink()"><i class="fab fa-whatsapp"></i><span class="cons-btn-text">Send</span></button>
            </div>
        </div>
    </div>
</div>

<script>
function syncConsCostCoatedFooter() {
    if (typeof jQuery === 'undefined') {
        return;
    }
    var showAlt = $('#consbtns2').is(':visible');
    if (showAlt) {
        $('#CostCoated2').val($('#CostCoated').val()).prop('disabled', false);
        $('#CostCoated').prop('disabled', true);
    } else {
        if ($('#CostCoated').prop('disabled')) {
            $('#CostCoated').val($('#CostCoated2').val());
        }
        $('#CostCoated').prop('disabled', false);
        $('#CostCoated2').prop('disabled', true);
    }
}

function openWhatsappModal() {
    $('#sendlinkbtn').attr('disabled', false);
    $('#sendlinkbtn .cons-btn-text').text('Send');
    $('#modal-cons-whatsapp').modal('show');
}

if (typeof jQuery !== 'undefined') {
    jQuery(function() {
        syncConsCostCoatedFooter();
        initConsFieldHeightPrefs();
    });
}

var consFieldHeights = { invest: 48, plan: 120 };
var consHeightSyncing = false;
var consHeightSaveTimer = null;

function clampConsFieldHeight(value, fallback) {
    var height = Math.round(parseFloat(value, 10));
    if (isNaN(height) || height <= 0) {
        return fallback;
    }
    return Math.min(Math.max(height, 32), 400);
}

function applyConsFieldHeights(heights) {
    if (heights && typeof heights.invest !== 'undefined') {
        consFieldHeights.invest = clampConsFieldHeight(heights.invest, consFieldHeights.invest);
    }
    if (heights && typeof heights.plan !== 'undefined') {
        consFieldHeights.plan = clampConsFieldHeight(heights.plan, consFieldHeights.plan);
    }

    consHeightSyncing = true;
    document.querySelectorAll('.cons-invest-editor').forEach(function(el) {
        el.style.height = consFieldHeights.invest + 'px';
        el.style.minHeight = consFieldHeights.invest + 'px';
    });
    document.querySelectorAll('.cons-plan-editor').forEach(function(el) {
        el.style.height = consFieldHeights.plan + 'px';
        el.style.minHeight = consFieldHeights.plan + 'px';
    });
    consHeightSyncing = false;
}

function scheduleSaveConsFieldHeights() {
    clearTimeout(consHeightSaveTimer);
    consHeightSaveTimer = setTimeout(function() {
        if (typeof jQuery === 'undefined') {
            return;
        }
        jQuery.ajax({
            url: "{{ url('saveConsFieldHeights') }}",
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                invest: consFieldHeights.invest,
                plan: consFieldHeights.plan
            }
        });
    }, 600);
}

function bindConsFieldHeightGroup(selector, groupKey) {
    if (typeof ResizeObserver === 'undefined') {
        return;
    }

    document.querySelectorAll(selector).forEach(function(el) {
        new ResizeObserver(function() {
            if (consHeightSyncing) {
                return;
            }
            var height = clampConsFieldHeight(el.offsetHeight, consFieldHeights[groupKey]);
            if (height === consFieldHeights[groupKey]) {
                return;
            }
            consFieldHeights[groupKey] = height;
            consHeightSyncing = true;
            document.querySelectorAll(selector).forEach(function(other) {
                other.style.height = height + 'px';
                other.style.minHeight = height + 'px';
            });
            consHeightSyncing = false;
            scheduleSaveConsFieldHeights();
        }).observe(el);
    });
}

function initConsFieldHeightPrefs() {
    if (typeof jQuery === 'undefined') {
        return;
    }

    jQuery.ajax({
        url: "{{ url('getConsFieldHeights') }}",
        method: 'POST',
        data: { _token: '{{ csrf_token() }}' },
        dataType: 'json',
        success: function(data) {
            if (data && data.Heights) {
                applyConsFieldHeights(data.Heights);
            }
            bindConsFieldHeightGroup('.cons-invest-editor', 'invest');
            bindConsFieldHeightGroup('.cons-plan-editor', 'plan');
        },
        error: function() {
            bindConsFieldHeightGroup('.cons-invest-editor', 'invest');
            bindConsFieldHeightGroup('.cons-plan-editor', 'plan');
        }
    });
}
</script>

<div id="advice-format-menu" class="advice-format-menu" style="display:none;">
    <button type="button" data-cmd="bold"><strong>Bold</strong></button>
    <button type="button" data-cmd="italic"><em>Italic</em></button>
    <button type="button" data-cmd="normal">Normal</button>
    <hr class="advice-format-menu-sep">
    <button type="button" data-cmd="copy">Copy</button>
    <button type="button" data-cmd="cut">Cut</button>
    <button type="button" data-cmd="paste">Paste</button>
</div>

<style>
    .advice-format-menu {
        position: fixed;
        z-index: 10050;
        background: #fff;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .15);
        padding: 4px 0;
        min-width: 120px;
    }

    .advice-format-menu button {
        display: block;
        width: 100%;
        text-align: left;
        border: none;
        background: none;
        padding: 6px 14px;
        cursor: pointer;
        font-size: 14px;
    }

    .advice-format-menu button:hover {
        background: #f0f0f0;
    }

    .advice-format-menu button:disabled {
        color: #aaa;
        cursor: not-allowed;
        background: #fff;
    }

    .advice-format-menu-sep {
        margin: 4px 0;
        border: none;
        border-top: 1px solid #e0e0e0;
    }

    .form-control.advice-rich-editor:focus {
        outline: none !important;
        border-color: #ced4da !important;
        box-shadow: none !important;
    }

    .cons-invest-fieldset {
        margin: 10px 0 4px 0;
        padding: 5px 7px;
    }

    .cons-invest-editor {
        height: 48px;
        min-height: 32px;
        max-height: 400px;
        resize: vertical;
        overflow-y: auto;
        white-space: pre-wrap;
    }

    .cons-plan-fieldset {
        margin: 10px 0 4px 0;
        padding: 5px 7px;
    }

    .cons-plan-editor {
        height: 120px;
        min-height: 32px;
        max-height: 400px;
        resize: vertical;
        overflow-y: auto;
        white-space: pre-wrap;
    }

    .cons-trio-fieldset {
        min-height: 160px;
    }

    .cons-trio-spacer {
        height: 35px;
    }

    .cons-right-col {
        align-self: flex-start;
    }

    .cons-right-col fieldset {
        margin-top: 4px !important;
        margin-bottom: 4px !important;
    }

    .cons-right-col > .row {
        margin-bottom: 0;
    }

    .cons-right-col .table {
        margin-bottom: 0;
    }

    .cons-review-section {
        padding-top: 0;
        margin-top: 8px !important;
        margin-bottom: 0;
        width: 100%;
        max-width: 100%;
    }

    .cons-review-section .cons-review-fields-row {
        display: flex;
        flex-wrap: nowrap;
        align-items: flex-end;
        padding-top: 0 !important;
        margin-bottom: 0;
        margin-left: -6px;
        margin-right: -6px;
    }

    .cons-review-section .cons-review-fields-row > [class*="col-"] {
        padding-top: 0 !important;
        padding-left: 6px;
        padding-right: 6px;
        min-width: 0;
    }

    .cons-review-section .cons-review-after-col {
        flex: 0 0 148px;
        max-width: 148px;
        width: 148px;
    }

    .cons-review-section .cons-on-date-col {
        flex: 0 0 168px;
        max-width: 168px;
        width: 168px;
    }

    .cons-review-section .cons-clinic-time-col {
        flex: 1 1 0;
        max-width: none;
        width: auto;
    }

    .cons-review-section .cons-review-fields-row .form-control,
    .cons-review-section .cons-on-date-input,
    .cons-review-section .cons-time-input {
        height: 39px !important;
    }

    .cons-review-section .cons-review-fields-row .form-group {
        margin-bottom: 0;
    }

    .cons-review-section .cons-review-fields-row label.floating-label {
        display: block;
        margin-bottom: 4px;
        min-height: 20px;
        line-height: 1.2;
    }

    .cons-review-after-label {
        white-space: normal;
        line-height: 1.15 !important;
    }

    .cons-on-date-label {
        white-space: nowrap;
    }

    .cons-review-day-group {
        display: flex;
        flex-wrap: nowrap;
        align-items: stretch;
        width: 100%;
    }

    .cons-review-day-group .cons-review-day-input {
        flex: 0 0 58px;
        max-width: 58px;
        min-width: 58px;
    }

    .cons-review-day-group .cons-review-unit-select {
        flex: 1 1 auto;
        min-width: 0;
        margin-top: 0 !important;
    }

    .cons-clinic-time-labels {
        display: flex;
        align-items: flex-end;
        gap: 8px;
        margin-bottom: 4px;
    }

    .cons-clinic-time-labels .floating-label {
        margin-bottom: 0;
    }

    .cons-clinic-time-labels .cons-time-label {
        flex: 0 0 auto;
        min-width: 100px;
        margin-left: auto;
    }

    .cons-clinic-time-group {
        display: flex;
        flex-wrap: nowrap;
        align-items: stretch;
        width: 100%;
    }

    .cons-clinic-time-group .cons-clinic-select {
        flex: 1 1 0;
        min-width: 0;
        margin-top: 0 !important;
    }

    .cons-clinic-time-group .input-group-append {
        display: flex;
        flex: 0 0 auto;
    }

    .cons-clinic-time-group .input-group-append .btn {
        height: 39px;
        min-width: 39px;
        padding: 0 10px;
        border-radius: 6px !important;
    }

    .cons-clinic-time-group .cons-time-input {
        flex: 0 0 100px;
        width: 100px;
        min-width: 100px;
        max-width: 100px;
        margin-top: 0 !important;
    }

    .cons-clinic-group {
        display: flex;
        flex-wrap: nowrap;
        align-items: stretch;
        width: 100%;
    }

    .cons-on-date-col {
        min-width: 0;
    }

    .cons-on-date-input {
        height: 39px !important;
        min-width: 0;
        width: 100%;
        max-width: 100%;
        padding-right: 4px;
        font-size: 14px;
    }

    .cons-on-date-input::-webkit-calendar-picker-indicator {
        margin-left: 2px;
        cursor: pointer;
    }

    .cons-exclusive-sunday {
        color: #dc3545;
        font-size: 10px;
        font-weight: 400;
        white-space: nowrap;
        display: inline-block;
        margin-top: 1px;
    }

    .cons-field-msg {
        display: block;
        min-height: 0;
        line-height: 1.2;
        font-size: 11px;
        margin-top: 2px;
        color: #dc3545;
    }

    .cons-field-msg:empty {
        display: none;
    }

    .cons-field-msg-warn {
        color: #dc3545;
    }

    .cons-on-date-day-normal {
        color: #11e311;
        font-weight: 600;
        margin-left: 2px;
    }

    #OnDateDay.text-danger {
        font-weight: 600;
        margin-left: 2px;
    }

    .cons-review-section .cons-review-fields-row #alldaymsg2,
    .cons-review-section .cons-review-fields-row #sundayerrormsg {
        display: block;
        min-height: 0;
        line-height: 1.2;
        font-size: 11px;
        margin-top: 2px;
    }

    .cons-review-section .cons-review-fields-row #alldaymsg2:empty,
    .cons-review-section .cons-review-fields-row #sundayerrormsg:empty {
        display: none;
    }

    .cons-footer-wrap {
        overflow: visible;
        margin-top: 10px;
        padding: 8px 10px;
        border: 1px solid #dee2e6;
        background: #fff;
        box-sizing: border-box;
        width: 100%;
        max-width: 100%;
        border-radius: 6px;
    }

    .cons-footer-row {
        margin-left: 0;
        margin-right: 0;
        overflow: visible;
    }

    .cons-footer-actions {
        display: flex;
        flex-wrap: nowrap;
        justify-content: flex-start;
        align-items: center;
        gap: 6px;
        width: 100%;
        box-sizing: border-box;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .cons-cost-quote-inline {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        justify-content: center;
        gap: 2px;
        flex: 0 0 auto;
        margin-right: 2px;
        align-self: center;
    }

    .cons-cost-quote-inline label {
        font-size: 10px;
        font-weight: 600;
        margin: 0;
        white-space: nowrap;
        color: #334155;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        line-height: 1;
        text-align: center;
    }

    .cons-cost-input {
        width: 90px;
        min-width: 90px;
        height: 26px;
        padding: 2px 6px;
        font-size: 11px;
        line-height: 1.2;
        border-radius: 4px;
        border: 1px solid #ced4da;
        color: #dc3545;
        font-weight: 700;
    }

    .cons-footer-wrap .cons-footer-btn,
    .cons-footer-wrap #sendlinkbtn,
    #modal-cons-whatsapp .cons-footer-btn,
    #modal-cons-whatsapp #sendlinkbtn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 36px;
        padding: 0 14px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
        white-space: nowrap;
        margin: 0;
        flex: 0 0 auto;
        min-width: auto;
        width: auto;
        border: none;
        border-radius: 6px !important;
        box-shadow: 0px 2px 4px -1px rgba(0, 0, 0, 0.07), 0px 4px 5px 0px rgba(0, 0, 0, 0.05), 0px 1px 10px 0px rgba(0, 0, 0, 0.03);
        transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.1s ease;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        cursor: pointer;
    }

    .cons-footer-wrap .cons-footer-btn i,
    #modal-cons-whatsapp .cons-footer-btn i,
    #modal-cons-whatsapp #sendlinkbtn i {
        font-size: 14px;
        line-height: 1;
        flex-shrink: 0;
    }

    .cons-footer-wrap .cons-footer-btn-teal,
    #modal-cons-whatsapp .cons-footer-btn-teal {
        background-color: rgb(79, 175, 184);
        color: #fff;
    }

    .cons-footer-wrap .cons-footer-btn-teal:hover,
    .cons-footer-wrap .cons-footer-btn-teal:focus,
    #modal-cons-whatsapp .cons-footer-btn-teal:hover,
    #modal-cons-whatsapp .cons-footer-btn-teal:focus {
        background-color: rgb(62, 158, 168);
        color: #fff;
        box-shadow: 0px 2px 4px -1px rgba(0, 0, 0, 0.15), 0px 4px 5px 0px rgba(0, 0, 0, 0.1), 0px 1px 10px 0px rgba(0, 0, 0, 0.06);
    }

    .cons-footer-wrap .cons-footer-btn-slate {
        background-color: rgb(65, 110, 110);
        color: #fff;
    }

    .cons-footer-wrap .cons-footer-btn-slate:hover,
    .cons-footer-wrap .cons-footer-btn-slate:focus {
        background-color: rgb(52, 90, 90);
        color: #fff;
        box-shadow: 0px 2px 4px -1px rgba(0, 0, 0, 0.15), 0px 4px 5px 0px rgba(0, 0, 0, 0.1), 0px 1px 10px 0px rgba(0, 0, 0, 0.06);
    }

    #modal-cons-whatsapp .cons-footer-btn-close {
        background-color: #6c757d;
        color: #fff;
        min-width: 90px;
    }

    #modal-cons-whatsapp .cons-footer-btn-close:hover,
    #modal-cons-whatsapp .cons-footer-btn-close:focus {
        background-color: #5a6268;
        color: #fff;
        box-shadow: 0px 2px 4px -1px rgba(0, 0, 0, 0.15), 0px 4px 5px 0px rgba(0, 0, 0, 0.1), 0px 1px 10px 0px rgba(0, 0, 0, 0.06);
    }

    #modal-cons-whatsapp #sendlinkbtn {
        background-color: rgb(79, 175, 184);
        color: #fff;
    }

    #modal-cons-whatsapp #sendlinkbtn:hover,
    #modal-cons-whatsapp #sendlinkbtn:focus {
        background-color: rgb(62, 158, 168);
        color: #fff;
        box-shadow: 0px 2px 4px -1px rgba(0, 0, 0, 0.15), 0px 4px 5px 0px rgba(0, 0, 0, 0.1), 0px 1px 10px 0px rgba(0, 0, 0, 0.06);
    }

    .cons-footer-wrap .cons-footer-btn:active:not(:disabled),
    #modal-cons-whatsapp .cons-footer-btn:active:not(:disabled),
    #modal-cons-whatsapp #sendlinkbtn:active:not(:disabled) {
        transform: translateY(1px);
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    .cons-footer-wrap .cons-footer-btn:disabled,
    #modal-cons-whatsapp .cons-footer-btn:disabled,
    #modal-cons-whatsapp #sendlinkbtn:disabled {
        opacity: 0.65;
        cursor: not-allowed;
        transform: none;
    }

    .cons-footer-wrap .cons-footer-btn-print,
    .cons-footer-wrap #saveprintcoun,
    .cons-footer-wrap #saveshortprintcoun,
    .cons-footer-wrap #saveprintcoun2,
    .cons-footer-wrap #saveshortprintcoun2 {
        min-width: 96px;
        padding: 0 10px;
        font-size: 11px;
    }

    .cons-footer-wrap .cons-footer-btn-sm {
        min-width: 68px;
        padding: 0 10px;
        font-size: 11px;
    }

    .cons-footer-wrap .cons-footer-btn-send,
    #modal-cons-whatsapp .cons-footer-btn-send,
    #modal-cons-whatsapp #sendlinkbtn {
        min-width: 90px;
        height: 36px;
    }

    #modal-cons-whatsapp .modal-footer {
        align-items: center;
        gap: 8px;
        justify-content: flex-end;
    }

    .cons-footer-label {
        font-size: 11px;
        line-height: 1.2;
        margin-bottom: 2px;
        display: block;
    }

    .cons-footer-input {
        height: 32px !important;
        font-size: 12px;
        padding: 2px 8px;
        line-height: 1.2;
        width: 100%;
    }

    .cons-footer-send {
        overflow: visible;
        min-width: 0;
    }

    .cons-send-row {
        display: flex;
        flex-wrap: nowrap;
        align-items: flex-end;
        gap: 8px;
        width: 100%;
        max-width: 100%;
        margin-top: 4px;
        box-sizing: border-box;
    }

    .cons-send-row .cons-send-field-title {
        flex: 1 1 160px;
        width: auto;
        max-width: none;
    }

    .cons-send-row .cons-send-field-phone {
        flex: 1 1 140px;
        width: auto;
        max-width: none;
    }

    .cons-send-row > .cons-send-btn-wrap {
        flex: 0 0 auto;
    }

    .cons-footer-row-right > .cons-send-field {
        flex: 0 0 auto;
        min-width: 140px;
    }

    .cons-send-field {
        min-width: 0;
    }

    .cons-send-field-title {
        width: 180px;
        max-width: 220px;
    }

    .cons-send-field-phone {
        width: 160px;
        max-width: 200px;
    }

    .cons-footer-right > .cons-send-btn-wrap,
    .cons-send-row > .cons-send-btn-wrap {
        flex: 0 0 auto;
        min-width: 72px;
        display: flex;
        align-items: flex-end;
    }

    .cons-footer-right > .cons-send-btn-wrap .cons-footer-btn,
    .cons-footer-right > .cons-send-btn-wrap #sendlinkbtn,
    .cons-send-row > .cons-send-btn-wrap .cons-footer-btn,
    .cons-send-row > .cons-send-btn-wrap #sendlinkbtn {
        width: auto;
        min-width: 72px;
    }

    @media (max-width: 1199.98px) {
        .cons-footer-actions {
            justify-content: flex-start;
        }

        .cons-send-row {
            flex-wrap: wrap;
        }

        .cons-send-row .cons-send-field-title,
        .cons-send-row .cons-send-field-phone {
            flex: 1 1 140px;
        }

        .cons-send-field-title,
        .cons-send-field-phone {
            width: auto;
            flex: 1 1 140px;
            max-width: none;
        }
    }
</style>