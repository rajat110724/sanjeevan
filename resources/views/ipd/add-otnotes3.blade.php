@include('header')
@php
$UserId = Session::get('UserId');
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
    margin: 20px 0 1px 0;
    padding: 25px;
    position: relative;
}

.form-control {
    min-height: 1px;
    height: 25px;
}

.table th,
.table td {
    padding: 0.325rem;
}

.col-sm-12,
.col-sm,
.col-sm-auto,
.col-md-1,
.col-md-2,
.col-md-3,
.col-md-4,
.col-md-5,
.col-md-6,
.col-md-7,
.col-md-8,
.col-md-9,
.col-md-10,
.col-md-11,
.col-md-12,
.col-md,
.col-md-auto,
.col-lg-1,
.col-lg-2,
.col-lg-3,
.col-lg-4,
.col-lg-5,
.col-lg-6,
.col-lg-7,
.col-lg-8,
.col-lg-9,
.col-lg-10,
.col-lg-11,
.col-lg-12,
.col-lg,
.col-lg-auto,
.col-xl-1,
.col-xl-2,
.col-xl-3,
.col-xl-4,
.col-xl-5,
.col-xl-6,
.col-xl-7,
.col-xl-8,
.col-xl-9,
.col-xl-10,
.col-xl-11,
.col-xl-12,
.col-xl,
.col-xl-auto {
    position: relative;
    width: 100%;
    padding-right: 1px;
    padding-left: 6px;
}
</style>
<div class="container-fluid flex-grow-1 container-p-y">
    <!-- <h4 class="font-weight-bold py-3 mb-0">Add O.T. Notes</h4> --><br>
    <form id="validation-form" novalidate="novalidate" method="POST" enctype="multipart/form-data" autocomplete="off"
        action="">
        <input type="hidden" name="action" id="actionvalue" value="Edit">
        <input type="hidden" name="saveid" id="saveid" value="{{$id}}">
        @csrf

        <div class="row">

          

            <div class="col-md-12">
                <div class="card mb-12 mb-1">
                    <div class="card-body" style="padding: 12px;">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>OT Sch Id</th>
                                    <th>MrdNo</th>
                                    <th width="30" align="center" valign="top">Patient Name </th>
                                    <th width="30" align="center" valign="top">Age </th>
                                    <th width="30" align="center" valign="top">Address</th>
                                    <th width="30" align="center" valign="top">OT Date</th>
                                    <th width="30" align="center" valign="top">Time</th>
                                   
                                </tr>

                                <tr>

                                 <th width="50" align="center" valign="top"><input type="text" class="form-control"
                                            placeholder="" id="OTSchId" name="OtPatientId" value="{{$id}}"
                                             readonly>
                                        <div class="clearfix"></div>
                                    </th> 

                                    <th width="50" align="center" valign="top"><input type="text" class="form-control"
                                            placeholder="" id="MrdNo" name="MrdNo" value="{{$data->MrdNo}}" readonly>
                                        <div class="clearfix"></div>
                                    </th>

                                    <th width="180" align="center" valign="top"><input type="text" class="form-control"
                                            placeholder="" name="PatientName" id="PatientName" value="{{$data->PatientName}}" readonly>
                                        <div class="clearfix"></div>
                                    </th>

                                    <th width="80" align="center" valign="top"><input type="text" class="form-control"
                                            placeholder="" id="Age" name="Age" value="{{$data->Age}}" readonly>

                                   

                                    <th width="80" align="center" valign="top"><input type="text" class="form-control"
                                            placeholder="" id="Address" name="Address" value="{{$data->Address}}" readonly>
                                        <div class="clearfix"></div>
                                    </th>
                                    <th width="80" align="center" valign="top"><input type="date" class="form-control"
                                            placeholder="" id="CreatedDate" name="CreatedDate" value="{{$data->CreatedDate}}" required>
                                        <div class="clearfix"></div>
                                    </th>
                                    <th width="80" align="center" valign="top"><input type="text" class="form-control"
                                            placeholder="" id="CreatedTime" name="CreatedTime" value="{{$data->CreatedTime}}">
                                        <div class="clearfix"></div>
                                    </th>
                                    <input type="hidden" name="Gender" id="Gender" value="{{$data->Gender}}">
                                    <input type="hidden" name="Eye" id="Eye" value="{{$data->Eye}}">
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
                    <div class="col-md-6">
                        <fieldset>
                            <legend>Diagnosis</legend>
                            <div class="row">
                                <div class="col-lg-10">
                                    <div class="form-group">
                                        <textarea class="form-control" placeholder="Search for..." name="Diagnosis"
                                            id="Diagnosis">{{$data->Diagnosis}}</textarea>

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

                    <div class="col-md-6">
                        <div class="col-md-12">
                            <fieldset>
                                <legend>Investigation</legend>
                                <div class="row">
                                    <table class="table table-bordered table-striped mb-0">
                                        <thead>

                                            <tr>
                                                <th width="50" align="center" valign="top">B.S</th>

                                                <th width="113" align="center" valign="top"><input type="text" name="Bs"
                                                        id="Bs" class="form-control" placeholder="" value="{{$data->Bs}}">
                                                    <div class="clearfix"></div>
                                                    </td>
                                                </th>
                                                <th width="50" align="center" valign="top">B.P</th>

                                                <th width="113" align="center" valign="top"><input type="text" name="Bp"
                                                        id="Bp" class="form-control" placeholder="" value="{{$data->Bp}}">
                                                    <div class="clearfix"></div>
                                                    </td>
                                                </th>
                                                <th width="50" align="center" valign="top">IOP </th>
                                                <th width="100" align="center" valign="top">
                                                    <input type="text" name="IopRe" id="IopRe" class="form-control"
                                                        placeholder="" value="{{$data->IopRe}}">
                                                </th>
                                                <th width="105" align="center" valign="top"><input type="text"
                                                        name="IopLe" id="IopLe" class="form-control" placeholder=""
                                                        value="{{$data->IopLe}}">
                                                    <div class="clearfix"></div>
                                                    </td>
                                                </th>
                                                <th width="50" align="center" valign="top">Other </th>
                                                <th width="129" align="center" valign="top"><input type="text"
                                                        name="Other" id="Other" class="form-control" placeholder=""
                                                        value="{{$data->Other}}">
                                                    <div class="clearfix"></div>
                                                    </td>
                                                </th>

                                            </tr>
                                            <th width="50" align="center" valign="top" colspan="2">Category </th>
                                            <th width="50" align="left" valign="top" colspan="2">
                                                <select class="form-control" name="Category" id="Category"
                                                    style="height: 31px">
                                                    <option selected="" value="">...
                                                    </option>
                                                    <option value="Routine" <?php if($data->Category == 'Routine'){?> selected <?php } ?>>Routine
                                                    </option>
                                                    <option value="Cashless" <?php if($data->Category == 'Cashless'){?> selected <?php } ?>>Cashless
                                                    </option>

                                                </select>
                                            </th>
                                            <tr>

                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>


                            </fieldset>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="col-md-12">
                            <fieldset style="height: 240px;">
                                <legend>Biometry</legend>
                                <div class="row">
                                    <table class="table table-bordered table-striped mb-0">
                                        <thead>

                                            <tr>
                                                <th width="10" align="center" valign="top">K1</th>

                                                <th width="40" align="center" valign="top"><input type="text"
                                                        name="K1Re" id="K1Re" class="form-control" placeholder=""
                                                        value="{{$data->K1Re}}"></th>

                                                <th width="40" align="center" valign="top"><input type="text"
                                                        name="K1Le" id="K1Le" class="form-control" placeholder=""
                                                        value="{{$data->K1Le}}"></th>

                                            </tr>
                                            <tr>

                                                <th width="10" align="center" valign="top">K2

                                                    </td>
                                                </th>
                                                <th width="40" align="center" valign="top"><input type="text"
                                                        name="K2Re" id="K2Re" class="form-control" placeholder=""
                                                        value="{{$data->K2Re}}"></th>

                                                <th width="40" align="center" valign="top"><input type="text"
                                                        name="K2Le" id="K2Le" class="form-control" placeholder=""
                                                        value="{{$data->K2Le}}"></th>

                                            </tr>
                                            <tr>


                                                <th width="10" align="center" valign="top">A.L

                                                    </td>
                                                </th>
                                                <th width="40" align="center" valign="top" colspan="2"><input
                                                        type="text" name="AL" id="AL" class="form-control"
                                                        placeholder="" value="{{$data->AL}}"></th>

                                            </tr>
                                            <tr>


                                                <th width="10" align="center" valign="top">ACD

                                                    </td>
                                                </th>
                                                <th width="40" align="center" valign="top" colspan="2"><input
                                                        type="text" name="Acd" id="Acd" class="form-control"
                                                        placeholder="" value="{{$data->Acd}}"></th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="col-md-12">
                            <fieldset>
                                <legend>IOL Details</legend>
                                <div class="row">
                                    <table class="table table-bordered table-striped mb-0">
                                        <thead>

                                            <tr>
                                                <th width="5" align="center" valign="top">IOL Name</th>

                                                <th width="150" align="center" valign="top"><input type="text"
                                                        name="IolName" list="DataList" id="IolName" class="form-control"
                                                        placeholder="" value="{{$data->IolName}}" oninput="modelLists()">
                                                    <datalist id="DataList">

                                                    </datalist>
                                                </th>

                                        </thead>
                                        <thead>

                                            <tr>
                                                <th width="5" align="center" valign="top">IOL Type</th>

                                                <th width="50" align="center" valign="top"><input type="text"
                                                        name="IolType" list="IolType_DataList" id="IolType"
                                                        class="form-control" placeholder="" value="{{$data->IolType}}"
                                                        oninput="powerLists()">
                                                    <datalist id="IolType_DataList">

                                                    </datalist>
                                                </th>

                                        </thead>
                                        <thead>

                                            <tr>
                                                <th width="5" align="center" valign="top">IOL Power</th>

                                                <th width="50" align="center" valign="top"><input type="text"
                                                        name="IolPower" list="IolPower_DataList" id="IolPower"
                                                        class="form-control" placeholder="" value="{{$data->IolPower}}">
                                                    <datalist id="IolPower_DataList">

                                                    </datalist>
                                                </th>

                                        </thead>
                                        <!-- <thead>
                                            <tr>
                                                <th width="5" align="center" valign="top">Formula / A-Constant</th>

                                                <th width="40" align="center" valign="top"><input type="text"
                                                        name="Aconstant" id="Aconstant" class="form-control"
                                                        placeholder="" value=""></th>
                                            </tr>
                                        </thead> -->
                                        <thead>
                                            <tr>
                                                <th width="5" align="center" valign="top">CYL</th>

                                                <th width="40" align="center" valign="top"><input type="text" name="Cyl"
                                                        id="Cyl" class="form-control" placeholder="" value="{{$data->Cyl}}"></th>
                                            </tr>
                                        </thead>
                                        <thead>
                                            <tr>
                                                <th width="5" align="center" valign="top">ADD</th>

                                                <th width="40" align="center" valign="top"><input type="text"
                                                        name="NearAdd" id="NearAdd" class="form-control" placeholder=""
                                                        value="{{$data->NearAdd}}"></th>
                                            </tr>
                                        </thead>

                                        <!--  -->
                                        <!-- <thead>

                                            <tr>
                                                <th width="5" align="center" valign="top"></th>

                                                <th width="50" align="center" valign="top" colspan="2"><input
                                                        type="text" name="Formula" id="Formula" class="form-control"
                                                        placeholder="" value=""></th>

                                            </tr>

                                        </thead> -->
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <fieldset style="height: 240px;">
                            <!-- <legend>Pre-OP Notes</legend> -->
                            <div class="row">
                                <table class="table table-bordered table-striped mb-0">
                                    <thead>

                                        <tr>
                                            <th width="10" align="center" valign="top">Surgeon</th>

                                            <th width="120" align="center" valign="top"><input type="text"
                                                    name="Surgeon" id="Surgeon" class="form-control" placeholder=""
                                                    value="{{$data->Surgeon}}">
                                               
                                            </th>
                                            <th width="10" align="center" valign="top"><span class="input-group-append">
                                                    <button class="btn btn-secondary" type="button" data-toggle="modal"
                                                        data-target="#modal-report" id="add_button"
                                                        onclick="getValue('Surgeon','Surgeon')">...</button>
                                                </span> </th>

                                            <th width="20" align="center" valign="top">Assistant
                                                
                                            </th>
                                            <th width="100" align="center" valign="top"><input type="text"
                                                    name="Assistant" id="Assistant" class="form-control" placeholder=""
                                                    value="{{$data->Assistant}}"></th>
                                            <th width="10" align="center" valign="top" colspan="2"><span class="input-group-append">
                                                    <button class="btn btn-secondary" type="button" data-toggle="modal"
                                                        data-target="#modal-report" id="add_button"
                                                        onclick="getValue('Assistant','Assistant')">...</button>
                                                </span>
                                                <div class="clearfix"></div>
                                               
                                            </th>
                                        </tr>
                                        <tr>
                                            <th width="40" align="center" valign="top">Anaethetist</th>
                                            <th width="120" align="center" valign="top"><input type="text"
                                                    name="Anaethetist" id="Anaethetist" class="form-control"
                                                    placeholder="" value="{{$data->Anaethetist}}">
                                                
                                            </th>
                                            <th width="10" align="center" valign="top"><span class="input-group-append">
                                                    <button class="btn btn-secondary" type="button" data-toggle="modal"
                                                        data-target="#modal-report" id="add_button"
                                                        onclick="getValue('Anaesthetist','Anaethetist')">...</button>
                                                </span></th>

                                            <th width="20" align="center" valign="top">Packages
                                               
                                            </th>
                                            <th width="100" align="center" valign="top"> 
                                            <input type="text"
                                                        name="Package" list="package_list" id="Package"
                                                        class="form-control" placeholder="" value="{{$data->Package}}"
                                                        oninput="getPkgDetails(document.getElementById('Package').value)">
                                                    <datalist id="package_list">
                                                    @foreach($packagelist as $result)
                                                    <option value="{{$result->PackageName}}">{{$result->PackageName}}
                                                    </option>
                                                    @endforeach
                                                    </datalist>
                                            <!-- <select
                                                    class="form-control" name="Package" id="Package"
                                                    style="height: 33px" onchange=getPkgDetails(this.value)>
                                                    <option selected="" value="">...
                                                    </option>
                                                    @foreach($packagelist as $result)
                                                    <option value="{{$result->PackageName}}">{{$result->PackageName}}
                                                    </option>
                                                    @endforeach

                                                </select> -->
                                               
                                            </th>
                                            <th colspan="2"> <input type="text"
                                                    name="PackageAmount" id="PackageAmount" class="form-control"
                                                    placeholder="" value="{{$data->PackageAmount}}"></th>

                                            <!-- <th width="129" align="center" valign="top">
                                            <input type="text"
                                                    name="Anaethetist" id="Anaethetist" class="form-control"
                                                    placeholder="" value="">
                                            </th> -->
                                            
                                        </tr>
                                        <tr>
                                            <th width="129" align="center" valign="top">Surgery Performed
                                                <div class="clearfix"></div>
                                                </td>
                                            </th>
                                            <th colspan="4">
                                                <textarea class="form-control" placeholder="Search for..."
                                                    name="SurgeryPerformed" id="SurgeryPerformed">{{$data->SurgeryPerformed}}</textarea>

                                            </th>
                                            <th colspan="2">
                                                <button class="btn btn-secondary" type="button" data-toggle="modal"
                                                    data-target="#modal-report" id="add_button"
                                                    onclick="getValue('sugestedsurgery','SurgeryPerformed')">...</button>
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
                        <fieldset>
                            <legend>Surgery Details</legend>
                            <div class="row">
                                <table class="table table-bordered table-striped mb-0">

                                    <thead>

                                        <tr>
                                            <th width="5" align="center" valign="top">Dilated By</th>

                                            <th width="50" align="center" valign="top"><input type="text"
                                                    name="DilatedBy" id="DilatedBy" class="form-control" placeholder=""
                                                    value="{{$data->DilatedBy}}"></th>
                                            <th width="5" align="center" valign="top">Anesthesia Type


                                            </th>
                                            <th width="80" align="center" valign="top"><input type="text"
                                                    name="AnesthesiaType" id="AnesthesiaType" class="form-control"
                                                    placeholder="" value="{{$data->AnesthesiaType}}"></th>

                                            <th width="5" align="center" valign="top">Draping</th>

                                            <th width="40" align="center" valign="top"><input type="text" name="Draping"
                                                    id="Draping" class="form-control" placeholder="" value="{{$data->Draping}}"></th>
                                            <th width="5" align="center" valign="top">Speculum</th>

                                            <th width="40" align="center" valign="top"><input type="text"
                                                    name="Speculum" id="Speculum" class="form-control" placeholder=""
                                                    value="{{$data->Speculum}}"></th>
                                            <th width="5" align="center" valign="top">Conjunctival Wash</th>

                                            <th width="50" align="center" valign="top" colspan="2"><input type="text"
                                                    name="ConjunctivalWash" id="ConjunctivalWash" class="form-control"
                                                    placeholder="" value="{{$data->ConjunctivalWash}}"></th>





                                        </tr>

                                        <tr>
                                            <th width="10" align="center" valign="top">Sideport Incision</th>
                                            <th width="50" align="center" valign="top"><input class="form-control"
                                                    type="text" list="cmb_sideport" name="SideportIncision"
                                                    id="SideportIncision" value="{{$data->SideportIncision}}">
                                                <datalist id="cmb_sideport">

                                                    <option value="Yes">
                                                    <option value="No">

                                                </datalist>
                                            </th>
                                            <th width="10" align="center" valign="top">Viscoelastic</th>
                                            <th width="50" align="center" valign="top"><input class="form-control"
                                                    type="text" list="cmb_viscoelastic" name="Viscoelastic"
                                                    id="Viscoelastic" value="{{$data->Viscoelastic}}">
                                                <datalist id="cmb_viscoelastic">

                                                    <option value="Yes">
                                                    <option value="No">

                                                </datalist>
                                            </th>
                                            <th width="10" align="center" valign="top">CCC</th>
                                            <th width="50" align="center" valign="top"><input class="form-control"
                                                    type="text" list="ccc" name="ccc" id="ccc" value="{{$data->ccc}}">
                                                <datalist id="ccc">

                                                    <option value="Yes">
                                                    <option value="No">

                                                </datalist>
                                            </th>
                                            <th width="10" align="center" valign="top">Cap Staining</th>
                                            <th width="130" align="center" valign="top">
                                                <div class="input-group">
                                                    <input type="text" name="CapStaining" id="CapStaining"
                                                        class="form-control" placeholder="" value="{{$data->CapStaining}}">
                                                    <span class="input-group-append">
                                                        <button class="btn btn-secondary" type="button"
                                                            data-toggle="modal" data-target="#modal-report"
                                                            id="add_button"
                                                            onclick="getValue('Capstaining','CapStaining')"
                                                            style="height: 26px;line-height: 0.47;">...</button>
                                                    </span>
                                                </div>
                                            </th>

                                            <th width="10" align="left" valign="top">Irrigation Solution </th>
                                            <th width="130" align="center" valign="top">
                                                <div class="input-group">
                                                    <input type="text" name="IrrigationSol" id="IrrigationSol"
                                                        class="form-control" placeholder="" value="{{$data->IrrigationSol}}">
                                                    <span class="input-group-append">
                                                        <button class="btn btn-secondary" type="button"
                                                            data-toggle="modal" data-target="#modal-report"
                                                            id="add_button"
                                                            onclick="getValue('Irrigatingsol','IrrigationSol')"
                                                            style="height: 26px;line-height: 0.47;">...</button>
                                                    </span>
                                                </div>
                                            </th>
                                            </th>



                                        </tr>
                                        <tr>
                                            <th width="10" align="center" valign="top">Hydroscetion</th>
                                            <th width="20" align="center" valign="top">
                                                <div class="input-group">
                                                    <input type="text" name="Hydroscetion" id="Hydroscetion"
                                                        class="form-control" placeholder="" value="{{$data->Hydroscetion}}">
                                                    <span class="input-group-append">
                                                        <button class="btn btn-secondary" type="button"
                                                            data-toggle="modal" data-target="#modal-report"
                                                            id="add_button"
                                                            onclick="getValue('Hydroscetion','Hydroscetion')"
                                                            style="height: 26px;line-height: 0.47;">...</button>
                                                    </span>
                                                </div>
                                            </th>
                                            <th width="10" align="center" valign="top">Nucleus Removal</th>
                                            <th width="130" align="center" valign="top">
                                                <div class="input-group">
                                                    <input type="text" name="Nucleus" id="Nucleus" class="form-control"
                                                        placeholder="" value="{{$data->Nucleus}}">
                                                    <span class="input-group-append">
                                                        <button class="btn btn-secondary" type="button"
                                                            data-toggle="modal" data-target="#modal-report"
                                                            id="add_button" onclick="getValue('Nucleus','Nucleus')"
                                                            style="height: 26px;line-height: 0.47;">...</button>
                                                    </span>
                                                </div>
                                            </th>
                                            <th width="10" align="center" valign="top">Cortical Wash</th>
                                            <th width="20" align="center" valign="top"><input class="form-control"
                                                    type="text" list="cmb_cortical" name="CorticalWash"
                                                    id="CorticalWash" value="{{$data->CorticalWash}}">
                                                <datalist id="cmb_cortical">

                                                    <option value="YES">
                                                    <option value="No">
                                                </datalist>
                                            </th>
                                            <th width="10" align="center" valign="top">LRI</th>
                                            <th width="130" align="center" valign="top"><input class="form-control"
                                                    type="text" list="lri" name="Lri" id="Lri" value="{{$data->Lri}}">
                                                <datalist id="lri">

                                                    <option value="YES">
                                                    <option value="No">
                                                </datalist>
                                            </th>
                                            <th width="10" align="center" valign="top">Wound Hydration</th>
                                            <th width="130" align="center" valign="top"><input class="form-control"
                                                    type="text" list="wh" name="WoundHydration" id="WoundHydration"
                                                    value="{{$data->wh}}">
                                                <datalist id="wh">

                                                    <option value="YES">
                                                    <option value="No">
                                                </datalist>
                                            </th>
                                        </tr>
                                        <tr>

                                            <th width="10" align="center" valign="top">Intracameral </th>
                                            <th width="130" align="center" valign="top"><input class="form-control"
                                                    type="text" list="cmb_intracameral" name="Intracameral"
                                                    id="Intracameral" value="{{$data->Intracameral}}">
                                                <datalist id="cmb_intracameral">

                                                    <option value="YES">
                                                    <option value="No">
                                                </datalist>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>


                        </fieldset>

                    </div>
                    <div>
                        <div>


                        </div>

                    </div>
                </div>
            </div>
            <div class="form-group col-md-12" style="margin-bottom: 0rem;padding-right: 1px;padding-left: 1px;">
                <fieldset>
                    <legend>Cashless Package</legend>
                    <div class="table-responsive" style="overflow-x:auto;">
                        <table id="report-table" class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>


                                    <td width="10" align="left" valign="top">Package Amount
                                    </td>
                                    <td width="100" align="left" valign="top"><input name="PkgAmt" type="text"
                                            class="form-control" id="PkgAmt" value="{{$data->PkgAmt}}" placeholder="">
                                    </td>

                                    <td width="10" align="left" valign="top">Insurane Company
                                    </td>
                                    <td width="200" align="left" valign="top"><input name="InsComp" type="text"
                                            class="form-control" id="InsComp" value="{{$data->InsComp}}" placeholder="">
                                    </td>

                                    <td width="10" align="left" valign="top">Request Amount
                                    </td>
                                    <td width="100" align="left" valign="top"><input name="ReqAmt" type="text"
                                            class="form-control" id="ReqAmt" value="{{$data->ReqAmt}}" placeholder="">
                                    </td>
                                    <td width="10" align="left" valign="top">Sanctioned Amount
                                    </td>
                                    <td width="100" align="left" valign="top"><input name="SanctAmt" type="text"
                                            class="form-control" id="SanctAmt" value="{{$data->SanctAmt}}" placeholder="">
                                    </td>

                                </tr>
                                <tr>
                                    <td width="10" align="left" valign="top">Additional Amt Paid
                                        from Patient
                                    </td>
                                    <td width="100" align="left" valign="top"><input name="AddAmt" type="text"
                                            class="form-control" id="AddAmt" value="{{$data->AddAmt}}" placeholder="">
                                    </td>

                                    <td width="10" align="left" valign="top">Settle Amount </td>
                                    <td width="200" align="left" valign="top"><input name="SettleAmt" type="text"
                                            class="form-control" id="SettleAmt" value="{{$data->SettleAmt}}" placeholder="">
                                    </td>

                                    <td width="10" align="left" valign="top">Settle Date </td>
                                    <td width="100" align="left" valign="top"><input type="date" class="form-control"
                                            name="SettleDate" id="SettleDate" value="{{$data->SettleDate}}"></td>
                                    <td width="10" align="left" valign="top">UTR No </td>
                                    <td width="100" align="left" valign="top"><input name="UtrNo" type="text"
                                            class="form-control" id="UtrNo" value="{{$data->UtrNo}}" placeholder="">
                                    </td>
                                </tr>
                            </thead>

                        </table>

                    </div>

                </fieldset>

            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <fieldset>
                    <legend>Add. Procedure & Comments</legend>
                    <div class="row">
                        <div class="col-lg-10">
                            <div class="form-group">
                                <textarea class="form-control" placeholder="Search for..." name="ProcedureComments"
                                    id="ProcedureComments">{{$data->ProcedureComments}}</textarea>

                            </div>
                        </div>
                        <div class="col-lg-2">
                            <span class="input-group-append">
                                <button class="btn btn-secondary" type="button" data-toggle="modal"
                                    data-target="#modal-report" id="add_button"
                                    onclick="getValue('Procedures','ProcedureComments')">...</button>
                            </span>
                        </div>
                    </div>


                </fieldset>
            </div>

            <div class="col-md-4">
                <fieldset>
                    <legend>Remarks</legend>
                    <div class="row">
                        <div class="col-lg-10">
                            <div class="form-group">
                                <textarea class="form-control" placeholder="Search for..." name="Remarks"
                                    id="Remarks">{{$data->Remarks}}</textarea>

                            </div>
                        </div>
                        <div class="col-lg-2">
                            <span class="input-group-append">
                                <button class="btn btn-secondary" type="button" data-toggle="modal"
                                    data-target="#modal-report" id="add_button"
                                    onclick="getValue('Remark','Remarks')">...</button>
                            </span>
                        </div>
                    </div>


                </fieldset>
            </div>

            <div class="col-md-4">
                <fieldset>
                    <legend></legend>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label class="custom-control custom-checkbox">
                                    <input type="checkbox" name="StudyPatient" id="StudyPatient" value="1"
                                        class="custom-control-input" <?php if($data->StudyPatient == 1){?> checked <?php } ?>>
                                    <span class="custom-control-label">Study Patient</span>
                                </label>

                            </div>
                        </div>
                        <div class="col-lg-8">
                            <span class="form-group">
                                <label class="floating-label">Optometrist</label>
                                <!-- Multiple -->

                                <select class="form-control"
                                    style="width: 100%;height:35px;" data-allow-clear="true" name="ConfirmOpto"
                                    id="ConfirmOpto">

                                    <option value="0">None
                                    </option>
                                    @foreach($optometristList as $result2)
                                    <option value="{{$result2->id}}" <?php if($data->ConfirmOpto == $result2->id){?> selected <?php } ?>>{{$result2->Name}}</option>
                                    @endforeach
                                </select>
                            </span>
                        </div>
                    </div>


                </fieldset>
            </div>

            <div class="col-md-12 mb-4">
                <fieldset>
                    <legend></legend>
                    <div class="col-sm-12">
                        <button class="btn btn-primary" id="submit" type="submit" name="submit">Save</button>
                        <button class="btn btn-success" onclick="printOt()" id="printbtn" type="button"
                            >Print</button>
                        <button class="btn btn-danger" type="button" onclick="dischargeCard()" id="discbtn"
                            >Discharge
                            Card</button>
                        <!-- <button class="btn btn-secondary" type="button" onclick="ipdReceipt()" id="receiptbtn"
                            disabled>IPD Receipt
                            Card</button>
                        <button class="btn btn-danger" type="button" onclick="ipdBill()" id="billbtn" disabled>IPD
                            Bill
                        </button> -->
                    </div>
                </fieldset>
            </div>
        </div>
