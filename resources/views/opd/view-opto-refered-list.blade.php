<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title>{{projectTitle()}}</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=no,minimum-scale=1,maximum-scale=1">
    @include('headerscript')
    <style>
        .opto-refer-tabs .nav-link {
            font-weight: 600;
            color: rgb(65, 110, 110);
            border: 1px solid #9eb0b0;
            margin-right: 6px;
            border-radius: 0;
        }
        .opto-refer-tabs .nav-link.active {
            background-color: rgb(65, 110, 110);
            color: #fff;
            border-color: rgb(65, 110, 110);
        }
        .opto-refer-table thead th {
            background-color: rgb(65, 110, 110);
            color: #fff;
            white-space: nowrap;
        }
        .opto-refer-action-btn {
            background-color: rgb(65, 110, 110);
            font-size: 14px;
            border-radius: 0;
            margin-right: 4px;
        }
        .opto-refer-out-btn {
            background-color: #c0392b;
            font-size: 14px;
            border-radius: 0;
        }
    </style>
</head>

<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <h3 class="mb-3">{{ $Label }}</h3>

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    @endif
                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    @endif

                    <ul class="nav nav-tabs opto-refer-tabs mb-3" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="tab-referred-link" data-toggle="tab" href="#tab-referred" role="tab">
                                Referred Queue <span class="badge badge-light text-dark">{{ count($activeData) }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="tab-out-link" data-toggle="tab" href="#tab-out" role="tab">
                                Out Queue <span class="badge badge-light text-dark">{{ count($outData) }}</span>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab-referred" role="tabpanel">
                            <table id="referred-table" class="table table-striped table-bordered dt-responsive nowrap opto-refer-table" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>MRD No</th>
                                        <th>Patient Name</th>
                                        <th>Gender / Age</th>
                                        <th>Phone</th>
                                        <th>Visit No</th>
                                        <th>Visit Date</th>
                                        <th>Optometrist</th>
                                        <th>Remark</th>
                                        <th>Assign Date Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 1; @endphp
                                    @forelse($activeData as $result)
                                    <tr id="refer-row-{{ $result->id }}">
                                        <td>{{ $i++ }}</td>
                                        <td><strong>{{ $result->MrdNo }}</strong></td>
                                        <td><strong>{{ strtoupper($result->PatientName ?? '') }}</strong></td>
                                        <td>{{ $result->Gender }} / {{ $result->Age }}</td>
                                        <td>{{ $result->Phone }}</td>
                                        <td>{{ $result->VisitNo }}</td>
                                        <td>{{ $result->VisitDate ? date('d-m-Y', strtotime($result->VisitDate)) : '' }}</td>
                                        <td>{{ $result->OptoName }}</td>
                                        <td>{{ $result->Remark }}</td>
                                        <td>{{ $result->AssignDateTime ? date('d-m-Y h:i A', strtotime($result->AssignDateTime)) : '' }}</td>
                                        <td class="text-nowrap">
                                            @if(!empty($result->QueueId))
                                            <a href="javascript:void(0);" class="badge badge-pill badge-info opto-refer-action-btn"
                                                onclick="showOptoForm({{ $result->MrdNo }}, {{ $result->QueueId }}, '{{ $result->VisitDate }}', {{ $result->id }})">
                                                Open</a>
                                            @endif
                                            <form method="POST" action="{{ url('optoReferedOut') }}" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $result->id }}">
                                                <button type="submit" class="badge badge-pill badge-danger opto-refer-out-btn border-0"
                                                    onclick="return confirm('Mark {{ e($result->PatientName ?? 'patient') }} (MRD {{ $result->MrdNo }}) as out from referred queue?');">
                                                    Out</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="11" class="text-center text-muted">No patients in referred queue.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane fade" id="tab-out" role="tabpanel">
                            <table id="out-table" class="table table-striped table-bordered dt-responsive nowrap opto-refer-table" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>MRD No</th>
                                        <th>Patient Name</th>
                                        <th>Gender / Age</th>
                                        <th>Phone</th>
                                        <th>Visit No</th>
                                        <th>Visit Date</th>
                                        <th>Optometrist</th>
                                        <th>Remark</th>
                                        <th>Assign Date Time</th>
                                        <th>Out Date Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $j = 1; @endphp
                                    @forelse($outData as $result)
                                    <tr>
                                        <td>{{ $j++ }}</td>
                                        <td><strong>{{ $result->MrdNo }}</strong></td>
                                        <td><strong>{{ strtoupper($result->PatientName ?? '') }}</strong></td>
                                        <td>{{ $result->Gender }} / {{ $result->Age }}</td>
                                        <td>{{ $result->Phone }}</td>
                                        <td>{{ $result->VisitNo }}</td>
                                        <td>{{ $result->VisitDate ? date('d-m-Y', strtotime($result->VisitDate)) : '' }}</td>
                                        <td>{{ $result->OptoName }}</td>
                                        <td>{{ $result->Remark }}</td>
                                        <td>{{ $result->AssignDateTime ? date('d-m-Y h:i A', strtotime($result->AssignDateTime)) : '' }}</td>
                                        <td>{{ $result->OutDateTime ? date('d-m-Y h:i A', strtotime($result->OutDateTime)) : '-' }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="11" class="text-center text-muted">No patients in out queue.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('footerscript')
<script type="text/javascript">
    var referredDataTable = null;
    var outDataTable = null;

    $(document).ready(function() {
        referredDataTable = $('#referred-table').DataTable({
            responsive: true,
            pageLength: 50,
            scrollX: true,
            order: [[9, 'desc']]
        });

        outDataTable = $('#out-table').DataTable({
            responsive: true,
            pageLength: 50,
            scrollX: true,
            order: [[10, 'desc']]
        });

        $('a[data-toggle="tab"]').on('shown.bs.tab', function() {
            if ($.fn.dataTable.tables({ visible: true, api: true }).length) {
                $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust().responsive.recalc();
            }
        });
    });

    function showOptoForm(mrdno, qid, visitdate, referAssignId) {
        referAssignId = referAssignId || 0;
        $.ajax({
            url: "{{ url('getMaxVisitNo') }}",
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                mrdno: mrdno,
                visitdate: visitdate,
                qid: qid
            },
            success: function(data) {
                setTimeout(function() {
                    var url = '/{{ projectUrl() }}optoform/' + mrdno + '/' + visitdate + '/' + data + '?page=tab1';
                    if (referAssignId > 0) {
                        url += '&referAssignId=' + referAssignId;
                    }
                    window.open(
                        url,
                        'optoform',
                        'toolbar=1, scrollbars=1, location=1,statusbar=0, menubar=1, resizable=1, width=1500, height=1000'
                    );
                }, 1);
            }
        });
    }

</script>
</html>
