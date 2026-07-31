<div class="ot-schedule-form">

                                <form id="validation-form2" novalidate="novalidate" method="POST"
                                    enctype="multipart/form-data" autocomplete="off" action="">
                                    <input type="hidden" name="action" id="action2" value="Save">
                                    <input type="hidden" name="PatientId" id="PatientId2" value="">

                                    @csrf
                                    <div class="form-row ot-patient-bar">
                                        <div class="form-group col-md-1">
                                            <label class="floating-label" for="id2">ID </label>
                                            <input class="form-control" list="DataList22" name="id" id="id2"
                                                oninput="getCounselDetails2()">
                                            <datalist id="DataList22">
                                                @foreach($ototherschid as $result)
                                                <option value="{{$result->id}}">
                                                    @endforeach
                                            </datalist>
                                        </div>

                                        <div class="form-group col-md-1">
                                            <label class="floating-label" for="MrdNo2">MRD No <span
                                                    class="text-danger">*</span></label>
                                            <input name="MrdNo" type="text" class="form-control" id="MrdNo2" value=""
                                                placeholder="" autocomplete="off">
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="floating-label" for="PatientName2">Patient Name <span
                                                    class="text-danger">*</span></label>
                                            <input name="PatientName" type="text" class="form-control" id="PatientName2"
                                                value="" placeholder="">
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="floating-label" for="ScheduleDate2">Schedule Date <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="date" class="form-control" name="ScheduleDate"
                                                    id="ScheduleDate2" value="{{date('Y-m-d')}}">
                                                <span class="input-group-append">
                                                    <button class="btn btn-secondary ot-schedule-view-btn" type="button"
                                                        onclick="otSchList2()" title="View OT list for this date"
                                                        aria-label="View OT list for this date">
                                                        <i class="fas fa-eye" aria-hidden="true"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-1">
                                            <label class="floating-label" for="ScheduleTime2">Time <span
                                                    class="text-danger">*</span></label>
                                            <input name="ScheduleTime" type="text" class="form-control" id="ScheduleTime2"
                                                value="08:00 AM" placeholder="">
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="floating-label" for="Phone2">Contact No <span
                                                    class="text-danger">*</span></label>
                                            <input name="Phone" type="text" class="form-control" id="Phone2" value=""
                                                placeholder="">
                                            <input type="hidden" name="Age" id="Age2" value="">
                                            <input type="hidden" name="Address" id="Address2" value="">
                                            <input type="hidden" name="Gender" id="Gender2" value="">
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="floating-label" for="FixedDate2">Lock Date <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input name="FixedDate" type="date" class="form-control" id="FixedDate2"
                                                    value="" placeholder="">
                                                <span class="input-group-append">
                                                    <button class="btn btn-secondary ot-schedule-fixed-btn" type="button"
                                                        onclick="fixedDate2()">Fixed</button>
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
                                                                        id="Surgeon2" value="" placeholder="">
                                                                    <span class="input-group-append">
                                                                        <button class="btn btn-secondary btn-sm" type="button"
                                                                            data-toggle="modal" data-target="#modal-report"
                                                                            onclick="getValue('Surgeon','Surgeon2')">...</button>
                                                                    </span>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" valign="top">Assistant</td>
                                                            <td align="left" valign="top" colspan="2">
                                                                <div class="input-group">
                                                                    <input name="Assistant" type="text" class="form-control"
                                                                        id="Assistant2" value="" placeholder="">
                                                                    <span class="input-group-append">
                                                                        <button class="btn btn-secondary btn-sm" type="button"
                                                                            data-toggle="modal" data-target="#modal-report"
                                                                            onclick="getValue('Assistant','Assistant2')">...</button>
                                                                    </span>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td align="left" valign="top">Anaethetist</td>
                                                            <td align="left" valign="top" colspan="2">
                                                                <div class="input-group">
                                                                    <input name="Anaethetist" type="text" class="form-control"
                                                                        id="Anaethetist2" value="" placeholder="">
                                                                    <span class="input-group-append">
                                                                        <button class="btn btn-secondary btn-sm" type="button"
                                                                            data-toggle="modal" data-target="#modal-report"
                                                                            onclick="getValue('Anaesthetist','Anaethetist2')">...</button>
                                                                    </span>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </thead>
                                                </table>
                                                <div class="ot-top-fill" aria-hidden="true"></div>
                                            </fieldset>
                                        </div>
                                        <div class="col-md-8 d-flex ot-investigation-box ot-top-col">
                                            <fieldset class="ot-top-fieldset w-100">
                                                <legend>Investigation</legend>
                                                <table class="table table-bordered table-striped mb-0">
                                                    <thead>
                                                        <tr>
                                                            <td width="20" align="left" valign="top">Eye</td>
                                                            <td width="150" align="left" valign="top" colspan="2">
                                                                <select class="form-control" name="Eye" id="Eye2">
                                                                    <option selected="" value="">...</option>
                                                                    <option value="RE">RE</option>
                                                                    <option value="LE">LE</option>
                                                                    <option value="BE">BE</option>
                                                                </select>
                                                            </td>
                                                            <td width="10" align="left" valign="top">IOP</td>
                                                            <td width="75" align="left" valign="top"><input name="IopRe"
                                                                    type="text" class="form-control" id="IopRe2" value=""
                                                                    placeholder=""></td>
                                                            <td width="75" align="left" valign="top"><input name="IopLe"
                                                                    type="text" class="form-control" id="IopLe2" value=""
                                                                    placeholder=""></td>
                                                            <td width="10" align="left" valign="top">B.S</td>
                                                            <td width="50" align="left" valign="top"><input name="Bs"
                                                                    type="text" class="form-control" id="Bs2" value=""
                                                                    placeholder=""></td>
                                                            <td width="50" align="left" valign="top">B.P</td>
                                                            <td width="50" align="left" valign="top"><input name="Bp"
                                                                    type="text" class="form-control" id="Bp2" value=""
                                                                    placeholder=""></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="20" align="left" valign="top">Package</td>
                                                            <td width="100" align="left" valign="top" colspan="2">
                                                                <input type="text" name="Package" list="package_list2"
                                                                    id="Package2" class="form-control" placeholder=""
                                                                    value=""
                                                                    oninput="getPkgDetails2(document.getElementById('Package2').value)">
                                                                <datalist id="package_list2">
                                                                    @foreach($packagelist as $result)
                                                                    <option value="{{$result->PackageName}}">{{$result->PackageName}}</option>
                                                                    @endforeach
                                                                </datalist>
                                                            </td>
                                                            <td width="10" align="left" valign="top">Package Amount</td>
                                                            <td width="50" align="left" valign="top" colspan="6"><input
                                                                    name="Amount" type="text" class="form-control"
                                                                    id="Amount2" value="" placeholder=""></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="10" align="left" valign="top">Category</td>
                                                            <td width="50" align="left" valign="top" colspan="2">
                                                                <select class="form-control" name="Category" id="Category2">
                                                                    <option selected="" value="">...</option>
                                                                    <option value="Routine">Routine</option>
                                                                    <option value="Cashless">Cashless</option>
                                                                </select>
                                                            </td>
                                                            <td width="20" align="left" valign="top">Anaethetia</td>
                                                            <td width="50" align="left" valign="top" colspan="2">
                                                                <select class="form-control" name="Ga" id="Ga2">
                                                                    <option selected="" value="">...</option>
                                                                    <option value="Yes">Yes</option>
                                                                    <option value="No">No</option>
                                                                </select>
                                                            </td>
                                                            <td width="20" align="left" valign="top">Print Form</td>
                                                            <td width="50" align="left" valign="top" colspan="3">
                                                                <select class="form-control" name="PrintTemplate" id="PrintTemplate2">
                                                                    @foreach(($printFormOptions ?? ['ptyrygieum' => 'Pterygium']) as $slug => $label)
                                                                    <option value="{{ $slug }}">{{ $label }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                        </tr>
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
                                                    data-toggle="collapse" data-target="#otAccSpecialInstruction2"
                                                    aria-expanded="true" aria-controls="otAccSpecialInstruction2">
                                                    <span class="ot-clinical-acc-title">Special Instruction</span>
                                                    <span class="ot-clinical-acc-icons" aria-hidden="true">
                                                        <i class="fas fa-plus ot-clinical-acc-ico-plus"></i>
                                                        <i class="fas fa-minus ot-clinical-acc-ico-minus"></i>
                                                    </span>
                                                </button>
                                                <div id="otAccSpecialInstruction2" class="collapse show ot-clinical-acc-panel">
                                                    <fieldset class="ot-clinical-fieldset w-100 mb-0 flex-shrink-0 d-flex flex-column ot-clinical-acc-fieldset-inner">
                                                        <div class="ot-special-instr-row mb-0">
                                                            <textarea name="SpecialInstruction" id="SpecialInstruction2"
                                                                class="form-control flex-grow-1" rows="4"
                                                                style="min-height: 5.5rem;" placeholder="Special instructions"></textarea>
                                                            <span class="input-group-append">
                                                                <button class="btn btn-secondary" type="button" data-toggle="modal"
                                                                    data-target="#modal-report" title="Pick from list"
                                                                    aria-label="Pick from list"
                                                                    onclick="getValue('AdviceRemark','SpecialInstruction2')">...</button>
                                                            </span>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-5 px-1 d-flex flex-column align-items-stretch">
                                            <div class="ot-clinical-accordion w-100 mb-0">
                                                <button type="button" class="ot-clinical-acc-head"
                                                    data-toggle="collapse" data-target="#otAccOpPlanned2"
                                                    aria-expanded="true" aria-controls="otAccOpPlanned2">
                                                    <span class="ot-clinical-acc-title">Operation planned</span>
                                                    <span class="ot-clinical-acc-icons" aria-hidden="true">
                                                        <i class="fas fa-plus ot-clinical-acc-ico-plus"></i>
                                                        <i class="fas fa-minus ot-clinical-acc-ico-minus"></i>
                                                    </span>
                                                </button>
                                                <div id="otAccOpPlanned2" class="collapse show ot-clinical-acc-panel">
                                                    <fieldset class="ot-clinical-fieldset w-100 mb-0 flex-shrink-0 d-flex flex-column ot-clinical-acc-fieldset-inner">
                                                        <div class="ot-special-instr-row mb-0">
                                                            <textarea name="OperationPlanned" id="OperationPlanned2"
                                                                class="form-control flex-grow-1" rows="4"
                                                                style="min-height: 5.5rem;" placeholder="e.g. OD Pterygium excision with graft"></textarea>
                                                            <span class="input-group-append">
                                                                <button class="btn btn-secondary" type="button" data-toggle="modal"
                                                                    data-target="#modal-report" title="Pick from list"
                                                                    aria-label="Pick from list"
                                                                    onclick="getValue('sugestedsurgery','OperationPlanned2')">...</button>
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
                                                    data-toggle="collapse" data-target="#otAccOcularExam2"
                                                    aria-expanded="false" aria-controls="otAccOcularExam2">
                                                    <span class="ot-clinical-acc-title">Ocular examination</span>
                                                    <span class="ot-clinical-acc-icons" aria-hidden="true">
                                                        <i class="fas fa-plus ot-clinical-acc-ico-plus"></i>
                                                        <i class="fas fa-minus ot-clinical-acc-ico-minus"></i>
                                                    </span>
                                                </button>
                                                <div id="otAccOcularExam2" class="collapse ot-clinical-acc-panel">
                                                    <fieldset class="ot-clinical-fieldset ot-clinical-acc-fieldset-inner flex-grow-1 w-100 mb-0">
                                                        @include('ipd.partials.ot-schedule-ocular-grid', ['otSuffix' => '2'])
                                                    </fieldset>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-5 px-1 d-flex flex-column align-items-stretch">
                                            <div class="ot-clinical-accordion ot-clinical-acc-mh w-100 min-h-0 mb-0">
                                                <button type="button" class="ot-clinical-acc-head"
                                                    data-toggle="collapse" data-target="#otAccMedHist2"
                                                    aria-expanded="false" aria-controls="otAccMedHist2">
                                                    <span class="ot-clinical-acc-title">Medical History</span>
                                                    <span class="ot-clinical-acc-icons" aria-hidden="true">
                                                        <i class="fas fa-plus ot-clinical-acc-ico-plus"></i>
                                                        <i class="fas fa-minus ot-clinical-acc-ico-minus"></i>
                                                    </span>
                                                </button>
                                                <div id="otAccMedHist2" class="collapse ot-clinical-acc-panel ot-clinical-acc-panel--mh">
                                                    @include('ipd.partials.ot-schedule-medical-history-grid', ['otSuffix' => '2'])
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
                                                'id' => 'Diagnosis2',
                                                'modalType' => 'Diagnosis',
                                            ])
                                        </div>
                                        <div class="form-group col-md-4"
                                            style="margin-bottom: 0rem;padding-right: 1px;padding-left: 1px;">
                                            @include('ipd.partials.ot-schedule-narrative-fieldset', [
                                                'legend' => 'Advice',
                                                'name' => 'Advice',
                                                'id' => 'Advice2',
                                                'modalType' => 'Advice',
                                            ])
                                        </div>
                                        <div class="form-group col-md-4"
                                            style="margin-bottom: 0rem;padding-right: 1px;padding-left: 1px;">
                                            @include('ipd.partials.ot-schedule-narrative-fieldset', [
                                                'legend' => 'SMS Advice',
                                                'name' => 'SmsAdvice',
                                                'id' => 'SmsAdvice2',
                                                'modalType' => 'Advice',
                                                'value' => 'Surgery/AntivegF',
                                            ])
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-12"
                                            style="margin-bottom: 0rem;padding-right: 1px;padding-left: 1px;">

                                            <fieldset class="ot-cashless-fieldset">
                                                <legend>Cashless Package</legend>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-striped mb-0 ot-cashless-table">
                                                        <tbody>
                                                            @include('ipd.partials.ot-cashless-fields', ['suffix' => '2', 'variant' => 'other'])
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </fieldset>

                                            <fieldset class="ot-actions-fieldset">
                                                <legend>Prescription &amp; Save</legend>
                                                <table class="table table-bordered table-striped mb-0">
                                                    <thead>
                                                        <tr>
                                                            <td width="10" align="left" valign="top">Consultant</td>
                                                            <td width="150" align="left" valign="top"><input
                                                                    name="Consultant" type="text" class="form-control"
                                                                    id="Consultant2" value="" placeholder=""></td>
                                                            <td align="center" style="padding-top: 2px;"><button
                                                                    type="button" id="preopt_notes2"
                                                                    class="btn btn-primary btn-finish btnpadding ot-action-btn"
                                                                    onclick="preOptNotes2()" disabled><i class="fas fa-file-prescription"></i><span class="ot-action-btn-text">Pre-Operative Prescription</span></button></td>
                                                            <td align="center" style="padding-top: 2px;"><button type="button"
                                                                    class="btn btn-primary btn-finish btnpadding ot-action-btn"
                                                                    onclick="printAdmissionForm2()" id="admission_form2"
                                                                    disabled><i class="fas fa-hospital"></i><span class="ot-action-btn-text">Admission Form</span></button>
                                                            </td>
                                                            <td align="center" valign="top" style="padding-top: 2px;">
                                                                <button name="submit" type="submit" id="submit2"
                                                                    class="btn btn-primary btn-finish btnpadding2 ot-action-btn"><i class="fas fa-save"></i><span class="ot-action-btn-text">{{ !empty($otScheduledApprovalRequired) ? 'Save & Pending' : 'Save' }}</span></button>
                                                                <button type="button"
                                                                    class="btn btn-primary btn-finish btnpadding2 ot-action-btn"
                                                                    onclick="refresh()"><i class="fas fa-sync-alt"></i><span class="ot-action-btn-text">Refresh</span></button>
                                                                <button type="button" id="delete2"
                                                                    onclick="deleteRecord2()"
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
