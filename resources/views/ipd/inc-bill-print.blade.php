<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<style type="text/css">
    @page {
        size: A4;
        margin: 8mm 10mm;
    }

    html, body.bill-print-doc {
        margin: 0;
        padding: 0;
        width: 100%;
        background: #fff;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    body.bill-print-doc {
        font-family: Poppins, Arial, Helvetica, sans-serif;
        max-width: 210mm;
        margin: 0 auto;
        box-sizing: border-box;
    }

    table.bill-print-page {
        width: 100%;
        max-width: 210mm;
        margin: 0 auto;
        border: 0;
        border-collapse: collapse;
        box-sizing: border-box;
    }

    table,
    th,
    td {
        border: 1px solid #CCCCCC;
        border-collapse: collapse;
    }

    .font {
        font-family: Arial;
    }

    .mainheading {
        font-size: 12px;
    }

    .subheading {
        font-size: 12px;
    }

    .addrfont {
        font-family: "Poppins Light", Poppins, sans-serif;
        font-size: 9pt;
        line-height: 1.35;
        font-weight: normal;
        color: #000000;
    }

    .tdbrd1 {
        border: 1px solid #ada9a9;
        border-collapse: collapse;
        font-family: Poppins, sans-serif;
        font-size: 11px;
        line-height: 1.35;
        font-weight: normal;
        color: #4C4C4C;
    }

    .tophdfnt {
        font-family: "Poppins Medium", Poppins, sans-serif;
        font-size: 13pt;
        line-height: 1.3;
        font-weight: normal;
        color: #000000;
        letter-spacing: 0.3mm;
    }

    .txtdegree {
        border-collapse: collapse;
        font-family: "Poppins Light", Poppins, sans-serif;
        font-size: 8pt;
        line-height: 1.35;
        font-weight: normal;
        color: #424242;
        word-spacing: normal;
    }

    .txtdrname {
        font-family: "Poppins Light", Poppins, sans-serif;
        font-size: 9pt;
        line-height: 1.35;
        font-weight: normal;
        color: #000000;
    }

    .alltextfont {
        font-family: Poppins, sans-serif;
        font-size: 12px;
        line-height: 1.45;
        font-weight: normal;
        color: #4C4C4C;
    }

    .txtnabhlogo {
        font-family: "Poppins Medium", Poppins, sans-serif;
        font-size: 7pt;
        line-height: 1.3;
        font-weight: normal;
        color: #000000;
        letter-spacing: 0.2mm;
    }

    .tblborder {
        border: 1px solid #ada9a9;
        border-collapse: collapse;
        width: 100%;
    }

    .tdbrd {
        border: 1px solid #ada9a9;
        border-collapse: collapse;
        font-family: "Poppins Medium", Poppins, sans-serif;
        font-size: 8pt;
        line-height: 1.45;
        font-weight: normal;
        color: #424242;
        word-spacing: normal;
        letter-spacing: 0.2mm;
        padding: 5px 6px;
    }

    .txtallheading {
        font-family: "Poppins SemiBold", Poppins, sans-serif;
        font-size: 9pt;
        line-height: 1.45;
        font-weight: normal;
        color: #000000;
        padding: 5px 6px;
        border: 1px solid #ada9a9;
    }

    .txtallvalues {
        border: 1px solid #ada9a9;
        border-collapse: collapse;
        font-family: "Poppins Light", Poppins, sans-serif;
        font-size: 8pt;
        line-height: 1.45;
        font-weight: normal;
        color: #424242;
        word-spacing: normal;
        padding: 5px 6px;
    }

    .bill-print-nowrap {
        white-space: nowrap;
    }

    .bill-letterhead td {
        padding: 3px 4px;
    }

    .bill-section {
        margin: 14px 0 0 0;
        padding: 0;
        width: 100%;
        border: none;
        border-collapse: collapse;
    }

    .bill-section td {
        padding: 0;
        border: none;
    }

    .bill-gap-row td {
        height: 14px;
        padding: 0 !important;
        border: none !important;
        background: #fff !important;
        line-height: 0;
        font-size: 0;
    }

    .bill-header-bar-cell {
        border: 1px solid #ada9a9 !important;
    }

    .bill-header-bar td,
    td.bill-header-bar {
        padding: 7px 8px;
        line-height: 1.35;
    }

    .bill-patient-block {
        padding: 0 !important;
        border: none !important;
    }

    .bill-patient-block .tblborder td {
        padding: 5px 6px;
        line-height: 1.45;
    }

    .bill-info-box {
        border: 1px solid #ada9a9;
        width: 100%;
        box-sizing: border-box;
        margin-top: 14px;
    }

    .bill-info-box:first-child {
        margin-top: 0;
    }

    .bill-info-box table {
        border-collapse: collapse;
        border: none;
        width: 100%;
    }

    .bill-info-box table td {
        border: 1px solid #ada9a9 !important;
    }

    .bill-info-box > table.tblborder {
        margin-top: 0 !important;
        width: 100%;
    }

    .bill-info-box > table.tblborder + table.tblborder {
        margin-top: -1px;
        border-top: 1px solid #ada9a9;
    }

    .bill-details-heading-row td {
        padding: 7px 8px !important;
    }

    .bill-details-content-row > td {
        padding: 0 !important;
    }

    .bill-details-table {
        width: 100%;
        border-collapse: collapse;
        border: none;
    }

    .bill-details-table td {
        padding: 6px 8px;
        line-height: 1.45;
        border: 1px solid #ada9a9 !important;
    }

    .bill-details-table tr:first-child td {
        padding-top: 8px;
        padding-bottom: 8px;
    }

    .bill-details-table tr:last-child td {
        padding-top: 10px;
        padding-bottom: 8px;
    }

    .bill-footer td {
        padding: 8px 20px 16px 10px;
        vertical-align: top;
    }

    .bill-stamp-area td {
        height: 72px;
        min-height: 72px;
        padding: 0 20px 0 10px;
        border: none !important;
        background: #fff !important;
        line-height: 0;
        font-size: 0;
        vertical-align: bottom;
    }

    @media print {
        @page {
            size: A4;
            margin: 8mm 10mm;
        }

        html, body.bill-print-doc {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 0;
        }

        table.bill-print-page {
            width: 100%;
            max-width: none;
        }

        .bill-header-bar td,
        td.bill-header-bar {
            padding: 7px 8px !important;
        }

        .bill-section {
            margin-top: 14px !important;
        }

        .bill-gap-row td {
            height: 14px !important;
            border: none !important;
        }

        .bill-info-box {
            margin-top: 14px !important;
        }

        .bill-info-box:first-child {
            margin-top: 0 !important;
        }

        .bill-details-heading-row td {
            padding: 7px 8px !important;
        }

        .bill-details-content-row > td {
            padding: 0 !important;
        }

        .bill-info-box table td {
            border: 1px solid #ada9a9 !important;
        }

        .bill-details-table td {
            padding: 6px 8px !important;
            border: 1px solid #ada9a9 !important;
        }

        .bill-footer td {
            padding: 8px 20px 16px 10px !important;
        }

        .bill-stamp-area td {
            height: 72px !important;
            min-height: 72px !important;
            border: none !important;
        }
    }
