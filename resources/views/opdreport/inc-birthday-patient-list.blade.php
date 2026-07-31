<table id="example5" class="table table-striped table-bordered" style="width:100%">
    <thead>
        <tr>
            <th>Whatsapp</th>
            <th>Sr.No</th>
            <th>Birthday Date</th>
            <th>MRD No</th>
            <th>Patient Name</th>
            <th>Age/Gender</th>
            <th>Phone No</th>
          
           
        </tr>
    </thead>
    <tbody>
        <?php  $i=1;
        foreach($data as $result){
        ?>
        <tr>
            <td><a href="javascript:void(0)" onclick="sendMessage({{$result->MrdNo}})"><i class="ion ion-logo-whatsapp" style="color: #0fc30f;font-size: 22px;"></i></a></td>
            <td>{{$i}}</td>
           
            <td>{{date("d/m/Y", strtotime(str_replace('-', '/',$result->Dob)))}}</td>
            <td>{{$result->MrdNo}}</td>
            <td>{{$result->PatientName}}</td>
            <td>{{$result->Age}}/{{$result->Gender}}</td>
            <td>{{$result->Phone}}</td>
         
        </tr>
        <?php $i++;}?>
    </tbody>
</table>
<script type="text/javascript">
$(document).ready(function() {
    $('#example5').DataTable({
        "scrollX": true,
        dom: 'Bfrtip',
        buttons: [

            'excelHtml5'

        ]
    });
});

function sendMessage(id){
    window.open(
                    '/{{projectUrl()}}sendWhatsappMessage/' + id, 'name',
                    'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=1500, height=1000'
                );
}
</script>