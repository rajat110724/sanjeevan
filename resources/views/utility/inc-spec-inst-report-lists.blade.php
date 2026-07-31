<table id="example" class="table table-striped table-bordered" style="width:100%">
    <thead>
        <tr>
            <th>Mrd. No</th>
            <th>Patient Name</th>
            
            <th>Visit Date</th>
            <th>Address</th>
            <th>Phone</th>
            <!-- <th>Plan Of Management</th>
            <th>Special Instructions</th> -->
          
        </tr>
    </thead>
    <tbody>
        @foreach($data as $result)
        <tr>
        
             <td>{{$result->MrdNo}}</td>
             <td>{{$result->PatientName}}</td>
         
             <td>{{date("d/m/Y", strtotime(str_replace('-', '/',$result->VisitDate)))}}</td>
             <td>{{$result->Address}}</td>
             <td>{{$result->Phone}}</td>
             <!-- <td style="white-space: pre-wrap;">{{$result->Advice}}</td>
             <td style="white-space: pre-wrap;">{{$result->Remark}}</td>
            
           -->
        </tr>
        @endforeach
    </tbody>
</table>
<script type="text/javascript">
$(document).ready(function() {
    $('#example').DataTable({
      "scrollX": true,
      "pageLength":50,
        dom: 'Bfrtip',
        buttons: [
            
            'excelHtml5'
           
        ]
    });
});
</script>