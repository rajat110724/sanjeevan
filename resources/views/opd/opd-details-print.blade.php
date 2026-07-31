<!DOCTYPE>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<link rel="stylesheet" href="{{url('assets/fonts/feather.css')}}">
<link rel="stylesheet" href="{{url('assets/fonts/ionicons.css')}}">
<title>Sanjeevan Hospital</title>
<style type="text/css">
body {
	margin-left: 20px;
	margin-top: 5px;
	margin-right: 5px;
	margin-bottom: 2px;
}
</style>
<style>
.tblborder {
  border: 1px solid #ada9a9;
  border-collapse: collapse;
}
.alltextfont {
	font-family: Poppins;
	font-size: 11px;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	
	color: #4C4C4C;
}
.smalltextfont {
	font-family: Poppins;
	font-size: 9px;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	
	color: #000000;
}
.addrfont {
	font-family: "Poppins Light";
	font-size: 9pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	
	color: #000000;
}
.tophdfnt {
	font-family: "Poppins Medium";
	font-size: 14pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;

	color: #000000;
	letter-spacing: 0.3mm;
}
 .thbrd{
  border: 1px solid #ada9a9;
  border-collapse: collapse;
}

 .tdbrd{
	border: 1px solid #ada9a9;
	border-collapse: collapse;
	font-family: "Poppins Medium";
	font-size: 8pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	color: #424242;
	word-spacing: normal;
	letter-spacing: 0.2mm;
}
.txtfundus{
	
	border-collapse: collapse;
	font-family: "Poppins Medium";
	font-size: 8pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	color: #4C4C4C;
	word-spacing: normal;
	letter-spacing: 0.2mm;
}
.txtallvalues{
	border: 1px solid #ada9a9;
	border-collapse: collapse;
	font-family: "Poppins Light";
	font-size: 8pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	color: #424242;
	word-spacing: normal;
	
}
.txtdegree{
	
	border-collapse: collapse;
	font-family: "Poppins Light";
	font-size: 8pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	color: #424242;
	word-spacing: normal;
	
}
.txtallheading {
	font-family: "Poppins SemiBold";
	font-size: 9pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	
	color: #000000;
	
}
.txtdrname {
	font-family: "Poppins Light";
	font-size: 9pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	
	color: #000000;
	
}
.txtnabhlogo {
	font-family: "Poppins Medium";
	font-size: 7pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	letter-spacing: 0.2mm
	color: #000000;
	letter-spacing: 0.3mm;
}
.tdbrd1 {border: 1px solid #ada9a9;
  border-collapse: collapse;
  font-family: Poppins;
	font-size: 11px;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	
	color: #4C4C4C;
}
.style1 {
	border: 1px solid #ada9a9;
	border-collapse: collapse;
	font-family: Poppins;
	font-size: 11px;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	color: #4C4C4C;
	letter-spacing: 0.2mm;
}
.style3 {font-size: 10}
.singleline {
	border-left-width: 1px;
	border-left-style: solid;
	border-left-color: #ada9a9;
}

@media  print {
        @page  {
            margin-top: 10px;
            margin-left: 50px;
            margin-right: 0px;
            margin-bottom: 0px;
        }

        @page  :footer {
            display: none
        }

        .noPrint {
            display: none;
        }

        @page  :header {
            display: none
        }
    }

    @media  print {
        a[href]:after {
            content: none !important;
        }
    }
    .txtallvalues1 {border: 1px solid #ada9a9;
	border-collapse: collapse;
	font-family: "Poppins Light";
	font-size: 8pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	color: #424242;
	word-spacing: normal;
}

.ocexamfont{
  font-size: 9pt;
  font-family: "Poppins semibold", Poppins, sans-serif;
  color: #404040;
}
.ocexam-inner-table .ocexamfont{
  font-size: 9pt;
  font-family: "Poppins semibold", Poppins, sans-serif;
  color: #404040;
}
</style>
</head>
<script>
    window.print();
    window.onafterprint = window.close;
    </script>
