<div class="modal fade" id="modal-glass-name" tabindex="-1" role="dialog" aria-labelledby="glassNameModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 70rem;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="glassNameModalTitle">Add New Glass Name</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-2">
                        <input type="text" id="search_glass_name" class="form-control" placeholder="Search..." style="width: 250%;" autofocus>
                    </div>
                </div>
                <br><br>

                <style>
                table.scrolldown { width: 100%; border-spacing: 0; }
                table.scrolldown tbody, table.scrolldown thead { display: block; }
                table.scrolldown tbody { height: 300px; overflow-y: auto; }
                </style>

                <div class="table-responsive" id="glass-name-list-result"></div>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="form-row align-items-end">
                            <div class="col-md-6">
                                <label class="form-label">Glass Name <span class="text-danger">*</span></label>
                                <input type="text" id="GlassNameDescription" class="form-control" placeholder="Glass Name" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Glass Rate <span class="text-danger">*</span></label>
                                <input type="text" id="GlassNameRate" class="form-control" placeholder="Rate" value=""
                                    onkeypress="return typeof isNumberKey === 'function' ? isNumberKey(event) : true;">
                            </div>
                            <input type="hidden" id="GlassNameDescId" value="">
                            <input type="hidden" id="GlassNameDescAction" value="Save">
                            <div class="col-md-2">
                                <button type="button" id="btn_glass_name_save" class="btn btn-primary btn-block" onclick="saveGlassNameMaster()">Add</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function loadGlassNameMasterList(query) {
    $.ajax({
        url: "{{ url('getGlassNameMasterList') }}",
        method: "POST",
        data: {
            _token: '{{ csrf_token() }}',
            srquery: query || ''
        },
        success: function(data) {
            $('#glass-name-list-result').html(data);
        }
    });
}

function applyGlassRateFromSelection() {
    var $select = $('#GlassName');
    var name = $select.val();
    if (!name) {
        return;
    }

    var rate = $select.find('option:selected').data('rate');
    if (rate !== undefined && rate !== null && rate !== '') {
        $('#GlassRate').val(rate);
        if (typeof ItemAmount === 'function') {
            ItemAmount($('#Qty').val(), $('#FrameRate').val(), rate);
        }
        return;
    }

    $.ajax({
        url: "{{ url('getGlassNameRate') }}",
        method: "POST",
        data: {
            _token: '{{ csrf_token() }}',
            name: name
        },
        dataType: 'json',
        success: function(data) {
            if (data.rate !== '' && data.rate !== null && data.rate !== undefined) {
                $('#GlassRate').val(data.rate);
                if (typeof ItemAmount === 'function') {
                    ItemAmount($('#Qty').val(), $('#FrameRate').val(), data.rate);
                }
            }
        }
    });
}

function initGlassNameSelect2() {
    var $select = $('#GlassName');
    if (!$select.length || typeof $.fn.select2 !== 'function') {
        return;
    }
    if ($select.hasClass('select2-hidden-accessible')) {
        $select.select2('destroy');
    }
    $select.select2({
        placeholder: 'Select Glass Name',
        allowClear: true,
        width: '100%',
        dropdownParent: $select.closest('.glass-name-select-wrap'),
        dropdownCssClass: 'glass-name-select-dropdown'
    });
    $select.off('change.glassRate select2:select.glassRate').on('change.glassRate select2:select.glassRate', function() {
        applyGlassRateFromSelection();
    });
}

function refreshGlassNameSelect(selectedValue, selectedRate) {
    $.ajax({
        url: "{{ url('getGlassNameOptions') }}",
        method: "POST",
        data: { _token: '{{ csrf_token() }}' },
        dataType: 'json',
        success: function(options) {
            var $select = $('#GlassName');
            var current = selectedValue || $select.val();
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }
            $select.empty().append('<option value=""></option>');
            $.each(options, function(_, item) {
                $select.append(
                    $('<option></option>')
                        .attr('value', item.name)
                        .attr('data-rate', item.rate)
                        .text(item.name)
                );
            });
            initGlassNameSelect2();
            if (current) {
                $select.val(current).trigger('change');
            }
            if (selectedRate !== undefined && selectedRate !== null && selectedRate !== '') {
                $('#GlassRate').val(selectedRate);
                if (typeof ItemAmount === 'function') {
                    ItemAmount($('#Qty').val(), $('#FrameRate').val(), selectedRate);
                }
            }
        }
    });
}

