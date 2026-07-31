{{-- Same layout and fonts as opd-details-print.blade.php --}}
@include('ipd.partials.opd-print-font-styles')
<style type="text/css">
.ot-print-letterhead {
	width: 100%;
	max-width: 100%;
	box-sizing: border-box;
	margin: 0 0 14px 0;
	padding: 0;
	border: 0;
	font-family: Poppins, sans-serif;
	font-size: 11px;
	line-height: normal;
	color: #4C4C4C;
}
.ot-doc-form-title {
	margin: 10px 0 8px 0;
	padding: 0;
	text-align: center;
	text-decoration: underline;
}
.ot-letterhead-bottom-rule {
	display: block;
	width: 100%;
	max-width: 100%;
	height: 0;
	margin: 0;
	padding: 0;
	border: 0;
	border-top: 1px solid #ada9a9;
	clear: both;
	box-sizing: border-box;
	-webkit-print-color-adjust: exact;
	print-color-adjust: exact;
}
.ot-print-letterhead table.ot-header-grid {
	width: 100% !important;
	max-width: none !important;
	border-collapse: collapse;
	margin-bottom: 0 !important;
	border: 1px solid #ada9a9;
	border-bottom: none;
	box-sizing: border-box;
}
.ot-print-letterhead .ot-header-grid td,
.ot-print-letterhead .ot-header-grid th {
	border: none !important;
	padding: 1px 2px !important;
	vertical-align: middle;
}
.ot-print-letterhead .ot-header-grid td.tdbrd1 {
	border: 1px solid #ada9a9 !important;
}
.ot-print-letterhead .ot-header-grid td.ot-logo-cell {
	text-align: center !important;
	vertical-align: middle !important;
	padding: 8px 8px !important;
}
.ot-print-letterhead .ot-header-grid td.ot-logo-cell .ot-logo-holder {
	display: inline-block;
	text-align: center;
	line-height: 0;
	vertical-align: middle;
}
.ot-print-letterhead .ot-header-grid td.ot-logo-cell img {
	display: block;
	margin: 0 auto;
	max-width: 100%;
	height: auto;
	vertical-align: middle;
	-webkit-print-color-adjust: exact;
	print-color-adjust: exact;
}
.ot-print-letterhead .ot-header-grid td.ot-nabh-cell {
	text-align: center !important;
	vertical-align: middle !important;
	padding: 8px 8px !important;
}
.ot-print-letterhead .ot-header-grid .ot-nabh-stack {
	display: inline-block;
	text-align: center;
	max-width: 100%;
	vertical-align: middle;
}
.ot-print-letterhead .ot-header-grid .ot-nabh-img {
	display: block;
	margin: 0 auto 4px auto;
	width: 80%;
	max-width: 80%;
	height: auto;
	-webkit-print-color-adjust: exact;
	print-color-adjust: exact;
}
.ot-print-letterhead .ot-header-grid .ot-nabh-stack .txtnabhlogo {
	text-align: center !important;
	margin: 0;
	padding: 0;
	line-height: 1.08;
}
.ot-patient-strip {
	width: 100%;
	margin: 0;
	padding: 0;
	box-sizing: border-box;
}
.ot-patient-strip .ot-patient-strip-grid {
	table-layout: fixed;
	width: 100%;
	border-collapse: collapse;
}
.ot-patient-strip .ot-patient-strip-grid td {
	box-sizing: border-box;
}
.ot-patient-strip .tblborder td {
	text-align: left;
}
.ot-patient-strip .tdbrd {
	color: #8a8a8a;
	font-family: "Poppins Light", Poppins, sans-serif;
	font-weight: normal;
}
.ot-patient-strip .txtallheading,
.ot-patient-strip .txtallvalues {
	color: #000000;
	font-family: "Poppins Medium", "Poppins", Poppins, sans-serif;
	font-weight: 600;
}
.ot-print-letterhead .ot-header-grid td.tophdfnt,
.ot-print-letterhead .ot-header-grid td.addrfont {
	line-height: 1.1 !important;
	padding: 1px 4px !important;
}
.ot-print-letterhead .ot-header-grid td.tophdfnt div,
.ot-print-letterhead .ot-header-grid td.addrfont div {
	margin: 0;
	padding: 0;
	line-height: inherit;
}
.ot-print-letterhead .ot-header-grid table.ot-dr-block {
	width: 100%;
	border-collapse: collapse;
}
.ot-print-letterhead .ot-header-grid table.ot-dr-block td {
	text-align: center;
	vertical-align: middle;
	padding: 1px 4px !important;
	line-height: 1.08 !important;
}
@media print {
	@page { size: auto; margin: 0.1in 0.58in 0.1in 0.58in; }
	.ot-patient-strip .ot-patient-strip-grid {
		table-layout: fixed !important;
		width: 100% !important;
	}
	.ot-patient-strip .tblborder td {
		text-align: left !important;
	}
	.ot-patient-strip .tdbrd {
		color: #8a8a8a !important;
		font-family: "Poppins Light", Poppins, sans-serif !important;
		font-weight: normal !important;
	}
	.ot-patient-strip .txtallheading,
	.ot-patient-strip .txtallvalues {
		color: #000000 !important;
		font-family: "Poppins Medium", "Poppins", Poppins, sans-serif !important;
		font-weight: 600 !important;
	}
	a[href]:after { content: none !important; }
}
</style>
<div class="ot-print-letterhead">
<table width="100%" border="0" cellspacing="0" cellpadding="0" style="width:100%;">
  <tr>
    <td align="left" valign="top" style="border:none;padding:0;">
      <table width="100%" border="0" cellspacing="0" cellpadding="0" class="tdbrd1 ot-header-grid">
      <tr>
        <td width="13%" rowspan="2" align="center" valign="middle" class="tdbrd1 ot-logo-cell"><span class="ot-logo-holder"><img src="{{ url('VLOGO2.jpg') }}" width="75" height="86" alt="Sanjeevan Hospital" /></span></td>
        <td colspan="2" align="left" valign="top" class="tdbrd1"><table width="99%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="64%" class="tophdfnt"><div align="center">Sanjeevan Hospital </div></td>
          </tr>
          <tr>
            <td class="addrfont"><div align="center">V.M.V Road, Rathi Nagar, Amravati | 0721-2664880 | Mob : 9370109617 </div></td>
          </tr>
        </table></td>
        <td width="17%" rowspan="2" align="center" valign="middle" class="tdbrd1 ot-nabh-cell">
          <div class="ot-nabh-stack">
            <img src="{{ url('nabhlogo2.png') }}" alt="NABH" class="ot-nabh-img" />
            <div class="txtnabhlogo">NABH &amp; ISO CERTIFIED</div>
            <div class="txtnabhlogo">EYE HOSPITAL</div>
          </div>
        </td>
      </tr>
      <tr>
        <td width="36%" align="center" valign="middle" class="tdbrd1"><table class="ot-dr-block" width="100%" border="0" cellspacing="0" cellpadding="2">
          <tr>
            <td class="txtdrname"><strong>Dr. Neeta Vyawahare</strong></td>
          </tr>
          <tr>
            <td class="txtdegree">MBBS, DO (Opthal)</td>
          </tr>
          <tr>
            <td class="txtdegree">Regd. No. 070595</td>
          </tr>
        </table></td>
        <td width="34%" align="center" valign="middle" class="tdbrd1"><table class="ot-dr-block" width="100%" border="0" cellspacing="0" cellpadding="2">
          <tr>
            <td class="txtdrname"><strong>Dr. Pravin Vyawahare</strong></td>
          </tr>
          <tr>
            <td class="txtdegree">MBBS, MS (Opthal)</td>
          </tr>
          <tr>
            <td class="txtdegree">Regd. No. 65374</td>
          </tr>
        </table></td>
        </tr>
    </table>
    </td>
  </tr>
