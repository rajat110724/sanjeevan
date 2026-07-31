<input type="hidden" id="OptoReferAssignId" value="{{ (int) ($referAssignId ?? request()->query('referAssignId', 0)) }}">

<div class="modal fade" id="modal-opto-send-to" tabindex="-1" role="dialog" aria-labelledby="optoSendToModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="optoSendToModalLabel">Send To Optometrist</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">MRD No</label>
                        <input type="text" id="SendToMrdNo" class="form-control" value="{{ $MrdNo }}" readonly>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Patient Name</label>
                        <input type="text" id="SendToPatientName" class="form-control"
                            value="{{ $pt_data['items']['PatientName'] ?? '' }}" readonly>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Visit No</label>
                        <input type="text" id="SendToVisitNo" class="form-control" value="{{ $VisitNo }}" readonly>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Visit Date</label>
                        <input type="text" id="SendToVisitDate" class="form-control" value="{{ $VisitDate }}" readonly>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Users <span class="text-danger">*</span></label>
                    <select class="form-control" id="SendToOptoId" style="height: 38px;">
                        <option value="">Select User</option>
                        @foreach(($sendToUserList ?? $optometristList2 ?? $optometristList ?? []) as $result)
                        <option value="{{ $result->id }}">{{ $result->Name }}@if(!empty($result->Type)) ({{ $result->Type }})@endif</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-0">
                    <label class="form-label">Remark</label>
                    <div class="input-group">
                        <textarea class="form-control" id="SendToRemark" rows="4" placeholder="Enter remark"></textarea>
                        <span class="input-group-append align-items-start">
                            <button class="btn btn-secondary" type="button" data-toggle="modal" data-target="#modal-report"
                                onclick="getValue('OptoSendRemark','SendToRemark')">...</button>
                        </span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i><span class="opto-action-btn-text">Close</span></button>
                <button type="button" class="btn btn-primary btn-referred-out" id="btnOutFromReferredQueue" style="display:none;" onclick="outPatientFromQueue()"><i class="fas fa-sign-out-alt"></i><span class="opto-action-btn-text">Out</span></button>
                <button type="button" class="btn btn-primary" id="btnSaveOptoSendAssign" onclick="saveOptoSendAssign()"><i class="fas fa-save"></i><span class="opto-action-btn-text">Save</span></button>
            </div>
        </div>
    </div>
</div>

<script>
var optoSendToSaveAndOut = false;
var optoReferAssignOptoId = {{ (int) (optional($referAssignRow)->OptoId ?? 0) }};
var optoReferAssignRemark = @json(optional($referAssignRow)->Remark ?? '');
var optoDefaultSendToUserId = {{ (int) ($defaultSendToUserId ?? 0) }};

function getOptoReferAssignId() {
    var id = parseInt($('#OptoReferAssignId').val() || '0', 10);
    if (id > 0) {
        return id;
    }
    var match = window.location.search.match(/[?&]referAssignId=(\d+)/);
    return match ? parseInt(match[1], 10) : 0;
}

function setOptoSendToButtonLabel() {
    var label = optoSendToSaveAndOut ? 'Save and Out' : 'Save';
    $('#btnSaveOptoSendAssign .opto-action-btn-text').text(label);
}

function toggleModalOutButton() {
    if (optoSendToSaveAndOut) {
        $('#btnOutFromReferredQueue').css('display', 'inline-flex');
    } else {
        $('#btnOutFromReferredQueue').hide();
    }
}

function prefillReferredAssignFields() {
    if (getOptoReferAssignId() <= 0) {
        $('#SendToOptoId').val('');
        $('#SendToRemark').val('');
        return;
    }
    $('#SendToOptoId').val(optoReferAssignOptoId > 0 ? String(optoReferAssignOptoId) : '');
    $('#SendToRemark').val(optoReferAssignRemark || '');
}

function applyDefaultSendToUserForOut() {
    if (!optoSendToSaveAndOut || getOptoReferAssignId() > 0) {
        return;
    }
    if (optoDefaultSendToUserId > 0 && $('#SendToOptoId option[value="' + optoDefaultSendToUserId + '"]').length) {
        $('#SendToOptoId').val(String(optoDefaultSendToUserId));
    }
}

function openOptoSendToModal(saveAndOut) {
    optoSendToSaveAndOut = !!saveAndOut;
    prefillReferredAssignFields();
    if (getOptoReferAssignId() <= 0 && optoSendToSaveAndOut) {
        applyDefaultSendToUserForOut();
    }
    $('#SendToMrdNo').val($('#MrdNo').val() || '{{ $MrdNo }}');
    $('#SendToPatientName').val($('#PatientName').val() || '{{ $pt_data['items']['PatientName'] ?? '' }}');
    $('#SendToVisitNo').val($('#ConsVisitNo').val() || '{{ $VisitNo }}');
    $('#SendToVisitDate').val($('#ConsVisitDate').val() || '{{ $VisitDate }}');
    setOptoSendToButtonLabel();
    toggleModalOutButton();
    $('#modal-opto-send-to').modal('show');
}

