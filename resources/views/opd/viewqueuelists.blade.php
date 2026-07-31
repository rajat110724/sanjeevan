<style>
    /* Queue table: aligned columns, visible borders, taller header row */
    #example.queue-opd-table {
        table-layout: fixed;
        width: auto;
        font-size: 15px;
        border-collapse: collapse !important;
        border: 1px solid #7a9494;
    }
    #example.queue-opd-table:not(.queue-has-custom-widths) {
        min-width: 100%;
    }
    #example.queue-opd-table.queue-has-custom-widths {
        width: auto !important;
        max-width: none !important;
    }
    #example.queue-opd-table th,
    #example.queue-opd-table td {
        font-size: 14px;
        line-height: 1.25;
        padding: 5px 6px;
        vertical-align: middle;
        border: 1px solid #9eb0b0 !important;
    }
    #example.queue-opd-table thead th {
        font-size: 16px;
        font-weight: 700;
        white-space: nowrap;
        line-height: 1.25;
        padding: 8px 6px;
        min-height: 34px;
        background-color: rgb(65, 110, 110);
        color: #fff;
        border-color: #5a8585 !important;
        text-align: center !important;
        vertical-align: middle;
    }
    #example.queue-opd-table thead tr {
        background-color: rgb(65, 110, 110);
        color: #fff;
    }
    #example.queue-opd-table tbody td {
        white-space: normal;
        word-wrap: break-word;
        word-break: normal;
        overflow-wrap: break-word;
        background-color: #fff;
        text-align: left;
    }
    #example.queue-opd-table tbody td.q-col-idx,
    #example.queue-opd-table tbody td.q-col-type,
    #example.queue-opd-table tbody td.q-col-opto,
    #example.queue-opd-table tbody td.q-col-cons {
        text-align: center;
    }
    #example.queue-opd-table.table-striped tbody tr:nth-of-type(odd) td {
        background-color: #efefef;
    }
    #example.queue-opd-table.table-striped tbody tr:nth-of-type(even) td {
        background-color: #fff;
    }
    #example.queue-opd-table thead th.sorting,
    #example.queue-opd-table thead th.sorting_asc,
    #example.queue-opd-table thead th.sorting_desc,
    #example.queue-opd-table thead th.sorting_disabled {
        position: relative;
        padding-right: 6px !important;
        cursor: default;
    }
    #example.queue-opd-table thead th.sorting:before,
    #example.queue-opd-table thead th.sorting:after,
    #example.queue-opd-table thead th.sorting_asc:before,
    #example.queue-opd-table thead th.sorting_asc:after,
    #example.queue-opd-table thead th.sorting_desc:before,
    #example.queue-opd-table thead th.sorting_desc:after {
        display: none !important;
        content: none !important;
    }
    /* DataTables adds this class — keep borders visible */
    #example.queue-opd-table.dataTable thead th,
    #example.queue-opd-table.dataTable tbody td {
        border: 1px solid #9eb0b0 !important;
    }
    #example.queue-opd-table.dataTable thead th {
        border-color: #5a8585 !important;
    }
    #example.queue-opd-table .q-col-idx { text-align: center; }
    #example.queue-opd-table .q-col-mrd { white-space: nowrap; }
    #example.queue-opd-table .q-col-action { white-space: nowrap; }
    #example.queue-opd-table tbody td.q-col-name {
        text-align: left !important;
        white-space: normal;
        word-break: break-word;
    }
    #example.queue-opd-table thead th.q-col-name {
        white-space: nowrap;
    }
    #example.queue-opd-table .q-col-gen,
    #example.queue-opd-table .q-col-cashless,
    #example.queue-opd-table .q-col-time,
    #example.queue-opd-table .q-col-refraction,
    #example.queue-opd-table .q-col-type,
    #example.queue-opd-table .q-col-amt,
    #example.queue-opd-table .q-col-opto,
    #example.queue-opd-table .q-col-cons { white-space: nowrap; }
    #example.queue-opd-table .q-col-action a i {
        font-size: 14px;
    }
    #example.queue-opd-table th.queue-col-header {
        position: relative;
        cursor: grab;
        user-select: none;
    }
    #example.queue-opd-table th.queue-col-header:active {
        cursor: grabbing;
    }
    #example.queue-opd-table th.queue-col-header.drag-over {
        box-shadow: inset 0 0 0 2px #98e6ed;
    }
    #example.queue-opd-table th.queue-col-header.dragging {
        opacity: 0.55;
    }
    #example.queue-opd-table .queue-col-resizer {
        position: absolute;
        right: 0;
        top: 0;
        width: 7px;
        height: 100%;
        cursor: col-resize;
        z-index: 5;
    }
    #example.queue-opd-table .queue-col-resizer:hover {
        background: rgba(152, 230, 237, 0.45);
    }
    #example.queue-opd-table th[data-qcol="sort"] {
        cursor: default;
    }
    #example.queue-opd-table .dilation-timer-text {
        font-size: 15px;
        white-space: normal;
        line-height: 1.2;
        font-variant-numeric: tabular-nums;
        display: block;
    }
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: #EFEFEF;
    }
    /* Row highlight colors — !important so DataTables/Bootstrap stripe does not override */
    #example.queue-opd-table tbody tr.queue-row-appointment,
    #example.queue-opd-table tbody tr.queue-row-appointment td {
        background-color: #e3e337 !important;
    }
    #example.queue-opd-table tbody tr.queue-row-ot-study,
    #example.queue-opd-table tbody tr.queue-row-ot-study td {
        background-color: #f9bef9 !important;
    }
    #example.queue-opd-table tbody tr.queue-row-ot-patient,
    #example.queue-opd-table tbody tr.queue-row-ot-patient td {
        background-color: darkgrey !important;
    }
    blink {
        font-size: 15px;
        font-weight: bold;
    }
    /* Cashless column: red + blink when Cashless; Routine shows blank */
    .q-cashless-label {
        color: #c00;
        font-weight: bold;
    }
    .q-cashless-label blink {
        color: #c00;
    }
    /* Investigation column: red values in body only (header stays white) */
    #example.queue-opd-table tbody td.q-col-inv,
    .q-inv-label {
        color: #c00 !important;
        font-weight: bold;
    }
    .q-inv-label:hover,
    .q-inv-label:focus {
        color: #a00 !important;
        text-decoration: underline;
    }
    </style>
