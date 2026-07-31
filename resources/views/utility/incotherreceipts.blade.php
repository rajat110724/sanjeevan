<table id="example" class="table table-striped table-bordered" style="width:100%">
    <thead>
        <tr>
            
            <th>Receipt No</th>
            <th>Cheque in Favour of</th>
            <th>Purpose</th>
            
            <th>Amount</th>
            <th>Payment Mode</th>
            <th>Chq Deposite On</th>
            <th>Chq Credit On</th>
            <th>Action</th>
            <th>Print</th>
        </tr>
    </thead>
    <tbody>
        @php $i=1;@endphp
        @foreach($data as $result)
        @if($result->PayMode == 'Cheque' && ($result->ChqDate == '' || $result->ChqDate == '0000-00-00'))
        @php $bgcolor = '#ffff82';@endphp
        @else
        @php $bgcolor = '';@endphp
        @endif
        <tr style="background-color:{{$bgcolor}}">
           
            <td>{{$result->ReceiptNo}}</td>
            <td>{{$result->PatientName}}</td>
            <td>{{substr($result->Procedures,0,50)}}</td>
           
            <td>&#8377;{{number_format($result->Amount,2)}}</td>
            <td>{{$result->PayMode}}</td>
            <td>
              @if($result->ChqDep == '' || $result->ChqDep == '0000-00-00')
              @else  
            {{date("d/m/Y", strtotime(str_replace('-', '/',$result->ChqDep)))}}
            @endif
            
        </td>
            <td>
            @if($result->ChqDate == '' || $result->ChqDate == '0000-00-00')
              @else  
            {{date("d/m/Y", strtotime(str_replace('-', '/',$result->ChqDate)))}}
            @endif
            </td>
            <td>
            <a data-id="{{$result->id}}" href='javascript:void(0);' data-toggle="tooltip" data-placement="top" title="Edit" data-original-title="Edit" class="update"><i class="lnr lnr-pencil mr-2"></i></a>&nbsp;&nbsp;
                <!-- <a data-id="{{$result->id}}" href='javascript:void(0);' data-toggle="tooltip" data-placement="top"
                    title="Delete" data-original-title="Delete" class="delete" id="bootbox-confirm"><i
                        class="lnr lnr-trash text-danger"></i></a> -->
            </td>
            <td><a href='javascript:void(0)' onclick="printCard({{$result->id}})" class="btn btn-info btn-sm"><i
                        class="feather icon-printer"></i>&nbsp;Print </a></td>
        </tr>
        @php $i++;@endphp
        @endforeach
        <tr>
        <td>{{$i}}</td>
        <td></td>
        <th>Total</th>
        <th>&#8377;{{number_format($total,2)}}</th>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
     
</tr>
    </tbody>
</table>
<script type="text/javascript">
$(document).ready(function() {
    $('#example').DataTable({
        "scrollX": true,
        order: [[0, 'desc']],
        dom: 'Bfrtip',
        buttons: [

            'excelHtml5'

        ]
    });
});
</script>