</div>
</div>

<input type="hidden" id="CurrDate" value="{{date('Y-m-d')}}">






</form>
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
<script src="{{url('assets/js/jquery-3.6.0.min.js')}}"></script>
@include('masters/inccommonmodal')
@include('footerscript')
<script>
$('.datalist').on('click', function() {
    $(this).val('');
});

function getPkgDetails(PackageName) {
    $.ajax({
        url: "{{ url('getPackageDetails') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            PackageName: PackageName
        },
        dataType: "json",
        success: function(data) {
            $('#PackageAmount').val(data.PackageAmt);
        }
    });

}

function companyLists() {
    $.ajax({
        url: "{{ url('companyLists') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}'
        },
        success: function(data) {
            $('#DataList').html(data);
        }
    });
}

function modelLists() {
    var Cname = $('#IolName').val();
    $.ajax({
        url: "{{ url('modelLists') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            Cname: Cname
        },
        success: function(data) {
            $('#IolType_DataList').html(data);
        }
    });
}


function powerLists() {
    var Cname = $('#IolName').val();
    var Model = $('#IolType').val();
    $.ajax({
        url: "{{ url('powerLists') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            Cname: Cname,
            Model: Model
        },
        success: function(data) {
            $('#IolPower_DataList').html(data);
        }
    });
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


