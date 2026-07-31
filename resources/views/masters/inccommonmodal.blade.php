<div class="modal fade" id="modal-report" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" style="max-width: 70rem; ">
        <div class="modal-content">


            <div class="modal-header">
                <h5 class="modal-title">Add New</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body desc-master-modal-body">
                <style>
                    .desc-master-modal-body .desc-search-wrap {
                        margin-bottom: 14px;
                    }

                    .desc-master-modal-body .desc-modal-table-wrap {
                        max-height: 340px;
                        overflow-y: auto;
                        overflow-x: hidden;
                        border: 1px solid #dee2e6;
                        border-radius: 6px;
                        background: #fff;
                    }

                    .desc-master-modal-body .desc-master-table {
                        width: 100%;
                        margin-bottom: 0;
                        table-layout: fixed;
                    }

                    .desc-master-modal-body .desc-master-table thead th {
                        position: sticky;
                        top: 0;
                        z-index: 2;
                        background: #f1f5f9;
                        color: #334155;
                        font-weight: 600;
                        font-size: 13px;
                        padding: 10px 14px;
                        border-bottom: 2px solid #cbd5e1;
                        vertical-align: middle;
                    }

                    .desc-master-modal-body .desc-master-table tbody td {
                        padding: 9px 14px;
                        font-size: 13px;
                        vertical-align: middle;
                        word-wrap: break-word;
                    }

                    .desc-master-modal-body .desc-master-table tbody tr:hover {
                        background-color: #f8fafc;
                    }

                    .desc-master-modal-body .desc-action-col {
                        width: 110px;
                    }

                    .desc-master-modal-body .desc-action-cell {
                        vertical-align: middle;
                        padding-left: 8px !important;
                        padding-right: 8px !important;
                    }

                    .desc-master-modal-body .desc-action-group {
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        gap: 14px;
                    }

                    .desc-master-modal-body .desc-icon-btn {
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        width: 34px;
                        height: 34px;
                        margin: 0;
                        border-radius: 50%;
                        border: 1px solid transparent;
                        font-size: 14px;
                        line-height: 1;
                        text-decoration: none;
                        transition: all 0.2s ease;
                        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
                    }

                    .desc-master-modal-body .desc-icon-btn:hover {
                        text-decoration: none;
                        transform: translateY(-1px);
                        box-shadow: 0 3px 8px rgba(15, 23, 42, 0.12);
                    }

                    .desc-master-modal-body .desc-icon-btn-edit {
                        background: #e0f2fe;
                        color: #0369a1;
                        border-color: #bae6fd;
                        margin-right: 4px;
                    }

                    .desc-master-modal-body .desc-icon-btn-edit:hover {
                        background: #0284c7;
                        color: #fff;
                        border-color: #0284c7;
                    }

                    .desc-master-modal-body .desc-icon-btn-delete {
                        background: #fee2e2;
                        color: #dc2626;
                        border-color: #fecaca;
                    }

                    .desc-master-modal-body .desc-icon-btn-delete:hover {
                        background: #dc2626;
                        color: #fff;
                        border-color: #dc2626;
                    }

                    .desc-master-modal-body .desc-select-link {
                        color: #0d9488;
                        text-decoration: none;
                        font-weight: 500;
                        display: block;
                        line-height: 1.45;
                    }

                    .desc-master-modal-body .desc-select-link:hover {
                        color: #0f766e;
                        text-decoration: underline;
                    }

                    .desc-master-modal-body .desc-add-panel {
                        margin-top: 16px;
                        padding-top: 16px;
                        border-top: 1px solid #e5e7eb;
                    }
                </style>

                <div class="desc-search-wrap">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="feather icon-search"></i></span>
                        </div>
                        <input type="text" id="search_text77" class="form-control"
                            placeholder="Search description..." autofocus>
                    </div>
                </div>

                <div id="tableresult"></div>

                <div class="desc-add-panel">
                    <form action="" method="POST" id="validation-form" novalidate="novalidate">
                        <div class="form-row align-items-end">
                            <div class="col-md-10">
                                <label class="form-label mb-1">Description <span class="text-danger">*</span></label>
                                <input type="text" name="Description" id="Description" class="form-control"
                                    placeholder="Enter new description" value="">
                            </div>
                            <input type="hidden" name="OldValue" id="OldValue" value="">
                            <input type="hidden" name="ModalValue" id="ModalValue" value="">
                            <input type="hidden" name="ValueId" id="ValueId" value="">
                            <input type="hidden" name="id" id="descid" value="">
                            <input type="hidden" name="action" id="DescAction" value="Save">
                            <div class="col-md-2 mt-3 mt-md-0">
                                <button type="button" id="btn_search" class="btn btn-primary btn-block"
                                    onclick="addDesc()">Add</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
