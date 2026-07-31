@include('header')
<div class="container-fluid flex-grow-1 container-p-y">
    <h4 class="font-weight-bold py-3 mb-0">Package Master</h4>

    <div class="row">
        <!-- customar project  start -->
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center m-l-0">



                        <div class="col-sm-2 text-left">
                            <button class="btn btn-success btn-sm mb-3 btn-round" data-toggle="modal"
                                data-target="#modal-report" id="add_button"><i class="feather icon-plus"></i> Add
                                Package</button>
                        </div>


                    </div>
                    <hr>
                    <div class="table-responsive" id="custresult">

                    </div>
                </div>
            </div>
        </div>
        <!-- customar project  end -->
    </div>


    <div class="modal fade" id="modal-report" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" style="max-width: 70rem; ">
            <div class="modal-content">


                <div class="modal-header">
                    <h5 class="modal-title">Add Package</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="validation-form" method="POST" action="/savePackage">
                        @csrf
                        <div class="row">

                            <input type="hidden" name="action" id="action" value="Save">
                            <input type="hidden" name="id" id="id" />
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="floating-label" for="Name">Package Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="Name" id="Name" placeholder=""
                                        required="">
                                </div>
                            </div>

                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label class="floating-label" for="Amount">Package Amount <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="Amount" id="Amount" placeholder=""
                                        onKeyPress="return isNumberKey(event)" required="">
                                </div>
                            </div>

                            <div class="col-sm-12">
                                <hr>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0">Package Charges</h6>
                                    <button type="button" class="btn btn-success btn-sm" id="add_charge_row">
                                        <i class="feather icon-plus"></i> Add Charge
                                    </button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm mb-2" id="charges_table">
                                        <thead>
                                            <tr>
                                                <th style="width:55%">Charges Name <span class="text-danger">*</span></th>
                                                <th style="width:30%">Per Day Amount <span class="text-danger">*</span></th>
                                                <th style="width:15%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="charges_body">
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th class="text-right">Charges Total</th>
                                                <th>
                                                    <span id="charges_total_display">0.00</span>
                                                    <input type="hidden" id="charges_total" value="0">
                                                </th>
                                                <th></th>
                                            </tr>
                                            <tr>
                                                <th class="text-right">Difference</th>
                                                <th>
                                                    <span id="charges_diff_display">0.00</span>
                                                </th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <p class="text-muted small mb-3" id="charges_match_msg">
                                    Charges total must match package amount.
                                </p>
                            </div>

                            <div class="col-sm-12">
                                <button class="btn btn-primary" type="submit" name="submit" id="submit">Submit</button>
                                <button class="btn btn-danger" type="reset" id="clear_form">Clear</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

</div>

@include('footerscript')
<script>
function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}

function success_toast(msg) {
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
    $.growl.notice({
        title: 'Success',
        message: msg || 'Package saved successfully!',
        location: isRtl ? 'tl' : 'tr'
    });
}

function error_toast(msg) {
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
    $.growl.error({
        title: 'Error',
        message: msg || 'Something went wrong',
        location: isRtl ? 'tl' : 'tr'
    });
}

function addChargeRow(name, amount) {
    var row = $(`
        <tr class="charge-row">
            <td>
                <input type="text" class="form-control form-control-sm charge-name" name="charge_name[]">
            </td>
            <td>
                <input type="text" class="form-control form-control-sm charge-amount" name="charge_amount[]" onKeyPress="return isNumberKey(event)">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm remove-charge-row" title="Remove">
                    <i class="lnr lnr-trash"></i>
                </button>
            </td>
        </tr>
    `);
    row.find('.charge-name').val(name || '');
    row.find('.charge-amount').val(amount || '');
    $('#charges_body').append(row);
    updateChargesTotal();
}

function resetChargeRows() {
    $('#charges_body').empty();
    addChargeRow('', '');
}

function updateChargesTotal() {
    var total = 0;
    $('.charge-amount').each(function() {
        var val = parseFloat($(this).val());
        if (!isNaN(val)) {
            total += val;
        }
    });
    total = Math.round(total * 100) / 100;

    var packageAmt = parseFloat($('#Amount').val());
    if (isNaN(packageAmt)) {
        packageAmt = 0;
    }
    packageAmt = Math.round(packageAmt * 100) / 100;

    var diff = Math.round((packageAmt - total) * 100) / 100;

    $('#charges_total').val(total);
    $('#charges_total_display').text(total.toFixed(2));
    $('#charges_diff_display').text(diff.toFixed(2));

    if (packageAmt > 0 && Math.abs(diff) < 0.01) {
        $('#charges_match_msg').removeClass('text-danger').addClass('text-success')
            .text('Charges total matches package amount.');
        $('#charges_diff_display').removeClass('text-danger').addClass('text-success');
    } else {
        $('#charges_match_msg').removeClass('text-success').addClass('text-danger')
            .text('Charges total must match package amount.');
        $('#charges_diff_display').removeClass('text-success').addClass('text-danger');
    }
}