<body>
@php
use App\Http\Controllers\ConsultantController;
use App\Http\Controllers\OptoController;
@endphp
<?php //exit();?>
<table width="750" border="0" cellspacing="1" cellpadding="1" >
<tr class="noPrint">
            <td style="float:right;"><button align="center" style="text-align:center;font-size: 18px;width: 100px;"
                    onclick="window.print();" class="noPrint">Print</button>            </td>
        </tr>
  <tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0" class="tdbrd1">
      <tr>
        <td width="13%" rowspan="2" align="center" valign="middle" class="tdbrd1"><img src="{{url('VLOGO2.jpg')}}" width="75" height="86" /></td>
        <td colspan="2" align="left" valign="top" class="tdbrd1"><table width="99%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="64%" class="tophdfnt"><div align="center">Sanjeevan Hospital </div></td>
          </tr>
          <tr>
            <td class="addrfont"><div align="center">V.M.V Road, Rathi Nagar, Amravati | 0721-2664880 | Mob : 9370109617 </div></td>
          </tr>
        </table></td>
        <td width="17%" rowspan="2" align="center" valign="middle" class="tdbrd1"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="15%" align="center" valign="middle"><img src="{{url('nabhlogo2.png')}}" style="width:80%;" /></td>
          </tr>
          <tr>
            <td align="center" valign="top" class="txtnabhlogo">NABH &amp; ISO CERTIFIED </td>
          </tr>
          <tr>
            <td align="center" valign="top" class="txtnabhlogo">EYE HOSPITAL </td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td width="36%" align="left" valign="top"><table width="90%" border="0" cellspacing="1" cellpadding="1">
          <tr>
            <td align="center" valign="middle" class="txtdrname"><strong>Dr. Neeta Vyawahare</strong></td>
          </tr>
          <tr>
            <td align="center" valign="top" class="txtdegree">MBBS, DO (Opthal) </td>
          </tr>
          <tr>
            <td align="center" valign="top" class="txtdegree">Regd. No. 070595</td>
          </tr>
        </table></td>
        <td width="34%" align="center" valign="top"><table width="80%" border="0" cellspacing="1" cellpadding="1">
          <tr>
            <td align="center" valign="middle" class="txtdrname"><strong>Dr. Pravin Vyawahare</strong> </td>
          </tr>
          <tr>
            <td align="center" valign="top" class="txtdegree">MBBS, MS (Opthal)</td>
          </tr>
          <tr>
            <td align="center" valign="top" class="txtdegree"> Regd. No. 65374</td>
          </tr>
        </table></td>
        </tr>
    </table></td>
  </tr>
  <tr>
  <tr>
  	<td align="center" valign="top" class="txtallheading"><strong>
		Medical Report</strong>	</td>
  </tr>
    <td align="left" valign="top"><table width="100%" border="0" cellpadding="4" cellspacing="0" class="tblborder">
      <tr style="border:1px; color:#333333">
        <td width="21%" align="left" valign="middle" class="tdbrd">Name/Age/Gender</td>
        <td width="39%" align="left" valign="middle" class="txtallheading">{{strtoupper($pt_data['items']['PatientName'])}} / {{$queue_data['items']['Age']}} /
        {{$pt_data['items']['Gender']}} </td>
        <td width="10%" align="left" valign="middle" class="tdbrd">MRD No</td>
        <td width="10%" align="center" valign="middle" class="txtallheading">{{$pt_data['items']['MrdNo']}}</td>
        <td width="7%" align="center" valign="middle" class="tdbrd">Date</td>
        <td width="13%" align="center" valign="middle" class="txtallvalues">{{date("d/m/Y", strtotime(str_replace('-', '/',$opto_data['items']['VisitDate'])))}}</td>
      </tr>
      <tr>
        <td align="left" valign="middle" class="tdbrd">Address</td>
        <td colspan="2" align="left" valign="middle" class="txtallvalues">{{strtoupper($pt_data['items']['Address'])}}</td>
        <td colspan="2" align="center" valign="middle" class="tdbrd">Mobile </td>
        <td align="center" valign="middle" class="txtallvalues">{{$pt_data['items']['Phone']}}
          <?php if($pt_data['items']['Phone2']!=''){?>
            <br>{{$pt_data['items']['Phone2']}}
                <?php } ?>
        </td>
      </tr>
    </table></td>
  </tr>
  
  @php
    $complaintLines = array_values(array_filter([
        trim(($opto_data['items']['Complaint1'] ?? '') . ' ' . ($opto_data['items']['CompDays1'] ?? '') . ' ' . ($opto_data['items']['CompEyes1'] ?? '')),
        trim(($opto_data['items']['Complaint2'] ?? '') . ' ' . ($opto_data['items']['CompDays2'] ?? '') . ' ' . ($opto_data['items']['CompEyes2'] ?? '')),
        trim(($opto_data['items']['Complaint3'] ?? '') . ' ' . ($opto_data['items']['CompDays3'] ?? '') . ' ' . ($opto_data['items']['CompEyes3'] ?? '')),
    ]));
    $pastHistory = trim($opto_data['items']['PastHistory'] ?? '');
    $medHistoryLines = [];
    if ($opto_data['items']['ChkDm'] == 'DM') {
        $medHistoryLines[] = trim('DM from ' . ($opto_data['items']['DmFrom'] ?? '') . ' ' . ($opto_data['items']['DmPeriod'] ?? ''));
    }
    if ($opto_data['items']['ChkHt'] == 'HT') {
        $medHistoryLines[] = trim('HT from ' . ($opto_data['items']['HtFrom'] ?? '') . ' ' . ($opto_data['items']['HtPeriod'] ?? ''));
    }
    if ($opto_data['items']['ChkCad'] == 'C.A.D') {
        $medHistoryLines[] = trim('C.A.D from ' . ($opto_data['items']['CadFrom'] ?? '') . ' ' . ($opto_data['items']['CadPeriod'] ?? ''));
    }
    if ($opto_data['items']['ChkProst'] == 'Prost.') {
        $medHistoryLines[] = trim('Prost. from ' . ($opto_data['items']['ProstFrom'] ?? '') . ' ' . ($opto_data['items']['ProstPeriod'] ?? ''));
    }
    if ($opto_data['items']['ChkCopd'] == 'COPD') {
        $medHistoryLines[] = trim('COPD from ' . ($opto_data['items']['CopdFrom'] ?? '') . ' ' . ($opto_data['items']['CopdPeriod'] ?? ''));
    }
    if ($opto_data['items']['ChkOther'] == 'Other') {
        $medHistoryLines[] = trim('Other - from ' . ($opto_data['items']['OtherFrom'] ?? '') . ' ' . ($opto_data['items']['OtherPeriod'] ?? ''));
    }
    $medHistoryLines = array_values(array_filter($medHistoryLines));
  @endphp
  @if(!empty($complaintLines))
  <tr>
    <td align="left" valign="top" ><table width="100%" border="0" cellspacing="0" cellpadding="4" class="tdbrd1">
      <tr>
        <td width="21%" class="tdbrd" >Complaints</td>
        <td width="79%" class="txtallvalues" style="font-size: 9pt;font-family: 'Poppins semibold';">{!! implode('<br>', $complaintLines) !!}</td>
      </tr>
    </table></td>
  </tr>
  @endif

  @if($pastHistory !== '' || !empty($medHistoryLines))
  <tr>
    <td align="left" valign="top" ><table width="100%" border="0" cellspacing="0" cellpadding="4" class="tdbrd1">
      @if($pastHistory !== '')
      <tr>
        <td width="21%" align="left" valign="top" class="tdbrd">Ocular History</td>
        <td width="79%" align="left" valign="top" class="txtallvalues">{{ $pastHistory }}</td>
      </tr>
      @endif
      @if(!empty($medHistoryLines))
      <tr>
        <td align="left" valign="top" class="tdbrd">Medical &amp; Other History</td>
        <td align="left" valign="top" class="txtallvalues">{!! implode('<br>', $medHistoryLines) !!}</td>
      </tr>
      @endif
    </table></td>
  </tr>
  @endif

  <tr>
  <tr>
  <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td width="50%" align="left" valign="top" class="txtallheading"><strong>Visual Acuity </strong></td>
      <td width="12%" align="left" valign="top" class="txtallheading"><strong>Old Glasses</strong></td>
      <td width="13%" align="left" valign="middle" class="txtnabhlogo"> RE</td>
      <td width="25%" align="center" valign="middle" class="txtnabhlogo">LE</td>
    </tr>
  </table></td>
  </tr>
    <td align="left" valign="top" ><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="left" valign="top"><table width="98%" border="0" cellspacing="0" cellpadding="4" class="tdbrd1">
          <tr>
            <td colspan="4" align="center" valign="top" >RE</td>
            <td colspan="4" align="center" valign="top"  class="tdbrd">LE</td>
            </tr>
            <tr>
            <td width="12%" align="center" valign="top" class="tdbrd">&nbsp;Unaid</td>
            <td width="12%" align="center" valign="top" class="tdbrd">&nbsp;{{$opto_data['items']['VaRe']}}</td>
            <td width="16%" align="center" valign="top" class="tdbrd"> PH </td>
            <td width="12%" align="center" valign="top" class="tdbrd" style="font-family: Poppins semibold;font-size: 9pt;">&nbsp;{{$opto_data['items']['VaPhRe']}}</td>
            <td width="12%" align="center" valign="top" class="tdbrd">Unaid</td>
            <td width="12%" align="center" valign="top" class="tdbrd">&nbsp;{{$opto_data['items']['VaLe']}}</td>
            <td width="12%" align="center" valign="top" class="tdbrd">&nbsp; PH </td>
            <td width="12%" align="center" valign="top" class="tdbrd" style="font-family: Poppins semibold;font-size: 9pt;">&nbsp;{{$opto_data['items']['VaPhLe']}}</td>
          </tr>
        </table></td>
        <td width="50%" align="right" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="4" class="tdbrd1">
          <tr>
            <td align="center" valign="top" class="txtallvalues">SPH</td>
            <td align="center" valign="top" class="txtallvalues">CYL</td>
            <td align="center" valign="top" class="txtallvalues">AXIS</td>
            <td align="center" valign="top" class="txtallvalues">ADD</td>
            <td align="center" valign="top" class="singleline" >SPH</td>
            <td align="center" valign="top" class="txtallvalues">CYL</td>
            <td align="center" valign="top" class="txtallvalues">AXIS</td>
            <td align="center" valign="top" class="txtallvalues">ADD</td>
          </tr>
          <tr>
          <td width="12%" align="center" valign="top" class="tdbrd">
                                    &nbsp;{{$opto_data['items']['PgSphRe']}}</td>
                                <td width="12%" align="center" valign="top" class="tdbrd">
                                    &nbsp;{{$opto_data['items']['PgCylRe']}}</td>
                                <td width="12%" align="center" valign="top" class="tdbrd">
                                    &nbsp;{{$opto_data['items']['PgAxisRe']}}</td>
                                <td width="12%" align="center" valign="top" class="tdbrd">
                                    &nbsp;{{$opto_data['items']['PgNearAddRe']}}</td>
                                <td width="12%" align="center" valign="top" class="tdbrd">
                                    &nbsp;{{$opto_data['items']['PgSphLe']}}</td>
                                <td width="12%" align="center" valign="top" class="tdbrd">
                                    &nbsp;{{$opto_data['items']['PgCylLe']}}</td>
                                <td width="12%" align="center" valign="top" class="tdbrd">
                                    &nbsp;{{$opto_data['items']['PgAxisLe']}}</td>
                                <td width="12%" align="center" valign="top" class="tdbrd">
                                    &nbsp;{{$opto_data['items']['PgNearAddLe']}}</td>
          </tr>
        </table></td>
        </tr>
    </table></td>
  
  </tr>
    

  <tr>
    <td align="left" valign="top" class="txtallheading"><div align="left">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td width="19%" class="txtallheading"><strong>Refraction &amp; Glasses</strong></td>
          <td width="33%" class="txtfundus"><div align="center"><strong>RE</strong></div></td>
          <td width="48%" class="txtfundus"><div align="center"><strong>LE</strong></div></td>
        </tr>
      </table>
    </div></td>
  </tr>
  <tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="2" cellpadding="0">
      <tr>
        <td width="50%" align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="3" class="tblborder">
          <tr>
            <td width="12%" align="center" valign="top" class="txtallvalues1" >SPH</td>
            <td width="12%" align="center" valign="top" class="txtallvalues1">CYL</td>
            <td width="12%" align="center" valign="top" class="txtallvalues1">AXIS</td>
            <td width="12%" align="center" valign="top" class="txtallvalues1">VISION</td>
            </tr>
            <tr>
          <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrSphRe']}}</td>
                                    <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrCylRe']}}</td>
                                    <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrAxisRe']}}</td>
                                    <td align="center" valign="top" class="tdbrd" style="font-family: Poppins semibold;font-size: 9pt;">{{$opto_data['items']['SrVaGlassRe']}}</td>
                                  
              </tr>
          <tr>
          <td colspan="3" align="center" valign="top" class="tdbrd">Pls Add {{$opto_data['items']['SrNearAddRe']}} </td>
            <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrNvRe']}}</td>
           
            </tr>
        </table></td>
        <td width="50%" align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="3" class="tblborder">
          <tr>
            <td width="12%" align="center" valign="top" class="txtallvalues1">SPH</td>
            <td width="12%" align="center" valign="top" class="txtallvalues1">CYL</td>
            <td width="12%" align="center" valign="top" class="txtallvalues1">AXIS</td>
            <td width="12%" align="center" valign="top" class="txtallvalues1">VISION</td>
          </tr>
          <tr>
          <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrSphLe']}}</td>
                                    <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrCylLe']}}</td>
                                    <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrAxisLe']}}</td>
                                    <td align="center" valign="top" class="tdbrd" style="font-family: Poppins semibold;font-size: 9pt;">{{$opto_data['items']['SrVaGlassLe']}}</td>
          </tr>
          <tr>
        
            <td colspan="3" align="center" valign="top" class="tdbrd">Pls Add {{$opto_data['items']['SrNearAddLe']}}  </td>
            <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrNvLe']}}</td>
            
          </tr>
        </table></td>
      </tr>
    </table></td>
  </tr>

 
  @if($opto_data['items']['PrintCrRef'] == 1)
  <tr>
    <td align="left" valign="top" ><table width="700" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="left" valign="top" class="txtallheading"><div align="left"> Prescription of Eye Glasses </div></td>
      </tr>
      <tr>
        <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="3" class="tblborder">
          <tr>
            <td width="12%" align="center" valign="top" class="txtallvalues" >SPH</td>
            <td width="12%" align="center" valign="top" class="txtallvalues">CYL</td>
            <td width="12%" align="center" valign="top" class="txtallvalues">AXIS</td>
            <td width="12%" align="center" valign="top" class="txtallvalues">VISION</td>
            <td width="12%" align="center" valign="top" class="txtallvalues">SPH</td>
            <td width="12%" align="center" valign="top" class="txtallvalues">CYL</td>
            <td width="12%" align="center" valign="top" class="txtallvalues">AXIS</td>
            <td width="12%" align="center" valign="top" class="txtallvalues">VISION</td>
          </tr>
          <tr>
          <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['CrSrSphRe']}}</td>
                                    <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['CrSrCylRe']}}</td>
                                    <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['CrSrAxisRe']}}</td>
                                    <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['CrSrVaGlassRe']}}</td>
                                    <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['CrSrSphLe']}}</td>
                                    <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['CrSrCylLe']}}</td>
                                    <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['CrSrAxisLe']}}</td>
                                    <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['CrSrVaGlassLe']}}</td>
          </tr>
          <tr>
            <td colspan="3" align="center" valign="top" class="tdbrd">Pls Add {{$opto_data['items']['CrSrNearAddRe']}} </td>
            <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['CrSrNvRe']}}</td>
            <td colspan="3" align="center" valign="top" class="tdbrd">Pls Add {{$opto_data['items']['CrSrNearAddLe']}} </td>
            <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['CrSrNvLe']}}</td>
          </tr>
        </table></td>
        </tr>
    </table></td>
  </tr>
  @endif
  <tr>
    <td align="left" valign="top" class="tdbrd"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="left" valign="top" ><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td align="left" valign="top" class="smalltextfont" style="font-size: 11px;"><strong>Instruction to dispensing optician:-</strong>  {{$opto_data['items']['Remarks']}}</td>
            </tr>
        </table></td>
        </tr>
    </table></td>
  </tr>
  <br>
  <tr>
    <td align="left" valign="top" class="txtallheading" style="padding-top: 10px;"><strong>Ocular Examination </strong></td>
  </tr>
  <tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="3" class="tblborder">
      <tr>
        <td width="14%" class="tdbrd">&nbsp;</td>
        <td width="40%" align="left" valign="top" class="tdbrd"><div align="center"><strong>RE</strong></div></td>
        <td width="46%" align="left" valign="top" class="tdbrd"><div align="center"><strong>LE</strong></div></td>
      </tr>
      <tr>
        <td width="14%" align="left" valign="middle" class="tdbrd">Oc. Movement </td>
        <td width="40%" align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['ReOcMov']}}</td>
        <td width="46%" align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['LeOcMov']}}</td>
      </tr>
      <tr>
        <td height="21" align="left" valign="top" class="tdbrd">Lids</td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['ReLids']}}</td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['LeLids']}}</td>
      </tr>
      <tr>
        <td align="left" valign="middle" class="tdbrd">Conjuntiva</td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['ReConj']}}</td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['LeConj']}} </td>
      </tr>
      <tr>
        <td width="14%" height="50" align="left" valign="top" class="tdbrd">Cornea</td>
        <td align="left" valign="top" class="txtallvalues"><table width="95%" border="0" align="center" cellpadding="0" cellspacing="0" class="ocexam-inner-table">
            <tr>
              <td width="18%" align="left" valign="top"><img src="{{ url('roundimg.png') }}" alt="" /></td>
              <td width="82%" align="left" valign="top" class="ocexamfont">&nbsp;{{$consult_data['items']['ReCornea']}}</td>
            </tr>
          </table></td>
        <td align="left" valign="top" class="txtallvalues"><table width="95%" border="0" align="center" cellpadding="0" cellspacing="0" class="ocexam-inner-table">
            <tr>
              <td width="18%" align="left" valign="top"><img src="{{ url('roundimg.png') }}" alt="" /></td>
              <td width="82%" align="left" valign="top" class="ocexamfont">&nbsp;{{$consult_data['items']['LeCornea']}}</td>
            </tr>
          </table></td>
      </tr>

      
      <tr>
        <td class="tdbrd">Ant Chamber </td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['ReAntChamber']}}</td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['LeAntChamber']}}</td>
      </tr>
      <tr>
        <td class="tdbrd">Iris</td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['ReIris']}}</td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['LeIris']}}</td>
      </tr>
      <tr>
        <td class="tdbrd">Pupil</td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['RePupil']}}</td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['LePupil']}}</td>
      </tr>
      <tr>
        <td class="tdbrd">IOP</td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$opto_data['items']['IopAtRe2']}}</td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$opto_data['items']['IopAtLe2']}}</td>
      </tr>
      <tr>
        <td height="50" align="left" valign="middle" class="tdbrd">Lens</td>
        <td align="left" valign="top" class="txtallvalues"><table width="95%" border="0" align="center" cellpadding="0" cellspacing="0" class="ocexam-inner-table">
            <tr>
              <td width="12%" align="left" valign="top"><img src="{{ url('roundimg.png') }}" alt="" /></td>
              <td width="11%" align="left" valign="top" style="padding-left:5px;"><img src="{{ url('eclipseimg.png') }}" alt="" /></td>
              <td width="71%" align="left" valign="top" class="ocexamfont">&nbsp;{{$consult_data['items']['ReLens']}}@if(trim($consult_data['items']['ReLens2'] ?? '') !== '')<br>&nbsp;{{$consult_data['items']['ReLens2']}}@endif</td>
            </tr>
          </table></td>
        <td align="left" valign="top" class="txtallvalues"><table width="95%" border="0" align="center" cellpadding="0" cellspacing="0" class="ocexam-inner-table">
            <tr>
              <td width="12%" align="left" valign="top"><img src="{{ url('roundimg.png') }}" alt="" /></td>
              <td width="10%" align="left" valign="top" style="padding-left:5px;"><img src="{{ url('eclipseimg.png') }}" alt="" /></td>
              <td width="72%" align="left" valign="top" class="ocexamfont">&nbsp;{{$consult_data['items']['LeLens']}}@if(trim($consult_data['items']['LeLens2'] ?? '') !== '')<br>&nbsp;{{$consult_data['items']['LeLens2']}}@endif</td>
            </tr>
          </table></td>
      </tr>

     

      
      <tr>
        <td class="tdbrd">NLP</td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['ReNlp']}}</td>
        <td align="left" valign="top" class="txtallvalues ocexamfont">{{$consult_data['items']['LeNlp']}}</td>
      </tr>
    </table></td>
  </tr>