var DESC_REPLACE_FIELDS = [
    'ReMedia', 'LeMedia', 'ReOptDisc', 'LeOptDisc',
    'ReMacBV', 'LeMacBV', 'ReBv', 'LeBv', 'ReMidPerPh', 'LeMidPerPh'
];
var DESC_NEWLINE_FIELDS = [
    'Diagnosis',
    'SpecialInstruction', 'SpecialInstruction2',
    'OperationPlanned', 'OperationPlanned2'
];

function saveTextareaCursor(idval) {
    var el = document.getElementById(idval);
    if (el && (el.tagName === 'TEXTAREA' || el.tagName === 'INPUT')) {
        window.descFieldCursor = {
            type: 'textarea',
            id: idval,
            start: typeof el.selectionStart === 'number' ? el.selectionStart : (el.value || '').length,
            end: typeof el.selectionEnd === 'number' ? el.selectionEnd : (el.value || '').length
        };
        return;
    }
    window.descFieldCursor = {
        type: 'textarea',
        id: idval,
        start: 0,
        end: 0
    };
}

function buildSlashInsertText(before, description) {
    if (!description) {
        return '';
    }
    if (before.length === 0 || before.replace(/\s+$/, '').length === 0) {
        return description;
    }
    if (before.charAt(before.length - 1) === '/') {
        return description;
    }
    return '/' + description;
}

function buildNewlineInsertText(before, description) {
    if (!description) {
        return '';
    }
    if (before.length === 0) {
        return description;
    }
    if (before.charAt(before.length - 1) === '\n') {
        return description;
    }
    return '\n' + description;
}

function insertAtTextPosition(text, start, end, insert) {
    start = Math.max(0, Math.min(start, text.length));
    end = Math.max(start, Math.min(end, text.length));
    var before = text.substring(0, start);
    var after = text.substring(end);
    return {
        text: before + insert + after,
        cursor: before.length + insert.length
    };
}

function readDescFieldText(valueId) {
    if (typeof window.getDescFieldPlainText === 'function') {
        return window.getDescFieldPlainText(valueId);
    }
    return $('#' + valueId).val() || '';
}

function writeDescFieldText(valueId, text, cursorPos) {
    if (typeof window.setDescFieldPlainText === 'function') {
        window.setDescFieldPlainText(valueId, text, cursorPos);
        return;
    }
    var el = document.getElementById(valueId);
    $('#' + valueId).val(text);
    if (el && typeof el.setSelectionRange === 'function') {
        var pos = typeof cursorPos === 'number' ? cursorPos : text.length;
        el.setSelectionRange(pos, pos);
        el.focus();
    }
}

function getDescCursorRange(valueId, textLength) {
    var start = textLength;
    var end = textLength;
    if (window.descFieldCursor && window.descFieldCursor.id === valueId) {
        if (window.descFieldCursor.type === 'textarea') {
            start = window.descFieldCursor.start;
            end = window.descFieldCursor.end;
        } else if (window.descFieldCursor.type === 'rich') {
            start = window.descFieldCursor.start;
            end = window.descFieldCursor.end;
        }
    }
    return { start: start, end: end };
}