$('#modal-opto-send-to').on('hidden.bs.modal', function() {
    optoSendToSaveAndOut = false;
    $('#btnSaveOptoSendAssign').prop('disabled', false);
    $('#btnOutFromReferredQueue').prop('disabled', false);
    setOptoSendToButtonLabel();
    toggleModalOutButton();
});

function closeOptoFormAfterReferredAction() {
    if (typeof $('#cover-spin').show === 'function') {
        $('#cover-spin').hide(0);
    }
    if (window.opener) {
        window.opener.location.reload(true);
    }
    window.close();
}

function outPatientFromQueue() {
    var referAssignId = getOptoReferAssignId();
    var mrdNo = $('#SendToMrdNo').val() || $('#MrdNo').val() || '{{ $MrdNo }}';
    var visitNo = $('#SendToVisitNo').val() || $('#ConsVisitNo').val() || '{{ $VisitNo }}';

    if (referAssignId > 0) {
        $.ajax({
            url: "{{ url('optoReferedOut') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                id: referAssignId
            },
            beforeSend: function() {
                $('#btnOutFromReferredQueue').prop('disabled', true);
            },
            success: function(res) {
                $('#btnOutFromReferredQueue').prop('disabled', false);
                if (res.Status === 1) {
                    $('#modal-opto-send-to').modal('hide');
                    closeOptoFormAfterReferredAction();
                    return;
                }
                alert(res.Message || 'Unable to out patient from referred queue.');
            },
            error: function() {
                $('#btnOutFromReferredQueue').prop('disabled', false);
                alert('Unable to out patient from referred queue. Please try again.');
            }
        });
        return;
    }

    $('#btnOutFromReferredQueue').prop('disabled', true);
    $('#cover-spin').show(0);
    $.ajax({
        url: "{{ url('patientCheck') }}",
        method: "POST",
        data: {
            _token: '{{ csrf_token() }}',
            mrdno: mrdNo,
            visitno: visitNo
        },
        success: function() {
            $('#btnOutFromReferredQueue').prop('disabled', false);
            $('#cover-spin').hide(0);
            $('#modal-opto-send-to').modal('hide');
            closeOptoFormAfterReferredAction();
        },
        error: function() {
            $('#btnOutFromReferredQueue').prop('disabled', false);
            $('#cover-spin').hide(0);
            alert('Unable to out patient from queue. Please try again.');
        }
    });
}

function saveOptoSendAssign() {
    var optoId = $('#SendToOptoId').val();
    if (!optoId) {
        alert('Please select user');
        $('#SendToOptoId').focus();
        return;
    }

    $.ajax({
        url: "{{ url('saveOptoSendAssign') }}",
        method: "POST",
        data: {
            _token: '{{ csrf_token() }}',
            MrdNo: $('#SendToMrdNo').val(),
            PatientName: $('#SendToPatientName').val(),
            Age: $('input[name="Age"]').first().val(),
            Gender: $('input[name="Gender"]').first().val(),
            Phone: $('#WhatsappNo').val() || '{{ $pt_data['items']['Phone'] ?? '' }}',
            VisitNo: $('#SendToVisitNo').val(),
            VisitDate: $('#SendToVisitDate').val(),
            OptoId: optoId,
            Remark: $('#SendToRemark').val(),
            SaveAndOut: optoSendToSaveAndOut ? 1 : 0,
            ReferAssignId: getOptoReferAssignId()
        },
        beforeSend: function() {
            $('#btnSaveOptoSendAssign').prop('disabled', true);
            $('#btnSaveOptoSendAssign .opto-action-btn-text').text('Saving...');
        },
        success: function(res) {
            $('#btnSaveOptoSendAssign').prop('disabled', false);
            setOptoSendToButtonLabel();
            if (res.status === 1) {
                optoReferAssignOptoId = parseInt(optoId, 10) || 0;
                optoReferAssignRemark = $('#SendToRemark').val() || '';
                $('#modal-opto-send-to').modal('hide');
                if (res.saveAndOut == 1 || res.referredOut == 1) {
                    closeOptoFormAfterReferredAction();
                    return;
                }
                if (getOptoReferAssignId() > 0 && window.opener) {
                    window.opener.location.reload(true);
                }
                alert(res.message || 'Saved successfully.');
                return;
            }
            alert(res.message || 'Unable to save record.');
        },
        error: function() {
            $('#btnSaveOptoSendAssign').prop('disabled', false);
            setOptoSendToButtonLabel();
            alert('Unable to save record. Please try again.');
        }
    });
}
</script>
