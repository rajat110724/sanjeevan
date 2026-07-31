<table class="table table-striped table-bordered dt-responsive nowrap surgical-pres-table" style="width:100%; margin-bottom:0;">
    <thead>
        <tr>
            <th>#</th>
            <th>Medicine</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        @php $i=1;@endphp
        @foreach($data as $result)
        <tr>
            <td width="10"><input type="checkbox" name="MedicineId[]" value="{{$result->id}}" class="common_selector Proccedures"></td>
            <input type="hidden" name="ProcId[]" value="{{$result->id}}">
            <td>{{$result->Name}}</td>
            <td>{{$result->Amount}}</td>
        </tr>
        @php $i++;@endphp
        @endforeach
    </tbody>
</table>

<script type="text/javascript">
$(document).ready(function() {
    var $wrap = $('#surgicalpresccustresult');
    if (!$wrap.length) {
        return;
    }

    function get_filter(class_name) {
        var filter = [];
        $wrap.find('.' + class_name + ':checked').each(function() {
            filter.push($(this).val());
        });
        return filter;
    }

    $wrap.find('.common_selector').off('click.surgPresList').on('click.surgPresList', function() {
        var ProccedureId = get_filter('Proccedures');
        if (!ProccedureId.length) {
            $('#ProcId').val('0');
            $('#TotAmt').val('0');
            $('#TotalAmount').html('0');
        } else {
            $('#ProcId').val(ProccedureId.join(','));
            getTotAmount();
        }
    });
});

function getTotAmount() {
    var ProcId = $('#ProcId').val();
    $.ajax({
        url: "{{ url('getSurgTotAmount') }}",
        method: "POST",
        data: {
            _token: '{{ csrf_token() }}',
            ProcId: ProcId
        },
        success: function(data) {
            $('#TotAmt').val(data);
            $('#TotalAmount').html(data);
        }
    });
}

function saveSurgicalPres() {
    var ProcId = $('#ProcId').val();
    var id = $('#id').val();
    if (!id) {
        alert('Please select OT schedule');
        return;
    }
    if (!ProcId || ProcId === '0') {
        alert('Please select at least one medicine');
        return;
    }
    $.ajax({
        url: "{{ url('saveSurgicalPres') }}",
        method: "POST",
        data: {
            _token: '{{ csrf_token() }}',
            ProcId: ProcId,
            id: id
        },
        success: function() {
            setTimeout(function() {
                window.open(
                    '/{{ projectUrl() }}printSurgicalPres/' + id,
                    'popUpWindow4',
                    'height=1000,width=800,left=0,top=0,resizable=no,scrollbars=no,toolbar=no,menubar=no,location=no,directories=no,status=no'
                );
            }, 1);
        }
    });
}
</script>
