
<!DOCTYPE html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
<style type="text/css">
body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
.style3 {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 12px;
}
.style23 {font-family: Arial, Helvetica, sans-serif; font-size: 18px; font-weight: bold; }

@media print {
        a[href]:after {
            content: none !important;
        }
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

    .fontbold {
        font-weight: bold;
    }
</style></head>
<body>
<table width="700" border="0" cellspacing="2" cellpadding="2">
<tr class="noPrint">
            <td style="float:right;"><button align="center" style="text-align:center;font-size: 18px;width: 100px;"
                    onclick="window.print();" class="noPrint">Print</button>
            </td>
        </tr>
  <tr>
    <td colspan="2" align="left" valign="top"><div align="center" class="style23">Sanjeevan Hospital </div></td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top"><div align="center" class="style3">Rathi Nagar, Amravati - 444603 </div></td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top">------------------------------------------------------------------------------------------------------------------</td>
  </tr>
  @if($data->ConsentType == 1)
  <tr>
    <td colspan="2" align="left" valign="top"><div align="center" class="style23">GUARDED VISUAL PROGNOSIS CONSENT </div></td>
  </tr>
  @else 
  <tr>
    <td colspan="2" align="left" valign="top"><div align="center" class="style23">HIGH RISK CONSENT </div></td>
  </tr>
  @endif
  <tr>
    <td colspan="2" align="left" valign="top"><table width="100%" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td width="9%" align="left" valign="top"><strong>Name : </span></strong></td>
        <td width="33%" align="left" valign="top">&nbsp;{{$data->txtptname}}</td>
        <td width="12%" align="left" valign="top"><strong>MRD No : </strong></td>
        <td width="14%" align="left" valign="top">&nbsp;{{$data->txtmrdno}}</td>
        <td width="16%" align="left" valign="top"><strong>Age / Gender : </strong></td>
        <td width="16%" align="left" valign="top">&nbsp;{{$data->txtage}}</td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td width="237" align="left" valign="top"><strong>Proposed Treatment / Surgery </strong></td>
    <td width="442" align="left" valign="top">&nbsp;{{$data->txtsurgerytreatment}}</td>
  </tr>
  <tr>
    <td align="left" valign="top"><strong>Diagnosis : </strong></td>
    <td align="left" valign="top">&nbsp;{{$data->txtdiagnosis}}</td>
  </tr>
  <tr>
    <td align="left" valign="top"><strong>Investigations / Diagnostic Test Performed : </strong></td>
    <td align="left" valign="top">&nbsp;{{$data->txtinvestigation}}</td>
  </tr>
  <tr>
    <td align="left" valign="top"><strong>Fitness for treatment / Surgery given by : </strong></td>
    <td align="left" valign="top">&nbsp;{{$data->txtfitness}}</td>
  </tr>
  <tr>
    <td align="left" valign="top"><strong>Prognosis / Possible Complication / Nature of Risk : </strong></td>
    <td align="left" valign="top">&nbsp;{{$data->txtprognosis}}</td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top">I have been explained the above details and terms in the language {{$data->Language}} that i understand. </td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top">I state the Doctor has answered all my questions to my satisfaction regarding the proposed treatment / surgery and any alternative modes of treatment. </td>
  </tr>
  
  <tr>
    <td colspan="2" align="left" valign="top">I have been explained and understand that despite the best efforts there can be no assurance about the result of proposed treatment / surgery </td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top">I further state &amp; confirm that I have not been given any guarantee or warranty about the result of proposed treatment / surgery </td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top">I have beed explained and have understood that despite all precautions, complications may even result in death or serious disability / loss of vision of eye. </td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top">I have signed this consent voluntarily out of my free will and without any kind of pressure or coercion. </td>
  </tr>
  
  <tr>
    <td colspan="2" align="left" valign="top">------------------------------------------------------------------------------------------------------------------<br />
      ------------------------------------------------------------------------------------------------------------------</td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top"><table width="100%" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td width="57%" align="left" valign="top"><strong>Signature / Thumb Impression of Patient (Parent in case of Minor)</strong></td>
        <td width="43%" align="left" valign="top"><strong> Date &amp; Time : {{date("d/m/Y", strtotime(str_replace('-', '/',$data->dtentrydate)))}} - {{date("h:i a", strtotime(str_replace('-', '/',$data->dtentrytime)))}}</strong></td>
      </tr>
      <tr>
        <td align="left" valign="top"><strong>Name of Patient : </strong> {{$data->txtptname}}</td>
        <td align="left" valign="top"><strong>Place : </strong> {{$data->txtplace}}</td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top"><table width="100%" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td colspan="2" align="left" valign="top"><strong>Signature / Thumb Impression of Witness </strong></td>
        <td colspan="2" align="left" valign="top"><strong>Signature / Thumb Impression of Witness 2 </strong></td>
      </tr>
      <tr>
        <td colspan="2" align="left" valign="top"><strong>Name of Witness : </strong> {{$data->txtwitness1}}</td>
        <td colspan="2" align="left" valign="top"><strong>Name of Witness2 :</strong> {{$data->txtwitness2}}</td>
      </tr>
      <tr>
        <td width="30%" align="left" valign="top"><strong>Relation </strong> {{$data->txtrelationship1}}</td>
        <td width="18%" align="left" valign="top"><strong>Contact</strong> {{$data->txtcontactno1}}</td>
        <td width="29%" align="left" valign="top"><strong>Relation </strong> {{$data->txtrelationship2}}</td>
        <td width="23%" align="left" valign="top"><strong>Contact</strong> {{$data->txtcontactno2}}</td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top"><strong>Declaration by Doctor </strong></td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top">I declare that I have explained the nature and consequences of the procedure to be performed, and discussed the risks that particularly concern the patient. </td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top">I have given an opportunity to ask questions and i have answered these. </td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2" align="left" valign="top"><table width="100%" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td width="63%" align="left" valign="top"><strong>Doctor's Signature </strong> </td>
        <td width="37%" align="left" valign="top"><strong>Date &amp; Time : </strong> {{date("d/m/Y", strtotime(str_replace('-', '/',$data->dtentrydate)))}} - {{date("h:i a", strtotime(str_replace('-', '/',$data->dtentrytime)))}}</td>
      </tr>
      <tr>
        <td align="left" valign="top"><strong>Doctor's Name : </strong> {{$drname}}</td>
        <td align="left" valign="top"><strong>Place : </strong> {{$data->txtplace}}</td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
</html>
