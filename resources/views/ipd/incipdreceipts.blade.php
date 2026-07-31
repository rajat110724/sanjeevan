<table id="example" class="table table-striped table-bordered nowrap" style="width:100%">
    <thead>
        <tr>
            <th>Receipt No</th>
            <th>MRD No</th>
            <th>Name</th>
            <th>Procedures</th>
            <th>Amount</th>
            <th>Payment Mode</th>
            <th>Transaction ID</th>
            <th>Account No</th>
            <th>Account Holder</th>
            <th>Action</th>
            <th>Print</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $result)
        @if($result->PayMode == 'Cheque' && ($result->ChqDate == '' || $result->ChqDate == '0000-00-00'))
        @php $bgcolor = '#ffff82';@endphp
        @else
        @php $bgcolor = '';@endphp
        @endif
        <tr style="background-color:{{$bgcolor}}">
            <td>{{$result->ReceiptNo}}</td>
            <td>{{$result->MrdNo}}</td>
            <td>{{$result->PatientName}}</td>
            <td>{{substr($result->Procedures,0,50)}}</td>
            <td>&#8377;{{number_format($result->Amount,2)}}</td>
            <td>{{$result->PayMode}}</td>
            <td>{{ $result->ChequeNo ?? '' }}</td>
            <td>{{ $result->AccountNo ?? '' }}</td>
            <td>{{ $result->AccountHolder ?? '' }}</td>
            <td>
            <a data-id="{{$result->id}}" href='javascript:void(0);' data-toggle="tooltip" data-placement="top" title="Edit" data-original-title="Edit" class="update"><i class="lnr lnr-pencil mr-2"></i></a>&nbsp;&nbsp;
            </td>
            <td><a href='javascript:void(0)' onclick="printCard({{$result->id}})" class="btn btn-info btn-sm"><i
                        class="feather icon-printer"></i>&nbsp;Print </a></td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr style="background-color: aqua;">
            <th></th>
            <th></th>
            <th></th>
            <th class="text-right">Total</th>
            <th>&#8377;{{number_format($total ?? 0,2)}}</th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
        </tr>
    </tfoot>
</table>