</table>
@if(!empty($letterheadFormTitle))
<div align="center" class="txtallheading ot-doc-form-title"><strong>{!! nl2br(e($letterheadFormTitle)) !!}</strong></div>
@endif

<div class="ot-patient-strip">
 <table width="100%" border="0" cellpadding="4" cellspacing="0" class="tblborder ot-patient-strip-grid">
    <colgroup>
      <col style="width:14%" />
      <col style="width:40%" />
      <col style="width:11.5%" />
      <col style="width:11.5%" />
      <col style="width:8%" />
      <col style="width:15%" />
    </colgroup>
    <tr>
      <td align="left" valign="middle" class="tdbrd">Name/Age/Gender</td>
      <td align="left" valign="middle" class="txtallheading">{{ strtoupper($patientName) }} / {{ $age }} / {{ $gender }}</td>
      <td align="left" valign="middle" class="tdbrd">MRD No</td>
      <td align="left" valign="middle" class="txtallheading">{{ e($mrdNo) }}</td>
      <td align="left" valign="middle" class="tdbrd">DOA</td>
      <td align="left" valign="middle" class="txtallvalues">{{ e($displayDate) }}</td>
    </tr>
    <tr>
      <td align="left" valign="middle" class="tdbrd">Address</td>
      <td align="left" valign="middle" class="txtallvalues">{{ strtoupper($address) }}</td>
      <td align="left" valign="middle" class="tdbrd">Mobile</td>
      <td align="left" valign="middle" class="txtallvalues">{{ e($phone) }}</td>
      <td align="left" valign="middle" class="tdbrd">UHID No</td>
      <td align="left" valign="middle" class="txtallheading">{{ !empty($uhid) ? e($uhid) : '—' }}</td>
    </tr>
  </table>
</div>

<div class="ot-letterhead-bottom-rule" aria-hidden="true"></div>
</div>