function openGlassNameModal() {
    $('#GlassNameDescription').val('');
    $('#GlassNameRate').val('');
    $('#GlassNameDescId').val('');
    $('#GlassNameDescAction').val('Save');
    $('#btn_glass_name_save').text('Add');
    $('#glassNameModalTitle').text('Add New Glass Name');
    loadGlassNameMasterList('');
}

function selectGlassName(name, rate) {
    refreshGlassNameSelect(name, rate);
    $('#modal-glass-name').modal('hide');
}

function saveGlassNameMaster() {
    var description = ($('#GlassNameDescription').val() || '').trim();
    var rate = ($('#GlassNameRate').val() || '').trim();
    if (description === '') {
        alert('Please enter glass name');
        $('#GlassNameDescription').focus();
        return;
    }
    if (rate === '') {
        alert('Please enter glass rate');
        $('#GlassNameRate').focus();
        return;
    }

    $.ajax({
        url: "{{ url('saveGlassName') }}",
        method: "POST",
        data: {
            _token: '{{ csrf_token() }}',
            action: $('#GlassNameDescAction').val(),
            Description: description,
            GlassRate: rate,
            id: $('#GlassNameDescId').val()
        },
        beforeSend: function() {
            $('#btn_glass_name_save').prop('disabled', true).text('Please Wait...');
        },
        success: function() {
            $('#GlassNameDescription').val('');
            $('#GlassNameRate').val('');
            $('#GlassNameDescId').val('');
            $('#GlassNameDescAction').val('Save');
            $('#btn_glass_name_save').prop('disabled', false).text('Add');
            $('#glassNameModalTitle').text('Add New Glass Name');
            loadGlassNameMasterList($('#search_glass_name').val());
            refreshGlassNameSelect(description, rate);
        },
        error: function(xhr) {
            if (xhr.status === 409) {
                alert('This glass name already exists.');
            }
            $('#btn_glass_name_save').prop('disabled', false).text($('#GlassNameDescAction').val() === 'Edit' ? 'Update' : 'Add');
        }
    });
}

$(document).ready(function() {
    initGlassNameSelect2();

    var glassSearchTimer = null;

    $('#search_glass_name').on('keyup', function() {
        var query = $(this).val();
        if (glassSearchTimer) {
            clearTimeout(glassSearchTimer);
        }
        glassSearchTimer = setTimeout(function() {
            loadGlassNameMasterList(query);
        }, 250);
    });

    $(document).on('click', '.glass-name-pick', function(event) {
        event.preventDefault();
        selectGlassName($(this).data('name'), $(this).data('rate'));
    });

    $(document).on('click', '.glass-name-update', function(event) {
        event.preventDefault();
        var id = $(this).data('id');
        $.ajax({
            url: "{{ url('getGlassNameRecord') }}",
            method: "POST",
            data: { _token: '{{ csrf_token() }}', id: id },
            dataType: 'json',
            success: function(data) {
                $('#GlassNameDescription').val(data.Description);
                $('#GlassNameRate').val(data.GlassRate !== null ? data.GlassRate : '');
                $('#GlassNameDescId').val(id);
                $('#GlassNameDescAction').val('Edit');
                $('#btn_glass_name_save').text('Update');
                $('#glassNameModalTitle').text('Update Glass Name');
            }
        });
    });

    $(document).on('click', '.glass-name-delete', function(event) {
        event.preventDefault();
        var id = $(this).data('id');
        if (!confirm('Delete this glass name?')) {
            return;
        }
        $.ajax({
            url: "{{ url('deleteDesc') }}",
            method: "POST",
            data: { _token: '{{ csrf_token() }}', id: id },
            success: function() {
                loadGlassNameMasterList($('#search_glass_name').val());
                refreshGlassNameSelect($('#GlassName').val());
            }
        });
    });
});
</script>
