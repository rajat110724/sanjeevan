<table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
        <thead>
        <tr>
             <th>Sr.No</th>
             <th>Type</th>
             <th>Drug Name</th>
             <th>Dose</th>
             <th>Freq</th>
             <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @php $i=1;@endphp
        @foreach($data as $result)
        <tr>
             <td>{{$i}}</td>
             <td>{{$result->Type}}</td>
             <td>{{$result->Name}}</td>
             <td>{{$result->Dose}}</td>
             <td>{{$result->Freq}}</td>
             <td><a data-id="{{$result->id}}" href='javascript:void(0);' data-toggle="tooltip" data-placement="top" title="Edit" data-original-title="Edit" class="updatedrug"><i class="lnr lnr-pencil mr-2"></i></a>&nbsp;&nbsp;
             <a data-id="{{$result->id}}" href='javascript:void(0);' data-toggle="tooltip" data-placement="top" title="Delete" data-original-title="Delete" class="deletedrug" id="bootbox-confirm"><i class="lnr lnr-trash text-danger"></i></a></td>
        </tr>
        @php $i++;@endphp
        @endforeach
        </tbody>
    </table>
    <script type="text/javascript">
      $(document).ready(function() {
      $('#example').DataTable( {
        responsive: true
      });
      });
    </script>