<table id="example66" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
            <th>Sr.No</th>
           <th>Mrd. No</th>
           <th>Name</th>
           <th>Fees</th>
           <th>Payment Mode</th>
           <th>Age/Gender</th>
           <th>Consultant</th>
         
           <th>Date</th>
           
          
            </tr>
        </thead>
        <tbody>
        @php $i=1;@endphp
        @foreach($data as $result)
        <tr>
             <td>{{$i}}</td>
             <td>{{$result->MrdNo}}</td>
             <td>{{$result->PatientName}}</td>
             <td>&#8377;{{number_format($result->Amount,2)}}</td>
             <td>{{$result->PayMode}}</td>
             <td>{{$result->Age}}/{{$result->Gender}}</td>
          
             <td>{{$result->ConsultantName}}</td>
         


             <td>{{date("d/m/Y", strtotime(str_replace('-', '/',$result->InDate)))}}</td>
         
           
            
        </tr>
        @php $i++;@endphp
        @endforeach

        <tr>
             <td>{{$i}}</td>
             <td></td>
             <th>Total </th>
         
            <th>&#8377;{{number_format($sum,2)}}</th>
             <td></td>
             <td></td>
            
          
             <td></td>
             <td></td>
          
             
            
        </tr>
        </tbody>
    </table>
    <script type="text/javascript">
$(document).ready(function() {
    $('#example66').DataTable({
        "scrollX": true,
        dom: 'Bfrtip',
        buttons: [

            'excelHtml5'

        ]
    });
});
</script>