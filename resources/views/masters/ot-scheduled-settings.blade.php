@include('header')
<div class="container-fluid flex-grow-1 container-p-y">
    <h4 class="font-weight-bold py-3 mb-0">OT Scheduled Settings</h4>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="row">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-body">
                    <p class="text-muted mb-3">
                        Control whether OT schedules must go through approval before appearing in OT List.
                    </p>

                    @if($updatedAt)
                    <p class="text-muted mb-4"><strong>Last updated:</strong> {{ $updatedAt }}</p>
                    @endif

                    <form method="POST" action="{{ url('updateOtScheduledSettings') }}">
                        @csrf
                        <div class="form-group">
                            <label for="approval_required">OT Scheduled Approval Required <span class="text-danger">*</span></label>
                            <select class="form-control" id="approval_required" name="approval_required" required>
                                <option value="1" {{ $approvalRequired ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ !$approvalRequired ? 'selected' : '' }}>No</option>
                            </select>
                            <small class="form-text text-muted">
                                <strong>Yes:</strong> Saved schedules stay pending until approved. They appear in OT Scheduled Request and OT List only after approval.<br>
                                <strong>No:</strong> Saved schedules are approved immediately and appear directly in OT List.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('footerscript')
