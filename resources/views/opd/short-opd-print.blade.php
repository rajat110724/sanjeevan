<!DOCTYPE>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <title>Sanjeevan Hospital</title>
    <link rel="stylesheet" href="{{url('assets/fonts/feather.css')}}">
    <link rel="stylesheet" href="{{url('assets/fonts/ionicons.css')}}">
    <style type="text/css">
    body {
        margin-left: 20px;
        margin-top: 5px;
        margin-right: 5px;
        margin-bottom: 0px;
    }

    .print-page {
        width: 700px;
        max-width: 700px;
    }

    .print-page > table,
    .print-page table.print-table {
        table-layout: fixed;
        width: 100%;
    }

    .tblborder td,
    .tdbrd,
    .tdbrd1 td {
        word-wrap: break-word;
        overflow-wrap: break-word;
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
        font-size: 12px;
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

    .tblrightbtm {
        border-right-width: 1px;
        border-bottom-width: 1px;
        border-right-style: solid;
        border-bottom-style: solid;
        border-right-color: #CCCCCC;
        border-bottom-color: #CCCCCC;
    }

    .tblonlybtm {

        border-bottom-width: 1px;
        border-bottom-style: solid;
        border-right-color: #CCCCCC;
        border-bottom-color: #CCCCCC;
    }

    .consult-detail-table {
        table-layout: fixed;
        width: 100%;
    }

    .consult-detail-table td {
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    .consult-detail-table .label-col {
        width: 21%;
    }

    .consult-detail-table .value-col {
        width: 79%;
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

    .thbrd {
        border: 1px solid #ada9a9;
        border-collapse: collapse;
    }

    .tdbrd {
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

    .txtfundus {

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

    .txtallvalues {

        border-collapse: collapse;
        font-family: "Poppins Medium";
        font-size: 8pt;
        font-style: normal;
        line-height: normal;
        font-weight: normal;
        font-variant: normal;
        color: #626262;
        word-spacing: normal;

    }

    .txtdegree {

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
        letter-spacing: 0.2mm color: #000000;
        letter-spacing: 0.3mm;
    }

    .tdbrd1 {
        border: 1px solid #ada9a9;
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

    .style3 {
        font-size: 10
    }

    .singleline {
        border-left-width: 1px;
        border-left-style: solid;
        border-left-color: #ada9a9;
    }

    @media print {
        @page {
            margin-top: 10px;
            margin-left: 50px;
            margin-right: 0px;
            margin-bottom: 0px;
        }

        @page :footer {
            display: none
        }

        .noPrint {
            display: none;
        }

        @page :header {
            display: none
        }
    }

    @media print {
        a[href]:after {
            content: none !important;
        }
    }

    @media screen {
        div.divFooter {
            display: none;
        }
    }

    @media print {
        div.divFooter {
            position: fixed;
            bottom: 20;
        }
    }
    </style>
    <style>
  

  .card-container {
    color: #404040;
    max-width: 100%;
  }

  .name {
    font-size: 14px;
    font-weight: 600;
    margin: 0 0 2px 0;
    color: #333333;
    letter-spacing: 0.2px;
    line-height: 1.2;
  }

  .qualifications {
    font-size: 10px;
    margin: 0 0 2px 0;
    letter-spacing: 0.1px;
    line-height: 1.2;
  }

  .designation {
    font-size: 10px;
    margin: 0 0 6px 0;
    letter-spacing: 0.1px;
    line-height: 1.2;
  }

  .contact-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .contact-item {
    display: flex;
    align-items: center;
  }

  .contact-item i {
    width: 24px;
    font-size: 18px;
    color: #404040;
    margin-right: 4px;
  }

  .phone-text {
    font-size: 11px;
    letter-spacing: 0.3px;
  }

  .email-text, .web-text {
    font-size: 10px;
    letter-spacing: 0.1px;
    word-break: break-all;
  }
</style>
</head>
<script>
window.print();
window.onafterprint = window.close;
</script>
@php
use App\Http\Controllers\ConsultantController;
use App\Http\Controllers\OptoController;
@endphp

<body>
    <div class="print-page">
    <table width="700" border="0" cellspacing="1" cellpadding="1" class="print-table">
        <tr class="noPrint">
            <td style="float:right;"><button align="center" style="text-align:center;font-size: 18px;width: 100px;"
                    onclick="window.print();" class="noPrint">Print</button> </td>
        </tr>
        <tr>
            <td align="left" valign="top">
                <!--HEADER START-->
                <table width="100%" border="0" cellspacing="0" cellpadding="0" class="print-table">
  <tr>
    <td width="52%" align="left" valign="top"><img src="{{url('headerhalf.jpg')}}" style="max-width:100%;height:auto;" alt="" /></td>
    <td width="48%" align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td colspan="2">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" class="name">Dr. Nilay Rajendra Dhore
          <p class="qualifications">MBBS, MS (Ophthalmology),FSEH,FMR</p>
          <p class="designation">Phaco-refractive &amp; Medical retina Consultant</p></td>
      </tr>
      <tr>
        <td width="9%"><img src="{{url('phone.jpg')}}" width="21" height="23" /></td>
        <td width="91%"><span class="phone-text">8482856804</span></td>
      </tr>
      <tr>
        <td><img src="{{url('email.jpg')}}" width="24" height="18" /></td>
        <td><span class="email-text">sanjeevan.aec@gmail.com</span></td>
      </tr>
      <tr>
        <td><img src="{{url('website.jpg')}}" width="22" height="21" /></td>
        <td><span class="web-text">sanjeevanmultispecialityhospital.com</span></td>
      </tr>
      <tr>
        <td colspan="2">&nbsp;</td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top"><hr></td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="6%" align="center" valign="top"><img src="{{url('map.jpg')}}" width="25" height="38" /></td>
        <td width="94%" align="left" valign="middle">Hospital Address, 1st Floor, sanjeevan Multispeciality Hospital Kalyan Nagar, Amravati - 444606</td>
      </tr>
    </table></td>
  </tr>
</table>
<!--                <table width="700" border="0" cellspacing="0" cellpadding="0">-->
<!--  <tr>-->
<!--    <td align="left" valign="top"><img src="{{url('sanjeevanheadernew.png')}}"/></td>-->
<!--  </tr>-->
<!--</table>-->
<!--<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tdbrd1">-->
                   
<!--</table>-->
                <!--<table width="100%" border="0" cellspacing="0" cellpadding="0" class="tdbrd1">-->
                <!--    <tr>-->
                <!--        <td width="13%" rowspan="2" align="center" valign="middle" class="tdbrd1"><img-->
                <!--                src="{{url('VLOGO2.jpg')}}" width="75" height="86" /></td>-->
                <!--        <td colspan="2" align="left" valign="top" class="tdbrd1">-->
                <!--            <table width="99%" border="0" cellspacing="0" cellpadding="0">-->
                <!--                <tr>-->
                <!--                    <td width="64%" class="tophdfnt">-->
                <!--                        <div align="center">Sanjeevan Hospital </div>-->
                <!--                    </td>-->
                <!--                </tr>-->
                <!--                <tr>-->
                <!--                    <td class="addrfont">-->
                <!--                        <div align="center">V.M.V Road, Rathi Nagar, Amravati | 0721-2664880 | Mob :-->
                <!--                        9370109617 </div>-->
                <!--                    </td>-->
                <!--                </tr>-->
                <!--            </table>-->
                <!--        </td>-->
                <!--        <td width="17%" rowspan="2" align="center" valign="middle" class="tdbrd1">-->
                <!--            <table width="100%" border="0" cellspacing="0" cellpadding="0">-->
                <!--                <tr>-->
                <!--                    <td width="15%" align="center" valign="middle"><img style="width:80%;"-->
                <!--                            src="{{url('nabhlogo2.png')}}" /></td>-->
                <!--                </tr>-->
                <!--                <tr>-->
                <!--                    <td align="center" valign="top" class="txtnabhlogo">NABH &amp; ISO CERTIFIED </td>-->
                <!--                </tr>-->
                <!--                <tr>-->
                <!--                    <td align="center" valign="top" class="txtnabhlogo">EYE HOSPITAL </td>-->
                <!--                </tr>-->
                <!--            </table>-->
                <!--        </td>-->
                <!--    </tr>-->
                <!--    <tr>-->
                <!--        <td width="36%" align="left" valign="top">-->
                <!--            <table width="90%" border="0" cellspacing="1" cellpadding="1">-->
                <!--                <tr>-->
                <!--                    <td align="center" valign="middle" class="txtdrname"><strong>Dr. Neeta-->
                <!--                            Vyawahare</strong></td>-->
                <!--                </tr>-->
                <!--                <tr>-->
                <!--                    <td align="center" valign="top" class="txtdegree">MBBS, DO (Opthal) </td>-->
                <!--                </tr>-->
                <!--                <tr>-->
                <!--                    <td align="center" valign="top" class="txtdegree">Regd. No. 070595</td>-->
                <!--                </tr>-->
                <!--            </table>-->
                <!--        </td>-->
                <!--        <td width="34%" align="center" valign="top">-->
                <!--            <table width="80%" border="0" cellspacing="1" cellpadding="1">-->
                <!--                <tr>-->
                <!--                    <td align="center" valign="middle" class="txtdrname"><strong>Dr. Pravin-->
                <!--                            Vyawahare</strong> </td>-->
                <!--                </tr>-->
                <!--                <tr>-->
                <!--                    <td align="center" valign="top" class="txtdegree">MBBS, MS (Opthal)</td>-->
                <!--                </tr>-->
                <!--                <tr>-->
                <!--                    <td align="center" valign="top" class="txtdegree"> Regd. No. 65374</td>-->
                <!--                </tr>-->
                <!--            </table>-->
                <!--        </td>-->
                <!--    </tr>-->
                <!--</table>-->
                <!--HEADER END-->
            </td>
        </tr>
        <tr>
            <td align="center" valign="top" class="txtallheading"><strong>
                    Medical Report</strong> </td>
        </tr>
        <tr>
            <td align="left" valign="top">
            <table width="100%" border="0" cellpadding="4" cellspacing="0" class="tblborder print-table">
                <tr style="border:1px; color:#333333">
                    <td width="21%" align="left" valign="middle" class="tdbrd">Name/Age/Gender</td>
                    <td width="34%" align="left" valign="middle" class="tblonlybtm txtallheading">
                    {{strtoupper($pt_data['items']['PatientName'])}} / {{$queue_data['items']['Age']}} /
        {{$pt_data['items']['Gender']}} </td>
                    <td width="10%" align="left" valign="middle" class="tdbrd">MRD No</td>
                    <td width="10%" align="center" valign="middle" class="txtallheading">{{$pt_data['items']['MrdNo']}}</td>
                    <td width="8%" align="center" valign="middle" class="tdbrd">Date</td>
                    <td width="17%" align="center" valign="middle" class="txtallvalues txtallheading" style="font-family: 'Poppins SemiBold'; white-space:nowrap;">
                    {{date("d/m/Y", strtotime(str_replace('-', '/',$opto_data['items']['VisitDate'])))}}</td>
                </tr>
                <tr>
                    <td align="left" valign="middle" class="tdbrd">Address</td>
                    <td colspan="2" align="left" valign="middle" class="txtallvalues">
                    {{strtoupper($pt_data['items']['Address'])}}</td>
                    <td colspan="2" align="center" valign="middle" class="tdbrd">{{$pt_data['items']['Phone']}}
                        <?php if($pt_data['items']['Phone2']!=''){?>
                        <br>{{$pt_data['items']['Phone2']}}
                            <?php } ?>
                    </td>
                    <td align="center" valign="middle" class="txtallvalues"></td>
                </tr>
            </table>
        </td>
        </tr>

        <tr>
            <td>
                <table width="100%" border="0" cellspacing="0" cellpadding="0" class="print-table">
                    <tr>
                        <td width="14%" align="left" valign="top" class="txtallheading"><strong>Visual Acuity </strong>
                        </td>
                        <td width="18%" align="center" valign="top" class="txtallheading"><span
                                class="txtnabhlogo">RE</span></td>
                        <td width="18%" align="center" valign="top" class="txtallheading"><span
                                class="txtnabhlogo">LE</span></td>
                        @if($opto_data['items']['IopAtRe2'] != '' || $opto_data['items']['IopAtLe2'] != '')        
                        <td width="8%" align="left" valign="top" class="txtallheading"><strong>AT</strong></td>
                        <td width="20%" align="center" valign="middle" class="txtnabhlogo"> RE</td>
                        <td width="22%" align="center" valign="middle" class="txtnabhlogo">LE</td>
                        @endif         
                        @if($opto_data['items']['IopAtRe2'] == '' || $opto_data['items']['IopAtLe2'] == '') 
                        @if($opto_data['items']['IopNctRe'] != '' || $opto_data['items']['IopNctLe'] != '')        
                        <td width="8%" align="left" valign="top" class="txtallheading"><strong>IOP</strong></td>
                        <td width="20%" align="center" valign="middle" class="txtnabhlogo"> RE</td>
                        <td width="22%" align="center" valign="middle" class="txtnabhlogo">LE</td>
                        @endif
                        @endif
                    </tr>
                   
                </table>
            </td>
        </tr>
        <tr>
        <td align="left" valign="top">
            <table width="100%" border="0" cellspacing="0" cellpadding="0" class="print-table">
                <tr>
                    <td width="68%" align="left" valign="top">
                        <table width="100%" border="0" cellspacing="0" cellpadding="4" class="tdbrd1 print-table">

                            <tr>
                                <td width="12%" align="center" valign="top" class="tdbrd">&nbsp;Unaid</td>
                                <td width="13%" align="center" valign="top" class="tdbrd txtallheading">&nbsp;{{$opto_data['items']['VaRe']}}
                                </td>
                                <td width="10%" align="center" valign="top" class="tdbrd"> PH </td>
                                <td width="13%" align="center" valign="top" class="tdbrd txtallheading">
                                    &nbsp;{{$opto_data['items']['VaPhRe']}}</td>
                                <td width="12%" align="center" valign="top" class="tdbrd">Unaid</td>
                                <td width="13%" align="center" valign="top" class="tdbrd txtallheading">&nbsp;{{$opto_data['items']['VaLe']}}
                                </td>
                                <td width="10%" align="center" valign="top" class="tdbrd">&nbsp; PH </td>
                                <td width="17%" align="center" valign="top" class="tdbrd txtallheading">
                                    &nbsp;{{$opto_data['items']['VaPhLe']}}</td>
                            </tr>
                        </table>
                    </td>
                    @if($opto_data['items']['IopAtRe2'] == '' || $opto_data['items']['IopAtLe2'] == '') 
                    @if($opto_data['items']['IopNctRe'] != '' || $opto_data['items']['IopNctLe'] != '')
                    <td width="32%" align="right" valign="top">
                        <table width="100%" border="0" cellspacing="0" cellpadding="4" class="tdbrd1">
                            <tr>
                                <td width="50%" align="center" valign="top" class="txtallvalues txtallheading">
                                    @if($opto_data['items']['IopNctRe'] != '')
                                    {{$opto_data['items']['IopNctRe']}} mm/hg
                                    @else
                                    -
                                    @endif </td>
                                <td width="50%" align="center" valign="top" class="singleline txtallheading">
                                    @if($opto_data['items']['IopNctLe'] != '')
                                    {{$opto_data['items']['IopNctLe']}} mm/hg
                                    @else
                                    -
                                    @endif </td>
                            </tr>
                        </table>
                    </td>
                    @endif
                    @endif

                   
                    @if($opto_data['items']['IopAtRe2'] != '' || $opto_data['items']['IopAtLe2'] != '')
                    <td width="32%" align="right" valign="top">
                        <table width="100%" border="0" cellspacing="0" cellpadding="4" class="tdbrd1">
                        <tr>
                                <td width="50%" align="center" valign="top" class="txtallvalues">
                                    @if($opto_data['items']['IopAtRe2'] != '')
                                    {{$opto_data['items']['IopAtRe2']}} mm/hg
                                    @else
                                    -
                                    @endif </td>
                                <td width="50%" align="center" valign="top" class="singleline">
                                    @if($opto_data['items']['IopAtLe2'] != '')
                                    {{$opto_data['items']['IopAtLe2']}} mm/hg
                                    @else
                                    -
                                    @endif </td>
                            </tr>
                        </table>
                    </td>
                    @endif
                    



                    
                </tr>
            </table>
        </td>
        </tr>

        <tr>
            <td align="left" valign="top">
    <table width="100%" height="400" border="0" cellpadding="2" cellspacing="2" class="tblborder print-table">
        @php
            $invStName = trim($consult_data['items']['InvStName'] ?? '');
            $diagnosis = trim($consult_data['items']['Diagnosis'] ?? '');
            $advice = trim($consult_data['items']['Advice'] ?? '');
            $remark = trim($consult_data['items']['Remark'] ?? '');
            $referTo = trim($consult_data['items']['ReferTo'] ?? '');
            $hasTreatment = $consult_treat_data['items']['TreatChk1'] == 1 || $consult_treat_data['items']['TreatChk2'] == 1 || $consult_treat_data['items']['TreatChk3'] == 1 || $consult_treat_data['items']['TreatChk4'] == 1 || $consult_treat_data['items']['TreatChk5'] == 1 || $consult_treat_data['items']['TreatChk6'] == 1 || $consult_treat_data['items']['TreatChk7'] == 1 || $consult_treat_data['items']['TreatChk8'] == 1 || $consult_treat_data['items']['TreatChk9'] == 1 || $consult_treat_data['items']['TreatChk10'] == 1;
            $hasConsultDetails = $invStName !== '' || $diagnosis !== '' || $advice !== '' || $remark !== '' || $referTo !== '' || $hasTreatment;
        @endphp
        @if($hasConsultDetails || $consult_data['items']['ReviewDay'] != 0)
        <tr>
          <td height="400" align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="5" class="consult-detail-table">
          <colgroup>
            <col class="label-col">
            <col class="value-col">
          </colgroup>
          @if($invStName !== '')
            <tr>
                <td width="21%" height="21" align="left" valign="top" class="tblrightbtm txtallheading" style="color: #939393;">Investigation </td>
                <td width="79%" align="left" valign="top" class="tblonlybtm txtallheading">
                    <span style="white-space: pre-wrap;font-family: 'Poppins SemiBold';">{!! $invStName !!}</span>
                </td>
            </tr>
            @endif
            @if($diagnosis !== '')
            <tr>
                <td width="21%" height="21" align="left" valign="top" class="tblrightbtm txtallheading" style="color: #939393;">Diagnosis </td>
                <td width="79%" align="left" valign="top" class="tblonlybtm txtallheading">
                    <span style="white-space: pre-wrap;font-family: 'Poppins SemiBold';">{!! $diagnosis !!}</span>
                </td>
            </tr>
            @endif
            @if($advice !== '')
            <tr>
                <td width="21%" align="left" valign="middle" class="tblrightbtm txtallheading" style="color: #939393;">Advice </td>
                <td width="79%" align="left" valign="top" class="tblonlybtm txtallheading">
                    <span style="white-space: pre-wrap;font-size: 8pt;font-family: 'Poppins SemiBold';">{!! $advice !!}</span>
                </td>
            </tr>
            @endif
            @if($remark !== '')
            <tr>
                <td width="21%" align="left" valign="middle" class="tblrightbtm txtallheading" style="color: #939393;">Special Instruction </td>
                <td width="79%" align="left" valign="top" class="tblonlybtm txtallvalues">
                    <span style="white-space: pre-wrap;">{!! $remark !!}</span>
                </td>
            </tr>
            @endif
            @if($referTo !== '')
            <tr>
                <td width="21%" align="left" valign="middle" class="tblrightbtm txtallheading" style="color: #939393;">Refer To </td>
                <td width="79%" align="left" valign="top" class="tblonlybtm txtallheading">
                    <span style="white-space: pre-wrap;font-family: 'Poppins SemiBold';">{!! $referTo !!}</span>
                </td>
            </tr>
            @endif
            @if($hasTreatment)
            <tr>
              <td width="21%" align="left" valign="top" class="tblrightbtm txtallheading"> Treatment</td>
              <td width="79%" height="53" align="left" valign="top" class="tblonlybtm">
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
                                    <td align="left" valign="top" class="addrfont"><strong>{{$consult_treat_data['items']['TreatName5']}}</strong></td>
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
In case of severe redness,pain,decreased vision or any other emergency,please call <span style="font-size:11px;">8482858804.</span></span></td>
</tr>
@endif
        
        </table>
            </td>
            </tr>
            @endif
          </table></td>
        </tr>
        @if($consult_data['items']['ReviewDay'] != 0)
        <tr>
          <td height="100" align="right" valign="bottom" class="tblrightbtm txtallheading" style="padding-right: 20px;padding-bottom:10px;">
          <span style="font-family: Shivaji01;font-size: 15px;">tumacyaa PauZIla tPaasaNaIcaI tairK        Aaho </span>
         
                                {{date("d M Y", strtotime(str_replace('-', '/',$consult_data['items']['AppointDate'])))}}
                                <span style="font-size: 7pt;font-family:Poppins semi;">(डोळ्याचा त्रास असल्यास तारखेआधी तपासणी करावी)</span>
                                @if(trim($consult_data['items']['ClinicName'] ?? '') !== '')
    for {{ trim($consult_data['items']['ClinicName']) }}
    @if(trim($consult_data['items']['AppTime'] ?? '') !== '')
    <span class="txtallheading"> @ {{date("h:i a", strtotime(str_replace('-', '/',$consult_data['items']['AppTime'])))}}</span>
    @endif
    @endif
                            </td>
        </tr>
        @endif
        @endif
</table>
            </td>
        </tr>

    </table>
    <br>
    <br>
    <div class="divFooter">
    <table width="700" border="0" cellspacing="0" cellpadding="0" class="print-table">
        <?php if($opto_data['items']['PrintGls'] == 1){?>
            <tr>
                <td>
                    <table width="100%" border="0" cellspacing="2" cellpadding="2">
                        <tr>
                            <td colspan="2" align="left" valign="top" class="txtallheading"><strong>Prescription of Eye
                                    Glasses</strong></td>
                        </tr>
                        <tr>
                            <td width="50%" align="center" valign="top" class="txtfundus"><strong>RE</strong></td>
                            <td width="50%" align="center" valign="top" class="txtfundus"><strong>LE</strong></td>
                        </tr>
                        <tr>
                          <td width="50%" align="center" valign="top" class="txtfundus"><table width="100%" border="0" cellspacing="0" cellpadding="3" class="tblborder">
                            <tr>
                              <td width="12%" align="center" valign="top" class="txtallvalues">SPH</td>
                              <td width="12%" align="center" valign="top" class="txtallvalues">CYL</td>
                              <td width="12%" align="center" valign="top" class="txtallvalues">AXIS</td>
                              <td width="12%" align="center" valign="top" class="txtallvalues">VISION</td>
                            </tr>
                            <tr>
                            <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrSphRe']}}</td>
                            <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrCylRe']}}</td>
                            <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrAxisRe']}}</td>
                            <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrVaGlassRe']}}</td>
  
                            </tr>
                            <tr>
                              <td colspan="3" align="center" valign="top" class="tdbrd">Pls Add
                              {{$opto_data['items']['SrNearAddRe']}} </td>
                              <td align="center" valign="top" class="tdbrd1">{{$opto_data['items']['SrNvRe']}}</td>
                            </tr>
                          </table></td>
                          <td width="50%" align="center" valign="top" class="txtfundus"><table width="100%" border="0" cellspacing="0" cellpadding="3" class="tblborder">
                            <tr>
                              <td width="12%" align="center" valign="top" class="txtallvalues">SPH</td>
                              <td width="12%" align="center" valign="top" class="txtallvalues">CYL</td>
                              <td width="12%" align="center" valign="top" class="txtallvalues">AXIS</td>
                              <td width="12%" align="center" valign="top" class="txtallvalues">VISION</td>
                            </tr>
                            <tr>
                            <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrSphLe']}}</td>
                            <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrCylLe']}}</td>
                            <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrAxisLe']}}</td>
                            <td align="center" valign="top" class="tdbrd">{{$opto_data['items']['SrVaGlassLe']}}</td>
                            </tr>
                            <tr>
                              <td colspan="3" align="center" valign="top" class="tdbrd">Pls Add
                              {{$opto_data['items']['SrNearAddLe']}} </td>
                              <td align="center" valign="top" class="tdbrd1">{{$opto_data['items']['SrNvLe']}}</td>
                            </tr>
                          </table></td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
              <td align="left" valign="top">&nbsp;</td>
            </tr>
            <tr>
                <td align="left" valign="top">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                                <tr>
                            <td align="left" valign="top" class="smalltextfont"><strong>Instruction to dispensing
                                    optician:-</strong> <span style="">{{$opto_data['items']['Remarks']}}</span></td>
                        </tr>
                                                <tr>
                            <td align="left" valign="top" class="smalltextfont">
                                <table width="100%" height="80" border="0" cellpadding="3" cellspacing="0"
                                    class="tblborder print-table">
                                    <tr>
                                        <!-- <td width="488" height="31" align="left" valign="bottom" class="txtfundus">Your next appointment is on <span class="txtallheading">15 Aug 2022</span></td> -->
                                        <td width="213" align="right" valign="bottom" class="txtallheading">
                                        @include('opd.partials.consultant-print-sign')
                                        {{date("d/m/Y", strtotime(str_replace('-', '/',$consult_data['items']['VisitDate'])))}} {{date("h:i a")}}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <?php } ?>
        </table>
        

        <table width="700" border="0" cellspacing="0" cellpadding="3">
            <tr>
                <td width="422" align="left" valign="middle" class="txtallheading">Working Hours :&nbsp; 08:00 AM -
                    08:00 PM
                    <br>
                    OPD Hours&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: &nbsp;10:00 AM - 08:00 PM
                </td>
                <td width="278" align="right" valign="middle" class="txtallheading">Sunday Closed </td>
            </tr>
        </table>
    </div>
    </div>
</body>

</html>