dlShowAllOnArrowClick('cmbdialatedwith');
dlShowAllOnArrowClick('cmbhearingstatus');
dlShowAllOnArrowClick('cmbpupdilation');
dlShowAllOnArrowClick('cmbsocket');

function dischargeCard() {
    var otid = $('#saveid').val();
    var mrdno = $('#MrdNo').val();
    setTimeout(function() {
        window.open(
            '/{{projectUrl()}}addDischargeCard2/' + mrdno + '/' + otid, 'popUpWindow3',
            'height=1000,width=1500,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
        );
    }, 1);
}

function ipdBill() {
    var otid = $('#saveid').val();
    var mrdno = $('#MrdNo').val();
    setTimeout(function() {
        window.open(
            '/{{projectUrl()}}addIpdBill2/' + mrdno + '/' + otid, 'popUpWindow4',
            'height=1000,width=1500,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
        );
    }, 1);
}

function ipdReceipt() {
    var otid = $('#saveid').val();
    var mrdno = $('#MrdNo').val();
    setTimeout(function() {
        window.open(
            '/{{projectUrl()}}addIpdReceipt/' + mrdno + '/' + otid, 'popUpWindow5',
            'height=1000,width=1500,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
        );
    }, 1);
}

function printOt() {
    var id = $('#saveid').val();
    setTimeout(function() {
        window.open(
            '/{{projectUrl()}}printOtNotes/' + id, 'popUpWindow2',
            'height=1000,width=800,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
        );
    }, 1);
}

