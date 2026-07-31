<div class="ot-schedule-form">

                                <form id="validation-form" novalidate="novalidate" method="POST"
                                    enctype="multipart/form-data" autocomplete="off" action="">
                                    <input type="hidden" name="action" id="action" value="Save">

                                    @csrf
                                    <div class="form-row ot-patient-bar">
                                        <div class="form-group col-md-1">
                                            <label class="floating-label" for="id">ID </label>
                                            <input class="form-control" list="DataList2" name="id" id="id"
                                                oninput="getCounselDetails()">
                                            <datalist id="DataList2">
                                                @foreach($otschid as $result)
                                                <option value="{{$result->id}}">
                                                    @endforeach
                                            </datalist>


                                        </div>


                                        <div class="form-group col-md-1">
                                            <label class="floating-label" for="MrdNo">MRD No <span
                                                    class="text-danger">*</span></label>
                                            <input name="MrdNo" type="text" class="form-control" id="MrdNo" value=""
                                                placeholder="" autocomplete="off">

                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="floating-label" for="PatientName">Patient Name <span
                                                    class="text-danger">*</span></label>
                                            <input name="PatientName" type="text" class="form-control" id="PatientName"
                                                value="" placeholder="">

                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="floating-label" for="ScheduleDate">Schedule Date <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="date" class="form-control" name="ScheduleDate"
                                                    id="ScheduleDate" value="{{date('Y-m-d')}}">
                                                <span class="input-group-append">
                                                    <button class="btn btn-secondary ot-schedule-view-btn" type="button"
                                                        onclick="otSchList()" title="View OT list for this date"
                                                        aria-label="View OT list for this date">
                                                        <i class="fas fa-eye" aria-hidden="true"></i>
                                                    </button>
                                                </span>
                                            </div>

                                        </div>

                                        <div class="form-group col-md-1">
                                            <label class="floating-label" for="ScheduleTime">Time <span
                                                    class="text-danger">*</span></label>
                                            <input name="ScheduleTime" type="text" class="form-control" id="ScheduleTime" value="08:00 AM"
                                                placeholder="">
                                            
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="floating-label" for="Phone">Contact No <span
                                                    class="text-danger">*</span></label>
                                            <input name="Phone" type="text" class="form-control" id="Phone" value=""
                                                placeholder="">
                                            <input type="hidden" name="Age" id="Age" value="">
                                            <input type="hidden" name="Address" id="Address" value="">
                                            <input type="hidden" name="Gender" id="Gender" value="">
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="floating-label" for="FixedDate">Lock Date <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <!-- <span class="input-group-prepend">
                                                    <input name="Phone" type="date" class="form-control" id="Phone"
                                                        value="" placeholder="">
                                                </span> -->

                                                <input name="FixedDate" type="date" class="form-control" id="FixedDate"
                                                    value="" placeholder="">
                                                <span class="input-group-append">
                                                    <button class="btn btn-secondary ot-schedule-fixed-btn" type="button"
                                                        onclick="fixedDate()">Fixed</button>
                                                    <button class="btn btn-outline-secondary ot-schedule-info-btn" type="button"
                                                        onclick="openFixedDateListModal()" title="View or remove fixed dates"
                                                        aria-label="View or remove fixed dates">
                                                        <i class="fas fa-info-circle" aria-hidden="true"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>


                                    </div>


                                    <div class="row align-items-stretch ot-top-triple">
                                        <div class="col-md-4 d-flex ot-top-col">

                                            <fieldset class="ot-top-fieldset w-100">
                                                <legend>Consultant details</legend>
                                                <table class="table table-bordered table-striped mb-0 ot-consultant-details-table">
                                                    <thead>
                                                        <tr>
                                                            <td width="80" align="left" valign="top">Surgeon</td>
                                                            <td align="left" valign="top" colspan="2">
                                                                <div class="input-group">
                                                                    <input name="Surgeon" type="text" class="form-control"
                                                                        id="Surgeon" value="" placeholder="">
                                                                    <span class="input-group-append">
                                                                        <button class="btn btn-secondary btn-sm" type="button"
                                                                            data-toggle="modal" data-target="#modal-report"
                                                                            onclick="getValue('Surgeon','Surgeon')">...</button>
                                                                    </span>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" valign="top">Assistant</td>
                                                            <td align="left" valign="top" colspan="2">
                                                                <div class="input-group">
                                                                    <input name="Assistant" type="text" class="form-control"
                                                                        id="Assistant" value="" placeholder="">
                                                                    <span class="input-group-append">
                                                                        <button class="btn btn-secondary btn-sm" type="button"
                                                                            data-toggle="modal" data-target="#modal-report"
                                                                            onclick="getValue('Assistant','Assistant')">...</button>
                                                                    </span>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" valign="top">Anaethetist</td>
                                                            <td align="left" valign="top" colspan="2">
                                                                <div class="input-group">
                                                                    <input name="Anaethetist" type="text" class="form-control"
                                                                        id="Anaethetist" value="" placeholder="">
                                                                    <span class="input-group-append">
                                                                        <button class="btn btn-secondary btn-sm" type="button"
                                                                            data-toggle="modal" data-target="#modal-report"
                                                                            onclick="getValue('Anaesthetist','Anaethetist')">...</button>
                                                                    </span>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </thead>
                                                </table>
                                                <div class="ot-top-fill" aria-hidden="true"></div>
                                            </fieldset>
                                        </div>
                                        <!-- 
                                        <div class="col-md-2"
                                            style="margin-bottom: 0rem;padding-right: 1px;padding-left: 1px;">

                                            <fieldset>
                                                <legend>Keratometry</legend>
                                                <table class="table table-bordered table-striped mb-0">
                                                    <thead>
                                                        
                                                    </thead>
                                                </table>
                                            </fieldset>
                                        </div> -->

                                        <div class="col-md-3 d-flex ot-top-col">

                                            <fieldset class="ot-top-fieldset w-100">
                                                <legend>IOL Details</legend>
                                                <table class="table table-bordered table-striped mb-0">
                                                    <thead>
                                                        <tr>
                                                            <td width="20" align="left" valign="top">Eye</td>
                                                            <td width="150" align="left" valign="top" colspan="2">
                                                                <select class="form-control" name="Eye" id="Eye">
                                                                    <option selected="" value="">...
                                                                    </option>
                                                                    <option value="RE">RE
                                                                    </option>
                                                                    <option value="LE">LE
                                                                    </option>
                                                                    <option value="BE">BE
                                                                    </option>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="10" align="left" valign="top">IOL Name </td>
                                                            <td width="50" align="left" valign="top" colspan="2">
                                                            <select class="form-control" name="IolName" id="IolName"
                                                                    onchange="modelLists(this.value,'')">
                                                                    <option selected="" value="">...
                                                                    </option>
                                                                    
                                                                </select>
                                                            
                                                           
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="10" align="left" valign="top">IOL Type </td>
                                                            <td width="50" align="left" valign="top" colspan="2">
                                                            <select class="form-control" name="IolType" id="IolType"
                                                                    onchange="powerLists(this.value,'')">
                                                                    <option selected="" value="">...
                                                                    </option>
                                                                   
                                                                </select>
                                                           
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="10" align="left" valign="top">IOL Power </td>
                                                            <td width="50" align="left" valign="top">
                                                            <select class="form-control" name="IolPower" id="IolPower">
                                                                    <option selected="" value="">...
                                                                    </option>
                                                                   
                                                                </select>
                                                                
                                                                </td>
                                                                <td width="50" align="left" valign="top">
                                                                <input name="Cyl"
                                                                    type="text" class="form-control" id="Cyl" value=""
                                                                    placeholder="Cyl">
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td width="10" align="left" valign="top">Sr No </td>
                                                            <td width="50" align="left" valign="top" colspan="2">
                                                            <input name="SrNo"
                                                                    type="text" class="form-control" id="SrNo" value=""
                                                                    placeholder="SrNo">
                                                           
                                                            </td>
                                                        </tr>
                                                        

                                                    </thead>
                                                </table>
                                                <div class="ot-top-fill" aria-hidden="true"></div>
                                            </fieldset>
                                        </div>

                                        <div class="col-md-5 d-flex ot-investigation-box ot-top-col">

                                            <fieldset class="ot-top-fieldset w-100">
                                                <legend>Investigation</legend>
                                                <table class="table table-bordered table-striped mb-0">
                                                    <thead>
                                                        <tr>
                                                            <td width="10" align="left" valign="top">IOP </td>
                                                            <td width="75" align="left" valign="top"><input name="IopRe"
                                                                    type="text" class="form-control" id="IopRe" value=""
                                                                    placeholder=""></td>
                                                            <td width="75" align="left" valign="top"><input name="IopLe"
                                                                    type="text" class="form-control" id="IopLe" value=""
                                                                    placeholder=""></td>
                                                            <td width="10" align="left" valign="top">B.S </td>
                                                            <td width="50" align="left" valign="top"><input name="Bs"
                                                                    type="text" class="form-control" id="Bs" value=""
                                                                    placeholder=""></td>
                                                            <td width="50" align="left" valign="top">B.P </td>
                                                            <td width="50" align="left" valign="top"><input name="Bp"
                                                                    type="text" class="form-control" id="Bp" value=""
                                                                    placeholder=""></td>

                                                        </tr>

                                                        <tr>
                                                            <td width="20" align="left" valign="top">Package</td>
                                                            <td width="100" align="left" valign="top" colspan="2">
                                                            <input type="text"
                                                        name="Package" list="package_list" id="Package"
                                                        class="form-control" placeholder="" value=""
                                                        oninput="getPkgDetails(document.getElementById('Package').value)">
                                                    <datalist id="package_list">
                                                    @foreach($packagelist as $result)
                                                    <option value="{{$result->PackageName}}">{{$result->PackageName}}
                                                    </option>
                                                    @endforeach
                                                    </datalist>
                                                                <!-- <select class="form-control" name="Package" id="Package"
                                                                    style="height: 33px;"
                                                                    onchange=getPkgDetails(this.value)>
                                                                    <option selected="" value="">...
                                                                    </option>
                                                                    @foreach($packagelist as $result)
                                                                    <option value="{{$result->PackageName}}">
                                                                        {{$result->PackageName}}
                                                                    </option>
                                                                    @endforeach

                                                                </select> -->
                                                            </td>
                                                            <td width="10" align="left" valign="top">Package Amount </td>
                                                            <td width="50" align="left" valign="top" colspan="3"><input
                                                                    name="Amount" type="text" class="form-control"
                                                                    id="Amount" value="" placeholder=""></td>
                                                        </tr>
                                                        <tr>
                                                        <td width="10" align="left" valign="top">Category </td>
                                                            <td width="50" align="left" valign="top" colspan="2">
                                                                <select class="form-control" name="Category"
                                                                    id="Category">
                                                                    <option selected="" value="">...
                                                                    </option>
                                                                    <option value="Routine">Routine
                                                                    </option>
                                                                    <option value="Cashless">Cashless
                                                                    </option>

                                                                </select>
                                                            </td>
                                                            <td width="20" align="left" valign="top">Anaethetia</td>
                                                            <td width="50" align="left" valign="top" colspan="3">
                                                                <select class="form-control" name="Ga" id="Ga">
                                                                    <option selected="" value="">...
                                                                    </option>
                                                                    <option value="Yes">Yes
                                                                    </option>
                                                                    <option value="No">No
                                                                    </option>

                                                                </select>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" valign="top" colspan="7">
                                                                <label for="AnesthesiaPlanned" class="mb-1 d-block ot-top-inline-label">Anesthesia planned</label>
                                                                <div class="input-group ot-desc-select-row">
                                                                    <select name="AnesthesiaPlanned" id="AnesthesiaPlanned" class="form-control">
                                                                        <option value="">...</option>
                                                                    </select>
                                                                    <div class="input-group-append">
                                                                        <button type="button" class="btn" title="Add option"
                                                                            onclick="otOpenDescModal('anethesia_palnned')">+</button>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <!-- <tr>
                                                        <td width="10" align="left" valign="top">ADD </td>
                                                            <td width="50" align="left" valign="top" colspan="2"><input name="AddIol"
                                                                    type="text" class="form-control" id="AddIol" value=""
                                                                    placeholder="" style="height: 22px;"></td>
                                                        </tr> -->



                                                    </thead>
                                                </table>
                                                <div class="ot-top-fill" aria-hidden="true"></div>
                                            </fieldset>
                                        </div>

                                    </div>

                                    <div class="row align-items-stretch ot-clinical-row-top">
                                        <div class="col-12 col-md-7 px-1 d-flex flex-column">
                                            <div class="ot-clinical-accordion w-100 mb-0">
                                                <button type="button" class="ot-clinical-acc-head"
                                                    data-toggle="collapse" data-target="#otAccSpecialInstruction"
                                                    aria-expanded="true" aria-controls="otAccSpecialInstruction">
                                                    <span class="ot-clinical-acc-title">Special Instruction</span>
                                                    <span class="ot-clinical-acc-icons" aria-hidden="true">
                                                        <i class="fas fa-plus ot-clinical-acc-ico-plus"></i>
                                                        <i class="fas fa-minus ot-clinical-acc-ico-minus"></i>
                                                    </span>
                                                </button>
                                                <div id="otAccSpecialInstruction" class="collapse show ot-clinical-acc-panel">
                                                    <fieldset class="ot-clinical-fieldset w-100 mb-0 flex-shrink-0 d-flex flex-column ot-clinical-acc-fieldset-inner">
                                                        <legend class="ot-sr-only">Special Instruction</legend>
                                                        <div class="ot-special-instr-row mb-0">
                                                            <textarea name="SpecialInstruction" id="SpecialInstruction"
                                                                class="form-control flex-grow-1" rows="4"
                                                                style="min-height: 5.5rem;" placeholder="Special instructions"></textarea>
                                                            <span class="input-group-append">
                                                                <button class="btn btn-secondary" type="button" data-toggle="modal"
                                                                    data-target="#modal-report" title="Pick from list"
                                                                    aria-label="Pick from list"
                                                                    onclick="getValue('AdviceRemark','SpecialInstruction')">...</button>
                                                            </span>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-5 px-1 d-flex flex-column align-items-stretch">
                                            <div class="ot-clinical-accordion w-100 mb-0">
                                                <button type="button" class="ot-clinical-acc-head"
                                                    data-toggle="collapse" data-target="#otAccOpPlanned"
                                                    aria-expanded="true" aria-controls="otAccOpPlanned">
                                                    <span class="ot-clinical-acc-title">Operation planned</span>
                                                    <span class="ot-clinical-acc-icons" aria-hidden="true">
                                                        <i class="fas fa-plus ot-clinical-acc-ico-plus"></i>
                                                        <i class="fas fa-minus ot-clinical-acc-ico-minus"></i>
                                                    </span>
                                                </button>
                                                <div id="otAccOpPlanned" class="collapse show ot-clinical-acc-panel">
                                                    <fieldset class="ot-clinical-fieldset w-100 mb-0 flex-shrink-0 d-flex flex-column ot-clinical-acc-fieldset-inner">
                                                        <legend class="ot-sr-only">Operation planned</legend>
                                                        <div class="ot-special-instr-row mb-0">
                                                            <textarea name="OperationPlanned" id="OperationPlanned"
                                                                class="form-control flex-grow-1" rows="4"
                                                                style="min-height: 5.5rem;" placeholder="e.g. OS Phaco with IOL"></textarea>
                                                            <span class="input-group-append">
                                                                <button class="btn btn-secondary" type="button" data-toggle="modal"
                                                                    data-target="#modal-report" title="Pick from list"
                                                                    aria-label="Pick from list"
                                                                    onclick="getValue('sugestedsurgery','OperationPlanned')">...</button>
                                                            </span>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row align-items-start ot-clinical-row-bottom">
                                        <div class="col-12 col-md-7 px-1 d-flex flex-column">
                                            <div class="ot-clinical-accordion d-flex flex-column w-100 mb-0">
                                                <button type="button" class="ot-clinical-acc-head"
                                                    data-toggle="collapse" data-target="#otAccOcularExam"
                                                    aria-expanded="false" aria-controls="otAccOcularExam">
                                                    <span class="ot-clinical-acc-title">Ocular examination</span>
                                                    <span class="ot-clinical-acc-icons" aria-hidden="true">
                                                        <i class="fas fa-plus ot-clinical-acc-ico-plus"></i>
                                                        <i class="fas fa-minus ot-clinical-acc-ico-minus"></i>
                                                    </span>
                                                </button>
                                                <div id="otAccOcularExam" class="collapse ot-clinical-acc-panel">
                                                    <fieldset class="ot-clinical-fieldset ot-clinical-acc-fieldset-inner flex-grow-1 w-100 mb-0">
                                                        @include('ipd.partials.ot-schedule-ocular-grid')
                                                    </fieldset>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-5 px-1 d-flex flex-column align-items-stretch">
                                            <div class="ot-clinical-accordion ot-clinical-acc-mh w-100 min-h-0 mb-0">
                                                <button type="button" class="ot-clinical-acc-head"
                                                    data-toggle="collapse" data-target="#otAccMedHist"
                                                    aria-expanded="false" aria-controls="otAccMedHist">
                                                    <span class="ot-clinical-acc-title">Medical History</span>
                                                    <span class="ot-clinical-acc-icons" aria-hidden="true">
                                                        <i class="fas fa-plus ot-clinical-acc-ico-plus"></i>
                                                        <i class="fas fa-minus ot-clinical-acc-ico-minus"></i>
                                                    </span>
                                                </button>
                                                <div id="otAccMedHist" class="collapse ot-clinical-acc-panel ot-clinical-acc-panel--mh">
                                                    @include('ipd.partials.ot-schedule-medical-history-grid')
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-row ot-narrative-section">
                                        <div class="form-group col-md-4"
                                            style="margin-bottom: 0rem;padding-right: 1px;padding-left: 1px;">
                                            @include('ipd.partials.ot-schedule-narrative-fieldset', [
                                                'legend' => 'Diagnosis',
                                                'name' => 'Diagnosis',
                                                'id' => 'Diagnosis',
                                                'modalType' => 'Diagnosis',
                                            ])
                                        </div>
                                        <div class="form-group col-md-4"
                                            style="margin-bottom: 0rem;padding-right: 1px;padding-left: 1px;">
                                            @include('ipd.partials.ot-schedule-narrative-fieldset', [
                                                'legend' => 'Advice',
                                                'name' => 'Advice',
                                                'id' => 'Advice',
                                                'modalType' => 'Advice',
                                            ])
                                        </div>
                                        <div class="form-group col-md-4"
                                            style="margin-bottom: 0rem;padding-right: 1px;padding-left: 1px;">
                                            @include('ipd.partials.ot-schedule-narrative-fieldset', [
                                                'legend' => 'SMS Advice',
                                                'name' => 'SmsAdvice',
                                                'id' => 'SmsAdvice',
                                                'modalType' => 'Advice',
                                                'value' => 'Catract Surgery',
                                            ])
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-12"
                                            style="margin-bottom: 0rem;padding-right: 1px;padding-left: 1px;">

                                            <fieldset class="ot-cashless-fieldset">
                                                <legend>Cashless Package</legend>
                                                <div class="table-responsive">
                                                    <table id="report-table"
                                                        class="table table-bordered table-striped mb-0 ot-cashless-table">
                                                        <tbody>
                                                            @include('ipd.partials.ot-cashless-fields', ['suffix' => '', 'variant' => 'main'])
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </fieldset>
                                            <fieldset class="ot-actions-fieldset">
                                                <legend>Prescription &amp; Save</legend>
                                                <table id="report-table"
                                                    class="table table-bordered table-striped mb-0">
                                                    <thead>
                                                        <tr>


                                                            <td width="10" align="left" valign="top">Consultant
                                                            </td>
                                                            <td width="150" align="left" valign="top"><input
                                                                    name="Consultant" type="text" class="form-control"
                                                                    id="Consultant" value="" placeholder="">
                                                            </td>
                                                            <td align="center" style="padding-top: 2px;"><button
                                                                    type="button" id="preopt_notes"
                                                                    class="btn btn-primary btn-finish btnpadding ot-action-btn"
                                                                    onclick="preOptNotes()" disabled><i class="fas fa-file-prescription"></i><span class="ot-action-btn-text">Pre-Operative Prescription</span></button></td>
                                                            <td align="center" style="padding-top: 2px;"><button type="button"
                                                                    class="btn btn-primary btn-finish btnpadding ot-action-btn"
                                                                    onclick="printAdmissionForm()" id="admission_form"
                                                                    disabled><i class="fas fa-hospital"></i><span class="ot-action-btn-text">Admission Form</span></button>
                                                            </td>
                                                            <td align="center" style="padding-top: 2px;"><button
                                                                type="button"
                                                                class="btn btn-primary btn-finish btnpadding ot-action-btn"
                                                                onclick="otSchList21()"><i class="fas fa-list-alt"></i><span class="ot-action-btn-text">OT List 2</span>
                                                                </button></td>
                                                            <td align="center" valign="top">
                                                                <button name="submit" type="submit" id="submit"
                                                                    class="btn btn-primary btn-finish btnpadding2 ot-action-btn"><i class="fas fa-save"></i><span class="ot-action-btn-text">{{ !empty($otScheduledApprovalRequired) ? 'Save & Pending' : 'Save' }}</span></button>
                                                                <button type="button"
                                                                    class="btn btn-primary btn-finish btnpadding2 ot-action-btn"
                                                                    onclick="refresh()"><i class="fas fa-sync-alt"></i><span class="ot-action-btn-text">Refresh</span></button>
                                                                <button type="button" id="delete"
                                                                    onclick="deleteRecord()"
                                                                    class="btn btn-primary btn-finish btnpadding2 ot-action-btn"
                                                                    disabled><i class="fas fa-trash-alt"></i><span class="ot-action-btn-text">Delete</span></button>


                                                            </td>

                                                        </tr>
                                                    </thead>
                                                </table>
                                            </fieldset>

                                        </div>

                                    </div>




                                </form>

                                <input type="hidden" id="CurrDate" value="{{date('Y-m-d')}}">
                            </div>