</table>

 <p style="page-break-after: always;">&nbsp;</p>
 <br>
<table width="700" border="0" cellspacing="0" cellpadding="0">
<tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0" class="tdbrd1">
      <tr>
        <td width="13%" rowspan="2" align="center" valign="middle" class="tdbrd1"><img src="{{url('VLOGO2.jpg')}}" width="75" height="86" /></td>
        <td colspan="2" align="left" valign="top" class="tdbrd1"><table width="99%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="64%" class="tophdfnt"><div align="left">Sanjeevan Hospital </div></td>
          </tr>
          <tr>
            <td class="addrfont"><div align="center">V.M.V Road, Rathi Nagar, Amravati | 0721-2664880 | Mob : 9370109647 </div></td>
          </tr>
        </table></td>
        <td width="17%" rowspan="2" align="center" valign="middle" class="tdbrd1"><table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="15%" align="center" valign="middle"><img src="{{url('nabhlogo2.png')}}" style="width:80%;" /></td>
          </tr>
          <tr>
            <td align="center" valign="top" class="txtnabhlogo">NABH &amp; ISO CERTIFIED </td>
          </tr>
          <tr>
            <td align="center" valign="top" class="txtnabhlogo">EYE HOSPITAL </td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td width="36%" align="center" valign="top"><table width="90%" border="0" cellspacing="1" cellpadding="1">
          <tr>
            <td align="center" valign="middle" class="txtdrname"><strong>Dr. Neeta Vyawahare</strong></td>
          </tr>
          <tr>
            <td align="center" valign="top" class="txtdegree">MBBS, DO (Opthal) </td>
          </tr>
          <tr>
            <td align="center" valign="top" class="txtdegree">Regd. No. 070595</td>
          </tr>
        </table></td>
        <td width="34%" align="center" valign="top"><table width="80%" border="0" cellspacing="1" cellpadding="1">
          <tr>
            <td align="center" valign="middle" class="txtdrname"><strong>Dr. Pravin Vyawahare</strong> </td>
          </tr>
          <tr>
            <td align="center" valign="top" class="txtdegree">MBBS, MS (Opthal)</td>
          </tr>
          <tr>
            <td align="center" valign="top" class="txtdegree"> Regd. No. 65374</td>
          </tr>
        </table></td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td align="left" valign="top"><table width="100%" border="0" cellpadding="4" cellspacing="0" class="tblborder">
    <tr style="border:1px; color:#333333">
        <td width="21%" align="left" valign="middle" class="tdbrd">Name/Age/Gender </td>
        <td width="39%" align="left" valign="middle" class="txtallheading">{{strtoupper($pt_data['items']['PatientName'])}} / {{$queue_data['items']['Age']}} /
                            {{$pt_data['items']['Gender']}} </td>
        <td width="10%" align="left" valign="middle" class="tdbrd">MRD No</td>
        <td width="10%" align="center" valign="middle" class="txtallheading">{{$pt_data['items']['MrdNo']}}</td>
        <td width="7%" align="center" valign="middle" class="tdbrd">Date</td>
        <td width="13%" align="center" valign="middle" class="txtallvalues">{{date("d/m/Y", strtotime(str_replace('-', '/',$opto_data['items']['VisitDate'])))}}</td>
      </tr>
    

    </table></td>
  </tr>