function getValue(val, idval) {
    $('#ModalValue').val(val);
    $('#ValueId').val(idval);
    $('#OldValue').val('');
    desc_lists(val);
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
            console.log(data);
            $('#showTreatments').html(data);
        }
    });
}

function getPatientDetails() {
    var val = $('#OTSchId').val();
    $.ajax({
        url: "{{ url('getOtSchDetails') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            id: val
        },
        dataType: "json",
        success: function(data) {
            //var AgeGender = data.Age + "/" + data.Gender;
            $('#MrdNo').val(data.MrdNo);
            $('#PatientName').val(data.PatientName);
            $('#Age').val(data.Age);
            $('#Gender').val(data.Gender);
            $('#Phone').val(data.Phone);
            $('#Address').val(data.Address);
            $('#K1Re').val(data.K1Re);
            $('#K1Le').val(data.K1Le);
            $('#K2Re').val(data.K2Re);
            $('#K2Le').val(data.K2Le);
            $('#AL').val(data.AL);
            $('#Acd').val(data.Acd);
            $('#IolPower').val(data.IolPower);
            $('#IolType').val(data.IolType);
            $('#Aconstant').val(data.Aconstant);
            $('#Package').val(data.Package);
            $('#PkgAmt').val(data.PkgAmt);
            $('#InsComp').val(data.InsComp);
            $('#ReqAmt').val(data.ReqAmt);
            $('#SanctAmt').val(data.SanctAmt);
            $('#AddAmt').val(data.AddAmt);
            $('#SettleAmt').val(data.SettleAmt);
            $('#SettleDate').val(data.SettleDate);
            $('#UtrNo').val(data.UtrNo);
            $('#Eye').val(data.Eye);
            $('#Bs').val(data.Bs);
            $('#Bp').val(data.Bp);
            $('#IopRe').val(data.IopRe);
            $('#IopLe').val(data.IopLe);
            $('#Diagnosis').val(data.Diagnosis);
            $('#Cyl').val(data.Cyl);
            $('#NearAdd').val(data.NearAdd);
            $('#CreatedDate').val(data.CreatedDate);
            $('#CreatedTime').val(data.CreatedTime);
            $('#Category').val(data.Category).attr("selected", true);
            $('#DilatedBy').val('Tropicamet Plus');
            $('#AnesthesiaType').val('Topical');
            $('#Draping').val('Eyedrape');
            $('#Speculum').val('Screw Speculum');
            $('#ConjunctivalWash').val('Apidine Eyedrop');
            $('#SideportIncision').val('MVR Blade');
            $('#Viscoelastic').val('Appovisc/Intavisc');
            $('#ccc').val('Yes');
            $('#CapStaining').val('No');
            $('#IrrigationSol').val('Intasol');
            $('#Hydroscetion').val('Yes');
            $('#Nucleus').val('Direct Chop');
            $('#CorticalWash').val('Yes');
            $('#Lri').val('');
            $('#WoundHydration').val('');
            $('#Intracameral').val('Vigamax');
            $('#IolName').val(data.IolName);
            $('#PackageAmount').val(data.Amount);
            getPatientTreatment(data.MrdNo);
        }
    });
}

