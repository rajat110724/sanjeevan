<div class="modal fade" id="modal-report22" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel"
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
                        <input type="text" id="search_text772" class="form-control"
                            placeholder="Search description..." autofocus>
                    </div>
                </div>

                <div id="tableresult2"></div>

                <div class="desc-add-panel">
                    <form action="" method="POST" id="validation-form" novalidate="novalidate">
                        <div class="form-row align-items-end">
                            <div class="col-md-10">
                                <label class="form-label mb-1">Description <span class="text-danger">*</span></label>
                                <input type="text" name="Description" id="Description2" class="form-control"
                                    placeholder="Enter new description" value="">
                            </div>
                            <input type="hidden" name="OldValue" id="OldValue2" value="">
                            <input type="hidden" name="ModalValue" id="ModalValue2" value="">
                            <input type="hidden" name="ValueId" id="ValueId2" value="">
                            <input type="hidden" name="id" id="descid2" value="">
                            <input type="hidden" name="action" id="DescAction2" value="Save">
                            <div class="col-md-2 mt-3 mt-md-0">
                                <button type="button" id="btn_search2" class="btn btn-primary btn-block"
                                    onclick="addDesc2()">Add</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function getDescValue2(val) {
    var ValueId = $('#ValueId2').val();
    if (!ValueId) {
        return;
    }
    var CurrValue = $('#' + ValueId).val();
    var OldValue = val;

    $('#' + ValueId).val(OldValue);

    if (CurrValue == "") {
        $('#' + ValueId).val(OldValue);
    } else {
        var ConcatValue = CurrValue + "\n" + OldValue;
        $('#' + ValueId).val(ConcatValue);
    }
    $('#modal-report22').modal("hide");
}

function desc_lists2(val) {
    var action = 'view';
    var ModalValue = $('#ModalValue').val();
    $.ajax({
        url: "{{ url('getDescList2') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}',
            ModalValue: val
        },
        success: function(data) {
            //console.log(data);
            $('#tableresult2').html(data);
        }
    });
}

function addDesc2() {
    var Description = $('#Description2').val();
    var ModalValue = $('#ModalValue2').val();
    var action = $('#DescAction2').val();
    var id = $('#descid2').val()
    if (Description.trim() == '') {
        alert("Please Enter Description");
        $('#Description2').focus();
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
                $('#btn_search2').attr('disabled', 'disabled');
                $('#btn_search2').text('Please Wait...');
            },
            success: function(data) {
                console.log(data);
                $('#Description2').val('');
                $('#descid2').val('');
                $('#DescAction2').val('Save');
                desc_lists2(ModalValue);
                $('#btn_search2').attr('disabled', false);
                $('#btn_search2').text('Add');
            }
        });
    }
}

$(document).ready(function() {
    $(document).on('click', '#tableresult2 .desc-select-link', function(event) {
        event.preventDefault();
        event.stopPropagation();
        getDescValue2($(this).attr('data-desc') || '');
    });

    function load_data2(query) {
        var action = 'search';
        var ModalValue = $('#ModalValue2').val();
        $.ajax({
            url: "{{ url('getDescList2') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                srquery: query,
                ModalValue: ModalValue
            },
           
            success: function(data) {
                console.log(data);
                $('#tableresult2').html(data);

            }
        });
    }
    $('#search_text772').keyup(function() {

        var search = $(this).val();
        if (search != '') {
            load_data2(search);
        } else {
            load_data2();
           
        }
    });

    $(document).on("click", ".update", function(event) {
        event.preventDefault();
        event.stopPropagation();
        var id = $(this).attr("data-id");
        var action = "fetch_record";
        $.ajax({
            url: "{{ url('updateDesc') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                id: id
            },
            dataType: "json",
            success: function(data) {
                //console.log(data);
                $('#Description2').val(data.Description);
                $('#ModalValue2').val(data.Type);
                $('#descid2').val(id);
                $('#DescAction2').val('Edit');
                $('#btn_search2').text("Update");
                $('.modal-title').html(
                    "Update <span class='font-weight-light'>Description</span>");

            }
        });
    });

    $(document).on("click", ".delete", function(event) {
        event.preventDefault();
        var id = $(this).attr("data-id");
        var ModalValue = $('#ModalValue2').val();
        var action = "delete";
        $.ajax({
            url: "{{ url('deleteDesc') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                id: id
            },
            success: function(data) {
                //alert(data);
                desc_lists2(ModalValue);
            }
        });
    });

//     $('#modal-report').on('hidden.bs.modal', function () {
//         var ValueId = $('#ValueId').val();
//     var CurrValue = $('#'+ValueId).val();
//     var OldValue = $('#OldValue').val();
//      var ModalValue = $('#ModalValue').val();
     
//      $('#'+ValueId).val(OldValue);
//      $('#modal-report').modal("hide");
     
//      if(CurrValue==""){
//         $('#'+ValueId).val(OldValue);
        
//      }
//      else{
//        var ConcatValue =  CurrValue+"\n"+OldValue;
//         $('#'+ValueId).val(ConcatValue); 
//      }
// });

});
</script>