<table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
    <thead>
        <tr>
            <th>Sr.No</th>
            <th>Charges Name</th>
            <th>Amount</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @php $i=1;@endphp
        @foreach($data as $result)
        <tr>
            <td>{{$i}}</td>
            <td>{{$result->Name}}</td>
            <td>&#8377;{{number_format($result->Amount,2)}}</td>
            <td class="text-nowrap">
                <a data-id="{{$result->id}}" href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="Edit" class="update" role="button"><i class="lnr lnr-pencil mr-2"></i></a>
                <a data-id="{{$result->id}}" href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="Delete" class="delete" role="button"><i class="lnr lnr-trash text-danger"></i></a>
            </td>
        </tr>
        @php $i++;@endphp
        @endforeach
    </tbody>
</table>
<script type="text/javascript">
$(document).ready(function() {
    $('#example').DataTable({
        "scrollX": true,
        dom: 'Bfrtip',
        buttons: [

            'excelHtml5'

        ]
    });
});
</script>