</table>

<table width="700" border="0" cellspacing="0" cellpadding="0" >
  
<tr>
    <td align="left" valign="top" class="txtallheading"><strong>Fundus Examination</strong> </td>
  </tr>
<tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="3" class="tblborder">
      <tr>
        <td width="21%" ><table width="100%" border="0" cellspacing="0" cellpadding="2">
          <tr>
            <td align="left" valign="top" class="txtfundus">Media</td>
          </tr>
          <tr>
            <td align="left" valign="top" class="txtfundus">Optic Disc </td>
          </tr>
          <tr>
            <td align="left" valign="top" class="txtfundus">Macula</td>
          </tr>
          <tr>
            <td align="left" valign="top" class="txtfundus">B.V</td>
          </tr>
          
          <tr>
            <td align="left" valign="top" class="txtfundus">Periphery</td>
          </tr>
         
        </table></td>
        <td align="left" valign="top" class="tdbrd1"><table width="100%" border="0" cellspacing="0" cellpadding="2">
        <tr>
                                    <td align="left" valign="top" class="txtfundus" style="font-family:Poppins Light;">{{$consult_data['items']['ReMedia']}} </td>
                                </tr>
                                <tr>
                                    <td align="left" valign="top" class="txtfundus" style="font-family:Poppins Light;">{{$consult_data['items']['ReOptDisc']}}</td>
                                </tr>
                                <tr>
                                    <td align="left" valign="top" class="txtfundus" style="font-family:Poppins Light;">{{$consult_data['items']['ReMacBV']}}</td>
                                </tr>
                                <tr>
                                    <td align="left" valign="top" class="txtfundus" style="font-family:Poppins Light;">{{$consult_data['items']['ReBv']}}</td>
                                </tr>
                                <tr>
                                    <td align="left" valign="top" class="txtfundus" style="font-family:Poppins Light;">{{$consult_data['items']['ReMidPerPh']}}</td>
                                </tr>
          <!-- <tr>
            <td align="left" valign="top">Periphery RE VALUE</td>
          </tr> -->
        </table></td>
        <td align="left" valign="top" class="tdbrd1"><table width="100%" border="0" cellspacing="0" cellpadding="2">
        <tr>
                                    <td align="left" valign="top" class="txtfundus" style="font-family:Poppins Light;">{{$consult_data['items']['LeMedia']}} </td>
                                </tr>
                                <tr>
                                    <td align="left" valign="top" class="txtfundus" style="font-family:Poppins Light;">{{$consult_data['items']['LeOptDisc']}}</td>
                                </tr>
                                <tr>
                                    <td align="left" valign="top" class="txtfundus" style="font-family:Poppins Light;">{{$consult_data['items']['LeMacBV']}}</td>
                                </tr>
                                <tr>
                                    <td align="left" valign="top" class="txtfundus" style="font-family:Poppins Light;">{{$consult_data['items']['LeBv']}}</td>
                                </tr>
                                <tr>
                                    <td align="left" valign="top" class="txtfundus" style="font-family:Poppins Light;">{{$consult_data['items']['LeMidPerPh']}}</td>
                                </tr>
          <!-- <tr>
            <td align="left" valign="top">Periphery LE VALUE</td>
          </tr> -->
        </table></td>
      </tr>
    </table></td>
  </tr>
  @if($consult_data['items']['FundusDraw'] == 1)
  <tr>
    <td align="left" valign="top" ><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="left" valign="top" class="txtallheading"><strong>Fundus Drawing </strong></td>
        </tr>
      <tr>
        <td align="left" valign="top" ><table width="100%" height="210" border="0" cellpadding="0" cellspacing="0" class="tblborder">
          <tr>
            <td width="50%" >&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
        </table></td>
        </tr>
    </table></td>
  </tr>
  @endif
  
  @php
    $invStName = trim($consult_data['items']['InvStName'] ?? '');
    $diagnosis = trim($consult_data['items']['Diagnosis'] ?? '');
    $advice = trim($consult_data['items']['Advice'] ?? '');
    $remark = trim($consult_data['items']['Remark'] ?? '');
    $referTo = trim($consult_data['items']['ReferTo'] ?? '');
    $hasTreatment = $consult_treat_data['items']['TreatChk1'] == 1 || $consult_treat_data['items']['TreatChk2'] == 1 || $consult_treat_data['items']['TreatChk3'] == 1 || $consult_treat_data['items']['TreatChk4'] == 1 || $consult_treat_data['items']['TreatChk5'] == 1 || $consult_treat_data['items']['TreatChk6'] == 1 || $consult_treat_data['items']['TreatChk7'] == 1 || $consult_treat_data['items']['TreatChk8'] == 1 || $consult_treat_data['items']['TreatChk9'] == 1 || $consult_treat_data['items']['TreatChk10'] == 1;
    $hasConsultDetails = $invStName !== '' || $diagnosis !== '' || $advice !== '' || $remark !== '' || $referTo !== '' || $hasTreatment;
  @endphp
  @if($hasConsultDetails)
  <tr>
    <td align="left" valign="top" class="alltextfont"><table width="100%" border="0" cellspacing="0" cellpadding="3" class="tblborder">
    @if($invStName !== '')
    <tr>
        <td width="21%" align="left" valign="middle" class="tdbrd"  style="color: #939393;">Investigation </td>
        <td align="left" valign="top" class="txtallvalues txtallheading" style="white-space: pre-wrap;font-family: 'Poppins SemiBold';">{!! $invStName !!}</td>
      </tr>
      @endif
      @if($diagnosis !== '')
      <tr>
        <td height="21" align="left" valign="top" class="tdbrd" style="color: #939393;">Diagnosis</td>
        <td align="left" valign="top" class="txtallvalues txtallheading" style="white-space: pre-wrap;font-family: 'Poppins SemiBold';">{!! $diagnosis !!}</td>
      </tr>
      @endif
      @if($advice !== '')
      <tr>
        <td align="left" valign="middle" class="tdbrd" style="color: #939393;">Advice </td>
        <td align="left" valign="top" class="txtallvalues txtallheading" style="white-space: pre-wrap;font-family: 'Poppins SemiBold';">{!! $advice !!}</td>
      </tr>
      @endif
      @if($remark !== '')
      <tr>
        <td align="left" valign="middle" class="tdbrd" style="color: #939393;">Special Instruction </td>
        <td align="left" valign="top" class="txtallvalues" style="white-space: pre-wrap;font-family: 'Poppins Light';">{!! $remark !!}</td>
      </tr>
      @endif
      @if($referTo !== '')
      <tr>
        <td align="left" valign="middle" class="tdbrd" style="color: #939393;">Refer To </td>
        <td align="left" valign="top" class="txtallvalues txtallheading" style="white-space: pre-wrap;">{!! $referTo !!}</td>
      </tr>
      @endif
      @if($consult_treat_data['items']['TreatChk1'] == 1 || $consult_treat_data['items']['TreatChk2'] == 1 || $consult_treat_data['items']['TreatChk3'] == 1 || $consult_treat_data['items']['TreatChk4'] == 1 || $consult_treat_data['items']['TreatChk5'] == 1 || $consult_treat_data['items']['TreatChk6'] == 1 || $consult_treat_data['items']['TreatChk7'] == 1 || $consult_treat_data['items']['TreatChk8'] == 1 || $consult_treat_data['items']['TreatChk9'] == 1 || $consult_treat_data['items']['TreatChk10'] == 1)
      <tr>
        <td width="21%" height="53" align="left" valign="top" class="tdbrd">Treatment</td>
        <td align="left" valign="top" class="tdbrd">
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
       
        @if($consult_treat_data['items']['TreatChk1'] == 1 || $consult_treat_data['items']['TreatChk2'] == 1 || $consult_treat_data['items']['TreatChk3'] == 1 || $consult_treat_data['items']['TreatChk4'] == 1 || $consult_treat_data['items']['TreatChk5'] == 1 || $consult_treat_data['items']['TreatChk6'] == 1 || $consult_treat_data['items']['TreatChk7'] == 1 || $consult_treat_data['items']['TreatChk8'] == 1 || $consult_treat_data['items']['TreatChk9'] == 1 || $consult_treat_data['items']['TreatChk10'] == 1)
                    Rx,
                    @endif
        @if($consult_treat_data['items']['TreatChk1'] == 1)
                                @if($consult_treat_data['items']['TreatFreq1'] == '8 TAP' || $consult_treat_data['items']['TreatFreq1'] == '6 TAP' ||
                                $consult_treat_data['items']['TreatFreq1'] == '4 TAP' || $consult_treat_data['items']['TreatFreq1'] == '3 TAP' ||
                                $consult_treat_data['items']['TreatFreq1'] == '2 TAP' || $consult_treat_data['items']['TreatFreq1'] == '1 TAP')
                                <tr>
                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName1']}}</strong></td>
                                </tr>
                                @php
                                $TapValue = $consult_treat_data['items']['TreatFreq1'];
                                $data1 = (new ConsultantController)->getTapValue($TapValue);
                                @endphp
                                @foreach($data1 as $result1)
                                @php $treattapname1 = (new
                                OptoController)->convertMarathi($consult_treat_data['items']['TreatType1'],$consult_treat_data['items']['TreatDose1'],
                                $result1->Value,$consult_treat_data['items']['TreatDur1'],$consult_treat_data['items']['TreatEye1']); @endphp
                                <tr>

                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;" >
                                        {{$treattapname1}}</td>
                                    @endforeach
                                </tr>
                                @else
                                <tr>

                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName1']}}</strong></td>
                                </tr>
                                <tr>
                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$TreatName1}}</td>
                                </tr>
                                @endif
                                <!-- <tr>
                                    <td align="left" valign="top">&nbsp;</td>
                                </tr> -->
                                @endif

                                @if($consult_treat_data['items']['TreatChk2'] == 1)
                                @if($consult_treat_data['items']['TreatFreq2'] == '8 TAP' || $consult_treat_data['items']['TreatFreq2'] == '6 TAP' ||
                                $consult_treat_data['items']['TreatFreq2'] == '4 TAP' || $consult_treat_data['items']['TreatFreq2'] == '3 TAP' ||
                                $consult_treat_data['items']['TreatFreq2'] == '2 TAP' || $consult_treat_data['items']['TreatFreq2'] == '1 TAP')
                                <tr>
                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName2']}} </strong></td>
                                </tr>
                                @php
                                $TapValue2 = $consult_treat_data['items']['TreatFreq2'];
                                $data2 = (new ConsultantController)->getTapValue($TapValue2);
                                @endphp
                                @foreach($data2 as $result2)
                                @php $treattapname2 = (new
                                OptoController)->convertMarathi($consult_treat_data['items']['TreatType2'],$consult_treat_data['items']['TreatDose2'],
                                $result2->Value,$consult_treat_data['items']['TreatDur2'],$consult_treat_data['items']['TreatEye2']); @endphp
                                <tr>

                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$treattapname2}}</td>
                                    @endforeach
                                </tr>
                                @else
                                <tr>

                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName2']}} </strong></td>
                                </tr>
                                <tr>
                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$TreatName2}}</td>
                                </tr>
                                @endif
                                <!-- <tr>
                                    <td align="left" valign="top">&nbsp;</td>
                                </tr> -->
                                @endif


                                @if($consult_treat_data['items']['TreatChk3'] == 1)
                                @if($consult_treat_data['items']['TreatFreq3'] == '8 TAP' || $consult_treat_data['items']['TreatFreq3'] == '6 TAP' ||
                                $consult_treat_data['items']['TreatFreq3'] == '4 TAP' || $consult_treat_data['items']['TreatFreq3'] == '3 TAP' ||
                                $consult_treat_data['items']['TreatFreq3'] == '2 TAP' || $consult_treat_data['items']['TreatFreq3'] == '1 TAP')
                                <tr>
                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName3']}} </td>
                                </tr>
                                @php
                                $TapValue3 = $consult_treat_data['items']['TreatFreq3'];
                                $data3 = (new ConsultantController)->getTapValue($TapValue3);
                                @endphp
                                @foreach($data3 as $result3)
                                @php $treattapname3 = (new
                                OptoController)->convertMarathi($consult_treat_data['items']['TreatType3'],$consult_treat_data['items']['TreatDose3'],
                                $result3->Value,$consult_treat_data['items']['TreatDur3'],$consult_treat_data['items']['TreatEye3']); @endphp
                                <tr>

                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$treattapname3}}</td>
                                    @endforeach
                                </tr>
                                @else
                                <tr>

                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName3']}} </td>
                                </tr>
                                <tr>
                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$TreatName3}}</td>
                                </tr>
                                @endif
                                <!-- <tr>
                                    <td align="left" valign="top">&nbsp;</td>
                                </tr> -->
                                @endif

                                @if($consult_treat_data['items']['TreatChk4'] == 1)
                                @if($consult_treat_data['items']['TreatFreq4'] == '8 TAP' || $consult_treat_data['items']['TreatFreq4'] == '6 TAP' ||
                                $consult_treat_data['items']['TreatFreq4'] == '4 TAP' || $consult_treat_data['items']['TreatFreq4'] == '3 TAP' ||
                                $consult_treat_data['items']['TreatFreq4'] == '2 TAP' || $consult_treat_data['items']['TreatFreq4'] == '1 TAP')
                                <tr>
                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName4']}}</strong> </td>
                                </tr>
                                @php
                                $TapValue4 = $consult_treat_data['items']['TreatFreq4'];
                                $data4 = (new ConsultantController)->getTapValue($TapValue4);
                                @endphp
                                @foreach($data4 as $result4)
                                @php $treattapname4 = (new
                                OptoController)->convertMarathi($consult_treat_data['items']['TreatType4'],$consult_treat_data['items']['TreatDose4'],
                                $result4->Value,$consult_treat_data['items']['TreatDur4'],$consult_treat_data['items']['TreatEye4']); @endphp
                                <tr>

                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$treattapname4}}</td>
                                    @endforeach
                                </tr>
                                @else
                                <tr>

                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName4']}}</strong> </td>
                                </tr>
                                <tr>
                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$TreatName4}}</td>
                                </tr>
                                @endif
                                <!-- <tr>
                                    <td align="left" valign="top">&nbsp;</td>
                                </tr> -->
                                @endif

                                @if($consult_treat_data['items']['TreatChk5'] == 1)
                                @if($consult_treat_data['items']['TreatFreq5'] == '8 TAP' || $consult_treat_data['items']['TreatFreq5'] == '6 TAP' ||
                                $consult_treat_data['items']['TreatFreq5'] == '4 TAP' || $consult_treat_data['items']['TreatFreq5'] == '3 TAP' ||
                                $consult_treat_data['items']['TreatFreq5'] == '2 TAP' || $consult_treat_data['items']['TreatFreq5'] == '1 TAP')
                                <tr>
                                    <td align="left" valign="top"><strong>{{$consult_treat_data['items']['TreatName5']}}</strong></td>
                                </tr>
                                @php
                                $TapValue5 = $consult_treat_data['items']['TreatFreq5'];
                                $data5 = (new ConsultantController)->getTapValue($TapValue5);
                                @endphp
                                @foreach($data5 as $result5)
                                @php $treattapname5 = (new
                                OptoController)->convertMarathi($consult_treat_data['items']['TreatType5'],$consult_treat_data['items']['TreatDose5'],
                                $result5->Value,$consult_treat_data['items']['TreatDur5'],$consult_treat_data['items']['TreatEye5']); @endphp
                                <tr>

                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$treattapname5}}</td>
                                    @endforeach
                                </tr>
                                @else
                                <tr>

                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName5']}}</strong> </td>
                                </tr>
                                <tr>
                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$TreatName5}}</td>
                                </tr>
                                @endif
                                <!-- <tr>
                                    <td align="left" valign="top">&nbsp;</td>
                                </tr> -->
                                @endif

                                @if($consult_treat_data['items']['TreatChk6'] == 1)
                                @if($consult_treat_data['items']['TreatFreq6'] == '8 TAP' || $consult_treat_data['items']['TreatFreq6'] == '6 TAP' ||
                                $consult_treat_data['items']['TreatFreq6'] == '4 TAP' || $consult_treat_data['items']['TreatFreq6'] == '3 TAP' ||
                                $consult_treat_data['items']['TreatFreq6'] == '2 TAP' || $consult_treat_data['items']['TreatFreq6'] == '1 TAP')
                                <tr>
                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName6']}}</strong> </td>
                                </tr>
                                @php
                                $TapValue6 = $consult_treat_data['items']['TreatFreq6'];
                                $data6 = (new ConsultantController)->getTapValue($TapValue6);
                                @endphp
                                @foreach($data6 as $result6)
                                @php $treattapname6 = (new
                                OptoController)->convertMarathi($consult_treat_data['items']['TreatType6'],$consult_treat_data['items']['TreatDose6'],
                                $result6->Value,$consult_treat_data['items']['TreatDur6'],$consult_treat_data['items']['TreatEye6']); @endphp
                                <tr>

                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$treattapname6}}</td>
                                    @endforeach
                                </tr>
                                @else
                                <tr>

                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName6']}}</strong> </td>
                                </tr>
                                <tr>
                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$TreatName6}}</td>
                                </tr>
                                @endif
                                <!-- <tr>
                                    <td align="left" valign="top">&nbsp;</td>
                                </tr> -->
                                @endif

                                @if($consult_treat_data['items']['TreatChk7'] == 1)
                                @if($consult_treat_data['items']['TreatFreq7'] == '8 TAP' || $consult_treat_data['items']['TreatFreq7'] == '6 TAP' ||
                                $consult_treat_data['items']['TreatFreq7'] == '4 TAP' || $consult_treat_data['items']['TreatFreq7'] == '3 TAP' ||
                                $consult_treat_data['items']['TreatFreq7'] == '2 TAP' || $consult_treat_data['items']['TreatFreq7'] == '1 TAP')
                                <tr>
                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName7']}}</strong></td>
                                </tr>
                                @php
                                $TapValue7 = $consult_treat_data['items']['TreatFreq7'];
                                $data7 = (new ConsultantController)->getTapValue($TapValue7);
                                @endphp
                                @foreach($data7 as $result7)
                                @php $treattapname7 = (new
                                OptoController)->convertMarathi($consult_treat_data['items']['TreatType7'],$consult_treat_data['items']['TreatDose7'],
                                $result7->Value,$consult_treat_data['items']['TreatDur7'],$consult_treat_data['items']['TreatEye7']); @endphp
                                <tr>

                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$treattapname7}}</td>
                                    @endforeach
                                </tr>
                                @else
                                <tr>

                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName7']}}</strong> </td>
                                </tr>
                                <tr>
                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$TreatName7}}</td>
                                </tr>
                                @endif
                                <!-- <tr>
                                    <td align="left" valign="top">&nbsp;</td>
                                </tr> -->
                                @endif

                                @if($consult_treat_data['items']['TreatChk8'] == 1)
                                @if($consult_treat_data['items']['TreatFreq8'] == '8 TAP' || $consult_treat_data['items']['TreatFreq8'] == '6 TAP' ||
                                $consult_treat_data['items']['TreatFreq8'] == '4 TAP' || $consult_treat_data['items']['TreatFreq8'] == '3 TAP' ||
                                $consult_treat_data['items']['TreatFreq8'] == '2 TAP' || $consult_treat_data['items']['TreatFreq8'] == '1 TAP')
                                <tr>
                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName8']}}</strong></td>
                                </tr>
                                @php
                                $TapValue8 = $consult_treat_data['items']['TreatFreq8'];
                                $data8 = (new ConsultantController)->getTapValue($TapValue8);
                                @endphp
                                @foreach($data8 as $result8)
                                @php $treattapname8 = (new
                                OptoController)->convertMarathi($consult_treat_data['items']['TreatType8'],$consult_treat_data['items']['TreatDose8'],
                                $result8->Value,$consult_treat_data['items']['TreatDur8'],$consult_treat_data['items']['TreatEye8']); @endphp
                                <tr>

                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$treattapname8}}</td>
                                    @endforeach
                                </tr>
                                @else
                                <tr>

                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName8']}}</strong> </td>
                                </tr>
                                <tr>
                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$TreatName8}}</td>
                                </tr>
                                @endif
                                <!-- <tr>
                                    <td align="left" valign="top">&nbsp;</td>
                                </tr> -->
                                @endif

                                @if($consult_treat_data['items']['TreatChk9'] == 1)
                                @if($consult_treat_data['items']['TreatFreq9'] == '8 TAP' || $consult_treat_data['items']['TreatFreq9'] == '6 TAP' ||
                                $consult_treat_data['items']['TreatFreq9'] == '4 TAP' || $consult_treat_data['items']['TreatFreq9'] == '3 TAP' ||
                                $consult_treat_data['items']['TreatFreq9'] == '2 TAP' || $consult_treat_data['items']['TreatFreq9'] == '1 TAP')
                                <tr>
                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName9']}}</strong> </td>
                                </tr>
                                @php
                                $TapValue9 = $consult_treat_data['items']['TreatFreq9'];
                                $data9 = (new ConsultantController)->getTapValue($TapValue9);
                                @endphp
                                @foreach($data9 as $result9)
                                @php $treattapname9 = (new
                                OptoController)->convertMarathi($consult_treat_data['items']['TreatType9'],$consult_treat_data['items']['TreatDose9'],
                                $result9->Value,$consult_treat_data['items']['TreatDur9'],$consult_treat_data['items']['TreatEye9']); @endphp
                                <tr>

                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$treattapname9}}</td>
                                    @endforeach
                                </tr>
                                @else
                                <tr>

                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName9']}}</strong> </td>
                                </tr>
                                <tr>
                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$TreatName9}}</td>
                                </tr>
                                @endif
                                <!-- <tr>
                                    <td align="left" valign="top">&nbsp;</td>
                                </tr> -->
                                @endif

                                @if($consult_treat_data['items']['TreatChk10'] == 1)
                                @if($consult_treat_data['items']['TreatFreq10'] == '8 TAP' || $consult_treat_data['items']['TreatFreq10'] == '6 TAP' ||
                                $consult_treat_data['items']['TreatFreq10'] == '4 TAP' || $consult_treat_data['items']['TreatFreq10'] == '3 TAP' ||
                                $consult_treat_data['items']['TreatFreq10'] == '2 TAP' || $consult_treat_data['items']['TreatFreq10'] == '1 TAP')
                                <tr>
                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName10']}}</strong> </td>
                                </tr>
                                @php
                                $TapValue10 = $consult_treat_data['items']['TreatFreq10'];
                                $data10 = (new ConsultantController)->getTapValue($TapValue10);
                                @endphp
                                @foreach($data10 as $result10)
                                @php $treattapname10 = (new
                                OptoController)->convertMarathi($consult_treat_data['items']['TreatType10'],$consult_treat_data['items']['TreatDose10'],
                                $result10->Value,$consult_treat_data['items']['TreatDur10'],$consult_treat_data['items']['TreatEye10']); @endphp
                                <tr>

                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$treattapname10}}</td>
                                    @endforeach
                                </tr>
                                @else
                                <tr>

                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName10']}}</strong> </td>
                                </tr>
                                <tr>
                                    <td style="text-align:justify;font-family: Shivaji01;padding-left: 25px;">
                                        {{$TreatName10}}</td>
                                </tr>
                                @endif
                                <!-- <tr>
                                    <td align="left" valign="top">&nbsp;</td>
                                </tr> -->
                                @endif
                                <tr>
                                    <td align="left" valign="top">&nbsp;</td>
                                </tr>
                                @if($consult_treat_data['items']['TreatChk1'] == 1 || $consult_treat_data['items']['TreatChk2'] == 1 || $consult_treat_data['items']['TreatChk3'] == 1 || $consult_treat_data['items']['TreatChk4'] == 1 || $consult_treat_data['items']['TreatChk5'] == 1 || $consult_treat_data['items']['TreatChk6'] == 1 || $consult_treat_data['items']['TreatChk7'] == 1 || $consult_treat_data['items']['TreatChk8'] == 1 || $consult_treat_data['items']['TreatChk9'] == 1 || $consult_treat_data['items']['TreatChk10'] == 1)
                              <tr>
                                <td><span style="font-size: 9px;line-height: 10px;">Or any other cheaper generic medicine as per choice of patient. <br>
