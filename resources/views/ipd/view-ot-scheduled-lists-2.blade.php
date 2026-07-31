

<!DOCTYPE>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SANJEEVAN HOSPITAL OT LIST</title>
<style type="text/css">
body {
	margin-left: 20px;
	margin-top: 0px;
	margin-right: 50px;
	margin-bottom: 0px;
}
.style2 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 16px;
	font-weight: bold;
}
.style10 {font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; }
@media        print {
        @page        {
            margin-top: 10px;
            margin-left: 50px;
            margin-right: 0px;
            margin-bottom: 0px;
        }

        @page        :footer {
            display: none
        }

        .noPrint {
            display: none;
        }

        @page        :header {
            display: none
        }
    }

    @media        print {
        a[href]:after {
            content: none !important;
        }
    }
.style25 {font-family: Arial; font-size: 12; }
.style26 {font-family: Arial;font-size: 12}
.addrfont {	font-family: "Poppins ExtraLight";
	font-size: 8pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	
	color: #000000;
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
.tophdfnt {	font-family: "Poppins Medium";
	font-size: 14pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	letter-spacing: 0.2mm
	color: #000000;
	letter-spacing: 0.3mm;
}
.txtdrname {	font-family: "Poppins Light";
	font-size: 9pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	
	color: #000000;
}
.txtnabhlogo {	font-family: "Poppins Medium";
	font-size: 6pt;
	font-style: normal;
	line-height: normal;
	font-weight: normal;
	font-variant: normal;
	letter-spacing: 0.2mm
	color: #000000;
	letter-spacing: 0.3mm;
}
</style></head>

<body>
<table width="1050" border="0" cellspacing="0" cellpadding="0">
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

<table width="1050" border="0" cellspacing="2" cellpadding="2">
<tr class="noPrint">
            <td style="float:right;"><button align="center" style="text-align:center;font-size: 18px;width: 100px;"
                    onclick="window.print();" class="noPrint">Print</button>            </td>
  </tr>
  <tr>
    <td width="1123" align="center" valign="top" class="tophdfnt"> OT LIST [ DATED : {{date("d/m/Y", strtotime(str_replace('-', '/',$ScheduleDate)))}} ] </td>
  </tr>
</table>
<table width="1050" class="tdbrd1" cellspacing="0" cellpadding="5">
  <tr>
    <td width="33" align="center" valign="top" class="tdbrd1"><span class="style10">Sr.No</span></td>
    <!-- <td width="70" align="left" valign="top"><span class="style10">OT Sch ID</span></td> -->
    <td width="100" align="left" valign="top" class="tdbrd1"><span class="style10">Name</span></td>
    <td width="29" align="center" valign="top" class="tdbrd1"><span class="style10">Package Name</span></td>
    <td width="50" align="center" valign="top" class="tdbrd1"><span class="style10">Amount </span></td>
    <td width="70" align="center" valign="top" class="tdbrd1"><span class="style10">Advance </span></td>
    <td width="70" align="center" valign="top" class="tdbrd1"><span class="style10">Cash Paid </span></td>
    <td width="70" align="center" valign="top" class="tdbrd1"><span class="style10">Online Paid</span></td>
    <td width="70" align="center" valign="top" class="tdbrd1"><span class="style10">Anaethetia</span></td>
    <td width="70" align="center" valign="top" class="tdbrd1"><span class="style10">Remark</span></td>
    
  </tr>
    
                     
  @php $i=1;@endphp
  @if($cnt>0)
        @foreach($data as $result)
            <tr>
    <td align="center" valign="top" class="tdbrd1"><span class="style25">{{$i}}</span></td>
    <td align="left" valign="top" class="tdbrd1"><span class="style25">{{$result->PatientName}} - <br> {{$result->MrdNo}} / {{$result->id}}</span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26">{{$result->Package}}</span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26">{{$result->Amount}}</span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26"></span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26"></span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26"></span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26">{{$result->Ga}}</span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26"></span></td>


  </tr>
  @php $i++;@endphp
        @endforeach
        @endif
        @php $i2=$i;@endphp
        @if($cnt2>0)
        @foreach($data2 as $result2)
            <tr>
    <td align="center" valign="top" class="tdbrd1"><span class="style25">{{$i2}}</span></td>
    <td align="left" valign="top" class="tdbrd1"><span class="style25">{{$result2->PatientName}} - <br>{{$result2->MrdNo}} / {{$result2->id}}</span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26">{{$result2->Package}}</span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26">{{$result2->Amount}}</span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26"></span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26"></span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26"></span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26">{{$result2->Ga}}</span></td>
    <td align="center" valign="top" class="tdbrd1"><span class="style26"></span></td>

  </tr>
  @php $i2++;@endphp
        @endforeach
        @endif
</table>


</body>
</html>