function procedure_lists() {
    $.ajax({
        url: "{{ url('viewPackageList') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}'
        },
        success: function(data) {
            $('#custresult').html(data);
        }
    });
}

$(document).ready(function() {
    procedure_lists();
    resetChargeRows();

    $('#add_button').click(function() {
        $('.modal-title').html("Add <span class='font-weight-light'>Package</span>");
        $('#action').val("Save");
        $('#id').val('');
        $('#Name').val('');
        $('#Amount').val('');
        resetChargeRows();
        $('#submit').text('Submit');
    });

    $('#add_charge_row').on('click', function() {
        addChargeRow('', '');
    });

    $(document).on('click', '.remove-charge-row', function() {
        if ($('#charges_body .charge-row').length <= 1) {
            error_toast('At least one charge is required.');
            return;
        }
        $(this).closest('tr').remove();
        updateChargesTotal();
    });

    $(document).on('input', '.charge-amount, #Amount', function() {
        updateChargesTotal();
    });

    $('#clear_form').on('click', function() {
        setTimeout(function() {
            $('#action').val($('#id').val() ? 'Edit' : 'Save');
            resetChargeRows();
            updateChargesTotal();
        }, 0);
    });

    $('#validation-form').on('submit', function(e) {
        e.preventDefault();

        var packageAmt = parseFloat($('#Amount').val()) || 0;
        var chargesTotal = 0;
        var validRows = 0;

        $('#charges_body .charge-row').each(function() {
            var name = $.trim($(this).find('.charge-name').val());
            var amt = parseFloat($(this).find('.charge-amount').val());
            if (name !== '' && !isNaN(amt) && amt > 0) {
                validRows++;
                chargesTotal += amt;
            }
        });

        chargesTotal = Math.round(chargesTotal * 100) / 100;
        packageAmt = Math.round(packageAmt * 100) / 100;

        if (validRows === 0) {
            error_toast('Please add at least one charge with name and amount.');
            return;
        }

        if (Math.abs(packageAmt - chargesTotal) >= 0.01) {
            error_toast('Charges total (₹' + chargesTotal.toFixed(2) + ') must match package amount (₹' + packageAmt.toFixed(2) + ').');
            return;
        }

        if ($('#validation-form').valid()) {
            $.ajax({
                url: "{{ url('savePackage') }}",
                method: "POST",
                data: new FormData(this),
                contentType: false,
                processData: false,
                dataType: "json",
                beforeSend: function() {
                    $('#submit').attr('disabled', 'disabled');
                    $('#submit').text('Please Wait...');
                },
                success: function(data) {
                    if (data.status == 1) {
                        $('#modal-report').modal('hide');
                        success_toast(data.message);
                        procedure_lists();
                    } else {
                        error_toast(data.message);
                    }
                    $('#submit').attr('disabled', false);
                    $('#submit').text($('#action').val() === 'Edit' ? 'Update' : 'Submit');
                },
                error: function() {
                    error_toast('Unable to save package.');
                    $('#submit').attr('disabled', false);
                    $('#submit').text($('#action').val() === 'Edit' ? 'Update' : 'Submit');
                }
            });
        }
    });

    $(document).on("click", ".update", function(event) {
        event.preventDefault();
        event.stopPropagation();
        var id = $(this).attr("data-id");
        $.ajax({
            url: "{{ url('editPackage') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                id: id
            },
            dataType: "json",
            success: function(data) {
                $('#Name').val(data.PackageName);
                $('#Amount').val(data.PackageAmt);
                $('#action').val('Edit');
                $('#id').val(id);
                $('#submit').text("Update");

                $('#charges_body').empty();
                if (data.charges && data.charges.length) {
                    $.each(data.charges, function(i, charge) {
                        addChargeRow(charge.Name, charge.Amount);
                    });
                } else {
                    addChargeRow('', '');
                }
                updateChargesTotal();

                $('#modal-report').modal('show');
                $('.modal-title').html(
                    "Update <span class='font-weight-light'>Package</span>");
            }
        });
    });

    $(document).on("click", ".delete", function(event) {
        event.preventDefault();
        var id = $(this).attr("data-id");
        swal({
            title: "Are you sure?",
            text: "You will not be able to recover this Package!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Yes, delete",
            cancelButtonText: "No, cancel",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: "{{ url('deletePackage') }}",
                    method: "POST",
                    data: {
                        _token: '{{csrf_token()}}',
                        id: id
                    },
                    success: function(data) {
                        swal("Deleted!", "Package has been deleted.", "success");
                        procedure_lists();
                    }
                });
            } else {
                swal("Cancelled", "Package is safe :)", "error");
            }
        });
    });

});
</script>
