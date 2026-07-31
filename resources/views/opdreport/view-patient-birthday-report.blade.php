@include('header')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="nav-tabs-top mb-4">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#tab1">Birthday Patient Report</a>
            </li>
           

        </ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="tab1">
                <div class="card-body">
                    <form id="validation-form22" method="post" enctype="multipart/form-data">
                        <div class="form-row">


                            <div class="form-group col-md-2">
                                <label class="form-label">From Date </label>
                                <input type="date" name="FromDate" id="FromDate" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label class="form-label">To Date</label>
                                <input type="date" name="ToDate" id="ToDate" class="form-control"
                                    value="{{date('Y-m-d')}}" autocomplete="off" required>
                            </div>

                            

                            <input type="hidden" name="Search" value="Search">
                            <input type="hidden" id="CurrDate" value="{{date('Y-m-d')}}">
                            <div class="form-group col-md-2" style="padding-top:20px;">
                                <button type="button" id="filter" class="btn btn-primary btn-finish">Search</button>
                            </div>
                        </div>

                    </form>

                    <div class="card">
                        <div class="card-body">


                            <div class="table-responsive" id="custresult">


                            </div>
                        </div>
                    </div>
                </div>
            </div>
            



        </div>
    </div>





</div>

@include('footerscript')
@include('excelscript')
<script>
$(document).ready(function() {
    var FromDate = $('#CurrDate').val();
    var ToDate = $('#CurrDate').val();
    queueList(FromDate, ToDate);
    $('#filter').click(function() {
        var FromDate = $('#FromDate').val();
        var ToDate = $('#ToDate').val();
        if (FromDate != '' && ToDate != '') {
            //$('.yajra-datatable').DataTable().destroy();
            //load_data(FromDate, ToDate);
            queueList(FromDate, ToDate);
        } else {
            alert('Both Date is required');
        }
    });

    $('#refresh').click(function() {
        $('#FromDate').val('');
        $('#ToDate').val('');
        queueList();
    });

    function queueList(FromDate = '', ToDate = '') {
        $.ajax({
            url: "{{ url('BirthdayPatient') }}",
            method: "POST",
            data: {
                _token: '{{csrf_token()}}',
                FromDate: FromDate,
                ToDate: ToDate
            },
            beforeSend: function() {
                    $('#filter').attr('disabled', 'disabled');
                    $('#filter').text('Please Wait...');
                },
            success: function(data) {
                console.log(data);
                $('#custresult').html(data);
                $('#filter').attr('disabled', false);
                $('#filter').text('Search');
            }
        });
    }





});
</script>
