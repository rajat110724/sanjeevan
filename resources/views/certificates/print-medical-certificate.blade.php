<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title></title>
<style type="text/css">

body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
.style1 {
	font-family: "Times New Roman", Times, serif;
	font-size: 18px;
	font-weight: bold;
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
</style></head>

<body>
<table width="700" border="2" cellspacing="0" cellpadding="0">
  <tr>
    <td align="left" valign="top"><table width="700" border="0" cellspacing="4" cellpadding="4">
    <tr class="noPrint">
            <td style="float:right;"><button align="center" style="text-align:center;font-size: 18px;width: 100px;"
                    onclick="window.print();" class="noPrint">Print</button>
            </td>
        </tr>
      <tr>
      <td align="center" valign="top"><img src="{{url('assets/img/toteyheading.jpg')}}"/></td>
      </tr>
      <tr>
        <td colspan="2" align="left" valign="top"><div align="center" class="style1">MEDICAL CERTIFICATE </div></td>
      </tr>
      <tr>
        <td colspan="2" align="left" valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" align="left" valign="top"><strong>MRD No : </strong>{{$result->MrdNo}}</td>
      </tr>
      <tr>
        <td colspan="1" align="left" valign="top"><strong>Patient Name : </strong>{{$result->PatientName}}</td>
        <td width="301" align="left" valign="top"><strong>Age : </strong>{{$result->Age}}</td>
      </tr>
      <tr>
       
        <td width="371" align="left" valign="top"><strong>Diagnosis : </strong>{{$result->Diagnosis}}</td>
      </tr>
      <tr>
        <td colspan="2" align="left" valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td height="333" colspan="2" align="left" valign="top">{!! $Details !!} </td>
      </tr>
      <tr>
        <td colspan="2" align="left" valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" align="left" valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" align="left" valign="top">Patient Signature &amp; / Or </td>
      </tr>
      <tr>
        <td colspan="2" align="left" valign="top">Thumb Impresssion </td>
      </tr>
      <tr>
        <td colspan="2" align="left" valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" align="left" valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2" align="right" valign="top">{{$result->consultant}} </td>
      </tr>
      <tr>
        <td colspan="2" align="right" valign="top">Date : {{date("d/m/Y", strtotime(str_replace('-', '/',$result->CreatedDate)))}}</td>
      </tr>
      <tr>
        <td colspan="2" align="right" valign="top" bgcolor="#0099CC">&nbsp;</td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
</html>