function blankField() {
    $('#actionvalue').val('Save');
    $('#saveid').val('');
    $('#printbtn').attr("disabled", true);
    $('#discbtn').attr("disabled", true);
    $('#billbtn').attr("disabled", true);
    $('#receiptbtn').attr("disabled", true);

    //$('#cmbtreateye').val('').attr("selected",true);
    $('#MrdNo').val('');
    $('#PatientName').val('');
    $('#Age').val('');
    $('#Phone').val('');
    $('#Address').val('');
    $('#Gender').val('');
    $('#Eye').val('');
    $('#Diagnosis').val('');
    $('#Bs').val('');
    $('#Bp').val('');
    $('#IopRe').val('');
    $('#IopLe').val('');
    $('#Other').val('');
    $('#Category').val('').attr("selected", true);
    $('#K1Re').val('');
    $('#K1Le').val('');
    $('#K2Re').val('');
    $('#K2Le').val('');
    $('#AL').val('');
    $('#Acd').val('');
    $('#IolPower').val('');
    $('#Formula').val('');
    $('#Aconstant').val('');
    $('#Surgeon').val('');
    $('#Assistant').val('');
    $('#Anaethetist').val('');
    $('#Package').val('');
    $('#SurgeryPerformed').val('');
    $('#DilatedBy').val('Tropicamet Plus');
    $('#AnesthesiaType').val('Topical');
    $('#Draping').val('Eyedrape');
    $('#Speculum').val('Screw Speculum');
    $('#ConjunctivalWash').val('Apidine Eyedrop');
    $('#SideportIncision').val('MVR Blade');
    $('#Viscoelastic').val('Appovisc/Intavisc');
    $('#ccc').val('Yes');
    $('#CapStaining').val('No');
    $('#IrrigationSol').val('Intasol');
    $('#Hydroscetion').val('Yes');
    $('#Nucleus').val('Direct Chop');
    $('#CorticalWash').val('Yes');
    $('#Lri').val('');
    $('#WoundHydration').val('');
    $('#Intracameral').val('Vigamax');
    $('#PkgAmt').val('');
    $('#InsComp').val('');
    $('#ReqAmt').val('');
    $('#SanctAmt').val('');
    $('#AddAmt').val('');
    $('#SettleAmt').val('');
    $('#SettleDate').val(CurrDate);
    $('#UtrNo').val('');
    $('#ProcedureComments').val('');
    $('#Remarks').val('');
    $('#IolName').val('');
    $('#IolType').val('');
    $('#StudyPatient').val('');
    $('#IolType').val('');
    $('#Cyl').val('');
    $('#NearAdd').val('');
    $('#PackageAmount').val('');
    $('#ConfirmOpto').val('').attr("selected", true);
    $('#CreatedDate').val(CurrDate);
    $('#CreatedTime').val('');

}

