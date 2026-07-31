@include('header')
<div class="container-fluid flex-grow-1 container-p-y">
    <h4 class="font-weight-bold py-3 mb-0">Outstanding Report</h4>
    <p class="text-muted mb-3">Outstanding bills from 1 Jan 2026 with balance pending and no optical receipt recorded.</p>

    <div class="card mb-4">
        <div class="card-body">
            <div id="alert_message"></div>
            <form id="validation-form" method="post" enctype="multipart/form-data">
                <div class="form-row">
                   
                    <div class="form-group col-md-3">
                        <label class="form-label">Upto Date </label>
                        <input type="date" name="FromDate" id="FromDate" class="form-control" value="{{date('Y-m-d')}}"
                            autocomplete="off" required>
                    </div>
                  
                    <input type="hidden" name="Search" value="Search">
                    <div class="form-group col-md-2" style="padding-top:20px;">
                    <button type="button" id="filter" class="btn btn-primary btn-finish">Search</button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <style>
    table,
    td,
    th {
        border: 1px solid #ddd;
        text-align: left;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        padding: 15px;
    }
    </style>

    <div class="row">
        <!-- customar project  start -->
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive" id="custresult">

                        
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
        $('#filter').click(function() {
            var FromDate = $('#FromDate').val();
            if (FromDate != '') {
                queueList(FromDate);
            } else {
                alert('Date is required');
            }
        });

        $('#refresh').click(function() {
            $('#FromDate').val('');
            queueList();
        });

        function queueList(FromDate = '') {
            $.ajax({
                url: "{{ url('viewOpticalOutstandingLedger') }}",
                method: "POST",
                data: {
                    _token: '{{csrf_token()}}',
                    FromDate: FromDate
                },
                success: function(data) {
                    $('#custresult').html(data);
                }
            });
        }

        var initFrom = $('#FromDate').val();
        (function applyOpticalQueryDates() {
            var params = new URLSearchParams(window.location.search);
            var from = params.get('FromDate') || params.get('fromdate');
            if (from) {
                initFrom = from;
                $('#FromDate').val(from);
            }
        })();
        if (initFrom !== '') {
            queueList(initFrom);
        }
    });
    </script>
