<table class="table table-striped table-bordered dt-responsive nowrap scrolldown" style="width:100%;">
    <thead>
        <tr>
            <th style="width: 500px;">Glass Name</th>
            <th style="width: 150px;">Rate</th>
            <th style="width: 150px;">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $result)
        <tr>
            <td style="width: 500px;">
                <a href="javascript:void(0);" class="glass-name-pick"
                    data-name="{{ $result->Description }}"
                    data-rate="{{ $result->GlassRate ?? 0 }}">{{ $result->Description }}</a>
            </td>
            <td style="width: 150px;">{{ number_format((float) ($result->GlassRate ?? 0), 2) }}</td>
            <td style="width: 150px;">
                <a data-id="{{ $result->id }}" href="javascript:void(0);" class="glass-name-update" title="Edit">
                    <i class="lnr lnr-pencil mr-2"></i>
                </a>
                <a data-id="{{ $result->id }}" href="javascript:void(0);" class="glass-name-delete" title="Delete">
                    <i class="lnr lnr-trash text-danger"></i>
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="text-muted text-center py-3">No glass names added yet.</td>
        </tr>
        @endforelse
    </tbody>
</table>
