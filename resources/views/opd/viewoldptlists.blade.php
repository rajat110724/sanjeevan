<table class="table table-striped table-bordered mb-0">
    <thead>
        <tr>
            <th class="col-mrd">MRD No</th>
            <th class="col-name">Patient Name</th>
            <th class="col-address">Address</th>
            <th class="col-phone">Phone No</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $result)
        <tr onclick="getPatientVal2({{ $result->MrdNo }})">
            <td>{{ $result->MrdNo }}</td>
            <td>{{ $result->PatientName }}</td>
            <td>{{ $result->Address }}</td>
            <td>{{ $result->Phone }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center text-muted py-4">No patients found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@if(!empty($limited) && $limited)
<div class="text-muted small px-2 py-1" style="background:#f6fbfb;border-top:1px solid #d6e8e8;">
    Showing first {{ count($data) }} matches. Type more to narrow results.
</div>
@endif