</style>
</head>
<script type="text/javascript">
  window.print();
  window.onafterprint = window.close;	
</script>
@php $number = $data[0]->GrossAmt;@endphp
<?php
$no = floor($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'one', '2' => 'two',
    '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
    '7' => 'seven', '8' => 'eight', '9' => 'nine',
    '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
    '13' => 'thirteen', '14' => 'fourteen',
    '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
    '18' => 'eighteen', '19' =>'nineteen', '20' => 'twenty',
    '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
    '60' => 'sixty', '70' => 'seventy',
    '80' => 'eighty', '90' => 'ninety');
   $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result2 = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';
  ?>
<body class="bill-print-doc">
<table class="bill-print-page" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0" class="tdbrd1 bill-letterhead">
      <tr>
        <td width="13%" rowspan="2" align="center" valign="middle" class="tdbrd1"><img
                                src="{{url('VLOGO2.jpg')}}" width="75" height="86" /></td>
        <td colspan="2" align="left" valign="top" class="tdbrd1"><table width="99%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="64%" class="tophdfnt"><div align="center">Sanjeevan Hospital </div></td>
            </tr>
            <tr>
              <td class="addrfont"><div align="center">V.M.V Road, Rathi Nagar, Amravati | 0721-2664880 | Mob :
                9370109617 </div></td>
            </tr>
        </table></td>
        <td width="17%" rowspan="2" align="center" valign="middle" class="tdbrd1"><table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="15%" align="center" valign="middle"><img style="width:80%;"
                                            src="{{url('nabhlogo2.png')}}" /></td>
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
        <td width="36%" align="left" valign="top"><table width="90%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td align="center" valign="middle" class="txtdrname"><strong>Dr. Neeta
                Vyawahare</strong></td>
            </tr>
            <tr>
              <td align="center" valign="top" class="txtdegree">MBBS, DO (Opthal) </td>
            </tr>
            <tr>
              <td align="center" valign="top" class="txtdegree">Regd. No. 070595</td>
            </tr>
        </table></td>
        <td width="34%" align="center" valign="top"><table width="80%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td align="center" valign="middle" class="txtdrname"><strong>Dr. Pravin
                Vyawahare</strong> </td>
            </tr>
            <tr>
              <td align="center" valign="top" class="txtdegree">MBBS, MS (Opthal)</td>
            </tr>
            <tr>
              <td align="center" valign="top" class="txtdegree"> Regd. No. 65374</td>
            </tr>
        </table></td>
      </tr>
    </table>
      <table width="100%" border="0" cellspacing="0" cellpadding="0" class="bill-section">
        <tr>
          <td align="center" valign="middle" bgcolor="#CCCCCC" class="tophdfnt bill-header-bar bill-header-bar-cell">HOSPITAL BILL</td>
        </tr>
        <tr>
          <td class="bill-patient-block">
            <div class="bill-info-box">
              <table width="100%" border="0" cellpadding="2" cellspacing="0" class="tblborder">
                <tr>
                  <td width="21%" align="left" valign="middle" class="tdbrd">Name/Age/Gender</td>
                  <td width="39%" align="left" valign="middle" class="txtallheading" style="font-size: 10pt;">{{ $data[0]->PatientName }} / {{ $data[0]->AgeGender }}</td>
                  <td width="10%" align="left" valign="middle" class="tdbrd">MRD No</td>
                  <td width="10%" align="center" valign="middle" class="txtallheading" style="font-size: 10pt;">{{ $data[0]->MrdNo }}</td>
                  <td width="7%" align="center" valign="middle" class="tdbrd">Mobile</td>
                  <td width="13%" align="center" valign="middle" class="txtallvalues">{{ $data[0]->Phone }}</td>
                </tr>
                <tr>
                  <td width="21%" align="left" valign="middle" class="tdbrd">Address</td>
                  <td width="25%" align="left" valign="middle" class="txtallvalues">{{ strtoupper($data[0]->Address ?? '') }}</td>
                  <td width="12%" align="center" valign="middle" class="tdbrd bill-print-nowrap">Bill No</td>
                  <td width="14%" align="center" valign="middle" class="txtallheading bill-print-nowrap" style="font-size: 10pt;">{{ $BillNo }}</td>
                  <td width="14%" align="center" valign="middle" class="tdbrd bill-print-nowrap">Bill Date</td>
                  <td width="14%" align="center" valign="middle" class="txtallvalues bill-print-nowrap">{{ date('d/m/Y', strtotime(str_replace('-', '/', $data[0]->BillDate))) }}</td>
                </tr>
              </table>
              <table width="100%" border="0" cellspacing="0" cellpadding="2" class="tblborder">
                <tr>
                  <td width="21%" align="left" valign="top" class="tdbrd">Date of Admission</td>
                  <td width="13%" align="center" valign="top" class="tdbrd">&nbsp;{{ date('d/m/Y', strtotime(str_replace('-', '/', $data[0]->AdmissionDate))) }}</td>
                  <td width="18%" align="center" valign="top" class="tdbrd">Date of Operation</td>
                  <td width="18%" align="center" valign="top" class="tdbrd">&nbsp;{{ date('d/m/Y', strtotime(str_replace('-', '/', $data[0]->OperationDate))) }}</td>
                  <td width="17%" align="center" valign="top" class="tdbrd">Date of Discharge</td>
                  <td width="13%" align="center" valign="top" class="tdbrd">&nbsp;{{ date('d/m/Y', strtotime(str_replace('-', '/', $data[0]->DischargeDate))) }}</td>
                </tr>
              </table>
            </div>
            <div class="bill-info-box">
              <table width="100%" border="0" cellspacing="0" cellpadding="0" class="tblborder">
                <tr>
                  <td width="21%" align="left" valign="top" class="txtallvalues"><strong>&nbsp;Diagnosis</strong></td>
                  <td align="left" valign="top" class="txtallvalues" style="font-size: 9pt; color: #000; font-family: 'Poppins SemiBold';">&nbsp;{{ $data[0]->Diagnosis }}</td>
                </tr>
                <tr>
                  <td width="21%" align="left" valign="top" class="txtallvalues"><strong>&nbsp;Procedure done</strong></td>
                  <td align="left" valign="top" class="txtallvalues" style="font-size: 9pt; color: #000; font-family: 'Poppins SemiBold';">&nbsp;{{ $operationNotes }}</td>
                </tr>
                @if(strcasecmp($data[0]->BillType ?? '', 'Cashless') === 0)
                <tr>
                  <td width="21%" align="left" valign="top" class="txtallvalues"><strong>&nbsp;TPA Company</strong></td>
                  <td align="left" valign="top" class="txtallvalues" style="font-size: 9pt; color: #000; font-family: 'Poppins SemiBold';">&nbsp;{{ $data[0]->TpaCompany ?? '' }}</td>
                </tr>
                <tr>
                  <td width="21%" align="left" valign="top" class="txtallvalues"><strong>&nbsp;Name OF Insurance Company</strong></td>
                  <td align="left" valign="top" class="txtallvalues" style="font-size: 9pt; color: #000; font-family: 'Poppins SemiBold';">&nbsp;{{ $data[0]->InsuranceComp ?? '' }}</td>
                </tr>
                <tr>
                  <td width="21%" align="left" valign="top" class="txtallvalues"><strong>&nbsp;Policy No</strong></td>
                  <td align="left" valign="top" class="txtallvalues" style="font-size: 9pt; color: #000; font-family: 'Poppins SemiBold';">&nbsp;{{ $data[0]->PolicyNo ?? '' }}</td>
                </tr>
                <tr>
                  <td width="21%" align="left" valign="top" class="txtallvalues"><strong>&nbsp;Claim ID No</strong></td>
                  <td align="left" valign="top" class="txtallvalues" style="font-size: 9pt; color: #000; font-family: 'Poppins SemiBold';">&nbsp;{{ $data[0]->ClainNo ?? '' }}</td>
                </tr>
                @endif
              </table>
            </div>
          </td>
        </tr>
        <tr class="bill-gap-row">
          <td>&nbsp;</td>
        </tr>
        <tr class="bill-details-heading-row">
          <td align="center" valign="top" bgcolor="#CCCCCC" class="alltextfont bill-header-bar bill-header-bar-cell"><strong>DETAILS</strong></td>
        </tr>
        <tr class="bill-gap-row">
          <td>&nbsp;</td>
        </tr>
        <tr class="bill-details-content-row">
          <td>
            <div class="bill-info-box" style="margin-top: 0;">
            <table width="100%" border="0" cellspacing="0" cellpadding="0" class="bill-details-table tblborder">
            <tr>
              <td width="76%" align="left" valign="top" bgcolor="#CCCCCC" class="alltextfont ">Particulars</td>
              <td width="24%" align="right" valign="top" bgcolor="#CCCCCC" class="alltextfont ">Amount</td>
            </tr>
            @foreach($data2 as $result)
                        <tr>
            <td align="left" valign="top" class="alltextfont">&nbsp;{{$result->Name}}</td>
            <td align="right" valign="top" class="alltextfont">&nbsp;&#8377;{{number_format($result->Amount,2)}}</td>
          </tr>
            @endforeach
            <tr>
            <td align="right" valign="top" class="alltextfont"><strong>Subtotal : </strong> </td>
            <td align="right" valign="top" class="alltextfont"><strong>&nbsp;&#8377;{{number_format($data[0]->SubTotal,2)}}</strong></td>
          </tr>
            <!-- <tr>
            <td align="right" valign="top"><span class="style65">Balance : </span></td>
            <td align="right" valign="top">&nbsp;&#8377;0.00</td>
          </tr>
          <tr>
            <td align="right" valign="top"><span class="style65">Gross Amount : </span></td>
            <td align="right" valign="top">&nbsp;&#8377;18,000.00</td>
          </tr> -->
          <tr>
            <td align="left" valign="top" class="alltextfont">
            <strong> In Words : <?php echo $result2 . "Rupees  " . $points . "";?>  </strong><br>
              <strong>Payment Mode : </strong> {{$data[0]->PayMode}}
            </td>
            <td align="right" valign="top">&nbsp;</td>
          </tr>
          
            
            </table>
            </div>
          </td>
        </tr>
        <tr class="bill-stamp-area">
          <td align="right">&nbsp;</td>
        </tr>
        <tr class="bill-stamp-area">
          <td align="right">&nbsp;</td>
        </tr>
        <tr class="bill-footer">
          <td align="right" valign="top" class="alltextfont">
            For Sanjeevan Hospital </td>
        </tr>
        
    </table></td></tr>
</table>
</body>
</html>
