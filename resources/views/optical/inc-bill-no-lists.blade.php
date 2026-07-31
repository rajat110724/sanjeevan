<div class="form-group mb-3">
    <label class="form-label" for="billListSearch">Search bills</label>
    <input type="text" class="form-control" id="billListSearch" name="billListSearch"
        placeholder="Bill no, patient name, or phone" value="{{ $search ?? '' }}"
        autocomplete="off">
    <small class="text-muted">Default list shows the latest 50 bills. Search matches bill number, patient name, or mobile (up to 200 results).</small>
</div>
<div class="table-responsive">
    <table id="billListTable" class="table table-striped table-bordered" style="width:100%;">
    <thead>
        <tr>
            <th>#</th>
            <th>Bill No</th>
            <th>Patient Name</th>
            <th>Phone</th>
            <th>View</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $result)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td><a href="editSaleBill/{{$result->BillNo}}">{{$result->BillNo}}</a></td>
            <td>{{$result->PatientName}}</td>
            <td>{{$result->MobileNo}}</td>
            <td><a href="editSaleBill/{{$result->BillNo}}">View</a></td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center text-muted">No sale bills found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
