

<!DOCTYPE>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SANJEEVAN HOSPITAL OT LIST</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
@php
  $docPrintButtons = [
      ['slug' => 'pac', 'label' => 'PAC', 'class' => 'doc-btn-pac'],
      ['slug' => 'surgical-safety-checklist', 'label' => 'SSC', 'class' => 'doc-btn-ssc'],
      ['slug' => 'cataractconsent', 'label' => 'CC', 'class' => 'doc-btn-cc'],
  ];
  $pterygiumShortNames = $pterygiumShortNames ?? [];
  $listRoll = (string) ($listRoll ?? '');
  $isMainOnly = $listRoll === '1';
  $isOtherOnly = $listRoll === '2';
  $isCombined = $listRoll === '';
@endphp
<link rel="stylesheet" href="{{ url('assets/css/bootstrap-material.css') }}">
<style type="text/css">
* { box-sizing: border-box; }
body {
	margin: 0;
	padding: 8px 12px;
	background: #fff;
	font-family: Arial, Helvetica, sans-serif;
	color: #000;
}
.ot-list-print-area { width: 100%; max-width: 100%; }
.ot-list-header-wrap { width: 100%; margin-bottom: 8px; }
.ot-list-title-wrap { width: 100%; margin-bottom: 8px; }
.ot-list-table-box { width: 100%; }
.ot-list-table-scroll { width: 100%; overflow-x: auto; margin-bottom: 12px; }
.style2 { font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 16px; font-weight: bold; }
.style10 { font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; }
.style25 { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #000; line-height: 1.4; }
.style26 { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #000; }
.style25 a, .style26 a { color: #000; text-decoration: none; }
.style25 a:hover, .style26 a:hover { text-decoration: none; }
.addrfont { font-size: 10pt; color: #000; line-height: 1.4; }
.tophdfnt { font-size: 14pt; font-weight: bold; color: #000; }
.tdbrd1 {
	border: 1px solid #ada9a9;
	border-collapse: collapse;
	font-size: 12px;
	color: #000;
}
.ot-list-main-table {
	width: 100%;
	border-collapse: collapse;
	table-layout: fixed;
	margin: 0;
}
.ot-list-main-table thead th {
	background: #e9ecef;
	color: #000;
	font-size: 11px;
	font-weight: bold;
	padding: 4px 3px;
	text-align: center;
	vertical-align: middle;
	border: 1px solid #ada9a9;
	white-space: normal;
	line-height: 1.25;
	word-wrap: break-word;
}
.ot-list-main-table thead th.ot-list-th-wrap { font-size: 10px; padding: 3px 2px; }
.ot-list-main-table thead th.ot-list-th-left { text-align: left; }
.ot-list-main-table tbody td {
	padding: 3px 4px;
	vertical-align: top;
	border: 1px solid #ada9a9;
	font-size: 12px;
	line-height: 1.35;
}
.ot-list-main-table tbody td.ot-list-td-center { text-align: center; vertical-align: middle; }
.ot-list-main-table tbody td.ot-list-td-name { text-align: left; min-width: 140px; }
.ot-list-col-si, .ot-list-col-text { white-space: pre-wrap; word-break: break-word; }
.ot-list-main-table { min-width: 1350px; }
.ot-list-main-table col.col-srno { width: 3%; }
.ot-list-main-table col.col-name { width: 11%; }
.ot-list-main-table col.col-eye { width: 3%; }
.ot-list-main-table col.col-iolname { width: 8%; }
.ot-list-main-table col.col-ioltype { width: 6%; }
.ot-list-main-table col.col-iolpower { width: 4%; }
.ot-list-main-table col.col-cyl { width: 3%; }
.ot-list-main-table col.col-category { width: 5%; }
.ot-list-main-table col.col-package { width: 5%; }
.ot-list-main-table col.col-ga { width: 3%; }
.ot-list-main-table col.col-advice { width: 9%; }
.ot-list-main-table col.col-otnotes { width: 5%; }
.ot-list-main-table col.col-si { width: 8%; }
.ot-list-main-table col.col-print { width: 14%; }
.ot-list-empty { font-size: 12px; padding: 12px; text-align: center; color: #000; }
.print-layout-bar {
	float: right;
	font-size: 14px;
}
.print-layout-bar label { margin: 0 8px 0 0; cursor: pointer; font-weight: normal; }
.print-layout-bar input[type="radio"] { margin-right: 4px; vertical-align: middle; }
.print-layout-bar button {
	background: #fff;
	color: #000;
	border: 1px solid #000;
	padding: 4px 16px;
	cursor: pointer;
	font-size: 14px;
}
.ot-list-doc-grid {
	display: inline-flex;
	flex-wrap: nowrap;
	align-items: center;
	gap: 0;
	line-height: 1;
	vertical-align: middle;
}
.action-btn {
	border: 0;
	border-radius: 0;
	color: #fff;
	cursor: pointer;
	display: inline-block;
	font-family: inherit;
	font-size: 10px;
	font-weight: 600;
	padding: 3px 6px;
	text-decoration: none;
	line-height: 1.3;
	white-space: nowrap;
	margin: 0;
	flex-shrink: 0;
}
.ot-list-doc-grid .action-btn:first-child { border-radius: 3px 0 0 3px; }
.ot-list-doc-grid .action-btn:last-child { border-radius: 0 3px 3px 0; }
.doc-btn-af { background: #007bff; }
.doc-btn-pac { background: #f0ad4e; }
.doc-btn-ssc { background: #17a2b8; }
.doc-btn-cc { background: #6c757d; }
.doc-btn-pc { background: #343a40; }
.doc-btn-sp { background: #007bff; }
.doc-btn-otnotes {
	background: #28a745;
	min-width: 22px;
	padding: 3px 5px;
	font-size: 10px;
	color: #fff;
}
.ot-list-main-table td.ot-list-td-print,
.ot-list-main-table thead th.ot-list-th-print {
	white-space: normal;
	vertical-align: middle;
	padding: 2px 3px;
	min-width: 150px;
}
@media print {
	html, body { width: 100%; margin: 0; padding: 0; overflow: visible; }
	@page :footer { display: none; }
	@page :header { display: none; }
	.noPrint { display: none !important; }
	a[href]:after { content: none !important; }
	.ot-list-print-area { width: 100% !important; max-width: 100% !important; }
	.ot-list-header-wrap .tdbrd1,
	.ot-list-table-scroll { overflow: visible !important; page-break-inside: avoid; border: 1px solid #ada9a9 !important; }
	.ot-list-main-table {
		min-width: 0 !important;
		width: 100% !important;
		table-layout: fixed;
		border-collapse: collapse !important;
		border-spacing: 0 !important;
		border: 1px solid #ada9a9 !important;
	}
	.ot-list-main-table col.col-print { width: 0 !important; }
	.ot-list-main-table thead th.ot-list-th-print,
	.ot-list-main-table td.ot-list-td-print { display: none !important; width: 0 !important; padding: 0 !important; border: none !important; }
	.ot-list-main-table thead th,
	.ot-list-main-table tbody td {
		border: 1px solid #ada9a9 !important;
		font-size: 8px !important;
		padding: 2px 3px !important;
		box-sizing: border-box;
		overflow: visible !important;
		-webkit-print-color-adjust: exact;
		print-color-adjust: exact;
	}
	.ot-list-main-table thead th {
		background: #e9ecef !important;
	}
	.ot-list-main-table .style25,
	.ot-list-main-table .style26 { font-size: 8px !important; line-height: 1.25 !important; }
	html.print-portrait .ot-list-main-table .style25,
	html.print-portrait .ot-list-main-table .style26 { font-size: 6.5px !important; }
	html.print-landscape .ot-list-main-table col.col-srno { width: 3%; }
	html.print-landscape .ot-list-main-table col.col-name { width: 12%; }
	html.print-landscape .ot-list-main-table col.col-eye { width: 3%; }
	html.print-landscape .ot-list-main-table col.col-iolname { width: 9%; }
	html.print-landscape .ot-list-main-table col.col-ioltype { width: 7%; }
	html.print-landscape .ot-list-main-table col.col-iolpower { width: 4%; }
	html.print-landscape .ot-list-main-table col.col-cyl { width: 3%; }
	html.print-landscape .ot-list-main-table col.col-category { width: 6%; }
	html.print-landscape .ot-list-main-table col.col-package { width: 5%; }
	html.print-landscape .ot-list-main-table col.col-ga { width: 3%; }
	html.print-landscape .ot-list-main-table col.col-advice { width: 14%; }
	html.print-landscape .ot-list-main-table col.col-otnotes { width: 6%; }
	html.print-landscape .ot-list-main-table col.col-si { width: 25%; }
}
</style>
<style id="print-page-style"></style>
</head>

<body>
<div class="ot-list-print-area">
<table width="100%" border="0" cellspacing="0" cellpadding="0" class="ot-list-header-wrap">
  <tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0" class="tdbrd1">
      <tr>
       
        <td colspan="2" align="left" valign="top" class="tdbrd1"><table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="64%" class="tophdfnt"><div align="center"><strong>Sanjeevan Hospital</strong> </div></td>
            </tr>
            <tr>
              <td class="addrfont"><div align="center">V.M.V Road, Rathi Nagar, Amravati | 0721-2664880 | Mob : 9370109647 </div></td>
            </tr>
        </table></td>
        
      </tr>
      
    </table></td>
  </tr>
</table>

<table width="100%" border="0" cellspacing="2" cellpadding="2" class="ot-list-title-wrap">
<tr class="noPrint">
            <td>
              <div class="print-layout-bar noPrint">
                <span><strong>Page layout:</strong></span>
                <label><input type="radio" name="printLayout" value="portrait"> Portrait</label>
                <label><input type="radio" name="printLayout" value="landscape" checked> Landscape</label>
                <button type="button" onclick="printOtList();" class="noPrint">Print</button>
              </div>
            </td>
  </tr>
  <tr>
    <td align="center" valign="top" class="tophdfnt">
      @if($isMainOnly)
        OT SCHEDULE LIST [ DATED : {{date("d/m/Y", strtotime(str_replace('-', '/',$ScheduleDate)))}} ]
      @elseif($isOtherOnly)
        OT OTHER SCHEDULE LIST [ DATED : {{date("d/m/Y", strtotime(str_replace('-', '/',$ScheduleDate)))}} ]
      @else
        OT LIST [ DATED : {{date("d/m/Y", strtotime(str_replace('-', '/',$ScheduleDate)))}} ]
      @endif
    </td>
  </tr>
</table>
<div class="ot-list-table-box">
<div class="ot-list-table-scroll">
<table class="tdbrd1 ot-list-main-table" cellspacing="0" cellpadding="0">
  <colgroup>
    <col class="col-srno">
    <col class="col-name">
    <col class="col-eye">
    <col class="col-iolname">
    <col class="col-ioltype">
    <col class="col-iolpower">
    <col class="col-cyl">
    <col class="col-category">
    <col class="col-package">
    <col class="col-ga">
    <col class="col-advice">
    <col class="col-otnotes">
    <col class="col-si">
    <col class="col-print noPrint">
  </colgroup>
  <thead>
  <tr>
    <th>Sr.No</th>
    <th class="ot-list-th-left">Name</th>
    <th>Eye</th>
    <th class="ot-list-th-wrap">IOL Name</th>
    <th class="ot-list-th-wrap">IOL Type</th>
    <th class="ot-list-th-wrap">IOL Power</th>
    <th>Cyl</th>
    <th>Category</th>
    <th>Package</th>
    <th>GA</th>
    <th class="ot-list-th-left">Advice</th>
    <th class="ot-list-th-wrap">OT Notes</th>
    <th class="ot-list-th-left ot-list-th-wrap">Special instruction</th>
    <th class="ot-list-th-print noPrint">Print documents</th>
  </tr>
  </thead>
  <tbody>
  @php $rowNo = 0; @endphp
  @if(!$isOtherOnly)
    @foreach($data as $result)
      @php $rowNo++; @endphp
      <tr>
        <td class="ot-list-td-center"><span class="style25">{{ $rowNo }}</span></td>
        <td class="ot-list-td-name"><span class="style25"><a href="/{{ projectUrl() }}OtScheduled?ot_scheduled_id={{ (int) $result->id }}&roll=1">{{ $result->PatientName }}</a> - {{ $result->MrdNo }} / {{ $result->id }}@if(trim((string) ($result->Surgeon ?? '')) !== '') ({{ trim($result->Surgeon) }})@endif</span></td>
        <td class="ot-list-td-center"><span class="style26">{{ $result->Eye }}</span></td>
        <td class="ot-list-td-center"><span class="style26">{{ $result->IolName }}</span></td>
        <td class="ot-list-td-center"><span class="style26">{{ $result->IolType }}</span></td>
        <td class="ot-list-td-center"><span class="style26">{{ $result->IolPower }}</span></td>
        <td class="ot-list-td-center"><span class="style26">{{ $result->Cyl }}</span></td>
        <td class="ot-list-td-center"><span class="style26">{{ $result->Category }}</span></td>
        <td class="ot-list-td-center"><span class="style26">{{ $result->Package }}</span></td>
        <td class="ot-list-td-center"><span class="style26">{{ $result->Ga }}</span></td>
        <td class="ot-list-col-text"><span class="style25">{{ $result->Advice }}</span></td>
        <td class="ot-list-td-center"><span class="style26">-</span></td>
        <td class="ot-list-col-si"><span class="style25">{{ $result->SpecialInstruction ?? '' }}</span></td>
        <td class="ot-list-td-print noPrint">
          <div class="ot-list-doc-grid">
            @foreach($docPrintButtons as $docFile)
              @if($docFile['slug'] === 'cataractconsent')
            <button type="button" class="action-btn {{ $docFile['class'] }}" onclick="openPrintDoc('cataractconsent', {{ (int) $result->id }})" title="CC1">CC1</button>
              @else
            <button type="button" class="action-btn {{ $docFile['class'] }}" onclick="openPrintDoc('{{ $docFile['slug'] }}', {{ (int) $result->id }})" title="{{ $docFile['label'] }}">{{ $docFile['label'] }}</button>
              @endif
            @endforeach
            <button type="button" class="action-btn doc-btn-pc" onclick="openPrintDoc('cataractconsent2', {{ (int) $result->id }})" title="CC2">CC2</button>
            <button type="button" class="action-btn doc-btn-sp" onclick="otListSurgicalPres({{ (int) $result->id }}, false)" title="Surgical Prescription">SP</button>
            <a class="action-btn doc-btn-otnotes" href="/{{ projectUrl() }}addOtNotes?ot_scheduled_id={{ (int) $result->id }}" title="OT Notes">OT</a>
          </div>
        </td>
      </tr>
    @endforeach
  @endif
  @if(!$isMainOnly)
    @foreach($data2 as $result2)
      @php $rowNo++; @endphp
      @php
        $printTpl = trim((string) ($result2->PrintTemplate ?? ''));
        if ($printTpl === '') {
          $printTpl = 'ptyrygieum';
        }
        $otNotesText = trim((string) ($result2->OperationPlanned ?? ''));
        if ($otNotesText === '') {
          $otNotesText = trim((string) ($result2->Diagnosis ?? ''));
        }
        if ($otNotesText === '') {
          $otNotesText = '-';
        }
      @endphp
      <tr>
        <td class="ot-list-td-center"><span class="style25">{{ $rowNo }}</span></td>
        <td class="ot-list-td-name"><span class="style25"><a href="/{{ projectUrl() }}OtScheduled?ot_scheduled_id={{ (int) $result2->id }}&roll=2">{{ $result2->PatientName }}</a> - {{ $result2->MrdNo }} / {{ $result2->id }}@if(trim((string) ($result2->Surgeon ?? '')) !== '') ({{ trim($result2->Surgeon) }})@endif</span></td>
        <td class="ot-list-td-center"><span class="style26">{{ $result2->Eye }}</span></td>
        <td class="ot-list-td-center"><span class="style26"></span></td>
        <td class="ot-list-td-center"><span class="style26"></span></td>
        <td class="ot-list-td-center"><span class="style26"></span></td>
        <td class="ot-list-td-center"><span class="style26"></span></td>
        <td class="ot-list-td-center"><span class="style26">{{ $result2->Category }}</span></td>
        <td class="ot-list-td-center"><span class="style26">{{ $result2->Package }}</span></td>
        <td class="ot-list-td-center"><span class="style26">{{ $result2->Ga }}</span></td>
        <td class="ot-list-col-text"><span class="style25">{{ $result2->Advice }}</span></td>
        <td class="ot-list-td-center"><span class="style26">{{ $otNotesText }}</span></td>
        <td class="ot-list-col-si"><span class="style25">{{ $result2->SpecialInstruction ?? '' }}</span></td>
        <td class="ot-list-td-print noPrint">
          <div class="ot-list-doc-grid">
            @foreach($docPrintButtons as $docFile)
            <button type="button" class="action-btn {{ $docFile['class'] }}" onclick="openPrintDoc('{{ $docFile['slug'] }}', {{ (int) $result2->id }})" title="{{ $docFile['label'] }}">{{ $docFile['label'] }}</button>
            @endforeach
            <button type="button" class="action-btn doc-btn-pc" onclick="openPrintDoc('{{ $printTpl }}', {{ (int) $result2->id }})" title="PC">PC</button>
            <button type="button" class="action-btn doc-btn-sp" onclick="otListSurgicalPres({{ (int) $result2->id }}, true)" title="Surgical Prescription">SP</button>
            <a class="action-btn doc-btn-otnotes" href="/{{ projectUrl() }}addOtNotesOther?ot_scheduled_id={{ (int) $result2->id }}" title="OT Notes">OT</a>
          </div>
        </td>
      </tr>
    @endforeach
  @endif
  @if($rowNo === 0)
    <tr><td colspan="14" class="ot-list-empty">No OT schedule records found for this date.</td></tr>
  @endif
  </tbody>
</table>
</div>
</div>

<input type="hidden" id="id" value="">
<input type="hidden" id="id2" value="">

@include('ipd/incsurgicalprescmodal')
@include('ipd/incsurgicalprescmodal2')

<script src="{{ url('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ url('assets/libs/popper/popper.js') }}"></script>
<script src="{{ url('assets/js/bootstrap.js') }}"></script>
<script>
function printOtList() {
    var layout = document.querySelector('input[name="printLayout"]:checked');
    var orientation = layout ? layout.value : 'landscape';
    var margins = orientation === 'landscape'
        ? 'margin: 8mm 6mm;'
        : 'margin: 5mm 4mm;';
    var styleEl = document.getElementById('print-page-style');

    document.documentElement.className = orientation === 'landscape' ? 'print-landscape' : 'print-portrait';
    styleEl.textContent = '@media print { @page { size: A4 ' + orientation + '; ' + margins + ' } }';
    window.print();
}

function openPrintDoc(templateSlug, otId) {
    if (otId == null || otId === '') {
        return;
    }
    setTimeout(function() {
        window.open(
            '/{{projectUrl()}}printOtDocument/' + encodeURIComponent(otId) + '/' + encodeURIComponent(templateSlug),
            'popUpWindowOtPrint_' + otId,
            'height=1000,width=900,left=0,top=0,resizable=yes,scrollbars=yes,toolbar=no,menubar=no,location=no,directories=no,status=no'
        );
    }, 1);
}

function otListInitSurgicalPresModal(containerSelector, procIdSelector, totalSelector, totAmtSelector) {
    $(procIdSelector).val('');
    $(totAmtSelector).val('');
    $(totalSelector).html('0');
}

function saveSurgicalPres() {
    var procId = $('#ProcId').val();
    var id = $('#id').val();
    if (!id) {
        alert('Please select OT schedule');
        return;
    }
    if (!procId || procId === '0') {
        alert('Please select at least one medicine');
        return;
    }
    $.ajax({
        url: "{{ url('saveSurgicalPres') }}",
        method: "POST",
        data: {
            _token: '{{ csrf_token() }}',
            ProcId: procId,
            id: id
        },
        success: function() {
            printSurgicalPres();
        }
    });
}

function printSurgicalPres() {
    var id = $('#id').val();
    if (!id) {
        alert('Please select OT schedule');
        return;
    }
    setTimeout(function() {
        window.open(
            '/{{ projectUrl() }}printSurgicalPres/' + id,
            'popUpWindow4',
            'height=1000,width=800,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
        );
    }, 1);
}

function saveSurgicalPres2() {
    var procId = $('#ProcId2').val();
    var id = $('#id2').val();
    if (!id) {
        alert('Please select OT schedule');
        return;
    }
    if (!procId || procId === '0') {
        alert('Please select at least one medicine');
        return;
    }
    $.ajax({
        url: "{{ url('saveSurgicalPres2') }}",
        method: "POST",
        data: {
            _token: '{{ csrf_token() }}',
            ProcId: procId,
            id: id
        },
        success: function() {
            printSurgicalPres2();
        }
    });
}

function printSurgicalPres2() {
    var id = $('#id2').val();
    if (!id) {
        alert('Please select OT schedule');
        return;
    }
    setTimeout(function() {
        window.open(
            '/{{ projectUrl() }}printSurgicalPres2/' + id,
            'popUpWindow42',
            'height=1000,width=800,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
        );
    }, 1);
}

function otListSurgicalPres(otId, isOther) {
    if (otId == null || otId === '') {
        return;
    }
    if (isOther) {
        $('#id2').val(otId);
        $.ajax({
            url: "{{ url('surgicalPrescLists2') }}",
            method: "POST",
            data: { _token: '{{ csrf_token() }}' },
            success: function(data) {
                $('#surgicalpresccustresult2').html(data);
                otListInitSurgicalPresModal('#surgicalpresccustresult2', '#ProcId2', '#TotalAmount2', '#TotAmt2');
                $('#modal-report-surgical2').modal('show');
            }
        });
        return;
    }
    $('#id').val(otId);
    $.ajax({
        url: "{{ url('surgicalPrescLists') }}",
        method: "POST",
        data: { _token: '{{ csrf_token() }}' },
        success: function(data) {
            $('#surgicalpresccustresult').html(data);
            otListInitSurgicalPresModal('#surgicalpresccustresult', '#ProcId', '#TotalAmount', '#TotAmt');
            $('#modal-report-surgical').modal('show');
        }
    });
}

</script>

</body>
</html>