function checkOtPatient(val) {
    var CurrDate = $('#CurrDate').val();
    $.ajax({
        url: "{{ url('checkOtPatient') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            id: val
        },
        success: function(data) {
            var res = JSON.parse(data);
            var Status = res.Status;
            var result = res.result;
            if (Status == 0) {
                getPatientDetails();
                getPrevVisitDetails(val);
                blankField();
            } else {
                $('#actionvalue').val('Edit');
                $('#printbtn').attr("disabled", false);
                $('#discbtn').attr("disabled", false);
                $('#billbtn').attr("disabled", false);
                $('#receiptbtn').attr("disabled", false);
                $('#saveid').val(result.id);
                $('#MrdNo').val(result.MrdNo);
                $('#PatientName').val(result.PatientName);
                $('#Age').val(result.Age);
                $('#Phone').val(result.Phone);
                $('#Address').val(result.Address);
                $('#Gender').val(result.Gender);
                $('#Eye').val(result.Eye);
                $('#Diagnosis').val(result.Diagnosis);
                $('#Bs').val(result.Bs);
                $('#Bp').val(result.Bp);
                $('#IopRe').val(result.IopRe);
                $('#IopLe').val(result.IopLe);
                $('#Other').val(result.Other);
                $('#Category').val(result.Category).attr("selected", true);
                $('#K1Re').val(result.K1Re);
                $('#K1Le').val(result.K1Le);
                $('#K2Re').val(result.K2Re);
                $('#K2Le').val(result.K2Le);
                $('#AL').val(result.AL);
                $('#Acd').val(result.Acd);
                $('#IolPower').val(result.IolPower);
                $('#Formula').val(result.Formula);
                $('#Aconstant').val(result.Aconstant);
                $('#Surgeon').val(result.Surgeon);
                $('#Assistant').val(result.Assistant);
                $('#Anaethetist').val(result.Anaethetist);
                $('#Package').val(result.Package);
                $('#SurgeryPerformed').val(result.SurgeryPerformed);
                $('#DilatedBy').val(result.DilatedBy);
                $('#AnesthesiaType').val(result.AnesthesiaType);
                $('#Draping').val(result.Draping);
                $('#Speculum').val(result.Speculum);
                $('#ConjunctivalWash').val(result.ConjunctivalWash);
                $('#SideportIncision').val(result.SideportIncision);
                $('#Viscoelastic').val(result.Viscoelastic);
                $('#ccc').val(result.ccc);
                $('#CapStaining').val(result.CapStaining);
                $('#IrrigationSol').val(result.IrrigationSol);
                $('#Hydroscetion').val(result.Hydroscetion);
                $('#Nucleus').val(result.Nucleus);
                $('#CorticalWash').val(result.CorticalWash);
                $('#Lri').val(result.Lri);
                $('#WoundHydration').val(result.WoundHydration);
                $('#Intracameral').val(result.Intracameral);
                $('#PkgAmt').val(result.PkgAmt);
                $('#InsComp').val(result.InsComp);
                $('#ReqAmt').val(result.ReqAmt);
                $('#SanctAmt').val(result.SanctAmt);
                $('#AddAmt').val(result.AddAmt);
                $('#SettleAmt').val(result.SettleAmt);
                $('#SettleDate').val(CurrDate);
                $('#UtrNo').val(result.UtrNo);
                $('#ProcedureComments').val(result.ProcedureComments);
                $('#Remarks').val(result.Remarks);
                $('#IolName').val(result.IolName);
                $('#IolType').val(result.IolType);
                $('#Cyl').val(result.Cyl);
                $('#NearAdd').val(result.NearAdd);
                $('#CreatedDate').val(result.CreatedDate);
                $('#CreatedTime').val(result.CreatedTime);
                $('#PackageAmount').val(result.PackageAmount);
                if (result.StudyPatient == 1) {
                    $('#StudyPatient').prop("checked", true);
                } else {
                    $('#StudyPatient').prop("checked", false);
                }

                $('#ConfirmOpto').val(result.ConfirmOpto).attr("selected", true);
            }
        }
    });
}