In case of severe redness,pain,decreased vision or any other emergency,please call <span style="font-size:14px;">9370109617.</span></span></td>
</tr>
@endif
              
        
        </table></td>
      </tr>
      @endif
    </table></td>
  </tr>
  @endif
</table>
<table width="701" height="80" border="0" cellpadding="3" cellspacing="0" class="tblborder">
  <tr>
  @if($consult_data['items']['ReviewDay'] != 0)
    <td width="488" height="31" align="left" valign="bottom" class="txtfundus">
      <span style="font-family: Shivaji01;font-size: 15px;font-weight: 600;"  class="txtallheading">tumacyaa PauZIla tPaasaNaIcaI tairK        Aaho </span> <span class="txtallheading">{{date("d M Y", strtotime(str_replace('-', '/',$consult_data['items']['AppointDate'])))}}</span>
      <br><span style="font-size: 9px;" class="txtallheading">(डोळ्याचा त्रास असल्यास तारखेआधी तपासणी करावी)</span>
    @if($consult_data['items']['ClinicName'] != '')
    for {{$consult_data['items']['ClinicName']}}
    @if($consult_data['items']['AppTime']!='')
    <span class="txtallheading"> @ {{date("h:i a", strtotime(str_replace('-', '/',$consult_data['items']['AppTime'])))}}</span>
    @endif
    @endif
  </td>
    @endif
    <td width="213" align="right" valign="bottom" class="txtallheading">@include('opd.partials.consultant-print-sign'){{date("d/m/Y", strtotime(str_replace('-', '/',$consult_data['items']['VisitDate'])))}}</td>
  </tr>
</table>
</body>
</html>
