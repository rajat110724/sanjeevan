@php
    $canManageDesc = canManageDescriptionMaster();
@endphp
<div class="desc-modal-table-wrap">
    <table class="table table-striped table-bordered table-hover desc-master-table mb-0">
        <thead>
            <tr>
                <th>Description</th>
                @if($canManageDesc)
                <th class="text-center desc-action-col">Action</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($data as $result)
            <tr>
                <td>
                    <a href="javascript:void(0);" class="desc-select-link"
                        data-desc="{{ e($result->Description) }}">{{ $result->Description }}</a>
                </td>
                @if($canManageDesc)
                <td class="text-center desc-action-cell">
                    <div class="desc-action-group">
                        <a data-id="{{ $result->id }}" href="javascript:void(0);" data-toggle="tooltip"
                            data-placement="top" title="Edit"
                            class="update desc-icon-btn desc-icon-btn-edit">
                            <i class="lnr lnr-pencil"></i>
                        </a>
                        <a data-id="{{ $result->id }}" href="javascript:void(0);" data-toggle="tooltip"
                            data-placement="top" title="Delete"
                            class="delete desc-icon-btn desc-icon-btn-delete">
                            <i class="lnr lnr-trash"></i>
                        </a>
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ $canManageDesc ? 2 : 1 }}" class="text-center text-muted py-4">No descriptions found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