function getPrevVisitDetails(MrdNo) {
    //var MrdNo = $('#MrdNo').val();
    $.ajax({
        url: "{{ url('getPrevVisitDetails') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            MrdNo: MrdNo
        },
        dataType: "json",
        success: function(data) {
            console.log(data);
            $('#txtbp').val(data.BP);
            $('#txtdiagnosis').val(data.Diagnosis);
        }
    });
}

function success_toast() {
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
    $.growl.notice({
        title: 'Success',
        message: 'Record Saved Successfully!',
        location: isRtl ? 'tl' : 'tr'
    });
}
$(document).ready(function() {
    companyLists();
    modelLists();
    powerLists();
    $('#validation-form').on('submit', function(e) {
        e.preventDefault();
        if ($('#validation-form').valid()) {
            $.ajax({
                url: "{{ url('saveOtNotes') }}",
                method: "POST",
                data: new FormData(this),
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#submit').attr('disabled', 'disabled');
                    $('#submit').text('Please Wait...');
                },
                success: function(data) {
                    success_toast();
                    $('#actionvalue').val('Edit');
                    $('#saveid').val(data);
                    $('#printbtn').attr("disabled", false);
                    $('#discbtn').attr("disabled", false);
                    $('#billbtn').attr("disabled", false);
                    $('#receiptbtn').attr("disabled", false);
                    $('#submit').attr('disabled', false);
                    $('#submit').text('Submit');
                }
            });
        }

    });


    // $(document).on("change", "#cmbtreateye", function(event) {
    //     var eye = this.value;
    //     var val = $('#PatientId').val();
    //     checkOtPatient(val, eye);
    // });
    $(document).on("change", "#OtPatientId", function(event) {
        var val = this.value;
        //var eye = $('#cmbtreateye').val();
        checkOtPatient(val);
        $('#PatientId').val('');

    });
    $(document).on("change", "#PatientId", function(event) {
        var val = this.value;
        getPatientDetails();
        $('#OtPatientId').val('');
        blankField();
        // var otid = $('#OtPatientId').val();
        // checkOtPatient(otid);

    });
    $(document).on("shown.bs.modal", "#modal-report", function() {
        $('#search_text77').focus();
    });


});
</script>