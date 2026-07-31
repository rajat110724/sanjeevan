<table class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
    <thead>
        <tr>
            <th colspan="2" style="text-align:center;font-size:17px;">Cash Payment</th>
            <th></th>
            <th colspan="2" style="text-align:center;font-size:17px;">Online Payment</th>
        <tr>
        <tr>
            <th id="Cash"><a href="javascript:void(0)" onclick="opdReport('Cash')" style="font-size:17px;">OPD</a></th>
            <td style="font-size:17px;">{{$opdcash}}</td>
            <td></td>
            <th id="Online"><a href="javascript:void(0)" onclick="opdReport('Online')" style="font-size:17px;">OPD</a></th>
            <td style="font-size:17px;">{{$opdmobile+$opdcoupon}}</td>
        </tr>
        <tr >
            <th id="ReceiptCash"><a href="javascript:void(0)" onclick="opdReceiptReport('Cash')" style="font-size:17px;">Investigation</a></th>
            <td style="font-size:17px;">{{$opdcashreceipt}}</td>
            <td></td>
            <th id="ReceiptOnline"><a href="javascript:void(0)" onclick="opdReceiptReport('Online')" style="font-size:17px;">Investigation</a></th>
            <td style="font-size:17px;">{{$opdonlinereceipt}}</td>
        </tr>
        <tr >
            <th id="ReceiptCash"><a href="javascript:void(0)" style="font-size:17px;"></a></th>
            <td style="font-size:17px;"></td>
            <td></td>
            <th id="ReceiptOnline"><a href="javascript:void(0)" onclick="ipdReceiptReport('Online')" style="font-size:17px;">IPD</a></th>
            <td style="font-size:17px;">{{$ipdonlinereceipt}}</td>
        </tr>
        <tr id="Income">
            <th style="font-size:17px;">TOTAL</th>
            <td style="font-size:17px;">{{$totalcashincome}}</td>
            <td></td>
            <th style="font-size:17px;">TOTAL</th>
            <td style="font-size:17px;">{{$totalonlineincome}}</td>
        </tr>
       
      
        <tr >
            <th id="ExpenseCash"><a href="javascript:void(0)" onclick="opdExpenseReport('Cash')" style="font-size:17px;">EXPENSES</a></th>
            <td colspan="4" style="font-size:17px;">{{$opdcashexpense}}</td>
            <!-- <th id="ExpenseOnline"><a href="javascript:void(0)" onclick="opdExpenseReport('Online')">EXPENSES</a></th>
            <td>{{$opdonlineexpense}}</td> -->
        </tr>
        <tr>
            <th style="font-size:17px;">Amount</th>
            <td style="font-size:17px;">{{$totalcashincome - $opdcashexpense}}</td>
            <td></td>
            <th style="font-size:17px;">Amount</th>
            <td style="font-size:17px;">{{$totalonlineincome - $opdonlineexpense}}</td>
        </tr>
        <tr>
            <th style="font-size:17px;">Yesterday Evening Amount</th>
            <td style="font-size:17px;">{{$opdeveningcash}}</td>
            <td></td>
            <th style="font-size:17px;">Amount</th>
            <td style="font-size:17px;">{{$opdeveningmobile}}</td>
        </tr>
        <tr>
            <th colspan="5" style="height: 50px"></th>
        </tr>
        <tr>
            <th style="font-size: 20px;background-color: #afcecf;">Cash Amount</th>
            <td colspan="4"  style="font-size: 20px;background-color: #f3f3d7;">{{$totalcashincome}}</td>
           
        </tr>
        <tr>
            <th style="font-size: 20px;background-color: #afcecf;">Online Amount</th>
            <td colspan="4"  style="font-size: 20px;background-color: #f3f3d7;">{{$totalonlineincome}}</td>
           
        </tr>
        <tr>
            <th style="font-size:20px;background-color: #afcecf;">Total</th>
            <td colspan="4" style="font-size:20px;background-color: #f3f3d7;">{{$totalcashincome + $totalonlineincome}}</td>
           
        </tr>
    </thead>
    <tbody>

    </tbody>
</table>