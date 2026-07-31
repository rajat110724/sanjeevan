@include('header')
<div class="container-fluid flex-grow-1 container-p-y">
    <h4 class="font-weight-bold py-3 mb-0">Surgery Notes</h4>

    <div class="row">
        <!-- customar project  start -->
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center m-l-0">



                        <div class="col-sm-2 text-left">
                            <button class="btn btn-success btn-sm mb-3 btn-round" data-toggle="modal"
                                data-target="#modal-report" id="add_button"><i class="feather icon-plus"></i> Add
                               Surgery Notes</button>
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


    <div class="modal fade" id="modal-report" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 70rem; ">
        <div class="modal-content">
          
            
            <div class="modal-header">
                <h5 class="modal-title">Add Surgery Notes</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
               <form id="validation-form" method="POST" action="/saveSurgeryNote">
                   @csrf
                    <div class="row">
                       
                        <input type="hidden" name="action" id="action" value="Save">
                       <input type="hidden" name="id" id="id" /> 
                       
                      
                         <div class="col-sm-12">
                            <div class="form-group">
                                <label class="floating-label" for="Name">Type <span class="text-danger">*</span></label>
                               <input class="form-control" list="DataList2" name="Name" id="Name"  value="" required="" onchange="getFrameDetails(this.value)">
        <datalist id="DataList2">
          @foreach($data as $result)
       <option value="{{$result->Type}}">
           @endforeach
        </datalist>
                            </div>
                        </div>

                         <div class="col-sm-12">
                            <div class="form-group">
                                <label class="floating-label" for="Name">Surgery Notes Name <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="Details" id="Details" placeholder="" required=""></textarea>
                            </div>
                        </div>

                                            
                                                                                             
                      <div class="col-sm-4">
<div class="form-group">
 <label class="floating-label" for="Phone">Status <span class="text-danger">*</span></label>
  <select class="form-control" id="Status" name="Status" required="">
<option value="1" selected="">Active</option>
<option value="2">Inctive</option>
</select>
<div class="clearfix"></div>
</div>
</div>
                        <div class="col-sm-8"><br>
                            <button class="btn btn-primary" type="submit" name="submit" id="submit">Submit</button>
                            <button class="btn btn-danger" type="reset">Clear</button>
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

function success_toast() {
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
    $.growl.notice({
        title: 'Success',
        message: 'New Surgery Notes Added Successfully!',
        location: isRtl ? 'tl' : 'tr'
    });
}

function error_toast() {
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
    $.growl.error({
        title: 'Error',
        message: 'Surgery Notes Name Already Exists',
        location: isRtl ? 'tl' : 'tr'
    });
}



function procedure_lists() {
    $.ajax({
        url: "{{ url('viewSurgeryNoteList') }}",
        method: "POST",
        data: {
            _token: '{{csrf_token()}}'
        },
        success: function(data) {
            console.log(data);
            $('#custresult').html(data);
        }
    });
}

$(document).ready(function() {
    procedure_lists();

    $('#add_button').click(function() {
        $('.modal-title').html("Add <span class='font-weight-light'>New Surgery Notes</span>");
        $('#action').val("Save");
        $('#id').val('');

        $('#Status').attr("selected","selected").val(1);
     $('#Name').val('');
     $('#Details').val('');
     $('#submit').text('Submit');
    })

    $('#validation-form').on('submit', function(e) {
        e.preventDefault();
        if ($('#validation-form').valid()) {
            $.ajax({
                url: "{{ url('saveSurgeryNote') }}",
                method: "POST",
                data: new FormData(this),
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('#submit').attr('disabled', 'disabled');
                    $('#submit').text('Please Wait...');
                },
                success: function(data) {
                    console.warn(data);
                    if (data == 1) {
                        $('#modal-report').modal('hide');
                        success_toast();
                        procedure_lists();

                    } else {
                        error_toast();
                        $('#modal-report').modal('show');
                    }
                    $('#submit').attr('disabled', false);
                    $('#submit').text('Submit');
                }
            });
        }
    });

    $(document).on("click", ".update", function(event) {
        event.preventDefault();
        event.stopPropagation();
        var id = $(this).attr("data-id");
        var action = "fetch_record";
        $.ajax({
            url: "{{ url('editSurgeryNote') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                id: id
            },
            dataType: "json",
            success: function(data) {
                $('#Status').val(data.Status).attr("selected",true);  
                
                $('#Name').val(data.Name);
                $('#Details').val(data.Details);
            
               $('#action').val('Edit'); 
                  
                      $('#id').val(id);  
                      $('#submit').text("Update");   
                      $('#modal-report').modal('show');
                $('.modal-title').html(
                    "Update <span class='font-weight-light'>Surgery Notes</span>");

            }
        });
    });



    $(document).on("click", ".delete", function(event) {
        event.preventDefault();
        var id = $(this).attr("data-id");
        var action = "delete";
        //alert(id);
        swal({
            title: "Are you sure?",
            text: "You will not be able to recover this Surgery Notes!",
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
                    url: "{{ url('deleteSurgeryNote') }}",
                    method: "POST",
                    data: {
                        _token: '{{csrf_token()}}',
                        id: id
                    },

                    success: function(data) {
                        swal("Deleted!", "Surgery Notes has been deleted.", "success");

                        procedure_lists();

                    }
                });

            } else {
                swal("Cancelled", "Surgery Notes is safe :)", "error");
            }
        });


    });

});
</script>
