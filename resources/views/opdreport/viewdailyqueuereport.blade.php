<table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
            <th>Sr.No</th>
           <th>Mrd. No</th>
           <th>Name</th>
           <th>Fees</th>
           <th>Payment Mode</th>
           <th>Age/Gender</th>
           <th>Consultant</th>
           <th>Optometrist</th>
           <th>Date</th>
           <th>Out Time</th>
          
            </tr>
        </thead>
        <tbody>
        @php $i=1;@endphp
        @foreach($data as $result)
        <tr>
             <td>{{$i}}</td>
             <td>{{$result->MrdNo}}</td>
             <td>{{$result->PatientName}}</td>
             <td
                @if(!empty($canEditOpdQueueFees))
                class="queue-fee-editable" data-queue-id="{{ (int) $result->id }}"
                data-amount="{{ (float) $result->Amount }}"
                style="cursor:pointer;white-space:nowrap;" title="Click to edit fee"
                @endif
                >
                @if(!empty($canEditOpdQueueFees))
                <span class="queue-fee-val">&#8377;{{ number_format($result->Amount, 2) }}</span>
                @else
                &#8377;{{ number_format($result->Amount, 2) }}
                @endif
            </td>
             <td>{{$result->PayMode}}</td>
             <td>{{$result->Age}}/{{$result->Gender}}</td>
          
             <td>{{$result->ConsultantName}}</td>
             <td>{{$result->ConfirmOpto}}</td>


             <td>{{date("d/m/Y", strtotime(str_replace('-', '/',$result->InDate)))}}</td>
         
             <td>{{date("h:i a", strtotime(str_replace('-', '/',$result->OutTime)))}}</td>
            
        </tr>
        @php $i++;@endphp
        @endforeach

        <tr>
             <td>{{$i}}</td>
             <td></td>
             <th>Total </th>
         
            <th id="opd-queue-fee-total">&#8377;{{ number_format($sum ?? 0, 2) }}</th>
             <td></td>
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
        dom: 'Bfrtip',
        buttons: [

            'excelHtml5'

        ]
    });
});
</script>