function getDescValue(val) {
    var ValueId = $('#ValueId').val();
    if (!ValueId) {
        return;
    }
    var OldValue = (val || '').trim();
    if (!OldValue) {
        return;
    }

    if (DESC_REPLACE_FIELDS.indexOf(ValueId) !== -1) {
        writeDescFieldText(ValueId, OldValue);
        window.descFieldCursor = null;
        $('#modal-report').modal("hide");
        return;
    }

    var currText = readDescFieldText(ValueId);
    var range = getDescCursorRange(ValueId, currText.length);
    var before = currText.substring(0, range.start);
    var insert;

    if (DESC_NEWLINE_FIELDS.indexOf(ValueId) !== -1) {
        insert = buildNewlineInsertText(before, OldValue);
    } else {
        insert = buildSlashInsertText(before, OldValue);
    }

    var result = insertAtTextPosition(currText, range.start, range.end, insert);
    writeDescFieldText(ValueId, result.text, result.cursor);
    window.descFieldCursor = null;
    $('#modal-report').modal("hide");
}

function initDescCommonModalEvents() {
    if (typeof jQuery === 'undefined') {
        return;
    }
    var $ = jQuery;
    if ($('body').data('descCommonModalInit')) {
        return;
    }
    $('body').data('descCommonModalInit', true);

    $(document).on('mousedown', 'button[data-target="#modal-report"]', function() {
        var onclick = this.getAttribute('onclick') || '';
        var match = onclick.match(/getValue\(\s*['"][^'"]+['"]\s*,\s*['"]([^'"]+)['"]\s*\)/);
        if (!match || !match[1]) {
            return;
        }
        if (typeof window.saveDescFieldSelection === 'function') {
            window.saveDescFieldSelection(match[1]);
        } else {
            saveTextareaCursor(match[1]);
        }
    });

    $(document).on('click', '#tableresult .desc-select-link', function(event) {
        event.preventDefault();
        event.stopPropagation();
        getDescValue($(this).attr('data-desc') || '');
    });

    function load_data(query) {
        var ModalValue = $('#ModalValue').val();
        $.ajax({
            url: "{{ url('getDescList') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                srquery: query,
                ModalValue: ModalValue
            },
            success: function(data) {
                $('#tableresult').html(data);
            }
        });
    }

    $('#search_text77').keyup(function() {
        var search = $(this).val();
        if (search != '') {
            load_data(search);
        } else {
            load_data();
        }
    });

    $(document).on("click", ".update", function(event) {
        event.preventDefault();
        event.stopPropagation();
        var id = $(this).attr("data-id");
        $.ajax({
            url: "{{ url('updateDesc') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                id: id
            },
            dataType: "json",
            success: function(data) {
                $('#Description').val(data.Description);
                $('#ModalValue').val(data.Type);
                $('#descid').val(id);
                $('#DescAction').val('Edit');
                $('#btn_search').text("Update");
                $('.modal-title').html(
                    "Update <span class='font-weight-light'>Description</span>");
            }
        });
    });

    $(document).on("click", ".delete", function(event) {
        event.preventDefault();
        var id = $(this).attr("data-id");
        var ModalValue = $('#ModalValue').val();
        $.ajax({
            url: "{{ url('deleteDesc') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                id: id
            },
            success: function() {
                desc_lists(ModalValue);
            }
        });
    });
}

if (typeof jQuery !== 'undefined') {
    jQuery(initDescCommonModalEvents);
} else {
    window.addEventListener('load', initDescCommonModalEvents);
}

function desc_lists(val) {
    var ModalValue = $('#ModalValue').val();
    $.ajax({
        url: "{{ url('getDescList') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            ModalValue: val
        },
        success: function(data) {
            $('#tableresult').html(data);
        }
    });
}

function addDesc() {
    var Description = $('#Description').val();
    var ModalValue = $('#ModalValue').val();
    var action = $('#DescAction').val();
    var id = $('#descid').val()
    if (Description.trim() == '') {
        alert("Please Enter Description");
        $('#Description').focus();
    } else {
        $.ajax({
            url: "{{ url('saveDesc') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                action: action,
                Description: Description,
                ModalValue: ModalValue,
                id: id
            },
            beforeSend: function() {
                $('#btn_search').attr('disabled', 'disabled');
                $('#btn_search').text('Please Wait...');
            },
            success: function(data) {
                console.log(data);
                $('#Description').val('');
                $('#descid').val('');
                $('#DescAction').val('Save');
                desc_lists(ModalValue);
                $('#btn_search').attr('disabled', false);
                $('#btn_search').text('Add');
            }
        });
    }
}
</script>