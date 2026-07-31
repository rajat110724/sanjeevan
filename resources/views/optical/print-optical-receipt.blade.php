

<!DOCTYPE>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <title></title>
    <style type="text/css">

.style19 {font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; }
.style24 {font-family: Arial, Helvetica, sans-serif; font-size: 14px; }
.tobkcss {
	background-image: url({{url('bkimg1.jpg')}});
	
}
.style39 {font-size: 12}
.style41 {color: #FFFFFF}
body {
	margin-left: 80px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
.style44 {font-family: Arial, Helvetica, sans-serif; font-size: 12px; }
.style46 {
	color: #FFFFFF;
	font-family: Arial, Helvetica, sans-serif;
	font-size: 12px;
}
@media  print{ 
  @page  {
    margin-top: 30px;
    margin-bottom: 30px;
  }
  .noPrint {
            display: none;
        }

}
.style49 {
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	font-size: 24px;
}
    </style>
<script type="text/javascript">
//window.print();
</script>


<body>
<table width="548" border="1" align="left" cellpadding="0" cellspacing="0">
   <tr class="noPrint">
            <td style="float:right;"><button align="center" style="text-align:center;font-size: 18px;width: 100px;"
                    onclick="window.print();" class="noPrint">Print</button>            </td>
  </tr>
  <tr>
    <td width="548" height="82" align="left" valign="top" ><table width="100%" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td width="63%"><span class="style49">Vision Opticals </span></td>
        <td width="37%" rowspan="4" align="center" valign="middle"><br>
            <table width="100%" border="0" cellspacing="3" cellpadding="3">
          <tr>
            <td><div align="center" class="style49">INVOICE</div></td>
          </tr>
          <tr>
            <td class="style19"><div align="center">GST NO -27AMIPV2074PIZ8 </div></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td class="style19">Sanjeevan Hospital </td>
        </tr>
      <tr>
        <td class="style19">VMV Road, Rathi Nagar, Amravati </td>
        </tr>
      <tr>
        <td class="style19">Mob : 7620466057</td>
        </tr>
    </table></td>
  </tr>
  
  <tr>
    <td height="502" align="right" valign="top"><table width="100%" border="0" cellspacing="3" cellpadding="3">
      <tr>
        <td width="5%">&nbsp;</td>
        <td width="55%" align="left" valign="top"><strong>Invoice To : </strong></td>
        <td width="9%">&nbsp;</td>
        <td width="12%">&nbsp;</td>
        <td width="20%"><span class="style19">Invoice No : </span></td>
        <td width="30%">&nbsp;{{$data->BillNo}}</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td align="left" valign="top"><strong>{{$data->PatientName}} </strong></td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td width="20%"><span class="style19">Invoice Date : </span></td>
        <td>&nbsp;{{date("d/m/Y", strtotime(str_replace('-', '/',$data->SaleDate)))}}</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td align="left" valign="top" width="20%"><span class="style24">Phone : {{$data->MobileNo}}</span></td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td><span class="style24">Age / Gender : </span></td>
        <td><span class="style39">{{$data->AgeGender}}</span></td>
      </tr>
      
      <!--<tr>
        <td>&nbsp;</td>
        <td align="left" valign="top"><span class="style24">Address : </span></td>
        <td>&nbsp;Warud</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>-->
    </table>
      <table width="92%" border="0" align="center" cellpadding="2" cellspacing="2">
        <tr>
          <td width="34%">&nbsp;</td>
          <td width="23%">&nbsp;</td>
          <td width="18%">&nbsp;</td>
          <td width="25%">&nbsp;</td>
        </tr>
        <tr>
          <td height="47" colspan="4" background="{{url('titleimg1.jpg')}}">&nbsp;</td>
        </tr>
        @php $i=1;@endphp
                    @foreach($data2 as $result)
                 <tr>
          <td align="center" valign="top"><span class="style44">{{$result->FrameName}}</span></td>
          <td align="center" valign="top"><span class="style44">{{$result->Rate}}</span></td>
          <td align="center" valign="top"><span class="style44">{{$result->Qty}}</span></td>
          <td align="center" valign="top"><span class="style44">{{$result->Qty * $result->Rate}}</span></td>
        </tr>
        @if($result->GlassName != '')
                  <tr>
          <td align="center" valign="top"><span class="style44">{{$result->GlassName}}</span></td>
          <td align="center" valign="top"><span class="style44"></span></td>
          <td align="center" valign="top"><span class="style44">1</span></td>
          <td align="center" valign="top"><span class="style44">{{$result->GlassRate}}</span></td>
        </tr>
        @endif
                    @php $i++;@endphp
                    @endforeach
                                                                      
        <tr>
          <td align="center" valign="top">&nbsp;</td>
          <td align="center" valign="top">&nbsp;</td>
          <td align="center" valign="top">&nbsp;</td>
          <td align="center" valign="top">&nbsp;</td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td colspan="2" align="center" valign="top"><img src="{{url('note.jpg')}}" width="300" height="150" /></td>
          <td align="center" valign="top"><table width="100%" border="0" cellspacing="3" cellpadding="3">
            <tr>
              <td align="left" valign="top"><span class="style44">Total</span></td>
            </tr>
            <tr>
              <td align="left" valign="top"><span class="style44">Advance</span></td>
            </tr>
            <tr>
              <td align="left" valign="top" bgcolor="#333333"><span class="style41">Balance</span></td>
            </tr>
          </table></td>
          <td align="right" valign="top"><table width="100%" border="0" cellspacing="3" cellpadding="3">
          <tr>
              <td align="right" valign="top"><span class="style44">{{$data->SubTotal}}</span></td>
            </tr>
            <tr>
              <td align="right" valign="top"><span class="style44">{{$data->Advance}}</span></td>
            </tr>
            <tr>
              <td align="right" valign="top" bgcolor="#333333"><span class="style46">{{$data->NetAmount}}</span></td>
            </tr>
          </table></td>
        </tr>
        <tr>
          <td colspan="4" align="left" valign="top">Date of Delivery : </td>
        </tr>
        <tr>
          <td colspan="2" align="center" valign="top">&nbsp;</td>
          <td colspan="2" align="center" valign="top"><span class="style44">For Vision Opticals</span></td>
        </tr>
        <tr bgcolor="#333333">
          <td colspan="4" align="center" valign="top">&nbsp;<span class="style44" style="color: #FFFFFF;"><strong>Contact :</strong> 7620466057  &nbsp;&nbsp;&nbsp;&nbsp;
          <strong>Timing :</strong> Mor - 10:30 AM to  7:00 PM</span></td>
        </tr>
    </table>    </td>
  </tr>
</table>

<p style="page-break-after: always;">&nbsp;</p>
<table width="470" border="1" align="left" cellspacing="0" cellpadding="0">
  <tr>
    <td><table width="100%" border="0" cellspacing="2" cellpadding="3">
      <tr>
        <td width="14%" align="left" valign="top" class="style62"><span class="style24 style23 style80"><strong>Name : </strong></span></td>
        <td width="46%" align="left" valign="top" class="style62"><span class="style81">{{$data->PatientName}}</span></td>
        <td width="15%" align="left" valign="top" class="style62"><span class="style24 style23 style80"><strong>Date : </strong></span></td>
        <td width="25%" align="left" valign="top" class="style62"><span class="style81"><span class="commontxtfont">{{date("d/m/Y", strtotime(str_replace('-', '/',$data->SaleDate)))}}</span></span></td>
      </tr>
      <tr>
        <td align="left" valign="top" class="style62"><span class="style24 style23 style80"><strong>Mob : </strong></span></td>
        <td align="left" valign="top" class="style62"><span class="style81">{{$data->MobileNo}}</span></td>
        <td align="left" valign="top" class="style62"><span class="style24 style23 style80"><strong>Bill No: </strong></span></td>
        <td align="left" valign="top" class="style62"><span class="style81"><span class="commontxtfont">{{$data->BillNo}}</span></span></td>
      </tr>
      <tr>
        <td align="left" valign="top" class="style62 style23"><span class="style24 style80"><strong>Frame : </strong></span></td>
        <td align="left" valign="top" class="style62"><span class="style81"></span><span class="style81">{{$result->FrameName}}</span></td>
        <td align="left" valign="top" class="style62"><span class="style24 style23 style80"><strong>          Glasses : </strong></span></td>
        <td align="left" valign="top" class="style62">&nbsp;{{$result->GlassName}}</td>
      </tr>
      
    </table>
    <br />
    <table width="470" border="0" cellspacing="2" cellpadding="2">
      <tr>
        <td align="center" valign="top"><table width="100%" border="1" cellspacing="0" cellpadding="5">
          <tr>
            <td colspan="4" align="center" valign="top"><span class="style5">RE</span></td>
            </tr>
          <tr>
            <td width="25%" align="center" valign="top"><span class="style5">SPH</span></td>
            <td width="25%" align="center" valign="top"><span class="style5">CYL</span></td>
            <td width="25%" align="center" valign="top"><span class="style5">AXIS</span></td>
            
          </tr>
          <tr>
            <td align="center" valign="top">&nbsp;{{$data->SrSphRe}}</td>
            <td align="center" valign="top">&nbsp;{{$data->SrCylRe}}</td>
            <td align="center" valign="top">&nbsp;{{$data->SrAxisRe}}</td>
          
          </tr>
          <tr>
            <td colspan="2">&nbsp;{{$data->SrNearAddRe}}</td>
            <td colspan="2">&nbsp;</td>
            </tr>
        </table></td>
        <td width="50%" align="center" valign="top"><table width="100%" border="1" cellspacing="0" cellpadding="5">
          <tr>
            <td colspan="4" align="center" valign="top"><span class="style5">LE</span></td>
            </tr>
          <tr>
            <td width="25%" align="center" valign="top"><span class="style5">SPH</span></td>
            <td width="25%" align="center" valign="top"><span class="style5">CYL</span></td>
            <td width="25%" align="center" valign="top"><span class="style5">AXIS</span></td>
           
          </tr>
          <tr>
            <td align="center" valign="top">&nbsp;{{$data->SrSphLe}}</td>
            <td align="center" valign="top">&nbsp;{{$data->SrCylLe}}</td>
            <td align="center" valign="top">&nbsp;{{$data->SrAxisLe}}</td>
         
          </tr>
          <tr>
            <td colspan="2">&nbsp;{{$data->SrNearAddLe}}</td>
            <td colspan="2">&nbsp;</td>
            </tr>
        </table></td>
      </tr>
    </table></td>
  </tr>
</table>
</body>

</html>