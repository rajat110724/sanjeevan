@php
    $records = $records ?? collect();
    $canApproveOtScheduled = (bool) ($canApproveOtScheduled ?? false);
@endphp
<table id="otScheduledRequestTable" class="table table-bordered table-striped table-sm mb-0 dt-responsive nowrap" style="width:100%">
    <thead class="thead-light">
        <tr>
            <th>Sr.No</th>
            <th>Type</th>
            <th>ID</th>
            <th>MRD No</th>
            <th>Patient Name</th>
            <th>Schedule Date</th>
            <th>Time</th>
            <th>Eye</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($records as $index => $record)
            @php
                $roll = (int) ($record->Roll ?? 1);
                $status = (int) ($record->ApprovalStatus ?? 0);
                $typeLabel = $roll === 2 ? 'OT Other' : 'OT Schedule';
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $typeLabel }}</td>
                <td>{{ (int) $record->id }}</td>
                <td>{{ $record->MrdNo }}</td>
                <td>{{ $record->PatientName }}</td>
                <td>{{ $record->ScheduleDate ? date('d/m/Y', strtotime(str_replace('-', '/', $record->ScheduleDate))) : '' }}</td>
                <td>{{ $record->ScheduleTime }}</td>
                <td>{{ $record->Eye }}</td>
                <td>
                    @if($status === 2)
                        <span class="text-success font-weight-bold">Approved</span>
                    @elseif($status === 1)
                        <span class="text-info font-weight-bold">Verified</span>
                    @else
                        <span class="text-warning font-weight-bold">Pending</span>
                    @endif
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-primary"
                        onclick="openOtRequestReview({{ (int) $record->id }}, {{ $roll }})">
                        {{ $canApproveOtScheduled ? 'Review & Approve' : 'View' }}
                    </button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