<table id="example" class="table table-striped table-bordered queue-opd-table" style="margin-bottom:0">
    <thead>
    <tr>
            <th class="q-col-idx queue-col-header" data-qcol="idx">#<span class="queue-col-resizer"></span></th>
            <th class="q-col-mrd queue-col-header" data-qcol="mrd">MRD No<span class="queue-col-resizer"></span></th>
            <th class="q-col-action queue-col-header" data-qcol="action">Action<span class="queue-col-resizer"></span></th>
            <th class="q-col-name queue-col-header" data-qcol="name">Name<span class="queue-col-resizer"></span></th>
            <th class="q-col-gen queue-col-header" data-qcol="gen">Gender<span class="queue-col-resizer"></span></th>
            <th class="q-col-cashless queue-col-header" data-qcol="cashless">Cashless<span class="queue-col-resizer"></span></th>
            <th class="q-col-time queue-col-header" data-qcol="time">In Time<span class="queue-col-resizer"></span></th>
            <th class="q-col-refraction queue-col-header" data-qcol="refraction">Ref. Time<span class="queue-col-resizer"></span></th>
            <th class="q-col-type queue-col-header" data-qcol="type">Type<span class="queue-col-resizer"></span></th>
            <th class="q-col-amt queue-col-header" data-qcol="amt">Amount<span class="queue-col-resizer"></span></th>
            <th class="q-col-opto queue-col-header" data-qcol="opto">Opto<span class="queue-col-resizer"></span></th>
            <th class="q-col-cons queue-col-header" data-qcol="cons">Consultant<span class="queue-col-resizer"></span></th>
            <th class="q-col-inv queue-col-header" data-qcol="inv">Investigation<span class="queue-col-resizer"></span></th>
            <th class="q-col-dil queue-col-header" data-qcol="dil">Dilation<span class="queue-col-resizer"></span></th>
            <th class="d-none" data-qcol="sort" aria-hidden="true"></th>
        </tr>
    </thead>
    <tbody>

       <?php  $i=1;
        use App\Http\Controllers\QueueController;
        $currdate = date('Y-m-d');
        $queueUserType = Session::get('UserType', '');
        $queueShowAllActions = in_array($queueUserType, ['Admin', 'Reception'], true);
        foreach($data as $result){
        $MrdNo = $result->MrdNo;
        $otdt = (new QueueController)->checkOtPatient($MrdNo);
        $stpt = (new QueueController)->checkOtStudyPatient($MrdNo);
       $ot_optoname = (new QueueController)->checkOtOpto($MrdNo);
       // $PtDetails = (new QueueController)->getVisitDetails($MrdNo);
        $PtBal = (new QueueController)->getPatientBal($MrdNo);
            $inDate = $result->InDate ?? $result->indate ?? null;
            $inTime = $result->InTime ?? $result->intime ?? '00:00:00';
            $inTime = str_replace('.',':', (string) $inTime);
            if (preg_match('/^\d{1,2}:\d{2}$/', trim($inTime))) {
                $inTime .= ':00';
            }
            $waitTs = $inDate ? @strtotime($inDate . ' ' . $inTime) : false;
            $waitIso = $waitTs ? date('c', $waitTs) : '';
            $dilatedVal = $result->Dilated ?? $result->dilated ?? 0;
            $isDil = (int) $dilatedVal === 1;
            $dilatedAtRaw = null;
            foreach (['DilatedAt','dilatedat','DILATEDAT'] as $qCol) {
                if (isset($result->{$qCol}) && $result->{$qCol} !== null && (string) $result->{$qCol} !== '') {
                    $dilatedAtRaw = $result->{$qCol};
                    break;
                }
            }
            $dilateStartIso = '';
            if ($isDil) {
                if (!empty($dilatedAtRaw)) {
                    $dst = @strtotime($dilatedAtRaw);
                    if ($dst) { $dilateStartIso = date('c', $dst); }
                }
                if ($dilateStartIso === '' && $waitIso !== '') { $dilateStartIso = $waitIso; }
            }
            $isAppointment = (int) ($result->Appointment ?? 0) === 1
                || (int) ($result->OpdType ?? 0) === 2;
            $rowBgClass = '';
            if($isDil){
                $bgcolor = "rgb(133 198 205)";
            }
            else if($isAppointment){
                $bgcolor = "#e3e337";
                $rowBgClass = 'queue-row-appointment';
            }
            else if($stpt != 0){
                $bgcolor = "#f9bef9";
                $rowBgClass = 'queue-row-ot-study';
            }
            else if($otdt != "" && $currdate<=$otdt){
                $bgcolor = "darkgrey";
                $rowBgClass = 'queue-row-ot-patient';
            }
            else{
                $bgcolor = "";
            }

            $trDilateClass = '';
            if ($isDil) {
                $trDilateClass = 'dilated-row-blink';
                if (!empty($dilatedAtRaw) && (time() - strtotime($dilatedAtRaw)) >= 1800) {
                    $trDilateClass .= ' dilated-row-overdue';
                } elseif ($dilateStartIso !== '' && (time() - strtotime($dilateStartIso)) >= 1800) {
                    $trDilateClass .= ' dilated-row-overdue';
                }
            }
            $dilationEye = '';
            $de = strtoupper(trim((string) ($result->DilationEye ?? $result->dilationeye ?? '')));
            if (in_array($de, ['RE', 'LE', 'BE'], true)) {
                $dilationEye = $de;
            }

            if($PtBal == 0){
            $BalAmt = "";
            }
            else{
            $BalAmt = "<br><span style='color:red'>Bal : $PtBal</span>";
            }

            if($result->OpdType == 1){
                //$OpdTypeName = "OPD";
                $OpdTypeName = "";
                }
                else{
                //$OpdTypeName = "App";
                $OpdTypeName = "";
                }

                if($result->PayMode == 'Mobile Payment'){
                    $PayMode = "Online";
                    }
                    else{
                    $PayMode = $result->PayMode;
                    }

                  
            ?>
        <tr class="{{ trim($trDilateClass . ' ' . $rowBgClass) }}" style="background-color:{{$bgcolor}}" data-dilation-mrd="{{ $result->MrdNo }}" data-dilation-ptname="{{ e($result->PatientName) }}">
            <td class="q-col-idx" data-qcol="idx" style="text-align:center;"><strong>{{$i}}</strong></td>
            <td class="q-col-mrd" data-qcol="mrd"><a href="#" data-toggle="modal" data-target="#modal-report33" id="add_button33"
                    onclick="showOptoForm({{$result->MrdNo}},{{$result->id}},'{{$result->InDate}}')"><strong>{{$result->MrdNo}}</strong></a>
            </td>
            <td class="q-col-action" data-qcol="action">
@if($queueShowAllActions)
<a data-id="{{$result->MrdNo}}" href='javascript:void(0);' data-toggle="tooltip" data-placement="top"
    title="Edit" data-original-title="Edit" class="update"><i
        class="fas fa-pencil-alt" style="color: rgb(79, 175, 184) !important;"></i></a>&nbsp;&nbsp;
<a href='javascript:void(0);' data-toggle="tooltip" data-placement="top"
    title="Print Sticker" data-original-title="Print Sticker" onclick="stickerPrint({{$result->MrdNo}})"><i
        class="fas fa-print" style="color: rgb(79, 175, 184) !important;"></i>
    </a>
 &nbsp;&nbsp;
<a href='javascript:void(0);' data-toggle="tooltip" data-placement="top"
    title="Regenerate folder" data-original-title="Regenerate folder" class="regenerate-folder" data-mrd="{{$result->MrdNo}}"><i
        class="fas fa-sync-alt" style="color: rgb(79, 175, 184) !important;"></i></a>
    &nbsp;&nbsp;
@endif
<a href='javascript:void(0);' data-toggle="tooltip" data-placement="top"
    title="Patient Out" data-original-title="Patient Out" onclick="patientOut({{$result->id}},{{$result->MrdNo}},'{{$result->InDate}}','{{$result->PatientName}}')"><i
        class="fas fa-external-link-alt" style="color: rgb(79, 175, 184) !important;"></i>
    </a>
@if($queueShowAllActions && $result->PatientType == 'New')
    &nbsp;&nbsp;
<a href='javascript:void(0);' data-toggle="tooltip" data-placement="top"
    title="Send SMS" data-original-title="Send SMS" onclick="sendSms({{$result->MrdNo}})"><i
        class="ion ion-logo-whatsapp" style="color: rgb(79, 175, 184) !important;"></i>
    </a>
@endif
</td>
            <td class="q-col-name" data-qcol="name"><a href="#" data-toggle="modal" data-target="#modal-report33" id="add_button33"
                    onclick="showOptoForm({{$result->MrdNo}},{{$result->id}},'{{$result->InDate}}')"><strong>{{strtoupper($result->PatientName)}}</strong></a>
                <?php echo $BalAmt;?></td>
            <td class="q-col-gen" data-qcol="gen">{{substr($result->Gender,0,1)}} / {{$result->Age}}</td>
            @php
                $__qcl = trim((string) ($result->Cashless ?? ''));
                $__isCashless = in_array($__qcl, ['Cashless', 'Yes'], true)
                    || strcasecmp($__qcl, 'cashless') === 0;
            @endphp
            <td class="q-col-cashless" data-qcol="cashless">
                <a data-id="{{ $result->id }}" href="javascript:void(0);" data-toggle="tooltip" data-placement="top" title="Edit" data-original-title="Edit" class="update2">
                    @if($__isCashless)
                        <span class="q-cashless-label"><blink>Cashless</blink></span>
                    @endif
                </a>
            </td>
            <td class="q-col-time" data-qcol="time">{{date("h:i a", strtotime(str_replace('-', '/',$result->InTime)))}}</td>
            <td class="q-col-refraction" data-qcol="refraction">@php
                $refractionAtRaw = null;
                foreach (['RefractionTime', 'refractiontime', 'REFRACTIONTIME'] as $qCol) {
                    if (isset($result->{$qCol}) && $result->{$qCol} !== null && (string) $result->{$qCol} !== '') {
                        $refractionAtRaw = $result->{$qCol};
                        break;
                    }
                }
            @endphp
                @if($refractionAtRaw)
                    {{ date('h:i a', strtotime((string) $refractionAtRaw)) }}
                @else
                    -
                @endif
            </td>
            <!-- <td>{{$result->PatientType}} - ({{$OpdTypeName}})</td> -->
            <td class="q-col-type" data-qcol="type">{{$result->PatientType}}</td>
            <?php if($result->chkstatus == 1){?>
                <td class="q-col-amt" data-qcol="amt"><a data-id="{{$result->id}}" href='javascript:void(0);' data-toggle="tooltip" data-placement="top" title="Edit" data-original-title="Edit" class="update2">{{$result->Amount}} - ({{$PayMode}})</a></td>    
            <?php } else{?>
            <td class="q-col-amt" data-qcol="amt"><a data-id="{{$result->id}}" href='javascript:void(0);' data-toggle="tooltip" data-placement="top" title="Edit" data-original-title="Edit" class="update2">{{$result->Amount}} - ({{$PayMode}})</a></td>
            <?php } ?>
            <td class="q-col-opto" data-qcol="opto">{{strtok($result->ConfirmOpto," ")}}</td>
            <td class="q-col-cons" data-qcol="cons">{{$result->PrevConsultant}}</td>
            <td class="q-col-inv" data-qcol="inv">@php
                // InvStName is rich HTML; empty editors often save "<br>" / "&nbsp;" only.
                $invStRaw = (string) ($result->InvStName ?? '');
                $invSt = trim(html_entity_decode(strip_tags($invStRaw), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $invSt = trim(preg_replace('/\s+/u', ' ', str_replace("\xC2\xA0", ' ', $invSt)) ?? '');
                $opdReceiptPrefill = $invSt !== '' ? http_build_query([
                    'MrdNo' => (string) $result->MrdNo,
                    'PatientName' => (string) $result->PatientName,
                    'Procedures' => $invSt,
                ], '', '&', PHP_QUERY_RFC3986) : '';
            @endphp
                @if($invSt !== '')
                    <a href="{{ url('OpdReceipt') }}?{{ $opdReceiptPrefill }}" class="q-inv-label" title="Open OPD receipt with this investigation">{{ $invSt }}</a>
                @endif
                <?php
                if($stpt != 0){?>
                <span style='color:brown;'><blink>STUDY - {{strtoupper($ot_optoname)}}</blink></span>
                <?php } else {}?>               </td>
            <td class="dilation-timer-cell q-col-dil" data-qcol="dil"
                data-dilated="{{ $isDil ? 1 : 0 }}"
                data-dilation-eye="{{ e($dilationEye) }}"
                data-wait-iso="{{ e($waitIso) }}"
                data-dilate-start-iso="{{ e($dilateStartIso) }}">
                <span class="dilation-timer-text">-</span>
            </td>
            <td class="d-none text-nowrap" data-qcol="sort" aria-hidden="true">{{$result->InTime}}</td>
        </tr>
        <?php $i++;}?>
    </tbody>
</table>